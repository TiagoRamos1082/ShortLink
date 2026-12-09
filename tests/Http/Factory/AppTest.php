<?php

namespace Tests\Http\Factory;

use App\Http\Factory\App;
use PDO;
use PHPUnit\Framework\TestCase;
use Slim\App as SlimApp;

class AppTest extends TestCase
{
    public function testFactoryCreatesSlimApplication(): void
    {
        $connection = $this->createStub(PDO::class);

        $app = App::create($connection);

        $this->assertInstanceOf(SlimApp::class, $app);
    }
}
