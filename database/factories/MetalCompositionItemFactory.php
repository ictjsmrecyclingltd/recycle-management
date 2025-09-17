<?php
namespace Database\Factories;

use App\Models\MetalComposition;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MetalCompositionItemFactory extends Factory
{
    public function definition(): array
    {
        $metalComposition = MetalComposition::where("is_active", true)->inRandomOrder()->first() ?? null;
        $user             = User::where("id", 1)->first() ?? null;
        return [
            "metal_composition_id" => $metalComposition?->id ?? 1,
            'description'          => $this->faker->sentence(15),
            'quantity'             => $this->faker->randomNumber($this->faker->numberBetween(1, 3)),
            'weight'               => $this->faker->randomNumber($this->faker->numberBetween(3, 5)),
            'remark'               => $this->faker->sentence(15),
            'created_by_id'        => $user?->id ?? 1,
        ];
    }
}
