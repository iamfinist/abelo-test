{extends file="layout.tpl"}

{block name="content"}
    <section class="categories">
        <div class="container">
            {foreach $categories as $category}
                <div class="category">
                    <div class="category-header">
                        <h2>{$category.name}</h2>
                        <p>{$category.description}</p>
                    </div>

                    <div class="category-articles">
                        {foreach $category.articles as $article}
                            <article class="article-card">
                                <a href="/article?id={$article.id}">
                                    <img src="{$article.image}" alt="{$article.name}" loading="lazy">
                                </a>
                                <div class="article-card-body">
                                    <h3><a href="/article?id={$article.id}">{$article.name}</a></h3>
                                    <p>{$article.description}</p>
                                    <time datetime="{$article.published_at|date_format:'%Y-%m-%d'}">{$article.published_at|date_format:'%d.%m.%Y'}</time>
                                </div>
                            </article>
                        {/foreach}
                    </div>

                    <div class="category-footer">
                        <a class="button" href="/category?id={$category.id}">Все статьи</a>
                    </div>
                </div>
            {/foreach}
        </div>
    </section>
{/block}
