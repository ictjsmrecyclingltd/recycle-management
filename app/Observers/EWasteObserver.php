<?php
namespace App\Observers;

use App\Models\EWaste;
use Illuminate\Support\Str;
use App\Jobs\CleanupEWasteRelationsJob;

class EWasteObserver
{
    public function creating(EWaste $eWaste): void
    {
        $eWaste->lot_number = $eWaste->lot_number ?? Str::random(10);
    }

    public function deleting(EWaste $eWaste): void
    {
        CleanupEWasteRelationsJob::dispatchIf($eWaste->id);
    }
}
