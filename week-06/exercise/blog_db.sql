-- =============================================================================
-- INS3064 - Week 06 - Exercise A: Blog Platform Database Design
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- =============================================================================

DROP DATABASE IF EXISTS blog_db;
CREATE DATABASE blog_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog_db;

-- 1. Registered authors and commenters
CREATE TABLE blog_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Post categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    slug VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 3. Blog posts (1:N from blog_users, 1:N from categories)
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NULL,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    body TEXT NOT NULL,
    status ENUM('draft', 'published') NOT NULL DEFAULT 'draft',
    published_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_posts_user FOREIGN KEY (user_id)
        REFERENCES blog_users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_posts_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 4. Reader comments (1:N from posts, 1:N from blog_users)
CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_post FOREIGN KEY (post_id)
        REFERENCES posts(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_comments_user FOREIGN KEY (user_id)
        REFERENCES blog_users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- 5. Keywords / tags
CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 6. Junction table resolving M:N relationship between posts and tags
CREATE TABLE post_tags (
    post_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    CONSTRAINT fk_post_tags_post FOREIGN KEY (post_id)
        REFERENCES posts(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_post_tags_tag FOREIGN KEY (tag_id)
        REFERENCES tags(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Sample data
INSERT INTO blog_users (username, email, password_hash) VALUES
('hoangbinh', 'binh@blog.example.com', '$2y$10$examplehash111111111111111111111111111111111111111111'),
('tiendat',   'dat@blog.example.com',  '$2y$10$examplehash222222222222222222222222222222222222222222');

INSERT INTO categories (name, slug) VALUES
('Technology', 'technology'),
('Web Design', 'web-design');

INSERT INTO posts (user_id, category_id, title, slug, body, status, published_at) VALUES
(1, 1, 'Getting Started with PHP and MySQL', 'getting-started-php-mysql', 'A practical guide to relational databases in PHP.', 'published', '2026-10-15 10:00:00'),
(2, 2, 'Clean CSS Layouts without Frameworks', 'clean-css-layouts', 'Using CSS Grid and Flexbox for responsive pages.', 'published', '2026-10-16 14:30:00');

INSERT INTO tags (name, slug) VALUES
('PHP', 'php'), ('MySQL', 'mysql'), ('CSS', 'css');

INSERT INTO post_tags (post_id, tag_id) VALUES
(1, 1), (1, 2), (2, 3);

INSERT INTO comments (post_id, user_id, body) VALUES
(1, 2, 'Clear explanation of foreign keys and PDO!'),
(2, 1, 'Great Flexbox tips for mobile screens.');
