<?php

namespace Tests\Http\Factory;

use App\Http\Factory\App;
use PHPUnit\Framework\TestCase;
use Slim\App as SlimApp;

class AppTest extends TestCase
{
    public function testFactoryCreatesSlimApplication(): void
    {
        $app = App::create();

        $this->assertInstanceOf(SlimApp::class, $app);
    }
}
