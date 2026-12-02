<?php

namespace Tests\Application\UserCases;

use App\Application\Repositories\IShortLinkRepository;
use App\Application\UserCases\GetByCodeShortLink;
use App\Domain\ShortLink;
use PHPUnit\Framework\TestCase;

class GetByCodeShortLinkTest extends TestCase
{
    public function testShouldReturnShortLinkFoundByCode(): void
    {
        $shortLink = new ShortLink('https://google.com');
        $shortLink->assignId(1);
        $shortLink->assignCode('abc12345');

        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('getByCode')
            ->with('abc12345')
            ->willReturn($shortLink);

        $useCase = new GetByCodeShortLink($repository);

        $this->assertSame($shortLink, $useCase->execute('abc12345'));
    }

    public function testShouldReturnNullWhenCodeIsNotFound(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('getByCode')
            ->with('missing1')
            ->willReturn(null);

        $useCase = new GetByCodeShortLink($repository);

        $this->assertNull($useCase->execute('missing1'));
    }
}
