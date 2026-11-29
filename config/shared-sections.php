<?php

return [
    'faq' => [
        'label' => 'FAQ',
        'pages' => ['home', 'faqs'],
        'fields' => ['eyebrow' => 'Eyebrow', 'title' => 'Title', 'content' => 'Content', 'button_label' => 'Button text', 'button_url' => 'Button destination'],
    ],
    'process' => [
        'label' => 'Our Process',
        'pages' => ['home'],
        'fields' => ['eyebrow' => 'Eyebrow', 'title' => 'Title', 'button_label' => 'Button text', 'button_url' => 'Button destination'],
    ],
    'why' => [
        'label' => 'Why Choose Us',
        'pages' => ['home'],
        'fields' => ['eyebrow' => 'Eyebrow', 'title' => 'Title', 'content' => 'Highlights (one per line)', 'image' => 'Section image'],
    ],
    'cta' => [
        'label' => 'Call to Action',
        'pages' => ['home', 'about', 'our-approach', 'faqs', 'accommodation-support', 'cleaning-services'],
        'fields' => ['eyebrow' => 'Eyebrow', 'title' => 'Title', 'content' => 'Content', 'button_label' => 'Button text', 'button_url' => 'Button destination'],
    ],
];
