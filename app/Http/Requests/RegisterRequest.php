<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Tempest\Http\IsRequest;
use Tempest\Http\Request;
use Tempest\Http\SensitiveField;
use Tempest\Validation\Rules\HasLength;
use Tempest\Validation\Rules\IsEmail;

final class RegisterRequest implements Request
{
    use IsRequest;

    #[IsEmail, SensitiveField]
    public string $email;

    #[HasLength(3, 255)]
    public string $username;

    #[HasLength(8, 255), SensitiveField]
    public string $password;
}
