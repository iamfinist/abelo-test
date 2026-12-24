<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final readonly class ArticleViewRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function registerView(int $articleId, string $visitorUuid): void
    {
        $query = $this->pdo->prepare(
            'INSERT IGNORE INTO article_views (visitor_uuid, article_id)
             SELECT :visitor_uuid, id FROM article WHERE id = :article_id'
        );
        $query->bindValue(':visitor_uuid', $visitorUuid);
        $query->bindValue(':article_id', $articleId, PDO::PARAM_INT);
        $query->execute();
    }
}
