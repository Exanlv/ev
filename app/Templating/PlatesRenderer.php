<?php

declare(strict_types=1);

namespace App\Templating;

use Exception;
use League\Plates\Engine;
use Tempest\View\View;
use Tempest\View\ViewRenderer;

class PlatesRenderer implements ViewRenderer
{
    public function __construct(
        private readonly Engine $engine,
    ) {
    }

    public function render(View|string|null $view): string
    {
        if (! $view instanceof View) {
            throw new Exception('No view given');
        }

        return $this->engine->render(
            $view->path,
            [
                'view' => $view,
            ],
        );
    }
}
