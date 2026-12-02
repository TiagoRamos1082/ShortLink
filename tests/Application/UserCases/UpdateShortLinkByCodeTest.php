<?php

namespace Tests\Application\UserCases;

use App\Application\Repositories\IShortLinkRepository;
use App\Application\UserCases\UpdateShortLinkByCode;
use App\Domain\ShortLink;
use PHPUnit\Framework\TestCase;

class UpdateShortLinkByCodeTest extends TestCase
{
    public function testShouldUpdateUrlAndReturnShortLinkWithSameCode(): void
    {
        $updatedShortLink = new ShortLink('https://new.example.com');
        $updatedShortLink->assignId(1);
        $updatedShortLink->assignCode('abc12345');

        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('put')
            ->with($this->callback(function (ShortLink $shortLink): bool {
                return $shortLink->getCode() === 'abc12345'
                    && $shortLink->getLink() === 'https://new.example.com';
            }))
            ->willReturn($updatedShortLink);

        $useCase = new UpdateShortLinkByCode($repository);

        $result = $useCase->execute('abc12345', 'https://new.example.com');

        $this->assertSame($updatedShortLink, $result);
        $this->assertSame('abc12345', $result->getCode());
        $this->assertSame('https://new.example.com', $result->getLink());
    }

    public function testShouldReturnNullWhenCodeDoesNotExist(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('put')
            ->willReturn(null);

        $useCase = new UpdateShortLinkByCode($repository);

        $this->assertNull($useCase->execute('missing1', 'https://new.example.com'));
    }
}
