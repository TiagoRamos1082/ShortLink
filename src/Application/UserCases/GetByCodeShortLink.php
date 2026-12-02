<?php

namespace App\Application\UserCases;

use App\Application\Repositories\IShortLinkRepository;
use App\Domain\ShortLink;

class GetByCodeShortLink 
{
    private IShortLinkRepository $repository;

    public function __construct(IShortLinkRepository $repository){
        $this->repository = $repository;
    }

    public function execute(string $code): ?ShortLink
    {
        $shortlink = $this->repository->getByCode($code);

        return $shortlink;
    }
}

?>