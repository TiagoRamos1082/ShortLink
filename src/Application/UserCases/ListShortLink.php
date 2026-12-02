<?php

namespace App\Application\UserCases;

use App\Application\Repositories\IShortLinkRepository;
use App\Domain\ShortLink;

class ListShortLink
{
    private IShortLinkRepository $repository;

    public function __construct(IShortLinkRepository $repository)
    {
        $this->repository = $repository;
    }

    /** @return ShortLink[] */
    public function execute(): array
    {
        return $this->repository->listAll();
    }
}
