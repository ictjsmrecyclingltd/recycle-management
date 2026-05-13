<?php
namespace Database\Seeders;

use App\Models\EWaste;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EWasteSeeder extends Seeder
{
    public function run(): void
    {
        if (config('database.default') === 'sqlite') {
            EWaste::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='e_wastes'");
        }

        if (config('database.default') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            EWaste::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config('database.default'), ['pgsql', 'sqlsrv'])) {
            EWaste::truncate();
        }

        EWaste::factory(375)->create();
    }
}
