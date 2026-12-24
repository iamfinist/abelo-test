<?php

declare(strict_types=1);

final readonly class CategoryRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findWithLatestArticles(int $limit): array
    {
        $query = $this->pdo->prepare(
            'WITH ranked_articles AS (
                SELECT a.id, a.name, a.description, a.image, a.published_at, ac.category_id,
                       ROW_NUMBER() OVER (PARTITION BY ac.category_id ORDER BY a.published_at DESC) AS rn
                FROM article a
                INNER JOIN article_category ac ON ac.article_id = a.id
            )
            SELECT c.id AS category_id, c.name AS category_name, c.description AS category_description,
                   r.id AS article_id, r.name AS article_name, r.description AS article_description,
                   r.image AS article_image, r.published_at AS article_published_at
            FROM category c
            INNER JOIN ranked_articles r ON r.category_id = c.id AND r.rn <= :limit
            ORDER BY c.id, r.published_at DESC'
        );
        $query->bindValue(':limit', $limit, PDO::PARAM_INT);
        $query->execute();

        $categories = [];

        foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $categoryId = (int) $row['category_id'];

            $categories[$categoryId] ??= [
                'id' => $categoryId,
                'name' => $row['category_name'],
                'description' => $row['category_description'],
                'articles' => [],
            ];

            $categories[$categoryId]['articles'][] = [
                'id' => (int) $row['article_id'],
                'name' => $row['article_name'],
                'description' => $row['article_description'],
                'image' => $row['article_image'],
                'published_at' => $row['article_published_at'],
            ];
        }

        return array_values($categories);
    }
}
