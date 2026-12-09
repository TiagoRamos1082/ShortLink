<?php

namespace Tests\Http\Factory;

use App\Http\Controllers\ShortLinkController as Controller;
use App\Http\Factory\ShortLinkController;
use PDO;
use PHPUnit\Framework\TestCase;

class ShortLinkControllerTest extends TestCase
{
    public function testFactoryBuildsControllerFromProvidedConnection(): void
    {
        $connection = $this->createStub(PDO::class);

        $controller = ShortLinkController::create($connection);

        $this->assertInstanceOf(Controller::class, $controller);
    }
}
