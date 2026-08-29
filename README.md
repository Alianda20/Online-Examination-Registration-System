**Online Exam Registration System**

Overview
The Online Exam Registration System is a web-based application developed to simplify and manage the examination registration process. The system allows administrators to manage students, courses, examinations, and registrations, while students can register for available examinations and generate their examination slips.
The system provides a centralized platform for maintaining student and examination records and helps reduce manual registration processes.

Features
Administrator
•	Secure administrator login.
•	Add, view, edit, and delete student records.
•	Manage courses.
•	Create and manage examinations.
•	View and manage student examination registrations.
•	Approve or manage examination registrations.
•	View system activity logs.
•	Generate reports.

Administrator Account Setup

For security purposes, administrator accounts cannot be created through the public registration page. The registration page is restricted to student accounts.

An administrator is created manually using the create_admin.php script included in the project.

Creating an Administrator
Make sure XAMPP and MySQL are running.
Open the project folder in the terminal:
cd C:\xampp\htdocs\online_exam_system
Run the administrator creation script:
php create_admin.php
Enter the administrator's:
Full name
Email address
Password
The script securely hashes the password and stores the administrator account in the users table with the role set to admin.

The administrator can then use the credentials to log in through the normal login page and access the administrative functions of the system.

Security Note

The administrator creation script is intended for system setup and authorized administrators only. The admin role is not available on the public registration form, preventing ordinary users from creating administrator accounts.

Note: PHP must be installed and added to the system PATH for the php create_admin.php command to work.

Student
•	Secure student login.
•	View available examinations.
•	Register for examinations.
•	View examination registration status.
•	Generate and print examination slips for approved registrations.
•	View personal registration information.

Technologies Used
•	PHP – Backend development.
•	MySQL – Database management.
•	HTML5 – Page structure.
•	CSS3 – User interface and styling.
•	JavaScript – Client-side functionality.
•	XAMPP – Local development environment.

System Requirements
To run the system locally, you need:
•	XAMPP or another PHP/MySQL server.
•	PHP 7.4 or later.
•	MySQL/MariaDB.
•	A modern web browser.
•	Code editor such as Visual Studio Code.

Installation
1.	Install and start XAMPP.
2.	Start Apache and MySQL from the XAMPP Control Panel.
3.	Copy the project folder into:
htdocs/
4.	Create a MySQL database using phpMyAdmin.
5.	Import the project's database SQL file.
6.	Configure the database connection in db.php.
7.	Open the system in your browser:
http://localhost/online_exam_system/

Security
The system uses several security measures, including:
•	Session-based authentication.
•	Role-based access control.
•	Prepared SQL statements.
•	Password hashing.
•	Input validation.
•	Email and phone number validation.
•	Duplicate registration number and email checks.
•	Secure student photo upload validation.

Project Purpose
The project demonstrates how a web-based examination registration platform can be developed to manage academic examination processes efficiently. It provides practical experience in PHP, MySQL, authentication, database management, CRUD operations, and web application development.

License
This project is intended for educational and institutional use.

Author
Kelvin Alianda
BSc Computer Science
