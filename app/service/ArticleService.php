<?php

declare(strict_types=1);

final readonly class ArticleService
{
    private const int SIMILAR_ARTICLES = 3;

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
        return $this->articleRepository->getSimilarArticles($articleId, self::SIMILAR_ARTICLES);
    }
}
