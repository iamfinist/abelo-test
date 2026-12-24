<?php

declare(strict_types=1);

namespace App\Controller;

use App\DB;
use App\Repository\CategoryRepository;
use App\Service\HomeService;

final class HomeController
{
    public static function index(): array
    {
        $service = new HomeService(new CategoryRepository(DB::getPdo()));

        return ['categories' => $service->getCategoriesWithLatestArticles()];
    }
}
