<?php

declare(strict_types=1);

namespace App\Config;

use Tempest\Database\Config\MysqlConfig;

use function Tempest\env;

return new MysqlConfig(
    env('DB_HOST'),
    env('DB_PORT', 3306),
    env('DB_USERNAME'),
    env('DB_PASSWORD'),
    env('DB_DATABASE') . '-testing',
);
