<?php
namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Str;

class UserObserver
{
    public function deleting(User $record): void
    {
        if ($record->activities()->count() > 0) {
            $record->activities()->delete();
        }

        if ($record->getMedia($record->media_collection_name)->count() > 0) {
            $record->clearMediaCollection($record->media_collection_name);
        }

        if ($record->companies()->count() > 0) {
            $record->companies()->detach();
        }
    }
}
