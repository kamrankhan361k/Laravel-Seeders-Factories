<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        // If there are no users or tags, give an info message and stop.
        if ($users->isEmpty()) {
            $this->command->info('No users found; run UserSeeder first.');
            return;
        }

        if (Tag::count() === 0) {
            $this->command->info('No tags found; run TagSeeder first.');
            return;
        }

        // For each existing user, make 3 posts, each with 2-6 comments.
        $users->each(function (User $user) {
            Post::factory()
                ->count(3)
                ->for($user)
                ->has(Comment::factory()->count(mt_rand(2, 6)), 'comments')
                ->create();
        });

        // Some standalone posts (some drafts)
        Post::factory()->count(7)->draft()->create();

        // Attach 1-3 random tags to every post
        $allTagIds = Tag::pluck('id');

        Post::all()->each(function (Post $post) use ($allTagIds) {
            $ids = $allTagIds->shuffle()->take(mt_rand(1, 3))->values()->all();
            $post->tags()->sync($ids);
        });
    }
}
