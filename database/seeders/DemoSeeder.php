<?php

namespace Database\Seeders;

use App\Models\Influencer;
use App\Models\Project;
use App\Models\Video;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $influencers = [
            [
                'name' => 'Sarah Johnson',
                'handle' => 'sarahjbeauty',
                'email' => 'sarah@example.com',
                'platform' => 'instagram',
                'niche' => 'Beauty',
                'status' => 'active',
            ],
            [
                'name' => 'Mike Chen',
                'handle' => 'mikechenfit',
                'email' => 'mike@example.com',
                'platform' => 'tiktok',
                'niche' => 'Fitness',
                'status' => 'active',
            ],
            [
                'name' => 'Emma Davis',
                'handle' => 'emmadavis',
                'email' => 'emma@example.com',
                'platform' => 'youtube',
                'niche' => 'Lifestyle',
                'status' => 'active',
            ],
        ];

        $projects = [
            [
                'name' => 'Spring Collection 2025',
                'description' => 'Promote the new spring line',
                'budget' => 2500,
                'type' => 'project',
                'status' => 'active',
            ],
            [
                'name' => 'January Monthly',
                'description' => 'Monthly content deal',
                'budget' => 1500,
                'type' => 'monthly',
                'status' => 'completed',
            ],
        ];

        $videos = [
            ['title' => 'Unboxing & First Impressions', 'views' => 124000, 'likes' => 8200, 'comments' => 340, 'platform' => 'instagram'],
            ['title' => 'Get Ready With Me feat. Brand', 'views' => 89000, 'likes' => 5600, 'comments' => 210, 'platform' => 'instagram'],
            ['title' => 'Honest Review After 30 Days', 'views' => 210000, 'likes' => 14000, 'comments' => 890, 'platform' => 'tiktok'],
        ];

        foreach ($influencers as $i => $infData) {
            $inf = Influencer::create($infData);
            $project = Project::create(array_merge($projects[$i % count($projects)], ['influencer_id' => $inf->id]));
            foreach (array_slice($videos, 0, 2) as $v) {
                Video::create(array_merge($v, [
                    'project_id' => $project->id,
                    'influencer_id' => $inf->id,
                    'published_at' => now()->subDays(rand(1, 60)),
                ]));
            }
        }
    }
}
