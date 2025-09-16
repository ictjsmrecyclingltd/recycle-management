<?php
namespace App\Observers;

use App\Models\Company;
use Illuminate\Support\Str;

class CompanyObserver
{
    public function creating(Company $record): void
    {
        $record->unique_id = Str::uuid();
    }

    public function deleting(Company $record): void
    {
        if ($record->activities()->count() > 0) {
            $record->activities()->delete();
        }

        if ($record->eWastes()->count() > 0) {
            $record->eWastes()->delete();
        }

        if ($record->getMedia($record->media_collection_name)->count() > 0) {
            $record->clearMediaCollection($record->media_collection_name);
        }

        if($record->users()->count() > 0){
            $record->users()->detach();
        }
    }
}
