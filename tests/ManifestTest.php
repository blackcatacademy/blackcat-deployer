<?php

declare(strict_types=1);

namespace BlackCat\Deployer\Tests;

use BlackCat\Deployer\Manifest;
use PHPUnit\Framework\TestCase;

final class ManifestTest extends TestCase
{
    public function testDescribeReturnsExpectedShape(): void
    {
        $desc = Manifest::describe();
        self::assertIsArray($desc);
        self::assertSame('blackcat-deployer', $desc['repository']);
        self::assertIsString($desc['role']);
        self::assertIsString($desc['integrations']);
        self::assertIsString($desc['status']);
    }
}
