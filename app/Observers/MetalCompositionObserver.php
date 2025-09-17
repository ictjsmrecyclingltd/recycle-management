<?php

namespace App\Observers;

use App\Models\MetalComposition;

class MetalCompositionObserver
{
    public function deleting(MetalComposition $record): void
    {
        if ($record->activities()->count() > 0) {
            $record->activities()->delete();
        }

        if ($record->metalCompositions()->count() > 0) {
            $record->metalCompositions()->delete();
        }
    }
}
