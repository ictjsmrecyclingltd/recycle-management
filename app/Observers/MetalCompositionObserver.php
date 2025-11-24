<?php
namespace App\Observers;

use App\Models\MetalComposition;
use Illuminate\Support\Str;
use App\Jobs\CleanupMetalCompositionRelationsJob;

class MetalCompositionObserver
{
    public function creating(MetalComposition $metalComposition): void
    {
        $metalComposition->uuid = Str::uuid();
    }

    public function deleting(MetalComposition $metalComposition): void
    {
        CleanupMetalCompositionRelationsJob::dispatchIf($metalComposition->id);
    }
}
