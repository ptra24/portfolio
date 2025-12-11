CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE portfolio_db;

CREATE TABLE IF NOT EXISTS projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  tech VARCHAR(255) NOT NULL,
  `desc` TEXT,
  link VARCHAR(255),
  color VARCHAR(50) DEFAULT 'primary',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_projects_title (title)
);

CREATE TABLE IF NOT EXISTS user_profiles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(255) NOT NULL,
  job_title VARCHAR(255),
  date_of_birth DATE,
  email VARCHAR(255),
  phone VARCHAR(50),
  address VARCHAR(255),
  github_link VARCHAR(255),
  linkedin_link VARCHAR(255),
  career_goal TEXT,
  education VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS blog_posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  excerpt TEXT,
  category VARCHAR(100),
  slug VARCHAR(255) UNIQUE,
  content LONGTEXT,
  published_at DATETIME NULL,
  image VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_blog_posts_category (category),
  INDEX idx_blog_posts_published (published_at)
);

CREATE TABLE IF NOT EXISTS skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  type ENUM('backend','frontend','tool') NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_skills_type (type)
);

INSERT INTO user_profiles (full_name, job_title, date_of_birth, email, phone, address, github_link, linkedin_link, career_goal, education)
VALUES ('Thanh Trà', 'Fullstack Developer', '1995-08-20', 'pttra24@gmail.com', '0787743436', 'Ho Chi Minh, VN', 'https://github.com/ptra', 'https://linkedin.com/in/ptra', 'Mục tiêu: xây dựng hệ thống hiệu quả và bảo trì tốt.', 'ĐH CNTT – KHTN');

INSERT INTO projects (title, tech, `desc`, link, color)
VALUES
('Portfolio Cá Nhân', 'Vue 3, Bootstrap', 'Trang portfolio hiển thị kỹ năng và dự án.', 'https://github.com/yourlink/portfolio', 'info'),
('E-commerce Demo', 'Vue 3, PHP, MySQL', 'Demo cửa hàng đơn giản với giỏ hàng.', 'https://github.com/yourlink/ecommerce', 'primary');

INSERT INTO blog_posts (title, excerpt, category, slug, content, published_at, image)
VALUES
('Tối ưu Vue 3', 'Các kỹ thuật lazy loading, code-splitting...', 'Frontend', 'toi-uu-vue-3', 'Nội dung chi tiết về tối ưu Vue 3...', NOW(), '/src/assets/blog1.jpg'),
('Thiết kế API PHP', 'Cách trả JSON chuẩn, CORS...', 'Backend', 'thiet-ke-api-php', 'Hướng dẫn thiết kế API PHP trả JSON chuẩn...', NOW(), '/src/assets/blog2.jpg');

INSERT INTO skills (name, type, description) VALUES
('PHP (Laravel)', 'backend', 'REST API, Eloquent ORM, Auth, Middleware, Queue, Blade/Vue tích hợp.'),
('MySQL', 'backend', 'Thiết kế schema, tối ưu truy vấn, index, transaction, migration và seed dữ liệu.'),
('Node.js (Express)', 'backend', 'Xây API, middleware, xác thực, tích hợp CORS, triển khai hosting/VPS.'),
('VueJS 3', 'frontend', 'Composition API, routing, state, tối ưu render, lazy-load, code-splitting.'),
('HTML & CSS (SASS)', 'frontend', 'Responsive, Grid/Flexbox, Bootstrap, component hoá, chuẩn BEM.'),
('JavaScript (ES6+)', 'frontend', 'Async/Await, module, fetch API, form validation, DOM.'),
('Git & GitHub', 'tool', 'Branching, PR/Code review, tag/release, quản lý issue, CI cơ bản.'),
('RESTful API Design', 'tool', 'Chuẩn hoá endpoint, status code, bảo mật CORS, phân trang, lọc/sort.'),
('Docker (Cơ bản)', 'tool', 'Container hoá dịch vụ web, Dockerfile đơn giản, compose cơ bản.');
