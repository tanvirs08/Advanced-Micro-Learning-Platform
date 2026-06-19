ADVANCED MICRO LEARNING PLATFORM - PHP + MYSQL + XAMPP
======================================================

Project Type:
- Full-stack web application
- Backend: PHP 8+
- Database: MySQL/MariaDB
- Local Server: XAMPP Apache + MySQL
- Database Tool: phpMyAdmin
- Frontend: HTML, CSS, JavaScript

Folder Name:
advanced_micro_learning_platform

------------------------------------------------------
HOW TO RUN IN XAMPP
------------------------------------------------------

1) Copy this full folder:
   advanced_micro_learning_platform

2) Paste it inside:
   C:\xampp\htdocs\

3) Start XAMPP Control Panel:
   - Start Apache
   - Start MySQL

4) Open phpMyAdmin:
   http://localhost/phpmyadmin

5) Import database:
   - Click Import
   - Select: database/microlearn_advanced.sql
   - Click Go

6) Open project in browser:
   http://localhost/advanced_micro_learning_platform/

If you rename the folder, update this line:
config/config.php
APP_BASE = '/advanced_micro_learning_platform'

------------------------------------------------------
DEMO LOGIN
------------------------------------------------------

Admin:
Email: admin@microlearn.com
Password: admin123

Instructor / Course Guide:
Email: guide@microlearn.com
Password: guide123

Student:
Email: student@example.com
Password: student123

------------------------------------------------------
ADVANCED FEATURES INCLUDED
------------------------------------------------------

1) Student registration and secure login
2) Password hashing using PHP password_hash()
3) PDO prepared statements for secure database query
4) Role-based access: Admin, Instructor, Student
5) Admin dashboard with statistics
6) Course management: add/edit/publish/delete
7) Lesson management with video/resource link
8) Quiz creation and question management
9) Course enrollment system
10) Progress tracking by lesson completion
11) Quiz result with pass mark
12) Badge/reward system
13) Printable course completion certificate
14) Course bookmarks
15) Private lesson notes
16) Lesson discussion/comments
17) Personalized course recommendation
18) Announcement/notice board
19) User management by admin
20) Responsive professional UI

------------------------------------------------------
DATABASE TABLES
------------------------------------------------------

users
courses
lessons
enrollments
progress
quizzes
questions
quiz_results
badges
user_badges
bookmarks
lesson_notes
lesson_comments
certificates
announcements
activity_logs

------------------------------------------------------
PRESENTATION SHORT EXPLANATION
------------------------------------------------------

This project is an advanced micro-learning platform where students can learn short skill-based lessons, enroll in courses, complete lessons, take quizzes, earn badges and receive certificates. Admin and instructors can manage course content, lessons, quizzes and announcements. The system uses PHP for backend logic, MySQL for storing data, and XAMPP local server for running the project.

------------------------------------------------------
IMPORTANT FILES
------------------------------------------------------

config/config.php            Database and app path settings
config/database.php          MySQL PDO connection
includes/functions.php       Common functions, auth, progress, badges
index.php                    Home page
courses.php                  Course catalog
course.php                   Course details and enrollment
lesson.php                   Lesson view, notes, comments, completion
quiz.php                     Quiz submission
certificate.php              Printable certificate
admin/                       Admin and instructor panel
database/microlearn_advanced.sql   Full database file
