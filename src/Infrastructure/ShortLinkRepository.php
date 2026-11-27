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

    public function deleteById(int $id): void
    {}

    public function put(ShortLink $shortlink): ?ShortLink
    {}

    public function getById(int $id): ?ShortLink
    {}
    
}

?>