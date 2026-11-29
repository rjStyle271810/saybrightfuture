<?php

namespace App\Support;

use Illuminate\Support\Collection;

class ProcessSteps
{
    public static function fromSettings(Collection $settings): array
    {
        $saved = json_decode($settings->get('process_steps') ?? 'null', true);
        if (is_array($saved)) {
            return $saved;
        }

        return collect([
            ['Connect With Us', 'Tell us about your accommodation or cleaning needs.'],
            ['Discuss Your Requirements', 'We take time to understand what support you are looking for.'],
            ['Plan the Next Steps', 'Our team explains the available options and how to proceed.'],
        ])->map(fn ($defaults, $index) => [
            'title' => $settings->get('process_step_'.($index + 1).'_title') ?: $defaults[0],
            'content' => $settings->get('process_step_'.($index + 1).'_content') ?: $defaults[1],
        ])->all();
    }
}
