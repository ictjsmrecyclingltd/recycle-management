<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CompanyFactory extends Factory
{
    public function definition(): array
    {
        $user = User::where("id", 1)->first() ?? null;
        return [
            'name'                => $this->faker->company,
            'unique_id'           => (string) Str::uuid(),
            'description'         => $this->faker->sentence(12),
            'address'             => $this->faker->address,
            'email'               => $this->faker->unique()->safeEmail,
            'url'                 => $this->faker->url,
            'mobile'              => '+8801' . $this->faker->numberBetween(3, 9) . $this->faker->numberBetween(100000000, 999999999),

            'contact_person_name' => $this->faker->name,
            'contact_person_designation' => $this->faker->jobTitle,
            'contact_person_email'       => $this->faker->unique()->safeEmail,
            'contact_person_mobile'      => '+8801' . $this->faker->numberBetween(3, 9) . $this->faker->numberBetween(100000000, 999999999),

            'is_active'           => $this->faker->boolean(80),
            'created_by_id'       => $user?->id ?? 1,
        ];
    }
}
