<?php
namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MetalCompositionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'          => Str::upper($this->faker->unique()->words(7, true)),
            'lot_number'    => Str::random(10),
            'weight'        => $this->faker->randomFloat(3, 0.001, 5000),
            'company_id'    => Company::where("id", $this->faker->numberBetween(1, 500))->first()->id ?? "1",
            'description'   => $this->faker->sentence(15),
            'is_active'     => $this->faker->boolean(80),
            'created_by_id' => User::where("id", 1)->first()->id ?? "1",
        ];
    }
}
