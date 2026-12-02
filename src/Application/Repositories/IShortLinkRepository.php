<?php

namespace App\Application\Repositories;

use App\Domain\ShortLink;

interface IShortLinkRepository
{
    public function save(ShortLink $shortlink): ShortLink;

    public function deleteByCode(string $code): void;

    public function put(ShortLink $shortlink): ?ShortLink;

    public function getByCode(string $code): ?ShortLink;

    /** @return ShortLink[] */
    public function listAll(): array;
}

?>
