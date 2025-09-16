<?php
namespace App\Services\BackOffice;

use App\Contracts\Service\BackOffice\CompanyServiceContract;
use App\Helpers\MediaHelper;
use App\Http\Requests\CompanyRequest;
use App\Models\Company;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Spatie\Activitylog\Facades\LogBatch;

class CompanyService implements CompanyServiceContract
{
    public function new (): Company
    {
        return new Company();
    }

    public function record($slug): Company
    {
        return Company::where("slug", $slug)->firstOrFail();
    }

    public function lazyLoad(Request $request, Company $record): Company
    {
        $record->load([
            'users'    => fn($query)    => $query->latest()->take(5),
            'eWastes'    => fn($query)    => $query->latest()->take(5),
            'createdBy',
            'activities' => fn($query) => $query->latest()->take(5),
            'activities.causer',
        ]);
        $record->updated_by      = $record->updatedBy() ?? null;
        $record->thumbnail_image = $record->thumbnailImage() ?? null;
        return $record;
    }

    public function search(Request $request)
    {
        $perPage = 10;

        $records = Company::query();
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
                ->orWhere('email', 'like', '%' . $request->input('search') . '%')
                ->orWhere('mobile', 'like', '%' . $request->input('search') . '%')
                ->orWhere('url', 'like', '%' . $request->input('search') . '%')
                ->orWhere('description', 'like', '%' . $request->input('search') . '%')
                ->orWhere('contact_person_name', 'like', '%' . $request->input('search') . '%')
                ->orWhere('contact_person_email', 'like', '%' . $request->input('search') . '%')
                ->orWhere('contact_person_mobile', 'like', '%' . $request->input('search') . '%');
        }
        $records = $records->orderBy("id", "desc")->paginate($perPage)->appends($request->all());

        return $records;
    }

    public function save(CompanyRequest $request, Company $record): array
    {
        DB::beginTransaction();
        try {
            $isCreate = isset($record->id) ? false : true;

            LogBatch::startBatch();

            $record->name                       = $request->input('name');
            $record->description                = $request->input('description');
            $record->address                    = $request->input('address');
            $record->email                      = $request->input('email');
            $record->url                        = $request->input('url');
            $record->mobile                     = $request->input('mobile');
            $record->unique_id                  = Str::uuid();
            $record->contact_person_name        = $request->input('contact_person_name');
            $record->contact_person_email       = $request->input('contact_person_email');
            $record->contact_person_mobile      = $request->input('contact_person_mobile');
            $record->contact_person_designation = $request->input('contact_person_designation');

            $record->is_active = $request->input("is_active") ? true : false;

            if ($isCreate) {
                $record->created_by_id = $record->created_by_id ?? Auth::id();
            }
            $record->save();

            self::saveImage($request, $record);

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.company.save.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Product category save failed.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.company.save.failed"),
            ];
        }
    }

    public function active(Company $record): array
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
                "message" => __("status-messages.company.active.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Product category active failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.company.active.failed"),
            ];
        }
    }

    public function inactive(Company $record): array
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
                "message" => __("status-messages.company.inactive.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Product category inactive failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.company.inactive.failed"),
            ];
        }
    }

    public function delete(Company $record): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $record->delete();

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.company.delete.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Product category delete failed.", [
                'exception'    => $ex,
                'request_data' => $record,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.company.delete.failed"),
            ];
        }
    }

    private static function saveImage(CompanyRequest $request, Company $record)
    {
        if ($request->hasFile('upload_thumbnail_image')) {
            self::deleteExtingThumbnailImage($record);

            $thumbnailImage = $request->file('upload_thumbnail_image');

            if ($thumbnailImage) {
                $extension = $thumbnailImage->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($record->name, $extension, 200);

                $record->addMedia($thumbnailImage)
                    ->usingFileName($fileName)
                    ->usingName($record->name)
                    ->withCustomProperties(
                        [
                            "alt"     => $record->name,
                            "caption" => $record->name,
                            "role"    => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE,
                        ]
                    )
                    ->toMediaCollection($record->media_collection_name);
            }
        }

        if ($request->input('media_selected_thumbnail_image_url')) {
            self::deleteExtingThumbnailImage($record);
            $mediaThumbnailImageUrl       = $request->input('media_selected_thumbnail_image_url');
            $mediaThumbnailImageExtension = pathinfo($mediaThumbnailImageUrl, PATHINFO_EXTENSION);
            $mediaThumbnailImageFileName  = MediaHelper::generateMediaName($record->name, $mediaThumbnailImageExtension, 200);

            $record->addMediaFromUrl($mediaThumbnailImageUrl)
                ->usingName($record->name)
                ->usingFileName($mediaThumbnailImageFileName)
                ->withCustomProperties(
                    [
                        "caption" => $record->name,
                        "alt"     => $record->name,
                        "role"    => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE,
                    ]
                )
                ->toMediaCollection($record->media_collection_name);
        }
    }

    private static function deleteExtingThumbnailImage(Company $record)
    {
        $extingThumbnailImage = $record->thumbnailImage();
        if ($extingThumbnailImage) {
            $extingThumbnailImage->delete();
        }
    }
}
