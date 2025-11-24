<?php
namespace App\Jobs;

use App\Models\MetalCompositionItem;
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

class CleanupMetalCompositionItemRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $metalCompositionItemId;

    public function __construct(int $metalCompositionItemId)
    {
        $this->metalCompositionItemId = $metalCompositionItemId;
    }

    public function uniqueId(): string
    {
        return "cleanup-product-tag-relations-{$this->metalCompositionItemId}";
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
        $metalCompositionItem = MetalCompositionItem::find($this->metalCompositionItemId);

        if ($metalCompositionItem && $metalCompositionItem->activities()->exists()) {
            DB::beginTransaction();
            try {
                LogBatch::startBatch();

                $metalCompositionItem->activities()->delete();

                LogBatch::endBatch();
                DB::commit();

            } catch (Exception $ex) {
                DB::rollback();

                Log::error("Fail to cleanup menu item relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
