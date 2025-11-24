<?php
namespace App\Jobs;

use App\Models\EWaste;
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

class CleanupEWasteRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $eWasteId;

    public function __construct(int $eWasteId)
    {
        $this->eWasteId = $eWasteId;
    }

    public function uniqueId(): string
    {
        return "cleanup-e-waste-relations-{$this->eWasteId}";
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
        $eWaste = EWaste::find($this->eWasteId);

        if ($eWaste && $eWaste->activities()->exists()) {
            DB::beginTransaction();
            try {
                LogBatch::startBatch();

                $eWaste->activities()->delete();

                LogBatch::endBatch();
                DB::commit();

            } catch (Exception $ex) {
                DB::rollback();

                Log::error("Fail to cleanup e waste relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
