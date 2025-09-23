<?php
namespace App\Http\Controllers\BackOffice;

use App\Contracts\Service\BackOffice\RecycleServiceContract;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RecycleController extends Controller
{
    protected RecycleServiceContract $recycleService;

    public function __construct(RecycleServiceContract $recycleService)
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
        $record                = $this->recycleService->metalCompositionLazyLoad($request,$record);
        $metalCompositionItems = $this->recycleService->metalCompositionItemSearch($request, $record);

        return Inertia::render('back-office/recycles/metal-compositions/Details', [
            'record'                => $record,
            'metalCompositionItems' => $metalCompositionItems,
        ]);
    }
}
