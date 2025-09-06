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
// Approach A: generate posts for existing users
$users = User::all();


// For each existing user, make 3 posts, each with 2-6 comments.
$users->each(function ($user) {
Post::factory()
->count(3)
->for($user)
->has(Comment::factory()->count(fake()->numberBetween(2,6)), 'comments')
->create();
});

