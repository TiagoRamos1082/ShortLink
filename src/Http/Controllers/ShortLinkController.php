<?php

namespace App\Http\Controllers;

use App\Application\UserCases\CreateShortLink;
use App\Application\UserCases\DeleteShortLinkByCode;
use App\Application\UserCases\GetByCodeShortLink;
use App\Application\UserCases\ListShortLink;
use App\Application\UserCases\UpdateShortLinkByCode;
use App\Domain\ShortLink;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class ShortLinkController
{
    public function __construct(
        private CreateShortLink $createShortLink,
        private GetByCodeShortLink $getByCodeShortLink,
        private ListShortLink $listShortLink,
        private UpdateShortLinkByCode $updateShortLinkByCode,
        private DeleteShortLinkByCode $deleteShortLinkByCode,
    ) {
    }

    public function create(Request $request, Response $response): Response
    {
        $body = $request->getParsedBody();
        $url = is_array($body) ? ($body['url'] ?? null) : null;

        if (!is_string($url) || trim($url) === '') {
            return $this->json($response, ['error' => 'O campo "url" é obrigatório.'], 400);
        }

        $shortLink = $this->createShortLink->execute($url);

        return $this->json($response, $this->serialize($shortLink, $request), 201);
    }

    public function redirect(Request $request, Response $response, array $args): Response
    {
        $shortLink = $this->getByCodeShortLink->execute($args['code']);
        if ($shortLink === null) {
            return $this->json($response, ['error' => 'Link não encontrado.'], 404);
        }

        return $response->withHeader('Location', $shortLink->getLink())->withStatus(302);
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $shortLink = $this->getByCodeShortLink->execute($args['code']);
        if ($shortLink === null) {
            return $this->json($response, ['error' => 'Link não encontrado.'], 404);
        }

        return $this->json($response, $this->serialize($shortLink, $request));
    }

    public function list(Request $request, Response $response): Response
    {
        $links = array_map(
            fn (ShortLink $shortLink): array => $this->serialize($shortLink, $request),
            $this->listShortLink->execute(),
        );

        return $this->json($response, $links);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $body = $request->getParsedBody();
        $url = is_array($body) ? ($body['url'] ?? null) : null;

        if (!is_string($url) || trim($url) === '') {
            return $this->json($response, ['error' => 'O campo "url" é obrigatório.'], 400);
        }

        $shortLink = $this->updateShortLinkByCode->execute($args['code'], $url);
        if ($shortLink === null) {
            return $this->json($response, ['error' => 'Link não encontrado.'], 404);
        }

        return $this->json($response, $this->serialize($shortLink, $request));
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $this->deleteShortLinkByCode->execute($args['code']);

        return $response->withStatus(204);
    }

    private function serialize(ShortLink $shortLink, Request $request): array
    {
        $uri = $request->getUri();
        $baseUrl = $uri->getScheme() . '://' . $uri->getAuthority();

        return [
            'linkcurto' => $baseUrl . '/' . $shortLink->getCode(),
            'code' => $shortLink->getCode(),
            'url' => $shortLink->getLink(),
        ];
    }

    private function json(Response $response, array $data, int $status = 200): Response
    {
        $response->getBody()->write((string) json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return $response->withHeader('Content-Type', 'application/json')->withStatus($status);
    }
}
