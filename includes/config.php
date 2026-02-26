<?php
// مسار قاعدة البيانات SQLite
define('DB_PATH', __DIR__ . '/../database.sqlite');

// مسار رفع الصور
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

// عنوان المشروع (للروابط)
define('BASE_URL', 'http://localhost:8080');

// بدء الجلسة
session_start();
?>
