<?php
namespace Database\Seeders;

use App\Models\Company;
use App\Models\User as Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::where("is_active", true)->get();
        foreach ($companies as $company) {
            $syncClientIds = [];
            $clients       = Client::where("is_client", true)->whereNull("deleted_at")->inRandomOrder()->take(15)->get();

            foreach ($clients as $index => $client) {
                $syncClientIds[$client->id] = [
                    'is_contact_person' => ($index == 0) ? true : false,
                ];
            }
            $company->users()->sync($syncClientIds);
        }
    }
}
