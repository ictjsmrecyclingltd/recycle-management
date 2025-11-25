<?php
namespace App\Http\Controllers\BackOffice;

use App\Services\BackOffice\RecycleManagementService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RecycleManagementController extends Controller
{
    protected RecycleManagementService $recycleManagementService;

    public function __construct(RecycleManagementService $recycleManagementService)
    {
        $this->recycleManagementService = $recycleManagementService;
        $this->middleware(['auth', 'verified']);
    }

    public function metalCompositionIndex(Request $request)
    {
        $records = $this->recycleManagementService->metalCompositionSearch($request);

        return Inertia::render('back-office/recycles/metal-compositions/Index', [
            'records' => $records,
        ]);
    }

    public function metalCompositionDetails(Request $request, $slug)
    {
        $record                = $this->recycleManagementService->metalComposition($slug);
        $record                = $this->recycleManagementService->metalCompositionLazyLoad($record);
        $metalCompositionItems = $this->recycleManagementService->metalCompositionItemSearch($request, $record);

        return Inertia::render('back-office/recycles/metal-compositions/Details', [
            'record'                => $record,
            'metalCompositionItems' => $metalCompositionItems,
        ]);
    }
}
