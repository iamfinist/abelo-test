ALTER TABLE article
    ADD COLUMN published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER image,
    ADD INDEX idx_article_published_at (published_at);
