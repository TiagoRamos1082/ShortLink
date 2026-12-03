<?php

namespace Tests\Http;

use App\Application\Repositories\IShortLinkRepository;
use App\Domain\ShortLink;
use App\Http\Controllers\ShortLinkController;
use App\Http\Factory\App as AppFactory;
use App\Http\App;
use App\Http\Routes\ShortLinkRoutes;
use App\Application\UserCases\CreateShortLink;
use App\Application\UserCases\DeleteShortLinkByCode;
use App\Application\UserCases\GetByCodeShortLink;
use App\Application\UserCases\ListShortLink;
use App\Application\UserCases\UpdateShortLinkByCode;
use PHPUnit\Framework\TestCase;

class ShortLinkHttpTest extends TestCase
{
    public function testPostRootCreatesLinkAndReturns201(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('save')
            ->willReturnCallback(function (ShortLink $link): ShortLink {
                $link->assignId(1);
                $link->assignCode('abc12345');
                return $link;
            });

        $response = $this->app($repository)->handle(
            'POST',
            '/',
            ['url' => 'https://example.com']
        );

        $this->assertSame(201, $response['status']);
        $this->assertSame(
            ['code' => 'abc12345', 'url' => 'https://example.com'],
            json_decode($response['body'], true)
        );
    }

    public function testPostRootRejectsMissingOrInvalidUrl(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->never())->method('save');

        $response = $this->app($repository)->handle('POST', '/', ['url' => 'not a URL']);

        $this->assertSame(400, $response['status']);
    }

    public function testGetViewListsLinksBeforeMatchingGenericCodeRoute(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())->method('listAll')->willReturn([]);

        $response = $this->app($repository)->handle('GET', '/view');

        $this->assertSame(200, $response['status']);
        $this->assertSame([], json_decode($response['body'], true));
    }

    public function testGetViewCodeReturnsDetails(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('getByCode')
            ->with('abc12345')
            ->willReturn($this->shortLink());

        $response = $this->app($repository)->handle('GET', '/view/abc12345');

        $this->assertSame(200, $response['status']);
        $this->assertSame(
            ['code' => 'abc12345', 'url' => 'https://example.com'],
            json_decode($response['body'], true)
        );
    }

    public function testGetViewCodeReturns404WhenCodeDoesNotExist(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('getByCode')
            ->with('missing1')
            ->willReturn(null);

        $response = $this->app($repository)->handle('GET', '/view/missing1');

        $this->assertSame(404, $response['status']);
    }

    public function testGetCodeRedirectsToOriginalUrl(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('getByCode')
            ->with('abc12345')
            ->willReturn($this->shortLink());

        $response = $this->app($repository)->handle('GET', '/abc12345');

        $this->assertSame(302, $response['status']);
        $this->assertSame('https://example.com', $response['headers']['Location']);
        $this->assertSame('', $response['body']);
    }

    public function testPutCodeUpdatesUrlAndReturns200(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('put')
            ->with($this->callback(
                fn (ShortLink $link): bool =>
                    $link->getCode() === 'abc12345'
                    && $link->getLink() === 'https://updated.example.com'
            ))
            ->willReturn($this->shortLink('https://updated.example.com'));

        $response = $this->app($repository)->handle(
            'PUT',
            '/abc12345',
            ['url' => 'https://updated.example.com']
        );

        $this->assertSame(200, $response['status']);
        $this->assertSame(
            ['code' => 'abc12345', 'url' => 'https://updated.example.com'],
            json_decode($response['body'], true)
        );
    }

    public function testPutCodeReturns404WhenCodeDoesNotExist(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())->method('put')->willReturn(null);

        $response = $this->app($repository)->handle(
            'PUT',
            '/missing1',
            ['url' => 'https://example.com']
        );

        $this->assertSame(404, $response['status']);
    }

    public function testDeleteCodeReturns204(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('deleteByCode')
            ->with('abc12345');

        $response = $this->app($repository)->handle('DELETE', '/abc12345');

        $this->assertSame(204, $response['status']);
        $this->assertSame('', $response['body']);
    }

    public function testUnknownRouteReturns404(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);

        $response = $this->app($repository)->handle('GET', '/unknown/path');

        $this->assertSame(404, $response['status']);
    }

    private function app(IShortLinkRepository $repository): App
    {
        $controller = new ShortLinkController(
            new CreateShortLink($repository),
            new GetByCodeShortLink($repository),
            new ListShortLink($repository),
            new UpdateShortLinkByCode($repository),
            new DeleteShortLinkByCode($repository),
        );

        return new App(new ShortLinkRoutes($controller));
    }

    private function shortLink(string $url = 'https://example.com'): ShortLink
    {
        $shortLink = new ShortLink($url);
        $shortLink->assignId(1);
        $shortLink->assignCode('abc12345');
        return $shortLink;
    }
}
