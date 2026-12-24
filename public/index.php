<?php

declare(strict_types=1);

use Smarty\Smarty;

$rootDir = dirname(__DIR__);
require $rootDir . '/vendor/autoload.php';
require $rootDir . '/src/Router.php';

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
    'tagline' => 'Добро пожаловать!',
    'email' => 'hello@blogy.ru',
    'year' => date('Y'),
]);

$router = new Router();
$router->get('/', 'home.tpl');

$template = $router->dispatch($_SERVER['REQUEST_URI'] ?? '/');

if ($template === null) {
    http_response_code(404);
    $template = '404.tpl';
}

$smarty->display($template);
