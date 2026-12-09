<?php

namespace Tests\Http\Controllers;

use App\Application\Repositories\IShortLinkRepository;
use App\Domain\ShortLink;
use App\Http\App as HttpApp;
use App\Http\Controllers\ShortLinkController;
use App\Http\Routes\ShortLink as ShortLinkRoutes;
use PHPUnit\Framework\TestCase;
use Slim\Psr7\Factory\ServerRequestFactory;

class ShortLinkControllerTest extends TestCase
{
    public function testCreateReturnsCreatedShortLink(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())->method('save')->willReturnCallback(
            static function (ShortLink $link): ShortLink {
                $link->assignId(1);
                $link->assignCode('abc12345');

                return $link;
            },
        );

        $response = $this->dispatch('POST', 'http://short.test/', ['url' => 'https://destination.test'], $repository);

        $this->assertSame(201, $response->getStatusCode());
        $this->assertSame([
            'linkcurto' => 'http://short.test/abc12345',
            'code' => 'abc12345',
            'url' => 'https://destination.test',
        ], json_decode((string) $response->getBody(), true));
    }

    public function testCreateRejectsMissingUrl(): void
    {
        $response = $this->dispatch('POST', 'http://short.test/', [], $this->createStub(IShortLinkRepository::class));

        $this->assertSame(400, $response->getStatusCode());
    }

    public function testRedirectSendsLocationHeader(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())->method('getByCode')
            ->with('abc12345')->willReturn($this->shortLink('https://destination.test', 'abc12345'));

        $response = $this->dispatch('GET', 'http://short.test/abc12345', null, $repository);

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame('https://destination.test', $response->getHeaderLine('Location'));
    }

    public function testRedirectReturnsNotFoundForUnknownCode(): void
    {
        $repository = $this->createStub(IShortLinkRepository::class);
        $repository->method('getByCode')->willReturn(null);

        $response = $this->dispatch('GET', 'http://short.test/missing', null, $repository);

        $this->assertSame(404, $response->getStatusCode());
    }

    public function testShowReturnsLinkDetailsAsJson(): void
    {
        $repository = $this->createStub(IShortLinkRepository::class);
        $repository->method('getByCode')->willReturn($this->shortLink('https://destination.test', 'abc12345'));

        $response = $this->dispatch('GET', 'http://short.test/view/abc12345', null, $repository);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('http://short.test/abc12345', json_decode((string) $response->getBody(), true)['linkcurto']);
    }

    public function testListReturnsEmptyJsonArrayWhenThereAreNoLinks(): void
    {
        $repository = $this->createStub(IShortLinkRepository::class);
        $repository->method('listAll')->willReturn([]);

        $response = $this->dispatch('GET', 'http://short.test/view/', null, $repository);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame([], json_decode((string) $response->getBody(), true));
    }

    public function testUpdateReturnsUpdatedLink(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())->method('put')
            ->willReturn($this->shortLink('https://new-destination.test', 'abc12345'));

        $response = $this->dispatch('PUT', 'http://short.test/abc12345', ['url' => 'https://new-destination.test'], $repository);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('https://new-destination.test', json_decode((string) $response->getBody(), true)['url']);
    }

    public function testUpdateRejectsMissingUrl(): void
    {
        $response = $this->dispatch('PUT', 'http://short.test/abc12345', [], $this->createStub(IShortLinkRepository::class));

        $this->assertSame(400, $response->getStatusCode());
    }

    public function testUpdateReturnsNotFoundForUnknownCode(): void
    {
        $repository = $this->createStub(IShortLinkRepository::class);
        $repository->method('put')->willReturn(null);

        $response = $this->dispatch('PUT', 'http://short.test/abc12345', ['url' => 'https://destination.test'], $repository);

        $this->assertSame(404, $response->getStatusCode());
    }

    public function testDeleteReturnsNoContent(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())->method('deleteByCode')->with('abc12345');

        $response = $this->dispatch('DELETE', 'http://short.test/abc12345', null, $repository);

        $this->assertSame(204, $response->getStatusCode());
        $this->assertSame('', (string) $response->getBody());
    }

    private function dispatch(string $method, string $uri, ?array $body, IShortLinkRepository $repository)
    {
        $controller = new ShortLinkController(
            new \App\Application\UserCases\CreateShortLink($repository),
            new \App\Application\UserCases\GetByCodeShortLink($repository),
            new \App\Application\UserCases\ListShortLink($repository),
            new \App\Application\UserCases\UpdateShortLinkByCode($repository),
            new \App\Application\UserCases\DeleteShortLinkByCode($repository),
        );

        $app = HttpApp::create();
        ShortLinkRoutes::register($app, $controller);

        $request = (new ServerRequestFactory())->createServerRequest($method, $uri);
        if ($body !== null) {
            $request = $request->withParsedBody($body);
        }

        return $app->handle($request);
    }

    private function shortLink(string $url, string $code): ShortLink
    {
        $shortLink = new ShortLink($url);
        $shortLink->assignId(1);
        $shortLink->assignCode($code);

        return $shortLink;
    }
}
