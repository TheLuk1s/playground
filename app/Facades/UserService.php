<?php

namespace App\Facades;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Facade;

/**
 * @method static User|null findById(int $id)
 * @method static User|null findByEmail(string $email)
 * @method static Collection search(string $query)
 *
 * @see \App\Services\UserService
 */
class UserService extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \App\Services\UserService::class;
    }
}
