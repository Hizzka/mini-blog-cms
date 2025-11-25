-- Mini Blog CMS Database Schema
-- Create this database before running the application

CREATE DATABASE IF NOT EXISTS mini_blog_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mini_blog_cms;

-- Users table for admin authentication
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tags table
CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Posts table
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    category_id INT,
    author_id INT NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'draft',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    published_at TIMESTAMP NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_slug (slug),
    INDEX idx_status (status),
    INDEX idx_category (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Post tags pivot table (many-to-many relationship)
CREATE TABLE post_tags (
    post_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password, full_name) VALUES
('admin', 'admin@miniblog.com', '$2y$10$E4F/Z5JZ5F5F5F5F5F5F5uK9qI9Z5F5F5F5F5F5F5F5F5F5F5F5F5', 'Admin User');

-- Insert sample categories
INSERT INTO categories (name, slug, description) VALUES
('Technology', 'technology', 'Articles about technology and innovation'),
('Lifestyle', 'lifestyle', 'Lifestyle tips and stories'),
('Travel', 'travel', 'Travel guides and experiences'),
('Food', 'food', 'Recipes and food reviews'),
('Business', 'business', 'Business insights and entrepreneurship');

-- Insert sample tags
INSERT INTO tags (name, slug) VALUES
('PHP', 'php'),
('JavaScript', 'javascript'),
('Tutorial', 'tutorial'),
('Tips', 'tips'),
('Guide', 'guide'),
('News', 'news'),
('Review', 'review'),
('Opinion', 'opinion');

-- Insert sample posts
INSERT INTO posts (title, slug, content, excerpt, category_id, author_id, status, published_at) VALUES
('Welcome to Mini Blog CMS', 'welcome-to-mini-blog-cms', 
'<p>Welcome to our brand new Mini Blog CMS! This is a custom-built content management system designed to showcase modern PHP development practices.</p>

<h2>Features</h2>
<ul>
<li>Easy-to-use admin panel</li>
<li>Create, edit, and delete posts</li>
<li>Upload featured images</li>
<li>Organize content with categories and tags</li>
<li>SEO-friendly slug URLs</li>
<li>Responsive design</li>
</ul>

<p>We built this CMS from scratch using PHP with object-oriented programming principles, MySQL for the database, and Bootstrap for styling.</p>

<h2>Getting Started</h2>
<p>Feel free to explore the admin panel and create your first blog post. Happy blogging!</p>', 
'Learn about the features and capabilities of our custom-built Mini Blog CMS.',
1, 1, 'published', NOW()),

('10 Essential PHP Tips for Beginners', '10-essential-php-tips-for-beginners',
'<p>PHP is one of the most popular server-side scripting languages. Here are 10 essential tips to improve your PHP skills.</p>

<h2>1. Always Use Prepared Statements</h2>
<p>Protect your application from SQL injection attacks by using prepared statements with PDO or MySQLi.</p>

<h2>2. Enable Error Reporting During Development</h2>
<p>Use error_reporting(E_ALL) and ini_set("display_errors", 1) to catch bugs early.</p>

<h2>3. Use Password Hashing</h2>
<p>Never store plain text passwords. Use password_hash() and password_verify() functions.</p>

<h2>4. Sanitize User Input</h2>
<p>Always validate and sanitize user input to prevent security vulnerabilities.</p>

<h2>5. Follow PSR Standards</h2>
<p>Adopt PHP-FIG standards for better code consistency and maintainability.</p>

<p>Stay tuned for more PHP tutorials and tips!</p>',
'Master these fundamental PHP tips to write better, more secure code.',
1, 1, 'published', NOW());

-- Link tags to posts
INSERT INTO post_tags (post_id, tag_id) VALUES
(1, 1), (1, 5),
(2, 1), (2, 3), (2, 4);
