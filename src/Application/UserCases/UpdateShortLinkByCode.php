<?php

namespace App\Application\UserCases;

use App\Application\Repositories\IShortLinkRepository;
use App\Domain\ShortLink;

class UpdateShortLinkByCode
{
    private IShortLinkRepository $repository;

    public function __construct(IShortLinkRepository $repository)
    {
        $this->repository = $repository;
    }

    public function execute(string $code, string $url): ?ShortLink
    {
        $shortLink = new ShortLink($url);
        $shortLink->assignCode($code);

        return $this->repository->put($shortLink);
    }
}
