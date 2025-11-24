<?php
namespace App\Jobs;

use App\Models\Company;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use romanzipp\QueueMonitor\Traits\IsMonitored;
use Spatie\Activitylog\Facades\LogBatch;

class CleanupCompanyRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $companyId;

    public function __construct(int $companyId)
    {
        $this->companyId = $companyId;
    }

    public function uniqueId(): string
    {
        return "cleanup-company-relations-{$this->companyId}";
    }

    public function retryAfter()
    {
        return 60;
    }

    public function backoff()
    {
        return [61, 123, 185];
    }

    public function handle(): void
    {
        $company = Company::find($this->companyId);

        if ($company && ($company->activities()->exists() || $company->eWastes()->exists() || $company->users()->exists() || ($company->getMedia($company->media_collection_name)->count() > 0))) {
            DB::beginTransaction();
            try {
                LogBatch::startBatch();

                if ($company->activities()->exists()) {
                    $company->activities()->delete();
                }

                if ($company->eWastes()->exists()) {
                    $company->eWastes()->delete();
                }

                if ($company->users()->exists()) {
                    $company->users()->delete();
                }

                if ($company->getMedia($company->media_collection_name)->count() > 0) {
                    $company->clearMediaCollection($company->media_collection_name);
                }

                LogBatch::endBatch();
                DB::commit();

            } catch (Exception $ex) {
                DB::rollback();

                Log::error("Fail to cleanup company relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
