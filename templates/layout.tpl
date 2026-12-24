<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{block name="title"}{$page.title}{/block}</title>
    <link rel="preload" href="/assets/fonts/inter-cyrillic-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/inter-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/assets/style.css">
    {block name="head"}{/block}
</head>
<body>
    {include file="components/header.tpl"}

    <main>
        {block name="content"}{/block}
    </main>

    {include file="components/footer.tpl"}
    {block name="scripts"}{/block}
</body>
</html>
