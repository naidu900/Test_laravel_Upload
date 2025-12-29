<?php

namespace Database\Factories;

use App\Models\Sample; // REQUIRED
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash; // REQUIRED

class SampleFactory extends Factory
{
    protected $model = Sample::class; // REQUIRED

    public function definition(): array
    {
        return [
            'first_name' => $this->faker->firstName(),
            'last_name'  => $this->faker->lastName(),
            'email'      => $this->faker->unique()->safeEmail(),
            'number'     => $this->faker->phoneNumber(),
            'password'   => Hash::make('password'), //  FIXED
        ];
    }
}
