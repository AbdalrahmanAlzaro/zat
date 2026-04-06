# \# Zat Mental Health Platform - ذات للاستشارات النفسية

# 

# A comprehensive web-based mental health platform connecting clients with professional therapists.

# 

# \## 🎯 Project Overview

# 

# \*\*Zat\*\* is a full-stack web application designed for a real psychological counseling center in Ramallah, Palestine. It provides a complete digital ecosystem for mental health services including:

# 

# \- 📅 Appointment booking and management

# \- 💬 Secure messaging between clients and therapists  

# \- 📋 Psychological assessments (PHQ-9, GAD-7, PSS, CONNERS)

# \- 🎮 Focus and attention training games

# \- 📝 Therapeutic activities and homework tracking

# \- 📊 Case management and progress monitoring

# \- 🔔 Alerts and notifications system

# \- 👥 Multi-role access (Client, Therapist, Admin)

# 

# \## 👥 Team Members

# 

# \- \*\*Haneen Sawalha\*\* (202112038)

# \- \*\*Asma'a Dwaikat\*\* (202110467)  

# \- \*\*Maha Abu Zant\*\* (202111934)

# \- \*\*Roba Shoukri\*\* (202110993)

# 

# \*\*Supervisor:\*\* Eng. Nagham Hamad  

# \*\*University:\*\* Palestine Technical University (Kadoorie)  

# \*\*Year:\*\* 2025/2026

# 

# \## 🛠️ Tech Stack

# 

# \- \*\*Frontend:\*\* HTML5, CSS3, Bootstrap 5, JavaScript

# \- \*\*Backend:\*\* PHP 7.4+

# \- \*\*Database:\*\* MySQL 5.7+

# \- \*\*Icons:\*\* Font Awesome 6

# 

# \## 📦 Installation

# 

# \### Prerequisites

# \- XAMPP (Apache + MySQL + PHP)

# \- Web browser (Chrome, Firefox, Edge)

# 

# \### Setup Steps

# 

# 1\. \*\*Install XAMPP\*\*

# &#x20;  ```bash

# &#x20;  Download from: https://www.apachefriends.org

# &#x20;  Install and start Apache + MySQL

# &#x20;  ```

# 

# 2\. \*\*Extract Project\*\*

# &#x20;  ```bash

# &#x20;  Extract ZIP to: C:\\xampp\\htdocs\\

# &#x20;  You should have: C:\\xampp\\htdocs\\zat\\

# &#x20;  ```

# 

# 3\. \*\*Create Database\*\*

# &#x20;  - Open phpMyAdmin: http://localhost/phpmyadmin

# &#x20;  - Create new database: `zat\_db`

# &#x20;  - Collation: `utf8mb4\_unicode\_ci`

# &#x20;  - Import `database.sql` file from project root

# 

# 4\. \*\*Configure Database Connection\*\*

# &#x20;  - Open `config/database.php`

# &#x20;  - Verify credentials (default: root / no password)

# 

# 5\. \*\*Set Permissions\*\*

# &#x20;  Make these folders writable:

# &#x20;  - `uploads/activities/`

# &#x20;  - `uploads/assessments/`

# &#x20;  - `uploads/profiles/`

# 

# 6\. \*\*Access Platform\*\*

# &#x20;  ```

# &#x20;  Open browser: http://localhost/zat

# &#x20;  ```

# 

# \## 🔑 Default Login Credentials

# 

# \### Admin

# \- Email: `admin@zat.ps`

# \- Password: `admin123`

# 

# \### Therapist

# \- Email: `sara@zat.ps`

# \- Password: `therapist123`

# 

# \### Client

# \- Email: `ahmad@example.com`

# \- Password: `client123`

# 

# ⚠️ \*\*IMPORTANT:\*\* Change all default passwords immediately after first login!

# 

# \## 📁 Project Structure

# 

# ```

# zat/

# ├── config/             # Configuration files

# │   ├── database.php    # Database connection

# │   ├── session.php     # Session management

# │   └── helpers.php     # Helper functions

# ├── assets/             # Static assets

# │   ├── css/            # Stylesheets

# │   ├── js/             # JavaScript files

# │   └── images/         # Images and icons

# ├── includes/           # Reusable components

# │   ├── header.php      # HTML header

# │   ├── navbar.php      # Navigation bar

# │   └── footer.php      # HTML footer

# ├── auth/               # Authentication

# │   ├── login.php       # Login page

# │   ├── register.php    # Registration page

# │   └── logout.php      # Logout handler

# ├── client/             # Client dashboard

# │   ├── dashboard.php   # Client homepage

# │   ├── book-appointment.php

# │   ├── my-appointments.php

# │   ├── assessments.php

# │   ├── focus-games.php

# │   └── activities.php

# ├── therapist/          # Therapist dashboard

# │   ├── dashboard.php   # Therapist homepage

# │   ├── my-cases.php    # Case management

# │   ├── schedule.php    # Availability

# │   └── messages.php    # Client communication

# ├── admin/              # Admin panel

# │   ├── dashboard.php   # Admin homepage

# │   ├── users.php       # User management

# │   ├── therapists.php  # Therapist management

# │   └── analytics.php   # System analytics

# ├── api/                # API endpoints

# └── uploads/            # File uploads

# ```

# 

# \## ✨ Features

# 

# \### For Clients

# \- ✅ Register and create account

# \- ✅ Browse available therapists

# \- ✅ Book appointments (online/in-person)

# \- ✅ Take psychological assessments

# \- ✅ Play focus training games

# \- ✅ Submit therapeutic activities

# \- ✅ Chat with therapist

# \- ✅ View progress reports

# 

# \### For Therapists

# \- ✅ Manage assigned cases

# \- ✅ View client assessments

# \- ✅ Write session notes

# \- ✅ Assign home activities

# \- ✅ Track client progress

# \- ✅ Set availability schedule

# \- ✅ Respond to messages

# 

# \### For Admins

# \- ✅ Manage all users

# \- ✅ View system analytics

# \- ✅ Handle alerts

# \- ✅ Send notifications

# \- ✅ Monitor platform activity

# 

# \## 🔒 Security Features

# 

# \- Password hashing (bcrypt)

# \- Role-based access control

# \- SQL injection prevention (prepared statements)

# \- XSS protection (input sanitization)

# \- Session management

# \- File upload validation

# 

# \## 📊 Database Schema

# 

# 20 interconnected tables:

# \- `users`, `clients`, `therapists`

# \- `cases`, `appointments`, `sessions`

# \- `assessments`, `assessment\_results`

# \- `activities`, `activity\_submissions`

# \- `focus\_games`, `focus\_results`

# \- `messages`, `alerts`, `notifications`

# \- `therapist\_availability`

# \- And more...

# 

# \## 🌐 Deployment

# 

# \### Local Development

# ```bash

# http://localhost/zat

# ```

# 

# \### Production Deployment

# 1\. Upload files to web server

# 2\. Create MySQL database

# 3\. Import database.sql

# 4\. Update config/database.php with production credentials

# 5\. Enable HTTPS

# 6\. Set proper file permissions

# 7\. Configure email settings

# 

# \## 🐛 Troubleshooting

# 

# \### Database Connection Fails

# \- Check XAMPP MySQL is running

# \- Verify database name is `zat\_db`

# \- Check credentials in config/database.php

# 

# \### Pages Show Blank

# \- Enable PHP error reporting

# \- Check Apache error logs

# \- Verify file permissions

# 

# \### File Upload Issues

# \- Check uploads/ folder permissions

# \- Verify PHP upload\_max\_filesize setting

# \- Check post\_max\_size in php.ini

# 

# \## 📞 Support

# 

# For questions or issues:

# \- Email: info@zat.ps

# \- University: Palestine Technical University (Kadoorie)

# 

# \## 📝 License

# 

# This project is created as a graduation project for educational purposes.

# 

# \## 🙏 Acknowledgments

# 

# \- \*\*Supervisor:\*\* Eng. Nagham Hamad

# \- \*\*Faculty:\*\* Engineering and Technology

# \- \*\*Department:\*\* Computer Systems Engineering

# \- Palestine Technical University (Kadoorie)

# \- The real counseling center in Ramallah that inspired this project

# 

# \---

# 



