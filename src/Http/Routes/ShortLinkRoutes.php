<?php

namespace App\Http\Routes;

use App\Http\Controllers\ShortLinkController;

final class ShortLinkRoutes
{
    public function __construct(private ShortLinkController $controller)
    {
    }

    /**
     * Resolve a method and path to a controller action.
     *
     * @return array{handler: callable, params: array, expectsBody: bool}|null
     */
    public function resolve(string $method, string $path): ?array
    {
        $path = $path === '/' ? '/' : rtrim($path, '/');

        return match (strtoupper($method)) {
            'GET' => $this->get($path),
            'POST' => $this->post($path),
            'PUT' => $this->put($path),
            'DELETE' => $this->delete($path),
            default => null,
        };
    }

    private function get(string $path): ?array
    {
        // Fixed /view routes must be checked before the generic /{code} route.
        if ($path === '/view') {
            return $this->route([$this->controller, 'index']);
        }

        if (preg_match('#^/view/([^/]+)$#', $path, $matches) === 1) {
            return $this->route([$this->controller, 'show'], [rawurldecode($matches[1])]);
        }

        if (preg_match('#^/([^/]+)$#', $path, $matches) === 1) {
            return $this->route([$this->controller, 'redirect'], [rawurldecode($matches[1])]);
        }

        return null;
    }

    private function post(string $path): ?array
    {
        return $path === '/' ? $this->route([$this->controller, 'create'], [], true) : null;
    }

    private function put(string $path): ?array
    {
        if (preg_match('#^/([^/]+)$#', $path, $matches) !== 1) {
            return null;
        }

        return $this->route([$this->controller, 'update'], [rawurldecode($matches[1])], true);
    }

    private function delete(string $path): ?array
    {
        if (preg_match('#^/([^/]+)$#', $path, $matches) !== 1) {
            return null;
        }

        return $this->route([$this->controller, 'delete'], [rawurldecode($matches[1])]);
    }

    private function route(callable $handler, array $params = [], bool $expectsBody = false): array
    {
        return [
            'handler' => $handler,
            'params' => $params,
            'expectsBody' => $expectsBody,
        ];
    }
}
