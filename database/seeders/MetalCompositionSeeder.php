<?php
namespace Database\Seeders;

use App\Models\MetalComposition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetalCompositionSeeder extends Seeder
{
    public function run(): void
    {
        if (env("DB_CONNECTION") === 'sqlite') {
            MetalComposition::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='metal_compositions'");
        }

        if (env("DB_CONNECTION") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            MetalComposition::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(env("DB_CONNECTION"), ['pgsql', 'sqlsrv'])) {
            MetalComposition::truncate();
        }

        MetalComposition::factory(765)->create();
    }
}
