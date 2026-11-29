<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\AcfFieldValue;
use App\Models\AcfOptionsPage;
use App\Models\Setting;
use App\Services\AcfFieldManager;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OptionsController extends Controller
{
    /**
     * Display an Options Page (supports multiple custom options pages).
     */
    public function index(Request $request, ?string $slug = null)
    {
        $optionsPages = AcfOptionsPage::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        // Ensure at least one default Options Page exists
        if ($optionsPages->isEmpty()) {
            $defaultPage = AcfOptionsPage::create([
                'title' => 'Global Options',
                'slug' => 'global_options',
                'menu_title' => 'Global Options',
                'description' => 'Site-wide theme settings, branding, contact details, and global content.',
                'is_active' => true,
                'sort_order' => 1,
            ]);
            $optionsPages = collect([$defaultPage]);
        }

        $currentOptionsPage = $slug
            ? ($optionsPages->firstWhere('slug', $slug) ?? $optionsPages->first())
            : $optionsPages->first();

        $activeSlug = $currentOptionsPage->slug;

        // Resolve matching field groups for this specific options page
        $matchingGroups = AcfFieldGroup::with(['fields.subFields.subFields'])
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->filter(fn ($group) => $group->matchesEntity('option', $activeSlug));

        // Auto-seed starter field group only if on primary options page and no options field groups exist anywhere
        if ($matchingGroups->isEmpty() && in_array($activeSlug, ['global_options', 'general_settings'], true) && AcfFieldGroup::count() === 0) {
            $defaultGroup = $this->createDefaultOptionsFieldGroup();
            $matchingGroups = collect([$defaultGroup->load('fields.subFields.subFields')]);
        }

        // Fetch all saved global option values
        $groupIds = $matchingGroups->pluck('id');
        $fieldNames = AcfField::whereIn('field_group_id', $groupIds)->pluck('name');

        $savedValues = AcfFieldValue::where('entity_type', 'option')
            ->where('entity_id', 0)
            ->get()
            ->mapWithKeys(fn ($rec) => [$rec->field_name => $rec->formatted_value]);

        $fieldValues = [];
        foreach ($fieldNames as $name) {
            $fieldValues[$name] = $savedValues->get($name) ?? Setting::get($name);
        }

        return view('admin.options.index', compact(
            'optionsPages',
            'currentOptionsPage',
            'matchingGroups',
            'fieldValues'
        ));
    }

    /**
     * Update global option fields.
     */
    public function update(Request $request, ?string $slug = null)
    {
        $firstSlug = AcfOptionsPage::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->value('slug') ?? 'global_options';
        $activeSlug = $slug ?: $firstSlug;

        $matchingGroups = AcfFieldGroup::with(['fields.subFields'])
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->filter(fn ($group) => $group->matchesEntity('option', $activeSlug));

        $groupIds = $matchingGroups->pluck('id');
        $knownFields = AcfField::whereIn('field_group_id', $groupIds)->get()->keyBy('name');

        $acfInputs = $request->input('acf', []);
        $presentFields = $request->input('acf_present', []);

        // 1. Save submitted custom field values
        foreach ($acfInputs as $fieldName => $value) {
            $field = $knownFields->get($fieldName) ?? AcfField::where('name', $fieldName)->first();
            $fieldType = $field?->type;

            $sanitized = AcfFieldManager::sanitizeFieldValue($value, $fieldType);

            $storedValue = $sanitized;
            if (is_bool($storedValue)) {
                $storedValue = $storedValue ? '1' : '0';
            } elseif (is_array($storedValue) || is_object($storedValue)) {
                $storedValue = json_encode($storedValue, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            }

            AcfFieldValue::updateOrCreate(
                [
                    'entity_type' => 'option',
                    'entity_id' => 0,
                    'field_name' => $fieldName,
                ],
                [
                    'field_id' => $field?->id,
                    'value' => $storedValue,
                ]
            );

            Setting::set($fieldName, is_string($storedValue) ? $storedValue : (string) $storedValue, 'options');
        }

        // 2. Clear any fields that were on screen but emptied upon submit
        if (!empty($presentFields)) {
            foreach ($presentFields as $presentFieldName) {
                if (!array_key_exists($presentFieldName, $acfInputs)) {
                    $field = $knownFields->get($presentFieldName) ?? AcfField::where('name', $presentFieldName)->first();
                    $fieldType = $field?->type;
                    $emptyVal = in_array($fieldType, ['repeater', 'gallery', 'checkbox', 'flexible_content'], true) ? [] : null;

                    AcfFieldValue::updateOrCreate(
                        [
                            'entity_type' => 'option',
                            'entity_id' => 0,
                            'field_name' => $presentFieldName,
                        ],
                        [
                            'field_id' => $field?->id,
                            'value' => is_array($emptyVal) ? json_encode($emptyVal) : null,
                        ]
                    );

                    Setting::set($presentFieldName, '', 'options');
                }
            }
        }

        return redirect()->route('admin.options.index', ($slug && $slug !== $firstSlug) ? ['slug' => $slug] : [])
            ->with('success', 'Global options updated successfully.');
    }

    /**
     * Create a new custom Options Page (supports both standard form & AJAX from ACF Location Rules).
     */
    public function storePage(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'slug' => 'nullable|string|max:191',
            'menu_title' => 'nullable|string|max:191',
            'description' => 'nullable|string|max:500',
        ]);

        $slug = Str::slug(($validated['slug'] ?? null) ?: $validated['title'], '_');
        if ($slug === '') {
            $slug = 'options_' . Str::random(6);
        }

        $baseSlug = $slug;
        $counter = 1;
        while (AcfOptionsPage::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '_' . $counter++;
        }

        $page = AcfOptionsPage::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'menu_title' => ($validated['menu_title'] ?? null) ?: $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
            'sort_order' => (AcfOptionsPage::max('sort_order') ?? 0) + 1,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'page' => $page,
            ]);
        }

        return redirect()->route('admin.options.index', ['slug' => $page->slug])
            ->with('success', 'Options Page "' . $page->title . '" created successfully.');
    }

    /**
     * Delete a custom Options Page (protects primary options pages).
     */
    public function destroyPage(AcfOptionsPage $optionsPage)
    {
        if (in_array($optionsPage->slug, ['global_options', 'general_settings'], true)) {
            return back()->with('error', 'The primary Options page cannot be deleted.');
        }

        $title = $optionsPage->title;
        $optionsPage->delete();

        return redirect()->route('admin.options.index')
            ->with('success', 'Options Page "' . $title . '" deleted.');
    }

    protected function createDefaultOptionsFieldGroup(): AcfFieldGroup
    {
        $group = AcfFieldGroup::create([
            'title' => 'Global Site & Theme Options',
            'key' => 'group_global_options_' . Str::random(8),
            'position' => 'normal',
            'style' => 'default',
            'is_active' => true,
            'location_rules' => [
                [
                    [
                        'param' => 'options_page',
                        'operator' => '==',
                        'value' => 'global_options',
                    ]
                ]
            ],
            'sort_order' => 1,
        ]);

        $defaultFields = [
            [
                'label' => 'Header Announcement Bar',
                'name' => 'header_announcement_bar',
                'type' => 'text',
                'instructions' => 'Top announcement banner text displayed across the website.',
                'sort_order' => 0,
            ],
            [
                'label' => 'Primary Phone Number',
                'name' => 'primary_phone_number',
                'type' => 'text',
                'instructions' => 'Global customer contact phone number.',
                'sort_order' => 1,
            ],
            [
                'label' => 'Primary Support Email',
                'name' => 'primary_support_email',
                'type' => 'email',
                'instructions' => 'Global support and inquiry email address.',
                'sort_order' => 2,
            ],
            [
                'label' => 'Footer Copyright Notice',
                'name' => 'footer_copyright_notice',
                'type' => 'text',
                'instructions' => 'Copyright or accreditation disclaimer text displayed in the footer.',
                'sort_order' => 3,
            ],
        ];

        foreach ($defaultFields as $f) {
            AcfField::create([
                'field_group_id' => $group->id,
                'label' => $f['label'],
                'name' => $f['name'],
                'key' => 'field_' . Str::slug($f['name'], '_') . '_' . Str::random(6),
                'type' => $f['type'],
                'instructions' => $f['instructions'],
                'sort_order' => $f['sort_order'],
            ]);
        }

        return $group;
    }
}
