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

    public function testShouldGetShortLinkByCode(): void
    {
        $pdo = $this->createMock(PDO::class);
        $statement = $this->createMock(PDOStatement::class);
        $pdo->expects($this->once())->method('prepare')->willReturn($statement);
        $statement->expects($this->once())
            ->method('execute')
            ->with([':code' => 'abc12345']);
        $statement->expects($this->once())->method('fetch')->willReturn([
            'id' => '1',
            'code' => 'abc12345',
            'url' => 'https://google.com',
        ]);

        $repository = new ShortLinkRepository($pdo);
        $result = $repository->getByCode('abc12345');

        $this->assertInstanceOf(ShortLink::class, $result);
        $this->assertSame(1, $result->getId());
        $this->assertSame('abc12345', $result->getCode());
        $this->assertSame('https://google.com', $result->getLink());
    }

    public function testShouldReturnNullWhenCodeDoesNotExist(): void
    {
        $pdo = $this->createMock(PDO::class);
        $statement = $this->createMock(PDOStatement::class);
        $pdo->expects($this->once())->method('prepare')->willReturn($statement);
        $statement->expects($this->once())
            ->method('execute')
            ->with([':code' => 'missing1']);
        $statement->expects($this->once())->method('fetch')->willReturn(false);

        $repository = new ShortLinkRepository($pdo);

        $this->assertNull($repository->getByCode('missing1'));
    }

    public function testShouldUpdateShortLinkUrlByCodeAndKeepTheCode(): void
    {
        $pdo = $this->createMock(PDO::class);
        $statement = $this->createMock(PDOStatement::class);
        $shortLink = new ShortLink('https://new.example.com');
        $shortLink->assignCode('abc12345');

        $pdo->expects($this->once())->method('prepare')->willReturn($statement);
        $statement->expects($this->once())
            ->method('execute')
            ->with([
                ':url' => 'https://new.example.com',
                ':code' => 'abc12345',
            ]);
        $statement->expects($this->once())->method('fetch')->willReturn([
            'id' => '1',
            'code' => 'abc12345',
            'url' => 'https://new.example.com',
        ]);

        $repository = new ShortLinkRepository($pdo);
        $result = $repository->put($shortLink);

        $this->assertInstanceOf(ShortLink::class, $result);
        $this->assertSame(1, $result->getId());
        $this->assertSame('abc12345', $result->getCode());
        $this->assertSame('https://new.example.com', $result->getLink());
    }

    public function testShouldReturnNullWhenUpdatingUnknownCode(): void
    {
        $pdo = $this->createMock(PDO::class);
        $statement = $this->createMock(PDOStatement::class);
        $shortLink = new ShortLink('https://new.example.com');
        $shortLink->assignCode('missing1');

        $pdo->expects($this->once())->method('prepare')->willReturn($statement);
        $statement->expects($this->once())
            ->method('execute')
            ->with([
                ':url' => 'https://new.example.com',
                ':code' => 'missing1',
            ]);
        $statement->expects($this->once())->method('fetch')->willReturn(false);

        $repository = new ShortLinkRepository($pdo);

        $this->assertNull($repository->put($shortLink));
    }

    public function testShouldListShortLinksOrderedById(): void
    {
        $pdo = $this->createMock(PDO::class);
        $statement = $this->createMock(PDOStatement::class);
        $pdo->expects($this->once())
            ->method('query')
            ->with($this->stringContains('ORDER BY id ASC'))
            ->willReturn($statement);
        $statement->expects($this->once())->method('fetchAll')->willReturn([
            ['id' => '1', 'code' => 'abc12345', 'url' => 'https://one.example.com'],
            ['id' => '2', 'code' => 'def67890', 'url' => 'https://two.example.com'],
        ]);

        $repository = new ShortLinkRepository($pdo);
        $result = $repository->listAll();

        $this->assertCount(2, $result);
        $this->assertSame(1, $result[0]->getId());
        $this->assertSame('abc12345', $result[0]->getCode());
        $this->assertSame('https://one.example.com', $result[0]->getLink());
        $this->assertSame(2, $result[1]->getId());
        $this->assertSame('def67890', $result[1]->getCode());
        $this->assertSame('https://two.example.com', $result[1]->getLink());
    }

    public function testShouldReturnEmptyArrayWhenNoShortLinksExist(): void
    {
        $pdo = $this->createMock(PDO::class);
        $statement = $this->createMock(PDOStatement::class);
        $pdo->expects($this->once())
            ->method('query')
            ->with($this->stringContains('ORDER BY id ASC'))
            ->willReturn($statement);
        $statement->expects($this->once())->method('fetchAll')->willReturn([]);

        $repository = new ShortLinkRepository($pdo);

        $this->assertSame([], $repository->listAll());
    }
}
