<?php

declare(strict_types=1);

namespace App\Config;

use Tempest\Intl\IntlConfig;
use Tempest\Intl\Locale;

return new IntlConfig(
    currentLocale: Locale::DUTCH,
    fallbackLocale: Locale::DUTCH,
);
