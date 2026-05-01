<?php

declare(strict_types=1);

namespace App\Config;

use App\Templating\PlatesRenderer;
use Tempest\View\ViewConfig;

return new ViewConfig(
    rendererClass: PlatesRenderer::class,
);
