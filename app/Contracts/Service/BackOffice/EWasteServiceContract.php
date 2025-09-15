<?php

namespace App\Contracts\Service\BackOffice;

use App\Models\Company;
use App\Models\EWaste;
use Illuminate\Http\Request;
use App\Http\Requests\EWasteRequest;

interface EWasteServiceContract
{
    public function new(): EWaste;
    public function record(Company $company, string $slug): EWaste;
    public function lazyLoad(Request $request, Company $company, EWaste $record): EWaste;
    public function search(Request $request, Company $company);
    public function save(EWasteRequest $request, Company $company,EWaste $record): array;
    public function active(Company $company, EWaste $record): array;
    public function inactive(Company $company, EWaste $record): array;
    public function delete(Company $company, EWaste $record): array;
}
