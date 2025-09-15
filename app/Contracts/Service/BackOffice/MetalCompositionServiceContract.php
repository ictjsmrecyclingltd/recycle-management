<?php

namespace App\Contracts\Service\BackOffice;

use App\Models\Company;
use App\Models\MetalComposition;
use Illuminate\Http\Request;
use App\Http\Requests\MetalCompositionRequest;

interface MetalCompositionServiceContract
{
    public function new(): MetalComposition;
    public function record(Company $company, string $slug): MetalComposition;
    public function lazyLoad(Request $request, Company $company, MetalComposition $record): MetalComposition;
    public function search(Request $request, Company $company);
    public function save(MetalCompositionRequest $request, Company $company,MetalComposition $record): array;
    public function active(Company $company, MetalComposition $record): array;
    public function inactive(Company $company, MetalComposition $record): array;
    public function delete(Company $company, MetalComposition $record): array;
}
