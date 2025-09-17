<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MetalComposition;
use Illuminate\Auth\Access\Response;

class MetalCompositionPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, MetalComposition $record): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, MetalComposition $record): Response
    {
        return Response::allow();
    }

    public function delete(User $user, MetalComposition $record): Response
    {
        return Response::allow();
    }
}
