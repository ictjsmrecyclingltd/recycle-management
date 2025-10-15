<?php
namespace App\Http\Controllers;

use App\Contracts\Service\SearchServiceContract;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    protected SearchServiceContract $searchService;

    public function __construct(SearchServiceContract $searchService)
    {
        $this->searchService = $searchService;
        $this->middleware(['auth', 'verified'])->only(['user']);
    }

    // ─────────────────────────────────────────────
    // Static System Options
    // ─────────────────────────────────────────────

    public function genders(Request $request)
    {
        $records = $this->searchService->genders($request);
        return response()->json($records);
    }

    public function perPages(Request $request)
    {
        $records = $this->searchService->perPages($request);
        return response()->json($records);
    }

    public function religions(Request $request)
    {
        $records = $this->searchService->religions($request);
        return response()->json($records);
    }

    public function maritalStatuses(Request $request)
    {
        $records = $this->searchService->maritalStatuses($request);
        return response()->json($records);
    }

    public function activityLogEvents(Request $request)
    {
        $records = $this->searchService->activityLogEvents($request);
        return response()->json($records);
    }

    public function activityLogSubjectTypes(Request $request)
    {
        $records = $this->searchService->activityLogSubjectTypes($request);
        return response()->json($records);
    }

    public function mediaRoles(Request $request)
    {
        $records = $this->searchService->mediaRoles($request);
        return response()->json($records);
    }

    public function recordStatuses(Request $request)
    {
        $records = $this->searchService->recordStatuses($request);
        return response()->json($records);
    }

    // ─────────────────────────────────────────────
    // Dynamic Models
    // ─────────────────────────────────────────────

    public function users(Request $request)
    {
        $records = $this->searchService->users($request);
        return response()->json($records);
    }

    public function clients(Request $request)
    {
        $records = $this->searchService->clients($request);
        return response()->json($records);
    }

    public function companies(Request $request)
    {
        $records = $this->searchService->companies($request);
        return response()->json($records);
    }

    public function eWastes(Request $request)
    {
        $records = $this->searchService->eWastes($request);
        return response()->json($records);
    }

    public function medias(Request $request)
    {
        $records = $this->searchService->medias($request);
        return response()->json($records);
    }

    public function mediaModels(Request $request)
    {
        $records = $this->searchService->mediaModels($request);
        return response()->json($records);
    }

    public function mediaCollections(Request $request)
    {
        $records = $this->searchService->mediaCollections($request);
        return response()->json($records);
    }

    // ─────────────────────────────────────────────
    //
    // ─────────────────────────────────────────────
    public function user($slugOrId)
    {
        $record = $this->searchService->user($slugOrId);
        return response()->json($record);
    }

    public function client($slugOrId)
    {
        $record = $this->searchService->client($slugOrId);
        return response()->json($record);
    }

    public function company($slugOrId)
    {
        $record = $this->searchService->company($slugOrId);
        return response()->json($record);
    }

    public function eWaste($slugOrId)
    {
        $record = $this->searchService->eWaste($slugOrId);
        return response()->json($record);
    }

    public function mediaModel($model, $slugOrId)
    {
        $record = $this->searchService->mediaModel($model, $slugOrId);
        return response()->json($record);
    }
}
