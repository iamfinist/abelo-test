<?php

declare(strict_types=1);

final class HomeService
{
    private const int LATEST_ARTICLES = 3;

    public function __construct(private readonly CategoryRepository $categoryRepository)
    {
    }

    public function getCategoriesWithLatestArticles(): array
    {
        return $this->categoryRepository->findWithLatestArticles(self::LATEST_ARTICLES);
    }
}
