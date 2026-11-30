<?php

namespace Tests\Infrastructure;

use App\Domain\ShortLink;
use App\Infrastructure\ShortLinkRepository;
use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;

class ShortLinkRepositoryTest extends TestCase
{
    public function testShouldSaveShortLink(): void
    {
        // Arrange

        $pdo = $this->createMock(PDO::class);

        $statement = $this->createMock(PDOStatement::class);

        $shortLink = new ShortLink('https://google.com');

        $pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($statement);

        $statement->expects($this->once())
            ->method('execute')
            ->with([
                'url' => 'https://google.com'
            ]);

        $statement->expects($this->once())
            ->method('fetch')
            ->willReturn([
                'id' => 1,
                'code' => 'abc123'
            ]);

        $repository = new ShortLinkRepository($pdo);

        // Act

        $result = $repository->save($shortLink);

        // Assert

        $this->assertInstanceOf(ShortLink::class, $result);

        $this->assertEquals(1, $result->getId());

        $this->assertEquals('abc123', $result->getCode());
    }

    public function testShouldDeleteShortLinkByCode(): void
    {
        // Arrange

        $pdo = $this->createMock(PDO::class);

        $statement = $this->createMock(PDOStatement::class);

        $pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($statement);

        $statement->expects($this->once())
            ->method('execute')
            ->with([
                ':code' => 'abc123'
            ]);

        $repository = new ShortLinkRepository($pdo);

        // Act

        $repository->deleteByCode('abc123');

        // Assert

        $this->assertTrue(true);
    }
}