<?php

namespace App\Http;

use App\Http\Routes\ShortLinkRoutes;

final class App
{
    public function __construct(private ShortLinkRoutes $routes)
    {
    }

    /**
     * Handle an HTTP request and return a small response description.
     * This method is also the seam used by route tests.
     */
    public function handle(string $method, string $uri, ?array $body = null): array
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $route = $this->routes->resolve(strtoupper($method), $path);

        if ($route === null) {
            return $this->json(['error' => 'Rota não encontrada'], 404);
        }

        $arguments = $route['params'];
        if ($route['expectsBody']) {
            $arguments[] = $body;
        }

        return ($route['handler'])(...$arguments);
    }

    public function run(): void
    {
        $rawBody = file_get_contents('php://input');
        $decodedBody = json_decode($rawBody ?: '', true);
        $body = json_last_error() === JSON_ERROR_NONE && is_array($decodedBody)
            ? $decodedBody
            : null;

        $response = $this->handle(
            $_SERVER['REQUEST_METHOD'] ?? 'GET',
            $_SERVER['REQUEST_URI'] ?? '/',
            $body
        );

        http_response_code($response['status']);
        foreach ($response['headers'] as $name => $value) {
            header($name . ': ' . $value);
        }

        echo $response['body'];
    }

    private function json(array $data, int $status): array
    {
        return [
            'status' => $status,
            'headers' => ['Content-Type' => 'application/json; charset=utf-8'],
            'body' => json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];
    }
}
