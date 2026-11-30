<?php

namespace App\Application\UserCases;

use App\Application\Repositories\IShortLinkRepository;


class DeleteShortLinkByCode
{
    private IShortLinkRepository $repository;
    
    public function __construct(IShortLinkRepository $repository){
        $this->repository = $repository;
    }

    public function exectute(string $code): void 
    {
        $this->repository->deleteByCode($code);

    }
}

?>