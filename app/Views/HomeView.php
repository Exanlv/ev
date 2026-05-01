<?php

declare(strict_types=1);

namespace App\Views;

use App\Templating\IsView;
use Tempest\View\View;

class HomeView implements View
{
    use IsView;

    public function __construct()
    {
        $this->setPath('home');
    }
}
