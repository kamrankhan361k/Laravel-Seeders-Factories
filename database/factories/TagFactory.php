<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tag>
 */
class TagFactory extends Factory
{
   protected $model = Tag::class;


public function definition(): array
{
$name = fake()->unique()->words(2, true);
return [
'name' => Str::title($name),
'slug' => Str::slug($name),
];
}


/** Example: fixed list via Sequence */
public function fixedSet(): static
{
return $this->state(new Sequence(
['name' => 'Laravel', 'slug' => 'laravel'],
['name' => 'PHP', 'slug' => 'php'],
['name' => 'MySQL', 'slug' => 'mysql'],
['name' => 'Vue', 'slug' => 'vue'],
['name' => 'React', 'slug' => 'react'],
['name' => 'Testing', 'slug' => 'testing'],
['name' => 'Tips', 'slug' => 'tips'],
['name' => 'Career', 'slug' => 'career'],
));
}
}
