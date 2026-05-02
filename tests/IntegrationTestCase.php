<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\Attributes\PreCondition;
use Tempest\Framework\Testing\IntegrationTest;

abstract class IntegrationTestCase extends IntegrationTest
{
    protected string $root = __DIR__ . '/../';

    #[PreCondition]
    public function configure_database()
    {
        $this->database->setup();
    }
}
