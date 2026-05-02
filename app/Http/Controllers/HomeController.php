<?php

namespace App\Http\Controllers;

use App\Views\HomeView;
use Tempest\Auth\Authentication\Authenticator;
use Tempest\Http\Responses\Redirect;
use Tempest\Router\Get;

final class HomeController
{
    public function __construct(
        private readonly Authenticator $authenticator,
    ) {
    }

    #[Get('/')]
    public function index(): HomeView
    {
        return new HomeView($this->authenticator->current());
    }

    #[Get('/logout')]
    public function logout(): Redirect
    {
        $this->authenticator->deauthenticate();

        return new Redirect('/');
    }
}
