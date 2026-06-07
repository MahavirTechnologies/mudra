<?php

namespace Mahavirtech\Mudra\Database\Seeders\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

trait ResolvesMudraUser
{
    protected function mudraUser(): Model
    {
        $userModel = config('auth.providers.users.model', User::class);

        return $userModel::query()->firstOrFail();
    }
}
