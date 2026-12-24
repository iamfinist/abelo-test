<?php
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

use App\DB;

$pdo = DB::getPdo();

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS schema_version (
        version INT UNSIGNED NOT NULL
    ) ENGINE=InnoDB'
);

$current = $pdo->query('SELECT version FROM schema_version LIMIT 1')->fetchColumn();

if ($current === false) {
    $pdo->exec('INSERT INTO schema_version (version) VALUES (0)');
    $version = 0;
} else {
    $version = (int) $current;
}

$files = glob(__DIR__ . '/../../migrations/*.sql') ?: [];
sort($files);

foreach ($files as $file) {
    $name = basename($file);

    if (preg_match('/^(\d+)_/', $name, $matches) !== 1) {
        continue;
    }

    $migrationVersion = (int) $matches[1];

    if ($migrationVersion <= $version) {
        continue;
    }

    $sql = file_get_contents($file);

    if ($sql === false) {
        throw new RuntimeException("Не удалось прочитать файл $name");
    }

    $pdo->exec($sql);
    $pdo->exec('UPDATE schema_version SET version = ' . $migrationVersion);

    $version = $migrationVersion;

    echo "Применена миграция: $name\n";
}

echo "Версия схемы: $version\n";
