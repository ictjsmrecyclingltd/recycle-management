<?php

namespace App\Policies;

use App\Models\User;
use App\Models\EWaste;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class EWastePolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, EWaste $record): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, EWaste $record): Response
    {
        return Response::allow();
    }

    public function delete(User $user, EWaste $record): Response
    {

        return Response::allow();
    }
}
