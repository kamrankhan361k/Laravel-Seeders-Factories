<?php

namespace Database\Factories;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;


public function definition(): array
{
$title = fake()->unique()->sentence(6, true);


return [
'user_id' => User::factory(),
'title' => $title,
'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(1000,9999),
'body' => fake()->paragraphs(4, true),
'published_at' => fake()->optional(0.7)->dateTimeBetween('-1 year', 'now'),
];
}


/** State: Unpublished Draft */
public function draft(): static
{
return $this->state(fn () => [
'published_at' => null,
]);
}
}
