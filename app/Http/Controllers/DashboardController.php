<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Middleware\MustBeAuthenticated;
use Tempest\Router\Get;
use Tempest\Router\WithMiddleware;

#[WithMiddleware(MustBeAuthenticated::class)]
final class DashboardController
{
    #[Get('/dashboard')]
    public function index()
    {
        return 'Hi there!';
    }
}
