<?php
namespace App\Observers;

use App\Models\MetalComposition;
use Illuminate\Support\Str;

class MetalCompositionObserver
{
    public function creating(MetalComposition $record): void
    {
        $record->uuid = Str::uuid();
    }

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
