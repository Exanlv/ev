<?php

declare(strict_types=1);

namespace App\Views;

use App\Models\Account;
use App\Templating\IsView;
use Tempest\View\View;

class HomeView implements View
{
    use IsView;

    public function __construct(
        public readonly ?Account $currentUser
    ) {
        $this->setPath('home');
    }
}
