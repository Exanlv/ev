<?php

namespace App\Http\Controllers;

use App\Views\HomeView;
use Tempest\Router\Get;

class HomeController
{
    #[Get('/')]
    public function index(): HomeView
    {
        return new HomeView();
    }
}
