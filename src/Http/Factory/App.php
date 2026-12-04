<?php

namespace App\Http\Factory;

use App\Http\App as HttpApp;
use Slim\App as SlimApp;

final class App
{
    public static function create(): SlimApp
    {
        return HttpApp::create();
    }
}
