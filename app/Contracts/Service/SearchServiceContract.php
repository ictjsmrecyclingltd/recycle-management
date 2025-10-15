<?php
namespace App\Contracts\Service;

use App\Models\User;
use App\Models\Company;
use App\Models\EWaste;
use Illuminate\Http\Request;

interface SearchServiceContract
{
    // System static methods
    public function genders(Request $request): array;
    public function perPages(Request $request): array;
    public function religions(Request $request): array;
    public function mediaRoles(Request $request): array;
    public function maritalStatuses(Request $request): array;
    public function activityLogEvents(Request $request): array;
    public function activityLogSubjectTypes(Request $request): array;

    public function recordStatuses(Request $request): array;

    // Non System model methods
    public function users(Request $request): array;
    public function medias(Request $request): array;
    public function clients(Request $request): array;
    public function companies(Request $request): array;
    public function eWastes(Request $request): array;

    public function mediaModels(Request $request): array;
    public function mediaCollections(Request $request): array;

    //
    public function user($slugOrId): User;
    public function client($slugOrId): User;
    public function company($slugOrId): Company;
    public function eWaste($slugOrId): EWaste;

    public function mediaModel($model, $slugOrId);
}
