<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\ArticleRepository;
use App\Repository\ArticleViewRepository;

final readonly class ArticleService
{
    public function __construct(
        private ArticleRepository $articleRepository,
        private ArticleViewRepository $articleViewRepository,
    ) {
    }

    public function getArticle(int $id): ?array
    {
        $article = $this->articleRepository->findById($id);

        if ($article === null) {
            return null;
        }

        $article['categories'] = $this->articleRepository->findCategoriesByArticleId($id);

        return $article;
    }

    public function registerView(int $articleId, string $visitorUuid): void
    {
        $this->articleViewRepository->registerView($articleId, $visitorUuid);
    }

    public function getSimilarArticles(int $articleId): array
    {
        return $this->articleRepository->getSimilarArticles($articleId);
    }
}
