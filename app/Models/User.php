<?php

declare(strict_types=1);

namespace App\Models;

use Tempest\Database\IsDatabaseModel;

class User
{
    use IsDatabaseModel;

    public string $name;
}
