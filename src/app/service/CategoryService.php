<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;

final readonly class CategoryService
{
    private const int PER_PAGE = 3;

    public function __construct(
        private CategoryRepository $categoryRepository,
        private ArticleRepository $articleRepository,
    ) {
    }

    public function getCategoryPage(int $categoryId, string $sort, int $page): ?array
    {
        $category = $this->categoryRepository->findById($categoryId);

        if ($category === null) {
            return null;
        }

        $total = $category['articles_count'];
        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $currentPage = min(max(1, $page), $pages);

        $articles = $this->articleRepository->findByCategoryId(
            $categoryId,
            $sort,
            self::PER_PAGE,
            ($currentPage - 1) * self::PER_PAGE,
        );

        return [
            'category' => $category,
            'articles' => $articles,
            'sort' => $sort,
            'currentPage' => $currentPage,
            'pages' => $pages,
            'prevPage' => $currentPage > 1 ? $currentPage - 1 : null,
            'nextPage' => $currentPage < $pages ? $currentPage + 1 : null,
        ];
    }
}
