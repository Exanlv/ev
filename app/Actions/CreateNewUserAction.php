<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Account;
use App\Models\User;
use SensitiveParameter;
use Tempest\Cryptography\Password\PasswordHasher;

final class CreateNewUserAction
{
    public function __construct(
        private readonly PasswordHasher $passwordHasher
    ) {
    }

    public function execute(
        #[SensitiveParameter]
        string $email,
        #[SensitiveParameter]
        string $password,
        string $username
    ): Account {
        return Account::create(
            email: $email,
            email_hash: sha1($email),
            password: $this->passwordHasher->hash($password),
            users: [
                User::new(name: $username),
            ],
        );
    }
}
