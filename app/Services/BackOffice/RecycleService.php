<?php
namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\RecycleServiceContract;
use App\Models\MetalComposition;
use App\Models\MetalCompositionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecycleService implements RecycleServiceContract
{
    public function metalComposition($slug): MetalComposition
    {
        $authUserCompanyIds = self::authUserCompanyIds();

        $record = MetalComposition::query();
        if (Auth::user()->is_client == true) {
            if (empty($authUserCompanyIds)) {
                abort(403, 'Unauthorized or no active company found.');
            }
            $record = $record->whereIn("company_id", $authUserCompanyIds);
        }

        $record = $record->where("slug", $slug)->firstOrFail();

        return $record;
    }

    public function metalCompositionLazyLoad(Request $request, MetalComposition $record): MetalComposition
    {
        $record->load([
            'company',
            'eWaste',
            'company',
        ]);
        return $record;
    }

    public function metalCompositionSearch(Request $request)
    {
        $perPage            = 10;
        $authUserCompanyIds = self::authUserCompanyIds();

        $records = MetalComposition::query();
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled("is_active")) {
            $records = $records->where("is_active", $request->input('is_active') ? true : false);
        }

        if ($request->filled("is_inactive")) {
            $records = $records->where("is_active", $request->input('is_inactive') ? false : true);
        }

        if ($request->filled("date")) {
            $date    = $request->input('date');
            $date    = is_string($date) ? new \DateTime($date) : $date;
            $records = $records->whereDate("created_at", '<=', $date);
        }

        if (Auth::user()->is_client == true) {
            $records = $records->whereIn("company_id", $authUserCompanyIds);
        }

        $records = $records->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $records;
    }

    public function metalCompositionItem(MetalComposition $metalComposition, $slug): MetalCompositionItem
    {
        return MetalCompositionItem::where("metal_composition_id", $metalComposition->id)->where("slug", $slug)->firstOrFail();
    }

    public function metalCompositionItemLazyLoad(Request $request, MetalComposition $metalComposition, MetalCompositionItem $record): MetalCompositionItem
    {
        $record->load([
            'metalComposition',
        ]);
        return $record;
    }

    public function metalCompositionItemSearch(Request $request, MetalComposition $metalComposition)
    {
        $perPage = 10;

        $records = MetalCompositionItem::query()->with('metalComposition');
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled("is_active")) {
            $records = $records->where("is_active", $request->input('is_active') ? true : false);
        }

        if ($request->filled("is_inactive")) {
            $records = $records->where("is_active", $request->input('is_inactive') ? false : true);
        }

        if ($request->filled("date")) {
            $date    = $request->input('date');
            $date    = is_string($date) ? new \DateTime($date) : $date;
            $records = $records->whereDate("created_at", '<=', $date);
        }

        if ($request->filled("search")) {
            $search  = $request->input('search');
            $records = $records->where(function ($q) use ($search) {
                $q->where('quentity', 'like', "%$search%")
                    ->orWhere('weight', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        $records = $records->where('metal_composition_id', $metalComposition->id)->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $records;
    }

    private static function authUserCompanyIds(): array
    {
        $companyIds = [];

        $companyIds = Auth::user()->companies->where("is_active", true)->pluck("id")->toArray() ?? [];

        return $companyIds;
    }
}
