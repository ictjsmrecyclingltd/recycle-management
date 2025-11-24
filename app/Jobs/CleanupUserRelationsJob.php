<?php
namespace App\Jobs;

use App\Models\User;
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

class CleanupUserRelationsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, IsMonitored;

    public int $userId;

    public function __construct(int $userId)
    {
        $this->userId = $userId;
    }

    public function uniqueId(): string
    {
        return "cleanup-user-relations-{$this->userId}";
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
        $user = User::find($this->userId);

        if ($user && ($user->activities()->exists() || $user->companies()->exists() ) || ($user->getMedia($user->media_collection_name)->count() > 0)) {
            DB::beginTransaction();
            try {
                LogBatch::startBatch();

                if ($user->activities()->exists() > 0) {
                    $user->activities()->delete();
                }

                if ($user->getMedia($user->media_collection_name)->count() > 0) {
                    $user->clearMediaCollection($user->media_collection_name);
                }

                if ($user->companies()->count() > 0) {
                    $user->companies()->detach();
                }

                LogBatch::endBatch();
                DB::commit();

            } catch (Exception $ex) {
                DB::rollback();

                Log::error("Fail to cleanup user relations.", [
                    'exception' => $ex,
                ]);

                throw $ex;
            }
        }
    }
}
