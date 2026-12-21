# FixDesk — Campus Complaint & Maintenance Management System

CSE-494 Software Project Management, final project.
Built with plain **PHP + MySQL (XAMPP)**, **HTML, CSS and a little JavaScript**.

---

## How to run

1. Open the **XAMPP Control Panel** and click **Start** next to **MySQL**.
2. Open **phpMyAdmin** (http://localhost/phpmyadmin), go to **Import**, choose `database.sql` and click **Go**.
   This creates the `complaint_system` database, its 4 tables, the 5 categories and the admin account.
3. Start the website in one of these two ways:
   - **Easy way:** double-click `run.bat`. It starts PHP's server and opens the login page.
     (If XAMPP is not in `C:\xampp`, edit the path inside `run.bat`.)
   - **Classic XAMPP way:** copy the `ComplaintSystem` folder into `C:\xampp\htdocs\`, start **Apache**,
     then open http://localhost/ComplaintSystem/

### Login details

| Role    | Email                     | Password                        |
|---------|---------------------------|---------------------------------|
| Admin   | admin@cuisahiwal.edu.pk   | admin123                        |
| Student | Register a new account    | (your own, at least 6 characters) |

---

## Project limits (from the paper) and how they are met

| Limit                         | This project                                            |
|-------------------------------|---------------------------------------------------------|
| Max 3 main modules            | 1 Authentication, 2 Complaint Management, 3 Admin Panel |
| One type of database          | MySQL only                                              |
| Max 2 user roles              | Student, Admin                                          |
| Max 5 tables                  | 4 tables: users, categories, complaints, status_logs    |
| At least 3 functionalities    | Register/Login, Submit complaint, Track status, Update status, Summary report |
| Max 2 extra features          | 1 Search and filter, 2 Printable summary report         |
| No AI / external APIs / cloud | None used, everything runs on localhost                 |

---

## Files

```
ComplaintSystem/
├── database.sql            Creates the database, tables and starting data
├── config.php              DB connection, session and helper functions
├── index.php               Sends the user to the right page
├── login.php               Module 1: login for both roles
├── register.php            Module 1: student sign up
├── logout.php              Module 1: logout
├── student_dashboard.php   Module 2: student's own tickets plus status filter
├── new_complaint.php       Module 2: submit a complaint
├── admin_dashboard.php     Module 3: all complaints plus search and filters
├── view_complaint.php      Module 3: update status, remark and history
├── summary.php             Module 3: summary report (printable)
├── includes/
│   ├── header.php          Top of every page (navy header + menu)
│   ├── footer.php          Bottom of every page
│   ├── icons.php           Menu icons + initials helper
│   └── ticket.php          Complaint details card (admin view page)
├── assets/css/style.css    All the styling (university portal theme)
├── assets/img/             Campus photo (login) and CUI logo (header)
└── run.bat                 Starts the site on Windows
```

## Test cases (for the report)

| # | Test                                         | Input                                  | Expected result                                           |
|---|----------------------------------------------|----------------------------------------|-----------------------------------------------------------|
| 1 | Student submits a valid complaint            | Category, location, 10+ char text      | Ticket appears on "My Tickets" with a PENDING stamp       |
| 2 | Admin updates status                         | Change to "Resolved" and add a remark  | Student sees the RESOLVED stamp and the remark; history is logged |
| 3 | **Negative:** empty / short description      | Description "fan"                      | Error "Description must be at least 10 characters", nothing saved |
| 4 | **Negative:** wrong password                 | Correct email, wrong password          | Error "Wrong email or password", not logged in            |
| 5 | **Negative:** student opens an admin page    | Visit admin_dashboard.php as a student | Redirected to the login page                              |
