<?php
namespace App\Observers;

use App\Models\EWaste;
use Illuminate\Support\Str;

class EWasteObserver
{
    public function creating(EWaste $record): void
    {
        $record->lot_number = $record->lot_number ?? Str::random(10);
    }

    public function deleting(EWaste $record): void
    {
        if ($record->activities()->count() > 0) {
            $record->activities()->delete();
        }
    }
}
