<?php

declare(strict_types=1);

namespace App\Controller;

use App\DB;
use App\Repository\ArticleRepository;
use App\Repository\ArticleViewRepository;
use App\Service\ArticleService;
use Ramsey\Uuid\Uuid;

final class ArticleController
{
    public static function show(): ?array
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false) {
            return null;
        }

        $cookie = $_COOKIE['visitor_uuid'] ?? null;
        $isNewVisitor = !is_string($cookie) || !Uuid::isValid($cookie);

        $visitorUuid = $isNewVisitor
            ? Uuid::uuid4()->toString()
            : Uuid::fromString($cookie)->toString();

        $service = new ArticleService(
            new ArticleRepository(DB::getPdo()),
            new ArticleViewRepository(DB::getPdo()),
        );

        $service->registerView($id, $visitorUuid);
        $article = $service->getArticle($id);

        if ($article === null) {
            return null;
        }

        if ($isNewVisitor) {
            setcookie('visitor_uuid', $visitorUuid, [
                'expires' => time() + 60 * 60 * 24 * 365,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        return [
            'article' => $article,
            'similar' => $service->getSimilarArticles($id),
        ];
    }
}
