<?php

namespace Tests\Application\UserCases;

use App\Application\Repositories\IShortLinkRepository;
use App\Application\UserCases\DeleteShortLinkByCode;
use PHPUnit\Framework\TestCase;

class DeleteShortLinkByCodeTest extends TestCase
{
    public function testShouldDeleteShortLinkByCode(): void
    {
        $repository = $this->createMock(IShortLinkRepository::class);
        $repository->expects($this->once())
            ->method('deleteByCode')
            ->with('abc12345');

        $useCase = new DeleteShortLinkByCode($repository);

        $useCase->execute('abc12345');
        $this->assertTrue(true);
    }
}
