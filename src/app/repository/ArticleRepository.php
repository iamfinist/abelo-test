<?php

declare(strict_types=1);

namespace App\Repository;

use PDO;

final readonly class ArticleRepository
{
    private const int MAX_LIMIT = 100;
    private const int SIMILAR_ARTICLES = 3;

    private const array SORTS = [
        'date' => 'a.published_at DESC',
        'views' => 'views DESC, a.published_at DESC',
    ];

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

    public function findByCategoryId(int $categoryId, string $sort, int $limit, int $offset): array
    {
        $orderBy = self::SORTS[$sort] ?? self::SORTS['date'];
        $limit = min($limit, self::MAX_LIMIT);
        $offset = max(0, $offset);

        $query = $this->pdo->prepare(
            "SELECT a.id, a.name, a.description, a.image, a.published_at,
                    (SELECT COUNT(*) FROM article_views av WHERE av.article_id = a.id) AS views
             FROM article a
             INNER JOIN article_category ac ON ac.article_id = a.id
             WHERE ac.category_id = :category_id
             ORDER BY $orderBy
             LIMIT :limit OFFSET :offset"
        );
        $query->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->bindValue(':offset', $offset, PDO::PARAM_INT);
        $query->execute();

        return array_map(
            static fn(array $row): array => [
                'id' => (int) $row['id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'image' => $row['image'],
                'published_at' => $row['published_at'],
                'views' => (int) $row['views'],
            ],
            $query->fetchAll(PDO::FETCH_ASSOC),
        );
    }

    public function getSimilarArticles(int $articleId): array
    {
        $limit = self::SIMILAR_ARTICLES;

        $query = $this->pdo->prepare(
            "SELECT a.id, a.name, a.description, a.image, a.published_at
             FROM article a
             INNER JOIN article_category ac ON ac.article_id = a.id
             WHERE ac.category_id IN (
                 SELECT category_id FROM article_category WHERE article_id = :article_id
             )
             AND a.id <> :excluded_article_id
             GROUP BY a.id
             ORDER BY a.published_at DESC
             LIMIT $limit"
        );
        $query->bindValue(':article_id', $articleId, PDO::PARAM_INT);
        $query->bindValue(':excluded_article_id', $articleId, PDO::PARAM_INT);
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
