<?php

namespace App\Infrastructure;

use App\Domain\ShortLink;
use App\Infrastructure\Database\Connection;
use PDO;   

class ShortLinkRepository 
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
    {}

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
    
}

?>
