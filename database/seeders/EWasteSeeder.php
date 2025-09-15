<?php
namespace Database\Seeders;

use App\Models\EWaste;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EWasteSeeder extends Seeder
{
    public function run(): void
    {
        if (env("DB_CONNECTION") === 'sqlite') {
            EWaste::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='e_wastes'");
        }

        if (env("DB_CONNECTION") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            EWaste::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(env("DB_CONNECTION"), ['pgsql', 'sqlsrv'])) {
            EWaste::truncate();
        }

        EWaste::factory(765)->create();
    }
}
