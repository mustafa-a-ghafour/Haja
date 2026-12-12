<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "haja_db";

$admin_email = "mustafa@admin.iq";
$admin_password = "mustafa";

$conn = mysqli_connect($host, $user, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
mysqli_select_db($conn, $database);
mysqli_set_charset($conn, "utf8mb4");

$users_table = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) DEFAULT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    zeina_points INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
mysqli_query($conn, $users_table);

$categories_table = "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name_ar VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
mysqli_query($conn, $categories_table);

$requests_table = "CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    helper_id INT DEFAULT NULL,
    title VARCHAR(180) NOT NULL,
    description TEXT NOT NULL,
    city VARCHAR(100) DEFAULT NULL,
    contact_info VARCHAR(150) DEFAULT NULL,
    status ENUM('open', 'in_progress', 'resolved') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (helper_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
mysqli_query($conn, $requests_table);

// Seed default categories if empty
$cat_check = mysqli_query($conn, "SELECT COUNT(*) AS total FROM categories");
$cat_row = mysqli_fetch_assoc($cat_check);
if ($cat_row['total'] == 0) {
    mysqli_query($conn, "INSERT INTO categories (name_ar, name_en) VALUES
        ('ملازم ومحاضرات', 'Lecture Notes'),
        ('كتب دراسية', 'Textbooks'),
        ('مساعدة مادية', 'Financial Aid'),
        ('أجهزة وأدوات', 'Devices & Tools'),
        ('تدريس واستشارة', 'Tutoring & Advice'),
        ('أخرى', 'Other')");
}

// Seed default admin account
$admin_check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$admin_email'");
if (mysqli_num_rows($admin_check) == 0) {
    $admin_pass = password_hash($admin_password, PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users (full_name, email, phone, password_hash, role) VALUES ('مدير النظام', '$admin_email', '07700000000', '$admin_pass', 'admin')");
}
?>
