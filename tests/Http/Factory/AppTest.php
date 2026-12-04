<?php

namespace Tests\Http\Factory;

use App\Http\Factory\App;
use PHPUnit\Framework\TestCase;
use Slim\Psr7\Factory\ServerRequestFactory;

class AppTest extends TestCase
{
    public function testFactoryCreatesSlimApplicationAndDispatchesRoutes(): void
    {
        $app = App::create();
        $app->get('/health', function ($request, $response) {
            $response->getBody()->write('ok');

            return $response;
        });

        $request = (new ServerRequestFactory())->createServerRequest('GET', '/health');
        $response = $app->handle($request);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('ok', (string) $response->getBody());
    }
}
