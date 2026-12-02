# Vitora Holdings — Semester II Dynamic Web Platform

> **Institution:** Sai Pali Institute of Technology and Management (SITM)  
> **Programme:** Diploma in Software Engineering  
> **Student:** Ajuna Emmanuel Praise &bull; **Semester:** 2  
> **Subject:** Semester II Dynamic Web Project  
> **Academic Release:** October 2026

---

## 1. Project Overview & Mandatory Scope

The **Vitora Holdings Dynamic Web Platform** is an enterprise-grade full-stack web application developed to fulfill all guidelines stipulated by the Department of Software Engineering for the Semester II project.

Building upon the Semester 1 frontend foundation, this application incorporates complete backend persistence, session management, dynamic media rendering, security protections, and automated email communication.

### Technology Stack:
- **Frontend Presentation:** HTML5, CSS3, Bootstrap 5.3 UI Framework, Vanilla JavaScript, jQuery 3.7.1.
- **Backend Architecture:** PHP 8.x (Object-Oriented, PDO Prepared Statements).
- **Database System:** MySQL (InnoDB engine, utf8mb4 encoding, normalized relations with foreign keys).
- **Security & Mailer:** Google reCAPTCHA v3 API, bcrypt password hashing, CSRF protection, and PHPMailer v7.3.0 SMTP notifications (installed via Composer).

---

## 2. Mandatory Features Implementation Matrix

| Mandatory Feature (SITM Notice) | Implementation File(s) | Technical Description |
| :--- | :--- | :--- |
| **1. Registration System** | `register.php`, `config/db.php` | Secure user sign-up with email validation, duplicate detection, and native bcrypt password hashing via `password_hash()`. |
| **2. Login & Session Management** | `login.php`, `logout.php`, `includes/header.php` | Authenticated session state tracking using `$_SESSION`, automatic `session_regenerate_id()` security, and role-based routing. |
| **3. Admin & User Dashboards** | `user/dashboard.php`, `admin/dashboard.php`, `admin/contacts.php`, `admin/users.php` | Personalized client portal for inquiry history and profile editing; executive admin console for aggregate metrics and user directory administration. |
| **4. Contact Us Form** | `contact.php`, `config/mailer.php`, `database/vitora_db.sql` | Submissions authenticated via Google reCAPTCHA v3, stored in MySQL `contact_submissions`, and triggering automated email notifications. |
| **5. Photo Gallery** | `gallery.php`, `admin/gallery.php` | Dynamic media rendering from MySQL, instant jQuery category filtering tabs, live search input, modal lightbox preview, and admin photo uploader. |

---

## 3. Quick Start & Setup Guide

### Step 1: Place Project in Web Root
Copy or link the project directory into your web server document root:
- **XAMPP:** `C:\xampp\htdocs\vitora_sem2`
- **WAMP:** `C:\wamp64\www\vitora_sem2`
- **Laragon:** `C:\laragon\www\vitora_sem2`
- **Or Built-in PHP Server:**
  ```bash
  cd "D:\Ajuna Emmanuel Praise SEM2 project"
  php -S localhost:8000
  ```

### Step 2: Import MySQL Database
1. Launch **phpMyAdmin** (`http://localhost/phpmyadmin`) or your MySQL client.
2. Create database `vitora_db` (or import directly):
   - Click **Import** &rarr; Select `database/vitora_db.sql` &rarr; Execute.
3. Database configuration is defined in `config/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'vitora_db');
   ```

### Step 3: Access Default Evaluator Accounts

| Role | Email Address | Password |
| :--- | :--- | :--- |
| **Executive Administrator** | `admin@vitoraholdings.com` | `Password@2026` |
| **Registered Client** | `client@vitoraholdings.com` | `Password@2026` |

---

## 4. Directory Structure

```text
D:\Ajuna Emmanuel Praise SEM2 project/
├── index.php                         # Dynamic Homepage (Hero video, live featured gallery, statistics)
├── about.php                         # Corporate History, Timeline, Executive Team, Governance
├── services.php                      # 4 Strategic Pillars & Commercial Quotation Modal Form
├── gallery.php                       # Dynamic Photo Gallery with jQuery Category Filtering & Lightbox
├── contact.php                       # Contact Desk (MySQL Save, Google reCAPTCHA v3, Email Notification)
├── register.php                      # Secure User Registration (Bcrypt hashing, validation)
├── login.php                         # Authentication & Session Management Engine
├── logout.php                        # Secure Session Destruction & Cookie Expiration
│
├── admin/                            # Administrative Control Suite (Requires Admin Role)
│   ├── dashboard.php                 # Aggregate Metrics, Recent Inquiries & Activity Monitor
│   ├── gallery.php                   # Dynamic Gallery Manager (Upload, Edit, Delete Photos)
│   ├── contacts.php                  # Client Inquiries Management & Official Reply Portal
│   ├── quotes.php                    # B2B Quotation Pipeline Management
│   └── users.php                     # User Directory & Role Administration
│
├── user/                             # Authenticated Client Suite
│   └── dashboard.php                 # Personal Inquiries History, Profile & Password Editor
│
├── config/                           # System Configuration
│   ├── db.php                        # PDO Database Connection, Session Config & Auth Helpers
│   └── mailer.php                    # Email Notification Dispatcher & Local Audit Logger
│
├── includes/                         # Global Templates
│   ├── header.php                    # Dynamic Navigation, Session Badges, Bootstrap 5 & jQuery Links
│   └── footer.php                    # Corporate Footer, Navigation Links, Back-to-Top Script
│
├── database/                         # Relational Database Schema
│   └── vitora_db.sql                 # MySQL Tables (users, contact_submissions, gallery_images, etc.)
│
├── assets/                           # Static Media Assets
│   ├── css/styles.css                # Master Design System (Navy #0D1B2A, Gold #C8973A, Themes)
│   ├── js/main.js                    # UI Micro-interactions, jQuery Gallery Filters & Search
│   ├── images/                       # Leadership portraits, operational illustrations, logos
│   └── videos/                       # Dual hero video backgrounds
│
├── uploads/gallery/                  # User & Admin Uploaded Gallery Photographs
├── docs/                             # Official Academic Submission Documents
│   ├── Ajuna_Emmanuel_Semester_II_Project_Proposal.docx
│   ├── Ajuna_Emmanuel_Semester_II_Dynamic_Web_SRS.docx
│   └── Ajuna_Emmanuel_Semester_II_Presentation.pptx
├── vendor/                           # Composer Packages (phpmailer/phpmailer)
├── composer.json                     # PHP Dependency Manifest
├── composer.lock                     # Locked Dependency Versions
└── logs/                             # Audit & Local Fallback Logs (Email notifications)
```

---

## 5. Academic Compliance & SRS Documentation

As mandated by the SITM Semester II guidelines, the full **Software Requirements Specification (SRS)** document has been compiled and saved directly to the student Desktop at:
`C:\Users\AEmmy22\Desktop\Ajuna_Emmanuel_Semester_II_Dynamic_Web_SRS.docx`
