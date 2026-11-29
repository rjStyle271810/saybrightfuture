<?php

namespace Database\Seeders;

use App\Models\AcfField;
use App\Models\AcfFieldGroup;
use App\Models\SectionPost;
use Illuminate\Database\Seeder;

class BannerAcfSeeder extends Seeder
{
    public function run(): void
    {
        $group = AcfFieldGroup::updateOrCreate(
            ['key' => 'group_homepage_banners'],
            [
                'title' => 'Homepage Banner Content',
                'description' => 'Highlight text, links, and image captions for homepage banners.',
                'position' => 'normal',
                'style' => 'default',
                'is_active' => true,
                'sort_order' => 3,
                'location_rules' => [[
                    ['param' => 'post_type', 'operator' => '==', 'value' => 'banners'],
                ]],
            ]
        );

        $fields = [
            'highlight_text' => ['Highlight text', 'text', 'Text styled in the highlighted color within the banner heading.'],
            'primary_button' => ['Primary button', 'link', 'Button label and destination.'],
            'secondary_button' => ['Secondary button', 'link', 'Button label and destination.'],
            'banner_caption' => ['Image caption', 'text', 'Caption displayed over the banner image.'],
        ];

        $fieldRecords = [];
        foreach ($fields as $name => [$label, $type, $instructions]) {
            $fieldRecords[$name] = AcfField::updateOrCreate(
                ['key' => 'field_banner_'.$name],
                [
                    'field_group_id' => $group->id,
                    'label' => $label,
                    'name' => $name,
                    'type' => $type,
                    'instructions' => $instructions,
                    'required' => false,
                    'default_value' => null,
                    'sort_order' => count($fieldRecords) + 1,
                ]
            );
        }

        SectionPost::where('kind', 'banners')->get()->each(function (SectionPost $banner) use ($fieldRecords): void {
            $legacyValues = [
                'highlight_text' => $banner->highlight_text,
                'primary_button' => [
                    'title' => $banner->button_label,
                    'url' => $banner->button_url,
                ],
                'secondary_button' => [
                    'title' => $banner->secondary_label,
                    'url' => $banner->secondary_url,
                ],
                'banner_caption' => $banner->caption,
            ];

            foreach ($legacyValues as $name => $value) {
                $legacyHasValue = is_array($value)
                    ? filled($value['title'] ?? null) || filled($value['url'] ?? null)
                    : filled($value);
                $existingValue = $banner->customFieldValues()->where('field_name', $name)->first();
                $existingIsEmpty = !$existingValue
                    || $existingValue->formatted_value === null
                    || $existingValue->formatted_value === ''
                    || (is_array($existingValue->formatted_value)
                        && !filled($existingValue->formatted_value['title'] ?? null)
                        && !filled($existingValue->formatted_value['url'] ?? null));

                if ($legacyHasValue && $existingIsEmpty) {
                    $banner->update_field($name, $value, $fieldRecords[$name]->id);
                }
            }

            $banner->update([
                'button_label' => null,
                'button_url' => null,
                'secondary_label' => null,
                'secondary_url' => null,
                'highlight_text' => null,
                'caption' => null,
            ]);
        });
    }
}
