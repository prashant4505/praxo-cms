<?php

declare(strict_types=1);

namespace Praxo\Tests\Unit;

use Praxo\Core\Application;
use PHPUnit\Framework\TestCase;

final class ApplicationTest extends TestCase
{
    public function test_it_boots_and_resolves_the_container(): void
    {
        $app = new Application(basePath: dirname(__DIR__, 2));

        $this->assertFalse($app->isBooted());

        $app->boot();

        $this->assertTrue($app->isBooted());
        $this->assertSame($app, $app->make(Application::class));
    }
}
