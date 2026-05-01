<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\Account;
use App\Models\User;
use App\Views\LoginView;
use Tempest\Auth\Authentication\Authenticator;
use Tempest\Cryptography\Password\PasswordHasher;
use Tempest\Http\Responses\Redirect;
use Tempest\Router\Get;
use Tempest\Router\Post;
use Tempest\Router\PreventCrossSiteRequestsMiddleware;

class LoginController
{
    public function __construct(
        private readonly Authenticator $authenticator,
        private readonly PasswordHasher $passwordHasher,
    ) {
    }

    #[Get('/login')]
    public function login(): LoginView
    {
        return new LoginView();
    }

    #[Post('/login')]
    public function authenticate()
    {

    }

    #[Post('/register', without: [PreventCrossSiteRequestsMiddleware::class])]
    public function register(RegisterRequest $request)
    {
        $account = Account::create(
            email: $request->email,
            email_hash: sha1($request->email),
            password: $this->passwordHasher->hash($request->password),
            users: [
                User::new(name: $request->username),
            ],
        );

        $this->authenticator->authenticate($account);

        return new Redirect('/dashboard');
    }
}
