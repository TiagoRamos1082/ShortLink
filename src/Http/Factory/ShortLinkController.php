<?php

namespace App\Http\Factory;

use App\Application\UserCases\CreateShortLink;
use App\Application\UserCases\DeleteShortLinkByCode;
use App\Application\UserCases\GetByCodeShortLink;
use App\Application\UserCases\ListShortLink;
use App\Application\UserCases\UpdateShortLinkByCode;
use App\Http\Controllers\ShortLinkController as Controller;
use App\Infrastructure\Database\Connection;
use App\Infrastructure\ShortLinkRepository;
use PDO;

final class ShortLinkController
{
    public static function create(?PDO $connection = null): Controller
    {
        $repository = new ShortLinkRepository($connection ?? Connection::create());

        return new Controller(
            new CreateShortLink($repository),
            new GetByCodeShortLink($repository),
            new ListShortLink($repository),
            new UpdateShortLinkByCode($repository),
            new DeleteShortLinkByCode($repository),
        );
    }
}
