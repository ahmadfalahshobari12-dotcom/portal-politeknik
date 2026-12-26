<?php

namespace App\Policies\Concerns;

use App\Models\User;

trait ContentManagerAccess
{
    public function viewAny(User $user): bool
    {
        return $this->canManageContent($user);
    }

    public function view(User $user, mixed $model = null): bool
    {
        return $this->canManageContent($user);
    }

    public function create(User $user): bool
    {
        return $this->canManageContent($user);
    }

    public function update(User $user, mixed $model = null): bool
    {
        return $this->canManageContent($user);
    }

    public function delete(User $user, mixed $model = null): bool
    {
        return $this->canManageContent($user);
    }

    protected function canManageContent(User $user): bool
    {
        return $user->isAdmin() || $user->isEditor();
    }
}
