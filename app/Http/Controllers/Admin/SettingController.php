<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $sections = config('shared-sections');
        $section = $request->query('section');

        if (is_string($section) && isset($sections[$section])) {
            $values = Setting::where('group', 'shared_sections')->pluck('value', 'key');

            return view('admin.settings.section', compact('sections', 'section', 'values'));
        }

        return view('admin.settings.index', ['sections' => $sections, 'generalValues' => Setting::publicSettings()]);
    }

    public function update(Request $request)
    {
        $section = $request->query('section');
        if (is_string($section) && isset(config('shared-sections')[$section])) {
            $rules = [];
            foreach (config("shared-sections.$section.fields") as $key => $label) {
                $rules[$key] = ['nullable', 'string', 'max:'.(str_ends_with($key, 'content') ? 10000 : 255)];
                if ($key === 'button_url') {
                    $rules[$key][] = 'regex:~^(?:https?://[^\s]+|/(?!/)[^\s]*|#[a-zA-Z0-9_-]+)$~i';
                }
            }
            if ($section === 'process') {
                $rules += [
                    'steps_present' => 'sometimes|accepted',
                    'steps' => 'nullable|array|max:30',
                    'steps.*' => 'array:title,content',
                    'steps.*.title' => 'nullable|required_with:steps.*.content|string|max:255',
                    'steps.*.content' => 'nullable|string|max:10000',
                ];
            }

            $validated = $request->validate($rules);
            if ($section === 'process' && (isset($validated['steps_present']) || array_key_exists('steps', $validated))) {
                $steps = array_values(array_filter($validated['steps'] ?? [], fn ($step) => filled($step['title'] ?? null)));
                Setting::set('process_steps', json_encode($steps, JSON_THROW_ON_ERROR), 'shared_sections', 'json');
            }

            foreach (array_intersect_key($validated, config("shared-sections.$section.fields")) as $key => $value) {
                Setting::set($section.'_'.$key, $value, 'shared_sections');
            }

            return back()->with('success', 'Section settings updated.');
        }

        $rules = array_fill_keys(array_keys(config('site-settings')), 'nullable|string|max:255');
        $rules['site_intro'] = 'nullable|string|max:10000';
        $rules['contact_email'] = 'nullable|email|max:255';
        foreach ($request->validate($rules) as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Site settings updated successfully.');
    }
}