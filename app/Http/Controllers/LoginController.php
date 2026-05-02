<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\CreateNewUserAction;
use App\Http\Requests\RegisterRequest;
use App\Views\LoginView;
use Tempest\Auth\Authentication\Authenticator;
use Tempest\Cryptography\Password\PasswordHasher;
use Tempest\Http\Responses\Redirect;
use Tempest\Router\Get;
use Tempest\Router\Post;
use Tempest\Router\PreventCrossSiteRequestsMiddleware;

use function Tempest\Container\get;

final class LoginController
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
        $account = get(CreateNewUserAction::class)
            ->execute($request->email, $request->password, $request->username);

        $this->authenticator->authenticate($account);

        return new Redirect('/dashboard');
    }
}
