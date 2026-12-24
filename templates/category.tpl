{extends file="layout.tpl"}

{block name="title"}{$category.name} — Blogy{/block}

{block name="content"}
    <section class="category-page">
        <div class="container">
            <header class="category-page-header">
                <h1>{$category.name}</h1>
                {if $category.description}
                    <p>{$category.description}</p>
                {/if}
            </header>

            {if $articles}
                <div class="category-page-controls">
                    <span>Сортировать:</span>
                    <a class="sort-link{if $sort != 'views'} is-active{/if}" href="/category?id={$category.id}&amp;sort=date">по дате</a>
                    <a class="sort-link{if $sort == 'views'} is-active{/if}" href="/category?id={$category.id}&amp;sort=views">по просмотрам</a>
                </div>

                <div class="category-page-articles">
                    {foreach $articles as $article}
                        <article class="article-card">
                            <a href="/article?id={$article.id}">
                                <img src="{$article.image}" alt="{$article.name}" loading="lazy">
                            </a>
                            <div class="article-card-body">
                                <h3><a href="/article?id={$article.id}">{$article.name}</a></h3>
                                <p>{$article.description}</p>
                                <div class="article-card-meta">
                                    <time datetime="{$article.published_at|date_format:'%Y-%m-%d'}">{$article.published_at|date_format:'%d.%m.%Y'}</time>
                                    <span>Просмотров: {$article.views}</span>
                                </div>
                            </div>
                        </article>
                    {/foreach}
                </div>

                {if $pages > 1}
                    <nav class="pagination">
                        {if $prevPage}
                            <a class="pagination-link" href="/category?id={$category.id}&amp;sort={$sort}&amp;page={$prevPage}">← Назад</a>
                        {/if}
                        {for $p = 1 to $pages}
                            {if $p == $currentPage}
                                <span class="pagination-link is-active">{$p}</span>
                            {else}
                                <a class="pagination-link" href="/category?id={$category.id}&amp;sort={$sort}&amp;page={$p}">{$p}</a>
                            {/if}
                        {/for}
                        {if $nextPage}
                            <a class="pagination-link" href="/category?id={$category.id}&amp;sort={$sort}&amp;page={$nextPage}">Вперёд →</a>
                        {/if}
                    </nav>
                {/if}
            {else}
                <p class="category-page-empty">В этой категории пока нет статей.</p>
            {/if}
        </div>
    </section>
{/block}
