<?php
namespace Database\Factories;

use App\Models\Company;
use App\Models\EWaste;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MetalCompositionFactory extends Factory
{
    public function definition(): array
    {
        $company = Company::where("is_active", true)->inRandomOrder()->first() ?? null;
        $eWaste  = EWaste::where("is_active", true)->inRandomOrder()->first() ?? null;
        $user    = User::where("id", 1)->first() ?? null;
        return [
            'uuid'          => Str::uuid(),
            'date'          => now(),
            'company_id'    => $company?->id ?? 1,
            'e_waste_id'    => $eWaste?->id ?? 1,
            'created_by_id' => $user?->id ?? 1,
            'is_active'     => $this->faker->boolean(80),
        ];
    }
}
