<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('admin.profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => 'nullable|string|max:100',
            'last_name' => 'nullable|string|max:100',
            'display_name' => 'nullable|string|max:100',
            'job_title' => 'nullable|string|max:100',
            'email' => ['required', 'email', 'max:191', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:100',
            'address' => 'nullable|string',
            'avatar' => ['nullable', 'string', 'max:255', function ($attribute, $value, $fail) use ($user) {
                if ($value !== $user->avatar && !\App\Models\Media::where('path', $value)->where('mime_type', 'like', 'image/%')->exists()) {
                    $fail('Choose a photo from the Media Library or upload a new one.');
                }
            }],
            'bio' => 'nullable|string',
        ]);

        // Auto-generate name if first/last provided
        if (!empty($validated['first_name']) || !empty($validated['last_name'])) {
            $validated['name'] = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));
        }

        $user->update($validated);

        return back()->with('success', 'Profile information updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()->route('admin.profile.show', ['tab' => 'security'])->with('success', 'Password updated successfully.');
    }

    public function updateNotifications(Request $request)
    {
        $request->validate(['notify_inquiries' => 'required|boolean']);
        $request->user()->notify_inquiries = $request->boolean('notify_inquiries');
        $request->user()->save();

        return redirect()->route('admin.profile.show', ['tab' => 'notifications'])
            ->with('success', 'Notification preferences saved.');
    }

    public function updateAppearance(Request $request)
    {
        $themes = array_merge(...array_values(config('admin-themes')));
        $validated = $request->validate([
            'theme' => ['required_without:display_mode', 'string', Rule::in([...array_keys($themes), 'custom'])],
            'display_mode' => ['required_without:theme', Rule::in(['light', 'dark'])],
            'colors' => ['required_if:theme,custom', 'array:body,surface,button,text'],
            'colors.body' => ['required_with:colors', 'regex:/^#[0-9a-f]{6}$/i'],
            'colors.surface' => ['required_with:colors', 'regex:/^#[0-9a-f]{6}$/i'],
            'colors.button' => ['required_with:colors', 'regex:/^#[0-9a-f]{6}$/i'],
            'colors.text' => ['required_with:colors', 'regex:/^#[0-9a-f]{6}$/i'],
        ]);

        $user = $request->user();
        if (isset($validated['theme'])) {
            $user->theme_preference = $validated['theme'];
        }
        if (isset($validated['display_mode'])) {
            $user->display_mode = $validated['display_mode'];
        }
        if (isset($validated['colors'])) {
            $user->custom_admin_colors = $validated['colors'];
        }
        $user->save();

        if ($request->expectsJson()) {
            return response()->json(['display_mode' => $user->display_mode]);
        }

        return redirect()->route('admin.profile.show', ['tab' => 'appearance'])
            ->with('success', 'Appearance saved.');
    }
}