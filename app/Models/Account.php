<?php

declare(strict_types=1);

namespace App\Models;

use Tempest\Auth\Authentication\Authenticatable;
use Tempest\Database\Encrypted;
use Tempest\Database\Hashed;
use Tempest\Database\HasMany;
use Tempest\Database\IsDatabaseModel;
use Tempest\Mapper\Hidden;

class Account implements Authenticatable
{
    use IsDatabaseModel;

    public string $email_hash;

    #[Encrypted]
    public string $email;

    /** @var \App\Models\User[] */
    #[HasMany]
    public array $users = [];

    #[Hashed, Hidden]
    public string $password;
}
