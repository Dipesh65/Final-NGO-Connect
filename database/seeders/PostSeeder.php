<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $ngoUsers = User::where('role_id', 1)->get();
        $postTexts = [
            "Distributed food to 200 families today!",
            "Planted 500 trees in Pokhara!",
            "Free health camp served 300 patients.",
            "Scholarships awarded to 50 students.",
            "New computer lab opened in remote school.",
            "Rescued 12 street dogs this week.",
            "Winter clothes distributed in mountain villages.",
            "Mental health workshop held.",
            "Solar panels installed in 5 schools.",
            "Women trained in digital skills.",
            "Flood victims received emergency kits.",
            "Art exhibition raised 50K for charity.",
            "Youth leadership camp completed.",
            "Clean water project launched.",
            "Books donated to 10 libraries.",
            "Music therapy for seniors started."
        ];

        foreach ($ngoUsers as $ngo) {
            $postCount = rand(1, 4); // 1–4 posts per NGO
            for ($i = 0; $i < $postCount; $i++) {
                Post::create([
                    'description' => $postTexts[array_rand($postTexts)],
                    'type' => rand(0, 3) === 0 ? 'text' : 'media',
                    'impressions' => rand(10, 500),
                    'user_id' => $ngo->id,
                    'created_at' => Carbon::now()->subDays(rand(0, 14)),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
