<?php

namespace Database\Seeders;

use App\Models\MetalCompositionItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetalCompositionItemSeeder extends Seeder
{
    public function run(): void
    {
        if (config('database.default') === 'sqlite') {
            MetalCompositionItem::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='metal_composition_items'");
        }

        if (config('database.default') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            MetalCompositionItem::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config('database.default'), ['pgsql', 'sqlsrv'])) {
            MetalCompositionItem::truncate();
        }

        MetalCompositionItem::factory(2975)->create();
    }
}
