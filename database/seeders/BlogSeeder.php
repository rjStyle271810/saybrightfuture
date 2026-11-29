<?php

namespace Database\Seeders;

use App\Models\SectionPost;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            ['accommodation-support', 'preparing-for-an-accommodation-support-conversation', 'Preparing for an Accommodation Support Conversation',
                'Make a short list of the routines, household tasks, and supports you want to discuss.',
                '<p>Start by writing down what a typical week looks like. Note the activities you already manage comfortably and the tasks where you would welcome practical support.</p><h2>What to bring</h2><ul><li>Any access requirements or communication preferences</li><li>The tasks you want to prioritise</li><li>Questions about availability and next steps</li></ul>', ['appointments', 'planning']],
            ['home-cleaning', 'a-room-by-room-cleaning-checklist', 'A Room-by-Room Cleaning Checklist',
                'Use a simple checklist to decide which rooms and tasks need attention first.',
                '<p>Start with the rooms you use most. In the kitchen, list benches, the stovetop, and floors. In the bathroom, note showers, sinks, and mirrors. In living areas, list dusting, vacuuming, and high-touch surfaces.</p><p>Tell your cleaner about access, pets, and any products or fragrances you prefer to avoid.</p>', ['checklists', 'cleaning']],
            ['independent-living', 'building-an-everyday-home-routine', 'Building an Everyday Home Routine',
                'Choose a few small tasks to make a routine easier to follow.',
                '<p>Pick a task that already fits your day, such as putting keys by the door after you get home. Add one nearby task when that routine feels familiar.</p><h2>Review what works</h2><p>Keep the steps that make your day easier and change any that feel unnecessary. A paper checklist or reminder can help if you prefer one.</p>', ['routines', 'home']],
            ['service-guides', 'what-to-include-in-a-service-enquiry', 'What to Include in a Service Enquiry',
                'A clear enquiry helps the team understand what you need and how to respond.',
                '<p>Include your suburb, the type of service you are looking for, and your preferred dates or times. Mention any access information that is necessary to explain the request.</p><p>Use your preferred contact method so the team can follow up. Share only the personal information needed for the enquiry.</p>', ['enquiries', 'planning']],
        ];

        foreach ($articles as $order => [$category, $slug, $title, $excerpt, $content, $tags]) {
            SectionPost::withTrashed()->firstOrCreate(
                ['kind' => 'blog', 'slug' => $slug],
                ['title' => $title, 'excerpt' => $excerpt, 'content' => $content, 'categories' => [$category],
                    'tags' => $tags, 'status' => 'published', 'sort_order' => $order],
            );
        }
    }
}
