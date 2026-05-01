<?php

declare(strict_types=1);

namespace App\Templating;

use Tempest\View\IsView as TempestIsView;

trait IsView
{
    use TempestIsView;

    protected ?string $title = null;

    protected function setPath(string $path)
    {
        $this->path = $path;
    }
}
