<?php
namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\RecycleService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RecycleController extends Controller
{
    protected RecycleService $recycleService;

    public function __construct(RecycleService $recycleService)
    {
        $this->recycleService = $recycleService;
        $this->middleware(['auth', 'verified']);
    }

    public function metalCompositionIndex(Request $request)
    {
        $records = $this->recycleService->metalCompositionSearch($request);

        return Inertia::render('back-office/recycles/metal-compositions/Index', [
            'records' => $records,
        ]);
    }

    public function metalCompositionDetails(Request $request, $slug)
    {
        $record                = $this->recycleService->metalComposition($slug);
        $record                = $this->recycleService->metalCompositionLazyLoad($record);
        $metalCompositionItems = $this->recycleService->metalCompositionItemSearch($request, $record);

        return Inertia::render('back-office/recycles/metal-compositions/Details', [
            'record'                => $record,
            'metalCompositionItems' => $metalCompositionItems,
        ]);
    }
}
