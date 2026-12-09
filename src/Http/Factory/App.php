<?php

namespace App\Http\Factory;

use App\Http\App as HttpApp;
use App\Http\Routes\ShortLink as ShortLinkRoutes;
use PDO;
use Slim\App as SlimApp;

final class App
{
    public static function create(?PDO $connection = null): SlimApp
    {
        $app = HttpApp::create();
        ShortLinkRoutes::register($app, ShortLinkController::create($connection));

        return $app;
    }
}
