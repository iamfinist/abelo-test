CREATE TABLE article_views (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    visitor_uuid CHAR(36) NOT NULL,
    article_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_article_views_visitor_article (visitor_uuid, article_id),
    CONSTRAINT fk_article_views_article FOREIGN KEY (article_id) REFERENCES article (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
