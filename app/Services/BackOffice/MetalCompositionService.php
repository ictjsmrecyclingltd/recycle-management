<?php
namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\MetalCompositionServiceContract;
use App\Http\Requests\MetalCompositionRequest;
use App\Models\MetalComposition;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Activitylog\Facades\LogBatch;

class MetalCompositionService implements MetalCompositionServiceContract
{
    public function new (): MetalComposition
    {
        return new MetalComposition();
    }

    public function record($slug): MetalComposition
    {
        return MetalComposition::where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, MetalComposition $record): MetalComposition
    {
        $record->load([
            'company'    => fn($query)    => $query->latest()->take(5),
            'eWaste'     => fn($query)     => $query->latest()->take(5),
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);
        $record->updated_by = $record->updatedBy() ?? null;
        return $record;
    }

    public function search(Request $request)
    {
        $perPage = 10;

        $records = MetalComposition::query()->with(['company', "eWaste"]);
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled("is_active")) {
            $records = $records->where("is_active", $request->input('is_active') ? true : false);
        }

        if ($request->filled("is_inactive")) {
            $records = $records->where("is_active", $request->input('is_inactive') ? false : true);
        }

        if ($request->filled("created_by_id")) {
            $records = $records->where("created_by_id", $request->input('created_by_id'));
        }

        if ($request->filled("company_id")) {
            $records = $records->where("company_id", $request->input('company_id'));
        }

        if ($request->filled("e_waste_id")) {
            $records = $records->where("e_waste_id", $request->input('e_waste_id'));
        }

        if ($request->filled("date")) {
            $date    = $request->input('date');
            $date    = is_string($date) ? new \DateTime($date) : $date;
            $records = $records->whereDate("date", '<=', $date);
        }
        $records = $records->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $records;
    }

    public function save(MetalCompositionRequest $request, MetalComposition $record): array
    {
        DB::beginTransaction();
        try {
            $isCreate = isset($record->id) ? false : true;

            LogBatch::startBatch();

            $record->uuid       = Str::uuid();
            $record->date       = $request->input('date', now());
            $record->company_id = $request->input('company_id');
            $record->e_waste_id = $request->input('e_waste_id');

            $record->is_active = $request->input("is_active") ? true : false;

            if ($isCreate) {
                $record->created_by_id = $record->created_by_id ?? Auth::id();
            }
            $record->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.metal-composition.save.success"),
                'record'  => $record,
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Metal Composition save failed.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.metal-composition.save.failed"),
            ];
        }
    }

    public function active(MetalComposition $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->is_active = true;
            $record->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.metal-composition.active.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Metal Composition active failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.metal-composition.active.failed"),
            ];
        }
    }

    public function inactive(MetalComposition $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->is_active = false;
            $record->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.metal-composition.inactive.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Metal Composition inactive failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.metal-composition.inactive.failed"),
            ];
        }
    }

    public function delete(MetalComposition $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.metal-composition.delete.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Metal Composition delete failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.metal-composition.delete.failed"),
            ];
        }
    }

}
