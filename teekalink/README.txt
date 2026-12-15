TeekaLink - Vaccination Management System
==========================================

A vaccination management system built with PHP and MySQL.
Parents register their children and view vaccination due dates, then
send a booking request to a hospital. The admin approves or rejects the
request, and the hospital updates the vaccination status after the dose.


ROLES (USERS)
-------------
1. Admin
   - View all registered children (with live search using AJAX)
   - View vaccination dates and the vaccine list
   - Approve or reject parent requests
   - Add, edit and delete hospitals
   - View booking details
   - Generate and print date-wise vaccination reports

2. Parent
   - Register and log in
   - Add and edit children (the vaccination schedule is generated
     automatically)
   - View vaccination dates
   - Send hospital booking requests
   - View own requests and vaccination report
   - Update profile

3. Hospital
   - Register and log in
   - Mark approved appointments as Vaccinated or Not Vaccinated
   - Mark its vaccines as Available or Unavailable


TECHNOLOGIES
------------
- PHP (core PHP, no framework)
- MySQL (mysqli)
- HTML, CSS, Bootstrap 5
- JavaScript (AJAX using XMLHttpRequest)
- XAMPP (Apache + MySQL)


DATABASE TABLES
---------------
admin, parent, hospital, child, vaccine,
vaccination_schedule, hospital_vaccine, booking


HOW TO RUN
----------
1. Open XAMPP and start Apache and MySQL.
2. Copy the whole "teekalink" folder into C:\xampp\htdocs\
3. Open localhost/phpmyadmin in your browser.
4. Go to the Import tab and import the file "vaccination_db.sql".
   (This creates the database "vaccination_db" and all its tables.)
5. Open http://localhost/teekalink/ in your browser.
6. Choose your role on the login page and log in.

If your MySQL has a password, change $pass in config/db.php.


DEMO LOGIN
----------
Admin:
  Username : admin
  Password : admin123

For Parent and Hospital, register a new account first, or log in with
the accounts that already exist in the database.


PROJECT STRUCTURE
-----------------
admin/      Admin pages
parent/     Parent pages
hospital/   Hospital pages
config/     Database connection (db.php)
includes/   Shared header and footer (app_top, app_bottom)
assets/     CSS, JS and Bootstrap files
login.php, logout.php, parent_register.php, hospital_register.php, index.php


NOTE
----
This project was built for learning purposes as a university project.
For demo convenience, hospital passwords are stored in plain text.
In a real project, all passwords should be hashed.