<?php
namespace App\Observers;

use App\Models\MetalCompositionItem;

class MetalCompositionItemObserver
{
    public function deleting(MetalCompositionItem $record): void
    {
        if ($record->activities()->count() > 0) {
            $record->activities()->delete();
        }
    }
}
