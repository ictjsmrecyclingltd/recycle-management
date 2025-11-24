<?php
namespace App\Observers;

use App\Models\User;
use App\Jobs\CleanupUserRelationsJob;

class UserObserver
{
    public function deleting(User $user): void
    {
        CleanupUserRelationsJob::dispatchSync($user->id);
    }
}
