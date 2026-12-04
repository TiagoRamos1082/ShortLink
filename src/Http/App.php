<?php

namespace App\Http;

use Slim\App as SlimApp;
use Slim\Factory\AppFactory;

final class App
{
    public static function create(): SlimApp
    {
        $app = AppFactory::create();

        $app->addRoutingMiddleware();
        $app->addBodyParsingMiddleware();
        $app->addErrorMiddleware(false, true, true);

        return $app;
    }
}
