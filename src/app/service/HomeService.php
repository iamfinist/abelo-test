<?php

declare(strict_types=1);

final readonly class HomeService
{
    public function __construct(private CategoryRepository $categoryRepository)
    {
    }

    public function getCategoriesWithLatestArticles(): array
    {
        return $this->categoryRepository->findWithLatestArticles();
    }
}
