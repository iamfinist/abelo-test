<?php
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use App\DB;

$pdo = DB::getPdo();

$images = glob(__DIR__ . '/../../public/assets/images/*') ?: [];

if ($images === []) {
    throw new RuntimeException('В public/assets/images нет изображений');
}

$categories = [
    1 => ['Новости', 'Свежие новости проекта и индустрии.'],
    2 => ['Технологии', 'Обзоры технологий и инструментов разработки.'],
    3 => ['Дизайн', 'Материалы о UI/UX и визуальной культуре.'],
    4 => ['Путешествия', 'Заметки о поездках и интересных местах.'],
    5 => ['Спорт', 'Новости спорта и активного образа жизни.'],
];

$articles = [
    1 => ['Как устроен Smarty', 'Краткий обзор шаблонизатора.', 'Smarty отделяет логику от представления и компилирует шаблоны в обычный PHP.', '2026-12-01 10:00:00'],
    2 => ['Docker для начинающих', 'Что такое контейнеры и зачем они нужны.', 'Docker упаковывает приложение со всеми зависимостями в переносимый образ.', '2026-12-05 12:30:00'],
    3 => ['Тренды веб-дизайна', 'Что сейчас в моде.', 'Минимализм, крупная типографика и забота о доступности определяют современный веб.', '2026-12-08 09:15:00'],
    4 => ['Новости Blogy', 'Запуск нашего проекта.', 'Мы рады представить Blogy — место для статей и заметок.', '2026-12-10 18:00:00'],
    5 => ['Выходные в горах', 'Как провести время на природе.', 'Свежий воздух и хорошая компания — лучший отдых от города.', '2026-12-12 11:45:00'],
    6 => ['PHP 8.5: что нового', 'Обзор изменений языка.', 'Новая версия приносит улучшения производительности и удобные возможности для разработчиков.', '2026-12-14 16:20:00'],
    7 => ['MySQL: основы', 'Знакомство с реляционными базами.', 'MySQL — популярная СУБД, которая отлично подходит для небольших и средних проектов.', '2026-12-16 13:00:00'],
    8 => ['Git для команд', 'Основные приёмы работы с ветками.', 'Ветки, слияния и код-ревью помогают команде работать слаженно.', '2026-12-18 08:30:00'],
];

$links = [
    [1, 2],
    [2, 2],
    [3, 3],
    [4, 1],
    [5, 4],
    [6, 2],
    [6, 1],
    [7, 2],
    [8, 2],
];

$pdo->beginTransaction();

$categoryQuery = $pdo->prepare('INSERT IGNORE INTO category (id, name, description) VALUES (?, ?, ?)');
$insertedCategories = 0;

foreach ($categories as $id => [$name, $description]) {
    $categoryQuery->execute([$id, $name, $description]);
    $insertedCategories += $categoryQuery->rowCount();
}

$articleQuery = $pdo->prepare('INSERT IGNORE INTO article (id, name, description, `text`, image, published_at) VALUES (?, ?, ?, ?, ?, ?)');
$insertedArticles = 0;

foreach ($articles as $id => [$name, $description, $text, $publishedAt]) {
    $image = '/assets/images/' . basename($images[array_rand($images)]);
    $articleQuery->execute([$id, $name, $description, $text, $image, $publishedAt]);
    $insertedArticles += $articleQuery->rowCount();
}

$linkQuery = $pdo->prepare('INSERT IGNORE INTO article_category (article_id, category_id) VALUES (?, ?)');
$insertedLinks = 0;

foreach ($links as [$articleId, $categoryId]) {
    $linkQuery->execute([$articleId, $categoryId]);
    $insertedLinks += $linkQuery->rowCount();
}

$pdo->commit();

echo "Добавлено категорий: $insertedCategories\n";
echo "Добавлено статей: $insertedArticles\n";
echo "Добавлено связей: $insertedLinks\n";
