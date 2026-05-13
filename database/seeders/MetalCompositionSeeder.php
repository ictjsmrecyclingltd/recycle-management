<?php
namespace Database\Seeders;

use App\Models\MetalComposition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetalCompositionSeeder extends Seeder
{
    public function run(): void
    {
        if (config('database.default') === 'sqlite') {
            MetalComposition::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='metal_compositions'");
        }

        if (config('database.default') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            MetalComposition::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config('database.default'), ['pgsql', 'sqlsrv'])) {
            MetalComposition::truncate();
        }

        MetalComposition::factory(175)->create();
    }
}
