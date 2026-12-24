<?php

declare(strict_types=1);

use Smarty\Smarty;

$rootDir = dirname(__DIR__);
require $rootDir . '/vendor/autoload.php';
require $rootDir . '/src/Router.php';
require $rootDir . '/src/DB.php';
require $rootDir . '/app/repository/CategoryRepository.php';
require $rootDir . '/app/repository/ArticleRepository.php';
require $rootDir . '/app/repository/ArticleViewRepository.php';
require $rootDir . '/app/service/HomeService.php';
require $rootDir . '/app/service/ArticleService.php';
require $rootDir . '/app/controller/HomeController.php';
require $rootDir . '/app/controller/ArticleController.php';

$cacheDir = $rootDir . '/var/cache';
foreach ([$cacheDir . '/compile', $cacheDir . '/cache'] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

$smarty = new Smarty();
$smarty->setTemplateDir($rootDir . '/templates');
$smarty->setCompileDir($cacheDir . '/compile');
$smarty->setCacheDir($cacheDir . '/cache');
$smarty->setEscapeHtml(true);

$smarty->assign('page', [
    'title' => 'Blogy',
    'email' => 'hello@blogy.ru',
    'year' => date('Y'),
]);

$router = new Router();
$router->get('/', 'home.tpl', fn(): array => HomeController::index());
$router->get('/article', 'article.tpl', fn(): ?array => ArticleController::show());

$route = $router->dispatch($_SERVER['REQUEST_URI'] ?? '/');

if ($route === null) {
    http_response_code(404);
    $template = '404.tpl';
} else {
    $template = $route['template'];
    $smarty->assign($route['params']);
}

$smarty->display($template);
