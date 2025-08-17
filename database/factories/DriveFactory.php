<?php

namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Drive>
 */
class DriveFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'=>implode(' ',fake()->words(fake()->numberBetween(2,8))),
            'description'=>fake()->paragraph(),
            'file_name'=>'drive.com_1754471038108.jpg',
            'file_type'=>'.jpg',
            'status'=>fake()->randomElement(['public','private']),
            'user_id'=>fake()->numberBetween(1,5)
        ];
    }
}
