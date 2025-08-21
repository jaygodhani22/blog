CREATE DATABASE IF NOT EXISTS blog;

USE blog;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NUll,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert demo user (username: demo, password: demo123)
INSERT INTO users (username, password) VALUES 
('demo', '$2y$10$uKftQrvRZ4z1BWJGmSXQPeoF4PshnMPipAmWnE8cGgkDvl9BMmPb6'); 
-- password is "demo123"

-- Insert sample posts
INSERT INTO posts (title, content) VALUES
('Welcome Post', 'This is the first sample post for testing.'),
('PHP CRUD App', 'This post explains how to build a CRUD app in PHP.'),
('MySQL Tips', 'Learn how to optimize MySQL queries for performance.'),
('Bootstrap Integration', 'Bootstrap makes UI responsive and beautiful.'),
('Search Feature', 'Now you can search posts by title or content.'),
('Pagination Example', 'Posts are paginated with 5 per page.'),
('Task 3 Demo', 'This demonstrates Task 3 with advanced features.'),
('Another Sample', 'Just another sample blog post for testing.'),
('XAMPP Setup', 'Guide to install and configure XAMPP for local dev.'),
('Final Post', 'This is the 10th sample post for full pagination demo.');