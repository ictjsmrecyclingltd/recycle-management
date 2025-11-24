<?php
namespace App\Observers;

use App\Models\Company;
use Illuminate\Support\Str;
use App\Jobs\CleanupCompanyRelationsJob;

class CompanyObserver
{
    public function creating(Company $company): void
    {
        $company->unique_id = Str::uuid();
    }

    public function deleting(Company $company): void
    {
        CleanupCompanyRelationsJob::dispatchIf($company->id);
    }
}
