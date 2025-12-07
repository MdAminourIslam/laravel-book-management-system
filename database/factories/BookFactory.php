<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        static $i = 1;

        return [
            'title' => 'Computer Network - ' . $i++,                         // OOP1, OOP2, etc.
            'author' => $this->faker->name(),                // random author name
            'published_date' => $this->faker->date(),        // random date (YYYY-MM-DD)
            'genre' => $this->faker->randomElement([          // random genre from list
                'Programming', 'Science', 'Fiction', 'History', 'Education', 'Technology'
            ]),
        ];
    }
}
