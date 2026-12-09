<?php

namespace App\Http\Routes;

use App\Http\Controllers\ShortLinkController;
use Slim\App;

final class ShortLink
{
    public static function register(App $app, ShortLinkController $controller): void
    {
        $app->post('/', [$controller, 'create']);
        $app->get('/view/', [$controller, 'list']);
        $app->get('/view/{code}', [$controller, 'show']);
        $app->put('/{code}', [$controller, 'update']);
        $app->delete('/{code}', [$controller, 'delete']);
        $app->get('/{code}', [$controller, 'redirect']);
    }
}
