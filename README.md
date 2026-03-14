# 🔐 PHP Authentication System

A simple **User Authentication System** built with PHP and MySQL.
This project demonstrates the fundamental concepts of authentication used in web applications.

---

## 📌 Features

* User Registration
* User Login
* Logout System
* Password Hashing
* Session Authentication
* Protected Dashboard
* Edit Profile
* Change Password
* Input Validation
* SweetAlert Notifications

---

## 🛠️ Technologies Used

* PHP
* MySQL
* JavaScript
* HTML
* CSS
* SweetAlert2

---

## 📂 Project Structure

```
AUTH_SYSTEM
│
├── auth
│   ├── login.php
│   ├── logout.php
│   └── register.php
│
├── config
│
├── includes
│   ├── auth_check.php
│   ├── links.php
│   ├── scripts.php
│   └── validation.php
│
├── profile
│   ├── change-password.php
│   ├── dashboard.php
│   └── edit-profile.php
│
└── index.php
```

---

## 🗄️ Database Structure

Table: **users**

| Column     | Type              |
| ---------- | ----------------- |
| id         | INT (Primary Key) |
| name       | VARCHAR           |
| email      | VARCHAR           |
| password   | VARCHAR           |
| created_at | TIMESTAMP         |

---

## ⚙️ Installation

1. Clone the repository

```
git clone https://github.com/your-username/auth-system.git
```

2. Import the database into MySQL.

3. Configure the database connection in:

```
config/db.php
```

4. Run the project on your local server.

---

## 🎯 Purpose

This project was built to practice **PHP backend development** and understand how authentication systems work.

---

## 👨‍💻 Author

Khalid Safi

GitHub:
https://github.com/Khalid-Safi207
