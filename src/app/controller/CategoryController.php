<?php

declare(strict_types=1);

namespace App\Controller;

use App\DB;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use App\Service\CategoryService;

final class CategoryController
{
    public static function show(): ?array
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false) {
            return null;
        }

        $sort = is_string($_GET['sort'] ?? null) ? $_GET['sort'] : 'date';

        $page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT);

        $service = new CategoryService(
            new CategoryRepository(DB::getPdo()),
            new ArticleRepository(DB::getPdo()),
        );

        return $service->getCategoryPage($id, $sort, $page === false ? 1 : $page);
    }
}
