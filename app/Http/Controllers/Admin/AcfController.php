<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\AcfOptionsPage;
use App\Models\Page;
use App\Models\SectionPost;
use App\Models\Service;
use App\Services\AcfFieldManager;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AcfController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('s', ''));

        $counts = [
            'all' => AcfFieldGroup::withoutTrashed()->count(),
            'active' => AcfFieldGroup::withoutTrashed()->where('is_active', true)->count(),
            'inactive' => AcfFieldGroup::withoutTrashed()->where('is_active', false)->count(),
            'trash' => AcfFieldGroup::onlyTrashed()->count(),
        ];

        $query = AcfFieldGroup::withCount('fields');

        if ($status === 'trash') {
            $query->onlyTrashed();
        } elseif ($status === 'active') {
            $query->withoutTrashed()->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->withoutTrashed()->where('is_active', false);
        } else {
            $query->withoutTrashed();
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('key', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $fieldGroups = $query->orderBy('sort_order', 'asc')->orderBy('id', 'desc')->get();
        $optionsPagesMap = AcfOptionsPage::pluck('title', 'slug')->all();

        return view('admin.acf.index', compact('fieldGroups', 'counts', 'status', 'search', 'optionsPagesMap'));
    }

    public function create()
    {
        $pages = Page::orderBy('sort_order')->get();
        $optionsPages = AcfOptionsPage::where('is_active', true)->orderBy('sort_order')->get();
        $otherFieldGroups = AcfFieldGroup::orderBy('title')->get(['id', 'title']);
        return view('admin.acf.create', compact('pages', 'optionsPages', 'otherFieldGroups'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'position' => 'nullable|string',
            'style' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'location_rules' => 'nullable|array',
            'fields' => 'nullable|array',
        ]);

        $key = 'group_' . Str::random(12);

        $fieldGroup = AcfFieldGroup::create([
            'title' => $validated['title'],
            'key' => $key,
            'description' => $validated['description'] ?? null,
            'position' => $request->input('position', 'normal'),
            'style' => $request->input('style', 'default'),
            'is_active' => $request->boolean('is_active', true),
            'location_rules' => $this->normalizeLocationRules($request->input('location_rules', [])),
            'sort_order' => $request->input('sort_order') !== null ? (int) $request->input('sort_order') : (AcfFieldGroup::max('sort_order') + 1),
        ]);

        $savedFieldIds = [];
        if (!empty($validated['fields'])) {
            $this->saveFields($fieldGroup, $validated['fields'], null, null, $savedFieldIds);
        }

        return redirect()->route('admin.acf.index')->with('success', 'Field group "' . $fieldGroup->title . '" created successfully.');
    }

    public function edit(AcfFieldGroup $acf)
    {
        $fieldGroup = $acf->load(['fields.subFields.subFields']);
        $pages = Page::orderBy('sort_order')->get();
        $optionsPages = AcfOptionsPage::where('is_active', true)->orderBy('sort_order')->get();
        $otherFieldGroups = AcfFieldGroup::where('id', '!=', $acf->id)->orderBy('title')->get(['id', 'title']);
        return view('admin.acf.edit', compact('fieldGroup', 'pages', 'optionsPages', 'otherFieldGroups'));
    }

    public function update(Request $request, AcfFieldGroup $acf)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'position' => 'nullable|string',
            'style' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
            'location_rules' => 'nullable|array',
            'fields' => 'nullable|array',
        ]);

        $acf->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'position' => $request->input('position', 'normal'),
            'style' => $request->input('style', 'default'),
            'is_active' => $request->boolean('is_active', true),
            'location_rules' => $this->normalizeLocationRules($request->input('location_rules', [])),
            'sort_order' => $request->input('sort_order') !== null ? (int) $request->input('sort_order') : $acf->sort_order,
        ]);

        $savedFieldIds = [];
        if (!empty($validated['fields'])) {
            $this->saveFields($acf, $validated['fields'], null, null, $savedFieldIds);
        }

        $acf->allFields()->whereNotIn('id', $savedFieldIds)->delete();

        return redirect()->route('admin.acf.edit', $acf)->with('success', 'Field group "' . $acf->title . '" saved successfully.');
    }

    public function destroy(AcfFieldGroup $acf)
    {
        $acf->delete();
        return redirect()->route('admin.acf.index')->with('success', 'Field group moved to Trash.');
    }

    public function restore(int $id)
    {
        $group = AcfFieldGroup::onlyTrashed()->findOrFail($id);
        $group->restore();
        return redirect()->route('admin.acf.index', ['status' => 'trash'])->with('success', 'Field group restored.');
    }

    public function forceDelete(int $id)
    {
        $group = AcfFieldGroup::onlyTrashed()->findOrFail($id);
        $group->forceDelete();
        return redirect()->route('admin.acf.index', ['status' => 'trash'])->with('success', 'Field group permanently deleted.');
    }

    public function duplicate(AcfFieldGroup $acf)
    {
        $acf->load('fields.subFields.subFields');

        $copy = AcfFieldGroup::create([
            'title' => $acf->title . ' (Copy)',
            'key' => 'group_' . Str::random(12),
            'description' => $acf->description,
            'location_rules' => $acf->location_rules,
            'position' => $acf->position,
            'style' => $acf->style,
            'is_active' => $acf->is_active,
            'sort_order' => (AcfFieldGroup::max('sort_order') ?? 0) + 1,
        ]);

        $cloneField = function (AcfField $src, $parentId = null) use (&$cloneField, $copy) {
            $newField = AcfField::create([
                'field_group_id' => $copy->id,
                'parent_id' => $parentId,
                'label' => $src->label,
                'name' => $src->name,
                'key' => 'field_' . Str::random(12),
                'type' => $src->type,
                'instructions' => $src->instructions,
                'required' => $src->required,
                'default_value' => $src->default_value,
                'options' => $src->options,
                'sort_order' => $src->sort_order,
            ]);

            foreach ($src->subFields as $sub) {
                $cloneField($sub, $newField->id);
            }
        };

        foreach ($acf->fields as $f) {
            $cloneField($f, null);
        }

        return redirect()->route('admin.acf.index')->with('success', 'Field group "' . $copy->title . '" duplicated.');
    }

    public function bulkAction(Request $request)
    {
        $action = $request->input('bulk_action');
        $ids = array_filter((array) $request->input('ids', []));

        if (empty($ids) || !$action) {
            return back();
        }

        if ($action === 'activate') {
            AcfFieldGroup::whereIn('id', $ids)->update(['is_active' => true]);
        } elseif ($action === 'deactivate') {
            AcfFieldGroup::whereIn('id', $ids)->update(['is_active' => false]);
        } elseif ($action === 'trash') {
            AcfFieldGroup::whereIn('id', $ids)->delete();
        } elseif ($action === 'restore') {
            AcfFieldGroup::onlyTrashed()->whereIn('id', $ids)->restore();
        } elseif ($action === 'force_delete') {
            AcfFieldGroup::onlyTrashed()->whereIn('id', $ids)->forceDelete();
        }

        return back()->with('success', 'Bulk action applied.');
    }

    public function toggleStatus(AcfFieldGroup $acf)
    {
        $acf->update(['is_active' => !$acf->is_active]);
        return back()->with('success', 'Field group status toggled.');
    }

    /**
     * Move a field (and any nested subfields) to another Field Group.
     */
    public function moveField(Request $request, AcfFieldGroup $acf)
    {
        $validated = $request->validate([
            'field_id' => 'required|integer|exists:acf_fields,id',
            'target_group_id' => 'required|integer|exists:acf_field_groups,id',
        ]);

        $field = AcfField::where('field_group_id', $acf->id)->findOrFail($validated['field_id']);
        $targetGroup = AcfFieldGroup::findOrFail($validated['target_group_id']);

        $moveRecursively = function (AcfField $f) use (&$moveRecursively, $targetGroup) {
            $f->update(['field_group_id' => $targetGroup->id]);
            foreach ($f->subFields as $sub) {
                $moveRecursively($sub);
            }
        };

        $field->update([
            'parent_id' => null,
            'sort_order' => (AcfField::where('field_group_id', $targetGroup->id)->whereNull('parent_id')->max('sort_order') ?? -1) + 1,
        ]);
        $moveRecursively($field);

        return redirect()->route('admin.acf.edit', $acf)
            ->with('success', 'Field "' . $field->label . '" moved to "' . $targetGroup->title . '".');
    }

    /**
     * AJAX endpoint for the WordPress-style Insert/edit link modal.
     */
    public function linkSearch(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $results = [];

        $pages = Page::where('status', 'published')
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->orderBy('sort_order')
            ->limit(15)
            ->get();

        foreach ($pages as $p) {
            $results[] = [
                'title' => $p->title,
                'url' => $p->slug === 'home' ? url('/') : url('/' . $p->slug),
                'type' => 'Page',
                'date' => optional($p->updated_at)->format('Y/m/d'),
            ];
        }

        $services = Service::where('status', 'published')
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->orderBy('sort_order')
            ->limit(10)
            ->get();

        foreach ($services as $s) {
            $results[] = [
                'title' => $s->title,
                'url' => route('services.show', $s->slug),
                'type' => 'Service',
                'date' => optional($s->updated_at)->format('Y/m/d'),
            ];
        }

        $posts = SectionPost::where('kind', 'blog')
            ->where('status', 'published')
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        foreach ($posts as $b) {
            $results[] = [
                'title' => $b->title,
                'url' => route('blog.show', $b->slug),
                'type' => 'Blog',
                'date' => optional($b->updated_at)->format('Y/m/d'),
            ];
        }

        return response()->json(['items' => $results]);
    }

    /**
     * Re-index location_rules groups cleanly so empty groups/rows are stripped.
     */
    protected function normalizeLocationRules(array $rules): array
    {
        $normalized = [];
        foreach ($rules as $group) {
            if (!is_array($group)) {
                continue;
            }
            $cleanGroup = [];
            foreach ($group as $rule) {
                if (!is_array($rule) || empty($rule['param'])) {
                    continue;
                }
                $cleanGroup[] = [
                    'param' => $rule['param'],
                    'operator' => $rule['operator'] ?? '==',
                    'value' => $rule['value'] ?? '',
                ];
            }
            if (!empty($cleanGroup)) {
                $normalized[] = $cleanGroup;
            }
        }
        return $normalized;
    }

    /**
     * Recursively validate, normalize options, and persist field definitions.
     * Supports group, repeater subfields, conditional logic, wrapper attributes, and flexible content layouts.
     */
    protected function saveFields(AcfFieldGroup $group, array $fields, $parentId = null, ?string $layoutName = null, array &$savedFieldIds = []): void
    {
        $order = 0;
        foreach ($fields as $fieldData) {
            $label = trim($fieldData['label'] ?? '');
            $nameInput = trim($fieldData['name'] ?? '');
            $fieldType = $fieldData['type'] ?? 'text';

            // Tab and Message fields may not have a field_name
            if ($label === '' && $nameInput === '') {
                continue;
            }

            if ($label === '') {
                $label = ucwords(str_replace(['_', '-'], ' ', $nameInput));
            }
            if ($nameInput === '' && !in_array($fieldType, ['tab', 'message'], true)) {
                $nameInput = Str::slug($label, '_');
            }

            $fieldName = $nameInput !== '' ? Str::slug($nameInput, '_') : Str::slug($label, '_') . '_' . $order;
            $fieldKey = !empty($fieldData['key']) ? $fieldData['key'] : ('field_' . Str::random(12));

            $options = [];
            if (isset($fieldData['options'])) {
                if (is_array($fieldData['options'])) {
                    $options = $fieldData['options'];
                } elseif (is_string($fieldData['options']) && trim($fieldData['options']) !== '') {
                    $decoded = json_decode($fieldData['options'], true);
                    $options = (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) ? $decoded : ['raw' => $fieldData['options']];
                }
            }

            foreach (['choices', 'min', 'max', 'step', 'allowed_file_types', 'allowed_types', 'mime_types', 'placeholder', 'rows', 'button_label', 'layout', 'multiple', 'allow_null', 'return_format', 'center_lat', 'center_lng', 'zoom', 'display_format', 'message', 'placement', 'new_tab_group'] as $optKey) {
                if (isset($fieldData[$optKey]) && !isset($options[$optKey])) {
                    $options[$optKey] = $fieldData[$optKey];
                }
            }

            // Normalize wrapper attributes (width, class, id)
            if (isset($fieldData['wrapper']) && is_array($fieldData['wrapper'])) {
                $options['wrapper'] = [
                    'width' => $fieldData['wrapper']['width'] ?? ($options['wrapper']['width'] ?? ''),
                    'class' => $fieldData['wrapper']['class'] ?? ($options['wrapper']['class'] ?? ''),
                    'id' => $fieldData['wrapper']['id'] ?? ($options['wrapper']['id'] ?? ''),
                ];
            }

            // Normalize conditional logic (&& / || rule groups)
            $condEnabled = !empty($fieldData['conditional_logic_enabled']) || !empty($options['conditional_logic_enabled']);
            $options['conditional_logic_enabled'] = $condEnabled;
            if ($condEnabled && !empty($fieldData['conditional_logic']) && is_array($fieldData['conditional_logic'])) {
                $cleanCond = [];
                foreach ($fieldData['conditional_logic'] as $cGroup) {
                    if (!is_array($cGroup)) continue;
                    $cleanRow = [];
                    foreach ($cGroup as $cRule) {
                        if (!is_array($cRule) || empty($cRule['field'])) continue;
                        $cleanRow[] = [
                            'field' => $cRule['field'],
                            'operator' => $cRule['operator'] ?? '!=empty',
                            'value' => $cRule['value'] ?? '',
                        ];
                    }
                    if (!empty($cleanRow)) {
                        $cleanCond[] = $cleanRow;
                    }
                }
                $options['conditional_logic'] = $cleanCond;
            } elseif (!$condEnabled) {
                $options['conditional_logic'] = [];
            }

            if (isset($options['choices'])) {
                $options['choices_parsed'] = AcfFieldManager::parseChoices($options['choices']);
            }

            if ($layoutName !== null) {
                $options['parent_layout'] = $layoutName;
            }

            $field = null;
            if (!empty($fieldData['id'])) {
                $field = AcfField::where('field_group_id', $group->id)->find($fieldData['id']);
            }
            if (!$field && !empty($fieldData['key'])) {
                $field = AcfField::where('field_group_id', $group->id)->where('key', $fieldData['key'])->first();
            }
            if (!$field) {
                $field = AcfField::where('field_group_id', $group->id)
                    ->where('parent_id', $parentId)
                    ->where('name', $fieldName)
                    ->first();
            }

            $fieldAttributes = [
                'field_group_id' => $group->id,
                'parent_id' => $parentId,
                'label' => $label,
                'name' => $fieldName,
                'key' => $fieldKey,
                'type' => $fieldType,
                'instructions' => $fieldData['instructions'] ?? null,
                'required' => !empty($fieldData['required']),
                'default_value' => $fieldData['default_value'] ?? null,
                'options' => $options,
                'sort_order' => $order++,
            ];

            if ($field) {
                $field->update($fieldAttributes);
            } else {
                $field = AcfField::create($fieldAttributes);
            }

            $savedFieldIds[] = $field->id;

            // Handle group or repeater subfields
            $subfields = $fieldData['sub_fields'] ?? ($fieldData['subfields'] ?? ($options['sub_fields'] ?? ($options['subfields'] ?? null)));
            if (!empty($subfields) && is_array($subfields)) {
                $this->saveFields($group, $subfields, $field->id, null, $savedFieldIds);
            }

            // Handle flexible content layouts and layout subfields
            $layouts = $fieldData['layouts'] ?? ($options['layouts'] ?? null);
            if (!empty($layouts) && is_array($layouts)) {
                $normalizedLayouts = [];
                foreach ($layouts as $layoutIdx => $layout) {
                    if (!is_array($layout)) {
                        continue;
                    }
                    $lName = !empty($layout['name']) ? Str::slug($layout['name'], '_') : ('layout_' . $layoutIdx);
                    $lLabel = $layout['label'] ?? ucwords(str_replace('_', ' ', $lName));
                    $normalizedLayouts[$lName] = [
                        'name' => $lName,
                        'label' => $lLabel,
                        'display' => $layout['display'] ?? 'block',
                    ];

                    $layoutSubfields = $layout['sub_fields'] ?? ($layout['subfields'] ?? []);
                    if (!empty($layoutSubfields) && is_array($layoutSubfields)) {
                        $this->saveFields($group, $layoutSubfields, $field->id, $lName, $savedFieldIds);
                    }
                }
                $options['layouts'] = $normalizedLayouts;
                $field->update(['options' => $options]);
            }
        }
    }
}
