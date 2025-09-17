<?php
namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\MetalCompositionItemServiceContract;
use App\Http\Requests\MetalCompositionItemRequest;
use App\Models\MetalComposition;
use App\Models\MetalCompositionItem;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Activitylog\Facades\LogBatch;

class MetalCompositionItemService implements MetalCompositionItemServiceContract
{
    public function new (): MetalCompositionItem
    {
        return new MetalCompositionItem();
    }

    public function record(MetalComposition $metalComposition, $slug): MetalCompositionItem
    {
        return MetalCompositionItem::where("metal_composition_id", $metalComposition->id)->where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, MetalComposition $metalComposition, MetalCompositionItem $record): MetalCompositionItem
    {
        $record->load([
            'metalComposition',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);
        $record->updated_by = $record->updatedBy() ?? null;
        return $record;
    }

    public function search(Request $request, MetalComposition $metalComposition)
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

        if ($request->filled("created_by_id")) {
            $records = $records->where("created_by_id", $request->input('created_by_id'));
        }

        if ($request->filled("date")) {
            $date    = $request->input('date');
            $date    = is_string($date) ? new \DateTime($date) : $date;
            $records = $records->whereDate("created_at", '<=', $date);
        }

        $records = $records->where('metal_composition_id', $metalComposition->id)->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $records;
    }

    public function save(MetalCompositionItemRequest $request, MetalComposition $metalComposition, MetalCompositionItem $record): array
    {
        DB::beginTransaction();
        try {
            $isCreate = isset($record->id) ? false : true;

            LogBatch::startBatch();

            $record->name                 = $request->input('name');
            $record->is_active            = $request->input("is_active") ? true : false;
            $record->description          = $request->input('description');
            $record->weight               = $request->input('weight', 0);
            $record->metal_composition_id = $metalComposition->id;
            $record->lot_number           = $request->input('lot_number') ?? Str::random(10);
            if ($isCreate) {
                $record->created_by_id = $record->created_by_id ?? Auth::id();
            }
            $record->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.metal_composition_item..save.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Metal Composition Item save failed.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.metal_composition_item..save.failed"),
            ];
        }
    }

    public function active(MetalComposition $metalComposition, MetalCompositionItem $record): array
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
                "message" => __("status-messages.metal_composition_item..active.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Metal Composition Item active failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.metal_composition_item..active.failed"),
            ];
        }
    }

    public function inactive(MetalComposition $metalComposition, MetalCompositionItem $record): array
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
                "message" => __("status-messages.metal_composition_item..inactive.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Metal Composition Item inactive failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.metal_composition_item..inactive.failed"),
            ];
        }
    }

    public function delete(MetalComposition $metalComposition, MetalCompositionItem $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.metal_composition_item..delete.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Metal Composition Item delete failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.metal_composition_item..delete.failed"),
            ];
        }
    }
}
