<?php
namespace App\Observers;

use App\Models\Company;

class CompanyObserver
{
    public function deleting(Company $record): void
    {
        if ($record->activities()->count() > 0) {
            $record->activities()->delete();
        }

        if ($record->getMedia($record->media_collection_name)->count() > 0) {
            $record->clearMediaCollection($record->media_collection_name);
        }
    }
}
