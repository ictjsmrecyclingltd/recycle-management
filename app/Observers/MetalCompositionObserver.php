<?php
namespace App\Observers;

use App\Models\MetalComposition;
use Illuminate\Support\Str;

class MetalCompositionObserver
{
    public function creating(MetalComposition $record): void
    {
        $record->lot_number = $record->lot_number ?? Str::random(10);
    }

    public function deleting(MetalComposition $record): void
    {
        if ($record->activities()->count() > 0) {
            $record->activities()->delete();
        }
    }
}
