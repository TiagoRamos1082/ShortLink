<?php

namespace Tests\Application\UserCases;

use App\Application\Repositories\IShortLinkRepository;
use App\Application\UserCases\ListShortLink;
use App\Domain\ShortLink;
use PHPUnit\Framework\TestCase;

class ListShortLinkTest extends TestCase
{
    public function testShouldReturnAllShortLinksFromRepository(): void
    {
        $shortLinks = [
            new ShortLink('https://one.example.com'),
            new ShortLink('https://two.example.com'),
        ];

        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('listAll')
            ->willReturn($shortLinks);

        $useCase = new ListShortLink($repository);

        $this->assertSame($shortLinks, $useCase->execute());
    }

    public function testShouldReturnEmptyArrayWhenRepositoryHasNoShortLinks(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('listAll')
            ->willReturn([]);

        $useCase = new ListShortLink($repository);

        $this->assertSame([], $useCase->execute());
    }
}
