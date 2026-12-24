<?php

declare(strict_types=1);

final readonly class ArticleRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findById(int $id): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT a.id, a.name, a.description, a.`text`, a.image, a.published_at,
                    (SELECT COUNT(*) FROM article_views av WHERE av.article_id = a.id) AS views
             FROM article a
             WHERE a.id = :id'
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        $article = $query->fetch(PDO::FETCH_ASSOC);

        if ($article === false) {
            return null;
        }

        $article['id'] = (int) $article['id'];
        $article['views'] = (int) $article['views'];

        return $article;
    }

    public function findCategoriesByArticleId(int $id): array
    {
        $query = $this->pdo->prepare(
            'SELECT c.id, c.name
             FROM category c
             INNER JOIN article_category ac ON ac.category_id = c.id
             WHERE ac.article_id = :id
             ORDER BY c.id'
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();

        return array_map(
            static fn(array $row): array => ['id' => (int) $row['id'], 'name' => $row['name']],
            $query->fetchAll(PDO::FETCH_ASSOC),
        );
    }

    public function getSimilarArticles(int $articleId, int $limit): array
    {
        $query = $this->pdo->prepare(
            'SELECT a.id, a.name, a.description, a.image, a.published_at
             FROM article a
             INNER JOIN article_category ac ON ac.article_id = a.id
             WHERE ac.category_id IN (
                 SELECT category_id FROM article_category WHERE article_id = :article_id
             )
             AND a.id <> :excluded_article_id
             GROUP BY a.id
             ORDER BY a.published_at DESC
             LIMIT :limit'
        );
        $query->bindValue(':article_id', $articleId, PDO::PARAM_INT);
        $query->bindValue(':excluded_article_id', $articleId, PDO::PARAM_INT);
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->execute();

        return array_map(
            static fn(array $row): array => [
                'id' => (int) $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'image' => $row['image'],
                'published_at' => $row['published_at'],
            ],
            $query->fetchAll(PDO::FETCH_ASSOC),
        );
    }
}
