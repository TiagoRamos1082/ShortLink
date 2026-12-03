<?php

namespace App\Http\Factory;

use App\Application\UserCases\CreateShortLink;
use App\Application\UserCases\DeleteShortLinkByCode;
use App\Application\UserCases\GetByCodeShortLink;
use App\Application\UserCases\ListShortLink;
use App\Application\UserCases\UpdateShortLinkByCode;
use App\Http\App as HttpApp;
use App\Http\Controllers\ShortLinkController;
use App\Http\Routes\ShortLinkRoutes;
use App\Infrastructure\Database\Connection;
use App\Infrastructure\ShortLinkRepository;

final class App
{
    public static function create(): HttpApp
    {
        $repository = new ShortLinkRepository(Connection::create());

        $controller = new ShortLinkController(
            new CreateShortLink($repository),
            new GetByCodeShortLink($repository),
            new ListShortLink($repository),
            new UpdateShortLinkByCode($repository),
            new DeleteShortLinkByCode($repository),
        );

        return new HttpApp(new ShortLinkRoutes($controller));
    }
}
