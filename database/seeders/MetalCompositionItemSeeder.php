<?php

namespace Database\Seeders;

use App\Models\MetalCompositionItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetalCompositionItemSeeder extends Seeder
{
    public function run(): void
    {
        if (env("DB_CONNECTION") === 'sqlite') {
            MetalCompositionItem::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='metal_composition_items'");
        }

        if (env("DB_CONNECTION") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            MetalCompositionItem::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(env("DB_CONNECTION"), ['pgsql', 'sqlsrv'])) {
            MetalCompositionItem::truncate();
        }

        MetalCompositionItem::factory(2975)->create();
    }
}
