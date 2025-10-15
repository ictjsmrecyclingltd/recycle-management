<?php
namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\ClientServiceContract;
use App\Helpers\MediaHelper;
use App\Http\Requests\ClientRequest;
use App\Models\Company;
use App\Models\User as Client;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\Facades\LogBatch;

class ClientService implements ClientServiceContract
{
    public function new (): Client
    {
        return new Client();
    }

    public function record(Company $company, $slug): Client
    {
        return $company->users()->getQuery()->where("slug", $slug)->firstOrFail();
    }

    public function recordOnlyTrash(Company $company, $slug): Client
    {
        return $company->users()->onlyTrashed()->where("slug", $slug)->firstOrFail();
    }

    public function recordWithTrash(Company $company, $slug): Client
    {
        return $company->users()->withTrashed()->where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, Company $company, Client $record): Client
    {
        $record->load([
            'createdBy',
            'activities' => fn($query) => $query->latest(),
            'activities.causer',
        ]);
        $record->updatedBy     = $record->updatedBy() ?? null;
        $record->profile_image = $record->profileImage();
        return $record;
    }

    public function search(Request $request, Company $company)
    {
        $perPage = 10;

        $records = $company->users()->withTrashed();
        if ($request->filled("per_page")) {
            $perPage = $request->input('per_page', $perPage);
        }

        if ($request->filled('status')) {
            $isActive = Str::lower($request->input('status')) === 'active';
            if($isActive){
                $records = $records->where("deleted_at", null);
            }
            else{
                $records = $records->whereNotNull("deleted_at");
            }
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
                ->orWhere('email', 'like', '%' . $request->input('search') . '%')
                ->orWhere('mobile', 'like', '%' . $request->input('search') . '%');
        }
        $records = $records->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $records;
    }

    public function save(ClientRequest $request, Company $company, Client $record): array
    {
        DB::beginTransaction();
        try {
            $isCreate = isset($record->id) ? false : true;

            LogBatch::startBatch();

            $record->name              = $request->input('name');
            $record->email             = $request->input('email');
            $record->birth_date        = $request->input('birth_date');
            $record->gender            = $request->input('gender');
            $record->religion          = $request->input('religion');
            $record->marital_status    = $request->input('marital_status');
            $record->mobile            = $request->input('mobile');
            $record->email_verified_at = null;
            $record->profession        = $request->input('profession');
            $record->password          = Hash::make($request->password);

            if ($request->filled('set_as_verify_email') && ($request->input('set_as_verify_email') == true)) {
                $record->email_verified_at = now();
            }

            $record->is_client        = true;
            $record->is_administrator = false;
            $record->is_default       = false;

            if ($isCreate) {
                $record->created_by_id = $record->created_by_id ?? Auth::id();
            }
            $record->save();

            self::syncCompany($company, $record);
            self::saveImage($request, $record);

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.client.save.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Product category save failed.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.client.save.failed"),
            ];
        }
    }

    public function active(Company $company, Client $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->restore();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.client.active.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("E Waste active failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.client.active.failed"),
            ];
        }
    }

    public function inactive(Company $company, Client $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.client.inactive.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("E Waste inactive failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.client.inactive.failed"),
            ];
        }
    }

    public function delete(Company $company, Client $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->forcedelete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.client.delete.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("E Waste delete failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.client.delete.failed"),
            ];
        }
    }

    private static function syncCompany(Company $company, Client $record)
    {
        $record->companies()->sync($company->id);
    }

    private static function saveImage(ClientRequest $request, Client $record)
    {
        if ($request->hasFile('upload_thumbnail_image')) {
            self::deleteExtingprofileImage($record);

            $profileImage = $request->file('upload_thumbnail_image');

            if ($profileImage) {
                $extension = $profileImage->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($record->name, $extension, 200);

                $record->addMedia($profileImage)
                    ->usingFileName($fileName)
                    ->usingName($record->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $record->name,
                            "caption" => $record->name,
                            "role"    => MediaHelper::MEDIA_ROLE_PROFILE_IMAGE,
                        ]
                    )
                    ->toMediaCollection($record->media_collection_name);
            }
        }

        if ($request->input('media_selected_thumbnail_image_url')) {
            self::deleteExtingprofileImage($record);
            $mediaprofileImageUrl       = $request->input('media_selected_thumbnail_image_url');
            $mediaprofileImageExtension = pathinfo($mediaprofileImageUrl, PATHINFO_EXTENSION);
            $mediaprofileImageFileName  = MediaHelper::generateMediaName($record->name, $mediaprofileImageExtension, 200);

            $record->addMediaFromUrl($mediaprofileImageUrl)
                ->usingName($record->name)
                ->usingFileName($mediaprofileImageFileName)
                ->withCustomProperties(
                    [
                        "caption" => $record->name,
                        "alt"     => $record->name,
                        "role"    => MediaHelper::MEDIA_ROLE_PROFILE_IMAGE,
                    ]
                )
                ->toMediaCollection($record->media_collection_name);
        }
    }

    private static function deleteExtingprofileImage(Client $record)
    {
        $extingprofileImage = $record->profileImage();
        if ($extingprofileImage) {
            $extingprofileImage->delete();
        }
    }

}
