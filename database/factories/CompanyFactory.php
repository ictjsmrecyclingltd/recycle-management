<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'                => $this->faker->company,
            'unique_id'           => (string) Str::uuid(),
            'description'         => $this->faker->sentence(12),
            'address'             => $this->faker->address,
            'email'               => $this->faker->unique()->safeEmail,
            'url'                 => $this->faker->url,
            'mobile'              => '+8801' . $this->faker->numberBetween(3, 9) . $this->faker->numberBetween(100000000, 999999999),

            'contact_person_name'      => $this->faker->name,
            'contact_designation' => $this->faker->jobTitle,
            'contact_email'       => $this->faker->unique()->safeEmail,
            'contact_mobile'      => '+8801' . $this->faker->numberBetween(3, 9) . $this->faker->numberBetween(100000000, 999999999),

            'is_active'           => false,
            'created_by_id'       => 1,
        ];
    }
}
