<?php
namespace App\Jobs;

use App\Models\MetalComposition;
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

class CleanupMetalCompositionRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $metalCompositionId;

    public function __construct(int $metalCompositionId)
    {
        $this->metalCompositionId = $metalCompositionId;
    }

    public function uniqueId(): string
    {
        return "cleanup-metal-composition-relations-{$this->metalCompositionId}";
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
        $metalComposition = MetalComposition::find($this->metalCompositionId);

        if ($metalComposition && ($metalComposition->activities()->exists() || ($metalComposition->metalCompositions()->exists() > 0)) ) {
            DB::beginTransaction();
            try {
                LogBatch::startBatch();

                if ($metalComposition->activities()->exists() > 0) {
                    $metalComposition->activities()->delete();
                }

                if ($metalComposition->metalCompositions()->count() > 0) {
                    $metalComposition->metalCompositions()->delete();
                }

                LogBatch::endBatch();
                DB::commit();

            } catch (Exception $ex) {
                DB::rollback();

                Log::error("Fail to cleanup metal composition relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
