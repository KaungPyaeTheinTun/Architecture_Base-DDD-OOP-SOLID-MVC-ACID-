<?php

namespace App\Repository;

use App\Contract\UserRepositoryInterface;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array 
    {
        return $this->findOne(['email' => $email]);
    }
}
