<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type', 'all');
        $date = $request->query('date', 'all');
        $search = $request->query('search');
        $selectedId = $request->query('selected');

        $trash = $request->query('view') === 'trash';
        $query = Media::query()->where('path', 'like', 'uploads/%')->latest();
        if ($trash) {
            $query->onlyTrashed();
        }

        if ($type === 'images') {
            $query->where('mime_type', 'like', 'image/%');
        } elseif ($type === 'video') {
            $query->where('mime_type', 'like', 'video/%');
        } elseif ($type === 'audio') {
            $query->where('mime_type', 'like', 'audio/%');
        } elseif ($type === 'documents') {
            $query->where(function ($q) {
                $q->where('mime_type', 'like', 'application/%')
                  ->orWhere('mime_type', 'like', 'text/%');
            });
        }

        if (!empty($date) && $date !== 'all' && preg_match('/^\d{4}-\d{2}$/', $date)) {
            [$year, $month] = explode('-', $date);
            $query->whereYear('created_at', (int) $year)->whereMonth('created_at', (int) $month);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('original_name', 'like', "%{$search}%")
                  ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        $mediaItems = $query->paginate(24)->withQueryString();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'items' => $mediaItems->items(),
                'pagination' => [
                    'current_page' => $mediaItems->currentPage(),
                    'last_page' => $mediaItems->lastPage(),
                    'total' => $mediaItems->total(),
                ]
            ]);
        }

        $dateOptions = Media::query()
            ->when($trash, fn ($q) => $q->onlyTrashed())
            ->selectRaw('YEAR(created_at) as y, MONTH(created_at) as m')
            ->groupBy('y', 'm')
            ->orderByDesc('y')
            ->orderByDesc('m')
            ->get()
            ->mapWithKeys(function ($row) {
                $val = sprintf('%04d-%02d', $row->y, $row->m);
                return [$val => \Illuminate\Support\Carbon::createFromDate((int) $row->y, (int) $row->m, 1)->format('F Y')];
            });

        return view('admin.media.index', compact('mediaItems', 'type', 'date', 'dateOptions', 'search', 'selectedId', 'trash'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ($request->boolean('image_picker') || $request->boolean('profile_photo'))
                ? 'required|image|mimes:jpg,jpeg,png,webp|extensions:jpg,jpeg,png,webp|max:5120'
                : 'required|file|max:51200',
            'alt_text' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
        ]);

        $uploadedFile = $request->file('file');
        $originalName = $uploadedFile->getClientOriginalName();
        $extension = strtolower($uploadedFile->getClientOriginalExtension());
        $mimeType = $uploadedFile->getMimeType();
        $fileSize = $uploadedFile->getSize();
        $title = $request->input('title', pathinfo($originalName, PATHINFO_FILENAME));

        $subDir = now()->format('Y') . '/' . now()->format('m');
        $uploadDir = public_path('uploads' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $subDir));
        if (!File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $baseFilename = Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '-' . Str::random(12);
        $dimensions = null;

        // Auto-convert JPEG, JPG, PNG to WebP
        if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
            $targetFilename = $baseFilename . '.webp';
            $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $targetFilename;

            $sourceImage = null;
            if (in_array($extension, ['jpg', 'jpeg'])) {
                $sourceImage = @imagecreatefromjpeg($uploadedFile->getRealPath());
            } elseif ($extension === 'png') {
                $sourceImage = @imagecreatefrompng($uploadedFile->getRealPath());
                if ($sourceImage) {
                    imagepalettetotruecolor($sourceImage);
                    imagealphablending($sourceImage, true);
                    imagesavealpha($sourceImage, true);
                }
            }

            if ($sourceImage) {
                $w = imagesx($sourceImage);
                $h = imagesy($sourceImage);
                $dimensions = "{$w}x{$h}";

                // Save as WebP with 85 quality
                imagewebp($sourceImage, $targetPath, 85);
                imagedestroy($sourceImage);

                $savedPath = 'uploads/' . $subDir . '/' . $targetFilename;
                $savedMime = 'image/webp';
                $savedSize = filesize($targetPath);
            } else {
                // Fallback regular save
                $targetFilename = $baseFilename . '.' . $extension;
                $uploadedFile->move($uploadDir, $targetFilename);
                $savedPath = 'uploads/' . $subDir . '/' . $targetFilename;
                $savedMime = $mimeType;
                $savedSize = $fileSize;
            }
        } else {
            // WebP, SVG, PDF, Video, Audio
            $targetFilename = $baseFilename . '.' . $extension;
            $uploadedFile->move($uploadDir, $targetFilename);
            $savedPath = 'uploads/' . $subDir . '/' . $targetFilename;
            $savedMime = $mimeType;
            $savedSize = $fileSize;

            if (str_starts_with($mimeType, 'image/')) {
                $imageInfo = @getimagesize(public_path($savedPath));
                if ($imageInfo) {
                    $dimensions = "{$imageInfo[0]}x{$imageInfo[1]}";
                }
            }
        }

        $media = Media::create([
            'filename' => $targetFilename,
            'original_name' => $originalName,
            'title' => $title,
            'path' => $savedPath,
            'disk' => 'public',
            'mime_type' => $savedMime,
            'size' => $savedSize,
            'dimensions' => $dimensions,
            'alt_text' => $request->input('alt_text', $title),
            'user_id' => auth()->id(),
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'media' => $media,
                'message' => 'File uploaded and converted to WebP successfully.',
            ]);
        }

        return redirect()->route('admin.media.index')->with('success', 'File "' . $originalName . '" uploaded and converted to WebP successfully.');
    }

    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'caption' => 'nullable|string',
        ]);

        $media->update($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'media' => $media,
                'message' => 'Attachment details updated successfully.',
            ]);
        }

        return redirect()->route('admin.media.index', ['selected' => $media->id])->with('success', 'Media asset updated successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:24'],
            'ids.*' => ['required', 'integer', 'min:1', 'distinct'],
        ]);

        $count = Media::whereKey($validated['ids'])->delete();
        $message = trans_choice('{0} No files were moved to Trash.|{1} One file moved to Trash.|[2,*] :count files moved to Trash.', $count);

        return redirect()->route('admin.media.index')->with('success', $message);
    }

    public function destroy(Media $media)
    {
        $media->delete();

        return redirect()->route('admin.media.index')->with('success', 'Media moved to Trash.');
    }

    public function restore(int $id)
    {
        Media::onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('admin.media.index', ['view' => 'trash'])->with('success', 'Media restored.');
    }

    /**
     * Dedicated Cropping Studio View
     */
    public function crop(Media $media)
    {
        if (!$media->is_image) {
            return redirect()->route('admin.media.index')->with('error', 'Only images can be cropped.');
        }

        return view('admin.media.crop', compact('media'));
    }

    /**
     * Save Cropped Image
     */
    public function cropSave(Request $request, Media $media)
    {
        $request->validate([
            'x' => 'required|numeric',
            'y' => 'required|numeric',
            'width' => 'required|numeric|min:10',
            'height' => 'required|numeric|min:10',
        ]);

        $fullPath = public_path($media->path);
        if (!File::exists($fullPath)) {
            return back()->with('error', 'Original image file not found on disk.');
        }

        $info = getimagesize($fullPath);
        if (!$info) {
            return back()->with('error', 'Invalid image data.');
        }

        $mime = $info['mime'];
        $src = null;
        if ($mime === 'image/jpeg') {
            $src = imagecreatefromjpeg($fullPath);
        } elseif ($mime === 'image/png') {
            $src = imagecreatefrompng($fullPath);
        } elseif ($mime === 'image/webp') {
            $src = imagecreatefromwebp($fullPath);
        }

        if (!$src) {
            return back()->with('error', 'Could not open image for cropping.');
        }

        $cropX = (int) $request->x;
        $cropY = (int) $request->y;
        $cropW = (int) $request->width;
        $cropH = (int) $request->height;

        $cropped = imagecrop($src, ['x' => $cropX, 'y' => $cropY, 'width' => $cropW, 'height' => $cropH]);
        imagedestroy($src);

        if (!$cropped) {
            return back()->with('error', 'Crop operation failed.');
        }

        $subDir = now()->format('Y') . '/' . now()->format('m');
        $targetDir = public_path('uploads/' . $subDir);
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $newFilename = 'cropped-' . Str::slug(pathinfo($media->filename, PATHINFO_FILENAME)) . '-' . time() . '.webp';
        $newPath = $targetDir . '/' . $newFilename;

        imagewebp($cropped, $newPath, 90);
        imagedestroy($cropped);

        $newMedia = Media::create([
            'filename' => $newFilename,
            'original_name' => 'cropped-' . $media->original_name,
            'title' => $media->title . ' (Cropped)',
            'path' => 'uploads/' . $subDir . '/' . $newFilename,
            'disk' => 'public',
            'mime_type' => 'image/webp',
            'size' => filesize($newPath),
            'dimensions' => "{$cropW}x{$cropH}",
            'alt_text' => $media->alt_text,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('admin.media.index')->with('success', 'Image successfully cropped and saved as a new WebP image.');
    }
}
