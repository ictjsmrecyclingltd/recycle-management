<?php
namespace App\Observers;

use App\Models\MetalCompositionItem;
use App\Jobs\CleanupMetalCompositionItemRelationsJob;

class MetalCompositionItemObserver
{
    public function deleting(MetalCompositionItem $metalCompositionItem): void
    {
        CleanupMetalCompositionItemRelationsJob::dispatchIf($metalCompositionItem->id);
    }
}
