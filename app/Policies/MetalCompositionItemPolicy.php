<?php

namespace App\Policies;

use App\Models\User;
use App\Models\MetalCompositionItem;
use Illuminate\Auth\Access\Response;

class MetalCompositionItemPolicy
{
    public function viewAny(User $user): Response
    {
        return Response::allow();
    }

    public function view(User $user, MetalCompositionItem $record): Response
    {
        return Response::allow();
    }

    public function create(User $user): Response
    {
        return Response::allow();
    }

    public function update(User $user, MetalCompositionItem $record): Response
    {
        return Response::allow();
    }

    public function delete(User $user, MetalCompositionItem $record): Response
    {
        return Response::allow();
    }
}
