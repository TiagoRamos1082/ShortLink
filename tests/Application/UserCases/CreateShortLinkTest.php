<?php

namespace Tests\Application\UserCases;

use App\Application\Repositories\IShortLinkRepository;
use App\Application\UserCases\CreateShortLink;
use App\Domain\ShortLink;
use PHPUnit\Framework\TestCase;

class CreateShortLinkTest extends TestCase
{
    public function testShouldSaveAndReturnCreatedShortLink(): void
    {
        $savedShortLink = null;
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('save')
            ->with($this->callback(function (ShortLink $shortLink): bool {
                return $shortLink->getLink() === 'https://example.com';
            }))
            ->willReturnCallback(function (ShortLink $shortLink) use (&$savedShortLink): ShortLink {
                $shortLink->assignId(1);
                $shortLink->assignCode('abc12345');
                $savedShortLink = $shortLink;

                return $shortLink;
            });

        $useCase = new CreateShortLink($repository);

        $result = $useCase->execute('https://example.com');

        $this->assertSame($savedShortLink, $result);
        $this->assertSame('https://example.com', $result->getLink());
        $this->assertSame(1, $result->getId());
        $this->assertSame('abc12345', $result->getCode());
    }
}
