{extends file="layout.tpl"}

{block name="title"}{$article.name} — Blogy{/block}

{block name="content"}
    <article class="article">
        <div class="container">
            <div class="article-inner">
                <header class="article-header">
                    <h1>{$article.name}</h1>
                    <div class="article-meta">
                        <time datetime="{$article.published_at|date_format:'%Y-%m-%d'}">{$article.published_at|date_format:'%d.%m.%Y'}</time>
                        <span class="article-views">Просмотров: {$article.views}</span>
                        {foreach $article.categories as $category}
                            <a class="article-tag" href="/category?id={$category.id}">{$category.name}</a>
                        {/foreach}
                    </div>
                </header>

                <img class="article-image" src="{$article.image}" alt="{$article.name}">

                {if $article.description}
                    <p class="article-lead">{$article.description}</p>
                {/if}

                <div class="article-text">{$article.text}</div>

                <a class="button" href="/">← На главную</a>
            </div>
        </div>
    </article>

    {if $similar}
        <section class="similar">
            <div class="container">
                <h2>Похожие статьи</h2>
                <div class="similar-articles">
                    {foreach $similar as $related}
                        <article class="article-card">
                            <a href="/article?id={$related.id}">
                                <img src="{$related.image}" alt="{$related.name}" loading="lazy">
                            </a>
                            <div class="article-card-body">
                                <h3><a href="/article?id={$related.id}">{$related.name}</a></h3>
                                <p>{$related.description}</p>
                                <time datetime="{$related.published_at|date_format:'%Y-%m-%d'}">{$related.published_at|date_format:'%d.%m.%Y'}</time>
                            </div>
                        </article>
                    {/foreach}
                </div>
            </div>
        </section>
    {/if}
{/block}
