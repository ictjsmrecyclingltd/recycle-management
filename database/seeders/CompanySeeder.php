<?php
namespace Database\Seeders;

use App\Helpers\MediaHelper;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        if (config('database.default') === 'sqlite') {
            Company::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='companies'");
        }

        if (config('database.default') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Company::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config('database.default'), ['pgsql', 'sqlsrv'])) {
            Company::truncate();
        }

        Company::factory(155)->create();

        $thumbnailImageUrl = MediaHelper::defaultCompanyImage("1:1", "company");
        if ($thumbnailImageUrl) {
            $companies = Company::orderBy("id", "desc")->get();
            foreach ($companies as $company) {
                $thumbnailImageExtension = pathinfo($thumbnailImageUrl, PATHINFO_EXTENSION);
                $thumbnailImageExtension = in_array($thumbnailImageExtension, ["png", "jpg", "jpeg"]) ? $thumbnailImageExtension : "png";
                $thumbnailImageFileName  = MediaHelper::generateMediaName($company->name, $thumbnailImageExtension, 200);
                $company->addMediaFromUrl($thumbnailImageUrl)
                    ->usingName($company->name)
                    ->usingFileName($thumbnailImageFileName)
                    ->withCustomProperties(['caption' => $company->name, 'alt' => $company->name, "role" => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE])
                    ->toMediaCollection($company->media_collection_name);
            }
        }
    }
}
