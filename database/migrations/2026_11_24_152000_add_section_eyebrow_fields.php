<?php

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const SECTIONS = [
        ['home', 'home_welcome', 'Welcome', 'Welcome to Sayo Bright Future Support'],
        ['home', 'home_services', 'Services', 'Our services'],
        ['home', 'home_service_area', 'Service Area', 'Service area'],
        ['about', 'about_intro', 'About Intro', null],
        ['our-approach', 'approach_intro', 'Approach Intro', null],
    ];

    public function up(): void
    {
        foreach (self::SECTIONS as [$slug, $key, $title, $default]) {
            $group = AcfFieldGroup::firstOrCreate(['key' => 'group_section_'.$key], [
                'title' => $title,
                'is_active' => true,
                'sort_order' => 20,
                'location_rules' => [[['param' => 'page', 'operator' => '==', 'value' => $slug]]],
            ]);

            AcfField::firstOrCreate(['key' => 'field_section_'.$key.'_eyebrow'], [
                'field_group_id' => $group->id,
                'label' => 'Eyebrow',
                'name' => $key.'_eyebrow',
                'type' => 'text',
                'default_value' => $default,
                'required' => false,
                'sort_order' => 1,
            ]);
        }
    }

    public function down(): void
    {
        foreach (self::SECTIONS as [$slug, $key]) {
            AcfField::where('key', 'field_section_'.$key.'_eyebrow')->delete();
            AcfFieldGroup::where('key', 'group_section_'.$key)->delete();
        }
    }
};
