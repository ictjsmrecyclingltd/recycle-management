<?php

namespace App\Contracts\Service\BackOffice;

use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Requests\CompanyRequest;

interface CompanyServiceContract
{
    public function new(): Company;
    public function record(string $slug): Company;
    public function lazyLoad(Request $request, Company $record): Company;
    public function search(Request $request);
    public function save(CompanyRequest $request, Company $record): array;
    public function active(Company $record): array;
    public function inactive(Company $record): array;
    public function delete(Company $record): array;
}
