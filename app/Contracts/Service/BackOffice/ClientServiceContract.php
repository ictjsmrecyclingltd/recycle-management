<?php

namespace App\Contracts\Service\BackOffice;

use App\Models\User as Client;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Requests\ClientRequest;

interface ClientServiceContract
{
    public function new(): Client;
    public function record(Company $company, string $slug): Client;
    public function recordOnlyTrash(Company $company, string $slug): Client;
    public function recordWithTrash(Company $company, string $slug): Client;
    public function lazyLoad(Request $request, Company $company, Client $record): Client;
    public function search(Request $request, Company $company);
    public function save(ClientRequest $request, Company $company,Client $record): array;
    public function active(Company $company, Client $record): array;
    public function inactive(Company $company, Client $record): array;
    public function delete(Company $company, Client $record): array;
}
