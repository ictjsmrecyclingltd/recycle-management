<?php
namespace App\Services\BackOffice;

use App\Models\Company;
use App\Contracts\Service\BackOffice\EWasteServiceContract;
use App\Http\Requests\EWasteRequest;
use App\Models\EWaste;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Activitylog\Facades\LogBatch;

class EWasteService implements EWasteServiceContract
{
    public function new (): EWaste
    {
        return new EWaste();
    }

    public function record(Company $company, $slug): EWaste
    {
        return EWaste::where("company_id", $company->id)->where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, Company $company, EWaste $record): EWaste
    {
        $record->load([
            'company',
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);
        $record->updated_by = $record->updatedBy() ?? null;
        return $record;
    }

    public function search(Request $request, Company $company)
    {
        $perPage = 10;

        $records = EWaste::query()->with('company');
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

        if ($request->filled("search")) {
            $records = $records->where('name', 'like', '%' . $request->input('search') . '%')
                ->orWhere('brief', 'like', '%' . $request->input('search') . '%')
                ->orWhere('description', 'like', '%' . $request->input('search') . '%')
                ->orWhere('weight', 'like', '%' . $request->input('search') . '%')
                ->orWhere('lot_number', 'like', '%' . $request->input('search') . '%');
        }
        $records = $records->where('company_id', $company->id)->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $records;
    }

    public function save(EWasteRequest $request, Company $company, EWaste $record): array
    {
        DB::beginTransaction();
        try {
            $isCreate = isset($record->id) ? false : true;

            LogBatch::startBatch();

            $record->name        = $request->input('name');
            $record->is_active   = $request->input("is_active") ? true : false;
            $record->description = $request->input('description');
            $record->weight      = $request->input('weight', 0);
            $record->company_id  = $company->id;
            $record->lot_number  = $request->input('lot_number') ?? Str::random(10);
            if ($isCreate) {
                $record->created_by_id = $record->created_by_id ?? Auth::id();
            }
            $record->save();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.e_waste.save.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("E Waste save failed.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.e_waste.save.failed"),
            ];
        }
    }

    public function active(Company $company, EWaste $record): array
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
                "message" => __("status-messages.e_waste.active.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("E Waste active failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.e_waste.active.failed"),
            ];
        }
    }

    public function inactive(Company $company, EWaste $record): array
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
                "message" => __("status-messages.e_waste.inactive.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("E Waste inactive failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.e_waste.inactive.failed"),
            ];
        }
    }

    public function delete(Company $company, EWaste $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.e_waste.delete.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("E Waste delete failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.e_waste.delete.failed"),
            ];
        }
    }
}
