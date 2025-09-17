<?php
namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EWasteFactory extends Factory
{
    public function definition(): array
    {
        $company = Company::where("is_active",true)->randomOrder()->first() ?? null;
        $user = User::where("id", 1)->first() ?? null;
        return [
            'name'          => Str::upper($this->faker->unique()->words(7, true)),
            'lot_number'    => Str::random(10),
            'weight'        => $this->faker->randomFloat(3, 0.001, 5000),
            'company_id'    => $company?->id ?? "1",
            'description'   => $this->faker->sentence(15),
            'is_active'     => $this->faker->boolean(80),
            'created_by_id' => $user?->id ?? "1",
        ];
    }
}
