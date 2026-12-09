<?php

namespace App\Infrastructure;

use App\Application\Repositories\IShortLinkRepository;
use App\Domain\ShortLink;
use App\Infrastructure\Database\Connection;
use PDO;   

class ShortLinkRepository implements IShortLinkRepository
{
    private PDO $connection;

    public function __construct(PDO $connection){
        $this->connection = $connection;
    } 

    public function save(ShortLink $shortlink): ShortLink
    {
        $sql = '
            INSERT INTO short_links (url)
             VALUES (:url)
             RETURNING id, code
        ';

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            'url'=>$shortlink->getLink()
        ]);

        $shortlinkcreated = $stmt->fetch();

        $id = $shortlinkcreated['id'];
        $code = $shortlinkcreated['code'];

        $shortlink->assignId($id);
        $shortlink->assignCode($code);

        return $shortlink;
    }   

    public function deleteByCode(string $code): void
    {
        $sql = '
            DELETE FROM short_links WHERE code = :code
        ';

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':code' => $code
        ]);
    }

    public function put(ShortLink $shortlink): ?ShortLink
    {
        $code = $shortlink->getCode();
        if ($code === null) {
            return null;
        }

        $sql = '
            UPDATE short_links
            SET url = :url
            WHERE code = :code
            RETURNING id, code, url
        ';

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([
            ':url' => $shortlink->getLink(),
            ':code' => $code,
        ]);

        $updated = $stmt->fetch();
        if (!$updated) {
            return null;
        }

        $updatedShortLink = new ShortLink($updated['url']);
        $updatedShortLink->assignId((int) $updated['id']);
        $updatedShortLink->assignCode(trim($updated['code']));

        return $updatedShortLink;
    }

    public function getByCode(string $code): ?ShortLink
    {
        $sql = '
            SELECT id, code, url
            FROM short_links
            WHERE code = :code
        ';

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':code' => $code]);

        $shortlinkFound = $stmt->fetch();
        if (!$shortlinkFound) {
            return null;
        }

        $shortlink = new ShortLink($shortlinkFound['url']);
        $shortlink->assignId((int) $shortlinkFound['id']);
        $shortlink->assignCode(trim($shortlinkFound['code']));

        return $shortlink;
    }

    /** @return ShortLink[] */
    public function listAll(): array
    {
        $sql = '
            SELECT id, code, url
            FROM short_links
            ORDER BY id ASC
        ';

        $stmt = $this->connection->query($sql);
        $rows = $stmt->fetchAll();

        $shortLinks = [];
        foreach ($rows as $row) {
            $shortLink = new ShortLink($row['url']);
            $shortLink->assignId((int) $row['id']);
            $shortLink->assignCode(trim($row['code']));
            $shortLinks[] = $shortLink;
        }

        return $shortLinks;
    }
    
}

?>
