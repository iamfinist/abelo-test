<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\CategoryRepository;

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
