<?php
namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SearchController extends Controller
{
    protected SearchService $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
        $this->middleware(['auth', 'verified'])->only(['user']);
    }

    public function genders(Request $request): JsonResponse
    {
        return response()->json($this->searchService->genders($request));
    }

    public function perPages(Request $request): JsonResponse
    {
        return response()->json($this->searchService->perPages($request));
    }

    public function religions(Request $request): JsonResponse
    {
        return response()->json($this->searchService->religions($request));
    }

    public function maritalStatuses(Request $request): JsonResponse
    {
        return response()->json($this->searchService->maritalStatuses($request));
    }

    public function activityLogEvents(Request $request): JsonResponse
    {
        return response()->json($this->searchService->activityLogEvents($request));
    }

    public function activityLogSubjectTypes(Request $request): JsonResponse
    {
        return response()->json($this->searchService->activityLogSubjectTypes($request));
    }

    public function mediaRoles(Request $request): JsonResponse
    {
        return response()->json($this->searchService->mediaRoles($request));
    }

    public function recordStatuses(Request $request): JsonResponse
    {
        return response()->json($this->searchService->recordStatuses($request));
    }

    public function users(Request $request): JsonResponse
    {
        return response()->json($this->searchService->users($request));
    }

    public function clients(Request $request): JsonResponse
    {
        return response()->json($this->searchService->clients($request));
    }

    public function companies(Request $request): JsonResponse
    {
        return response()->json($this->searchService->companies($request));
    }

    public function eWastes(Request $request): JsonResponse
    {
        return response()->json($this->searchService->eWastes($request));
    }

    public function medias(Request $request): JsonResponse
    {
        return response()->json($this->searchService->medias($request));
    }

    public function mediaModels(Request $request): JsonResponse
    {
        return response()->json($this->searchService->mediaModels($request));
    }

    public function mediaCollections(Request $request): JsonResponse
    {
        return response()->json($this->searchService->mediaCollections($request));
    }

    public function user(string|int $slugOrId): JsonResponse
    {
        return response()->json($this->searchService->user($slugOrId));
    }

    public function client(string|int $slugOrId): JsonResponse
    {
        return response()->json($this->searchService->client($slugOrId));
    }

    public function company(string|int $slugOrId): JsonResponse
    {
        return response()->json($this->searchService->company($slugOrId));
    }

    public function eWaste(string|int $slugOrId): JsonResponse
    {
        return response()->json($this->searchService->eWaste($slugOrId));
    }

    public function mediaModel(string $model, string|int $slugOrId): JsonResponse
    {
        return response()->json($this->searchService->mediaModel($model, $slugOrId));
    }
}
