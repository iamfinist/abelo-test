<?php

declare(strict_types=1);

final class HomeController
{
    public static function index(): array
    {
        $service = new HomeService(new CategoryRepository(DB::getPdo()));

        return ['categories' => $service->getCategoriesWithLatestArticles()];
    }
}
