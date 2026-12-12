# Haja 🤝

* **Academic Project:** Web Programming Applications Course Requirement

* **Major:** Computer Science, Third Stage

* **Academic Year:** 2026 – 2027

* **Author:** Mustafa A. Ghafour

* **Special Thanks:** Teba Naji Nouri (for contributing to the project idea and styling)

## 📖 Introduction

In an era where community solidarity and peer-to-peer support are more vital than ever, **Haja** emerges as a digital bridge connecting individuals in need with those willing to lend a helping hand. Whether it is lecture notes, textbooks, financial aid, devices, or tutoring, Haja provides an organized, bilingual, and accessible platform that transforms goodwill into structured action. The platform simplifies the process of requesting and offering assistance while rewarding active contributors through an integrated **Points System**.

## 🎯 Theoretical Framework & Benefits

* **Social Impact & Mutual Aid:** The core objective is to foster a culture of cooperation and social solidarity within the community (especially among students), ensuring that resources and knowledge are shared rather than wasted.

* **Efficiency & Organization:** Instead of scattered requests on social media groups, Haja categorizes every need (Lecture Notes, Textbooks, Financial Aid, Devices & Tools, Tutoring & Advice, Other) with advanced filtering by keyword, category, and status (`Open`, `In Progress`, `Resolved`).

* **Gamification & Motivation (Points System):** A key theoretical aspect of this project is encouraging continuous participation through positive reinforcement. Every time a request is confirmed as resolved by its owner, the helper automatically receives **+1 Point**, featured in the platform's **Top Helpers Leaderboard**.

* **Privacy & Security:** Contact information is dynamically protected and only revealed to authenticated users, ensuring a safer interaction environment, alongside role-based access control (RBAC) for administrators.

## 💻 Practical Implementation

### Technical Stack

* **PHP (Procedural with MySQLi):** Server-side logic, session management, authentication, and database operations.

* **MySQL (`haja_db`):** Relational database with automated schema initialization, foreign key constraints, and default seeding.

* **HTML5 & CSS3:** Semantic structure, responsive layouts, and custom bilingual (`RTL`/`LTR`) styling.

* **JavaScript (Vanilla):** Interactive mobile navigation and staggered entrance animations for UI components.

### Design Philosophy: Glassmorphism

The UI utilizes a modern **Glassmorphism** aesthetic achieved through CSS properties such as `backdrop-filter: blur(14px)`, semi-transparent RGBA backgrounds, soft floating background orbs, and subtle borders. The color palette blends a calm light-blue gradient background with deep Navy typography and vibrant Orange accents for primary calls to action. It fully supports bilingual typography using **Cairo** for Arabic (`RTL`) and **Inter** for English (`LTR`).

### Programming Logic & Database Architecture

The platform is driven by automated backend initialization and a structured request lifecycle:

* **Auto-Setup & Seeding (`config/db.php`):** On first run, the system automatically creates the `haja_db` database, builds the three relational tables (`users`, `categories`, `requests`), seeds 6 default categories, and initializes the default admin account with a securely hashed password (`password_hash`).

* **Relational Integrity:** Deleting a user cascades to their requests (`ON DELETE CASCADE`), deleting a helper safely nullifies the `helper_id` without losing the request (`ON DELETE SET NULL`), and categories linked to existing requests cannot be deleted (`ON DELETE RESTRICT`).

* **Request Lifecycle:**

  1. A registered user publishes a request (`open`).

  2. Another user clicks **"I Can Help"**, assigning themselves as `helper_id` and shifting the status to `in_progress`.

  3. The request owner either confirms **"Resolved"** (setting status to `resolved`, recording `resolved_at`, and awarding `+1` point to the helper) or marks **"Not Resolved"** (reopening the request and clearing `helper_id`).

* **Bilingual Localization:** Language switching is managed via a 30-day HTTP cookie (`lang`), dynamically loading translation dictionaries (`lang/ar.php` and `lang/en.php`) and toggling the document direction.

## 📂 Project Architecture

```
Haja/
│
├── index.php
├── add_request.php
├── request_details.php
├── profile.php
├── login.php
├── register.php
├── logout.php
├── switch_lang.php
├── admin/
│   ├── dashboard.php
│   ├── users.php
│   ├── requests.php
│   └── categories.php
├── config/
│   └── db.php
├── includes/
│   ├── auth_check.php
│   ├── functions.php
│   ├── header.php
│   ├── footer.php
│   └── lang_init.php
├── lang/
│   ├── ar.php
│   └── en.php
└── assets/
    ├── css/
    │   └── style.css
    ├── js/
    │   └── main.js
    └── images/
        ├── ar-logo.png
        └── en-logo.png

```

## 🖥️ User Interface & Page Walkthrough

The project consists of interconnected, fully responsive pages covering both regular users and administrators:

1. **Home Page (`index.php`)**
   Features a split Hero Section with floating badge cards and the bilingual logo, followed by a filter bar (search, category, status) and a responsive grid of active requests.

2. **Authentication Pages (`register.php`, `login.php`, `logout.php`)**
   Provide secure account creation and login with `password_verify`, session tracking, and account suspension checks.

3. **Add Request Page (`add_request.php`)**
   A clean glassmorphic form allowing authenticated users to publish a new need with a title, category, city, optional contact info, and detailed description.

4. **Request Details Page (`request_details.php`)**
   Displays full request metadata, protects contact info from guests, and dynamically renders lifecycle actions (`I Can Help`, `Resolved`, `Not Resolved`, `Delete`) based on the user's role and ownership.

5. **User Profile Page (`profile.php`)**
   Shows the user's information, their total **Points** balance, and two organized sections for **My Requests** and **My Helps**.

6. **Admin Panel (`admin/`)**
   Protected by role verification (`role == 'admin'`), including:

   * **Dashboard (`dashboard.php`):** Platform statistics and the Top 10 Helpers leaderboard.

   * **Users Management (`users.php`):** Ban or activate user accounts (preventing admins from banning themselves).

   * **Requests Management (`requests.php`):** Monitor and delete requests directly.

   * **Categories Management (`categories.php`):** Add bilingual categories and delete unused ones.

## ✅ Conclusion

**Haja** successfully integrates full-stack PHP/MySQL development with a modern, bilingual Glassmorphism user interface. By combining automated database provisioning, structured relational integrity, role-based administration, and a motivating points system, the project stands as a functional, real-world web application that serves both technical excellence and community solidarity.