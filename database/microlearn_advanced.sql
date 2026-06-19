CREATE DATABASE IF NOT EXISTS microlearn_advanced CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE microlearn_advanced;
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS certificates;
DROP TABLE IF EXISTS lesson_comments;
DROP TABLE IF EXISTS lesson_notes;
DROP TABLE IF EXISTS bookmarks;
DROP TABLE IF EXISTS user_badges;
DROP TABLE IF EXISTS badges;
DROP TABLE IF EXISTS quiz_results;
DROP TABLE IF EXISTS questions;
DROP TABLE IF EXISTS quizzes;
DROP TABLE IF EXISTS progress;
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS lessons;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student','instructor','admin') NOT NULL DEFAULT 'student',
    interests VARCHAR(255) DEFAULT 'General',
    skill_level ENUM('Beginner','Intermediate','Advanced') DEFAULT 'Beginner',
    status ENUM('active','blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    category VARCHAR(80) NOT NULL,
    target_stream ENUM('Science','Commerce','Arts','General') DEFAULT 'General',
    difficulty ENUM('Beginner','Intermediate','Advanced') DEFAULT 'Beginner',
    description TEXT NOT NULL,
    objectives TEXT,
    duration VARCHAR(80) NOT NULL,
    cover_color VARCHAR(20) DEFAULT '#2563eb',
    external_link VARCHAR(500),
    created_by INT NULL,
    is_published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    content TEXT NOT NULL,
    key_points TEXT NOT NULL,
    video_url VARCHAR(500),
    resource_link VARCHAR(500),
    order_number INT DEFAULT 1,
    estimated_minutes INT DEFAULT 8,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    status ENUM('active','completed') DEFAULT 'active',
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,
    UNIQUE KEY unique_enrollment (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    is_completed TINYINT(1) DEFAULT 0,
    completed_at DATETIME NULL,
    UNIQUE KEY unique_progress (user_id, lesson_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

CREATE TABLE quizzes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    pass_mark DECIMAL(5,2) DEFAULT 60,
    time_limit_minutes INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quiz_id INT NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_option ENUM('A','B','C','D') NOT NULL,
    explanation TEXT,
    points INT DEFAULT 1,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

CREATE TABLE quiz_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    quiz_id INT NOT NULL,
    score INT NOT NULL,
    total_points INT NOT NULL,
    total_questions INT NOT NULL,
    percentage DECIMAL(5,2) NOT NULL,
    passed TINYINT(1) DEFAULT 0,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

CREATE TABLE badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    icon VARCHAR(20) DEFAULT '🏅',
    criteria_type VARCHAR(80),
    criteria_value INT DEFAULT 1
);

CREATE TABLE user_badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    badge_id INT NOT NULL,
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_badge (user_id, badge_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE
);

CREATE TABLE bookmarks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_bookmark (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE lesson_notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lesson_id INT NOT NULL,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_note (user_id, lesson_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE
);

CREATE TABLE lesson_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lesson_id INT NOT NULL,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE certificates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    certificate_code VARCHAR(80) NOT NULL UNIQUE,
    issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_certificate (user_id, course_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password_hash, role, interests, skill_level) VALUES
('Admin User', 'admin@microlearn.com', '$2y$12$sJh77g4T.4Wp0wlSI16FdOToqRZNegZ7TxgFXJbZuIP3vGIF.UfHi', 'admin', 'Programming, Web, Data', 'Advanced'),
('Course Guide', 'guide@microlearn.com', '$2y$12$9hDCcjb97jHS8WrHajIisOqra9.eHAjH0tM/gSdi85n5OW5r.2F1y', 'instructor', 'Web, Communication, AI', 'Intermediate'),
('Student User', 'student@example.com', '$2y$12$68WrAaZtEYs78yLMkTb/rO4wxeOC0HH0bUjo8UnU2K74tQIYrlfuu', 'student', 'Programming, Web, Data', 'Beginner');

INSERT INTO badges (name, description, icon, criteria_type, criteria_value) VALUES
('Beginner Learner', 'Awarded after completing the first lesson.', '🌱', 'lesson_completed', 1),
('Focused Learner', 'Awarded after completing three lessons.', '⚡', 'lesson_completed', 3),
('Explorer', 'Awarded after enrolling in three courses.', '🧭', 'enrollment', 3),
('Quiz Master', 'Awarded after scoring at least 80 percent in a quiz.', '🎯', 'quiz_score', 80),
('Course Finisher', 'Awarded after completing every lesson of a course.', '🏆', 'course_completed', 1);

INSERT INTO courses (title, slug, category, target_stream, difficulty, description, objectives, duration, cover_color, external_link, created_by) VALUES
('PHP & MySQL Web Development', 'php-mysql-web-development', 'Web Development', 'Science', 'Beginner', 'Learn dynamic website development using PHP, PDO prepared statements, MySQL database, forms, sessions and CRUD operations.', 'Understand PHP file structure
Connect PHP with MySQL using PDO
Build secure CRUD forms
Use sessions for login authentication', '4 hours', '#2563eb', 'https://www.php.net/manual/en/', 1),
('Frontend UI Design Basics', 'frontend-ui-design-basics', 'Web Development', 'General', 'Beginner', 'Learn HTML, CSS, responsive layout, UI cards, navbar, forms and user-friendly design principles.', 'Create clean page layout
Design responsive cards and forms
Improve user experience with simple UI patterns', '3 hours', '#7c3aed', 'https://developer.mozilla.org/en-US/docs/Learn', 1),
('Data Analysis Fundamentals', 'data-analysis-fundamentals', 'Data Analysis', 'Commerce', 'Beginner', 'Short practical lessons on data cleaning, spreadsheet formulas, charts and dashboard thinking.', 'Organize data properly
Use formulas and charts
Explain business insights from data', '3 hours', '#059669', 'https://edu.gcfglobal.org/en/excel/', 2),
('AI Career Preparation', 'ai-career-preparation', 'Career', 'General', 'Intermediate', 'Learn AI career roadmap, portfolio building, project explanation, interview preparation and online learning strategy.', 'Understand AI career paths
Prepare project portfolio
Practice interview style answers', '2.5 hours', '#ea580c', 'https://www.coursera.org/articles/artificial-intelligence-career', 2),
('Communication & Presentation Skills', 'communication-presentation-skills', 'Soft Skills', 'Arts', 'Beginner', 'Improve speaking confidence, presentation flow, slide explanation and professional communication.', 'Speak with clear structure
Present project features confidently
Use simple professional language', '2 hours', '#db2777', 'https://www.open.edu/openlearn/money-business/effective-communication-the-workplace', 1);

INSERT INTO lessons (course_id, title, content, key_points, video_url, resource_link, order_number, estimated_minutes) VALUES
(1, 'How PHP Works with XAMPP', 'PHP runs on the Apache server inside XAMPP. When a user opens a .php file from localhost, Apache sends the file to the PHP engine. PHP can read forms, communicate with MySQL, and return dynamic HTML to the browser.', 'XAMPP provides Apache and MySQL|PHP creates dynamic pages|localhost is used for local project testing', 'https://www.php.net/manual/en/tutorial.php', 'https://www.apachefriends.org/', 1, 8),
(1, 'Database Connection using PDO', 'PDO is a secure PHP database extension. It supports prepared statements, which help protect SQL queries from injection attacks. This project uses config/database.php to create one reusable PDO connection.', 'PDO means PHP Data Objects|Prepared statements improve security|config file stores database credentials', '', 'https://www.php.net/manual/en/book.pdo.php', 2, 10),
(1, 'CRUD Operation Concept', 'CRUD means Create, Read, Update and Delete. Admin and instructor can add courses and lessons, students can read lessons, and admin can update or remove course records.', 'Create means insert data|Read means show data|Update changes data|Delete removes data', '', '', 3, 9),
(2, 'HTML Page Structure', 'HTML gives structure to webpages using headings, paragraphs, forms, navigation and sections. A good structure makes the project easier to understand and maintain.', 'HTML creates structure|Semantic tags improve readability|Forms collect user input', '', '', 1, 7),
(2, 'Responsive CSS Cards', 'Responsive CSS makes the website usable on desktop and mobile. Cards, grid layout, spacing and shadows give a professional user interface.', 'CSS controls design|Grid creates layout|Responsive design supports mobile users', '', '', 2, 8),
(2, 'JavaScript Menu Toggle', 'JavaScript is used for small client-side interaction such as opening the mobile navigation menu. It improves usability without reloading the page.', 'JavaScript adds interaction|DOM means page elements|Events respond to user action', '', '', 3, 8),
(3, 'What is Data Analysis?', 'Data analysis means collecting, organizing, cleaning and interpreting data to make decisions. In business projects, it helps understand sales, profit, cost and trends.', 'Data must be organized|Charts make patterns visible|Insights support decisions', '', '', 1, 7),
(3, 'Charts and Dashboard Thinking', 'A dashboard shows important information in a simple visual format. Charts should be clear, relevant and connected to a decision.', 'Dashboard summarizes information|Charts compare values|Clean design improves understanding', '', '', 2, 8),
(4, 'AI Career Roadmap', 'AI career preparation starts with programming, math basics, data handling, machine learning concepts and project practice. A strong portfolio is important.', 'Learn Python and data basics|Practice ML projects|Explain projects clearly in viva or interview', '', '', 1, 8),
(4, 'Project Portfolio Explanation', 'A portfolio should explain problem, solution, tools, features, database and future scope. Short and clear explanation is better than memorizing long text.', 'Explain problem first|Mention tools and features|Connect project with real-life use', '', '', 2, 8),
(5, 'Presentation Opening', 'A good presentation starts with greeting, name, project title and short objective. The first 20 seconds should be simple and confident.', 'Start with greeting|Tell project title|Explain objective shortly', '', '', 1, 6),
(5, 'Slide Explanation Technique', 'Explain each slide using three parts: what the slide shows, why it is important, and how it works in the project.', 'What|Why|How', '', '', 2, 7);

INSERT INTO quizzes (course_id, title, pass_mark, time_limit_minutes) VALUES
(1, 'PHP & MySQL Quiz', 60, 12),
(2, 'Frontend Basics Quiz', 60, 10),
(3, 'Data Analysis Quiz', 60, 10),
(4, 'AI Career Quiz', 60, 10),
(5, 'Presentation Skill Quiz', 60, 10);

INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, points) VALUES
(1, 'Which server in XAMPP runs PHP files?', 'MySQL', 'Apache', 'phpMyAdmin', 'Browser only', 'B', 'Apache handles web requests and runs PHP through the server environment.', 1),
(1, 'PDO prepared statements mainly help prevent which problem?', 'Image blur', 'SQL injection', 'Low screen brightness', 'CSS error', 'B', 'Prepared statements separate SQL command from user input.', 1),
(1, 'What does CRUD stand for?', 'Create Read Update Delete', 'Code Run Upload Download', 'Class Route User Data', 'Copy Read Use Design', 'A', 'CRUD is the basic database operation set.', 1),
(2, 'Which language gives webpage structure?', 'CSS', 'HTML', 'SQL', 'PHPMyAdmin', 'B', 'HTML defines headings, paragraphs, forms and sections.', 1),
(2, 'Which CSS layout is commonly used for responsive cards?', 'Grid', 'BIOS', 'SMTP', 'Kernel', 'A', 'CSS Grid helps arrange cards in rows and columns.', 1),
(2, 'JavaScript is mainly used for...', 'Database backup only', 'Client-side interaction', 'Power supply', 'Printer settings', 'B', 'JavaScript adds browser interaction.', 1),
(3, 'Data analysis helps us...', 'Hide all data', 'Make decisions from data', 'Delete database always', 'Stop charts', 'B', 'The goal is to find useful insight.', 1),
(3, 'A dashboard should be...', 'Confusing', 'Very long only', 'Clear and summarized', 'Without labels', 'C', 'A dashboard summarizes key information clearly.', 1),
(4, 'A strong AI portfolio should include...', 'Only random images', 'Projects with explanation', 'No code', 'Only password', 'B', 'Projects prove practical skills.', 1),
(4, 'Which skill is commonly needed for AI learning?', 'Python basics', 'Only drawing', 'Only typing speed', 'No mathematics at all', 'A', 'Python is widely used in AI and data work.', 1),
(5, 'A presentation should start with...', 'Random silence', 'Greeting and project introduction', 'Only conclusion', 'No title', 'B', 'A clear start improves confidence.', 1),
(5, 'A simple slide explanation can follow...', 'What, Why, How', 'Run, Hide, Stop', 'Copy, Paste, Delete', 'Only reading full paragraph', 'A', 'What-Why-How keeps explanation organized.', 1);

INSERT INTO announcements (title, message, created_by) VALUES
('Welcome to MicroLearn Pro', 'Students can enroll in courses, complete lessons, take quizzes and earn certificates.', 1),
('Instructor Panel Enabled', 'Course guides can now add courses, lessons, quizzes and questions from the admin panel.', 1);

INSERT INTO enrollments (user_id, course_id) VALUES (3,1), (3,2);
INSERT INTO activity_logs (user_id, message) VALUES (3, 'Demo account created'), (1, 'Admin sample data installed');
