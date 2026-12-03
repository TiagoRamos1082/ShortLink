<?php

namespace App\Http\Controllers;

use App\Application\UserCases\CreateShortLink;
use App\Application\UserCases\DeleteShortLinkByCode;
use App\Application\UserCases\GetByCodeShortLink;
use App\Application\UserCases\ListShortLink;
use App\Application\UserCases\UpdateShortLinkByCode;
use App\Domain\ShortLink;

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

    public function create(?array $body): array
    {
        $url = $this->validUrl($body);
        if ($url === null) {
            return $this->json(['error' => 'Campo url obrigatório ou inválido'], 400);
        }

        $shortLink = $this->createShortLink->execute($url);

        return $this->json($this->serialize($shortLink), 201);
    }

    public function index(): array
    {
        $links = array_map(
            fn (ShortLink $shortLink): array => $this->serialize($shortLink),
            $this->listShortLink->execute()
        );

        return $this->json($links, 200);
    }

    public function show(string $code): array
    {
        $shortLink = $this->getByCodeShortLink->execute($code);
        if ($shortLink === null) {
            return $this->json(['error' => 'Link não encontrado'], 404);
        }

        return $this->json($this->serialize($shortLink), 200);
    }

    public function redirect(string $code): array
    {
        $shortLink = $this->getByCodeShortLink->execute($code);
        if ($shortLink === null) {
            return $this->json(['error' => 'Link não encontrado'], 404);
        }

        return [
            'status' => 302,
            'headers' => ['Location' => $shortLink->getLink()],
            'body' => '',
        ];
    }

    public function update(string $code, ?array $body): array
    {
        $url = $this->validUrl($body);
        if ($url === null) {
            return $this->json(['error' => 'Campo url obrigatório ou inválido'], 400);
        }

        $shortLink = $this->updateShortLinkByCode->execute($code, $url);
        if ($shortLink === null) {
            return $this->json(['error' => 'Link não encontrado'], 404);
        }

        return $this->json($this->serialize($shortLink), 200);
    }

    public function delete(string $code): array
    {
        $this->deleteShortLinkByCode->execute($code);

        return ['status' => 204, 'headers' => [], 'body' => ''];
    }

    private function validUrl(?array $body): ?string
    {
        $url = $body['url'] ?? null;
        if (!is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return null;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true) ? $url : null;
    }

    private function serialize(ShortLink $shortLink): array
    {
        return [
            'code' => $shortLink->getCode(),
            'url' => $shortLink->getLink(),
        ];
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
