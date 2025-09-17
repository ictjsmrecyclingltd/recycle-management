<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(CompanySeeder::class);
        $this->call(EWasteSeeder::class);
        $this->call(ClientSeeder::class);
        $this->call(MetalCompositionSeeder::class);
        $this->call(MetalCompositionItemSeeder::class);
    }
}
