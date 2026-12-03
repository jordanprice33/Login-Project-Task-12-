
Task 12 - Skeleton Project
CS 305 - Software Engineering

Name: Jordan Price
Student ID: 903031636

PROJECT DESCRIPTION
Basic secure login system built using
HTML, CSS, PHP, MySQL, and XAMPP.

FEATURES
- Login with a username and password
- Secure password hashing and verification
- Error messages for incorrect login information
- Session-protected dashboard
- Personalized welcome message
- Logout functionality
- Modern Cincinnati Bengals-inspired styling

TECHNOLOGIES
- HTML/CSS
- PHP
- MySQL
- Apache/XAMPP
- Visual Studio Code

HOW TO RUN
1. Install XAMPP.
2. Start Apache and MySQL.
3. Place login_project in the XAMPP htdocs folder.
4. Open phpMyAdmin at http://localhost/phpmyadmin
5. Create a database named user_auth.
6. Select user_auth and import user_auth.sql.
7. Open http://localhost/login_project/login.php
8. Log in using the test account below.

TEST CREDENTIALS
Username: student
Password: Password123!

WHAT I LEARNED
This project helped me understand how a frontend,
backend, and database work together. I learned how
PHP handles login requests, how MySQL stores user
information, and how sessions protect web pages.
One challenge was connecting PHP to MySQL and
setting up the local server correctly.

SECURITY
Passwords are stored as hashes using password_hash()
and verified using password_verify(). Prepared
statements help protect database queries.
