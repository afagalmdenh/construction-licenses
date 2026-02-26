<?php
require_once 'includes/db.php';

try {
    // إنشاء جدول users
    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role VARCHAR(20) DEFAULT 'admin',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // إنشاء جدول requests
    $db->exec("
        CREATE TABLE IF NOT EXISTS requests (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            request_number VARCHAR(20) UNIQUE NOT NULL,
            date_hijri VARCHAR(15),
            date_gregorian DATE,
            license_type TEXT CHECK(license_type IN ('بناء', 'تسوير')) NOT NULL,
            region VARCHAR(100),
            neighborhood_unit VARCHAR(50),
            building_floor VARCHAR(50),
            applicant_name VARCHAR(150) NOT NULL,
            applicant_phone VARCHAR(20),
            applicant_signature VARCHAR(100),
            directed_engineer_name VARCHAR(100),
            directions_data TEXT,  -- JSON string
            land_area_deed DECIMAL(10,2),
            land_area_projection DECIMAL(10,2),
            building_area DECIMAL(10,2),
            existing_building_desc TEXT,
            prev_floors_material VARCHAR(100),
            license_purpose VARCHAR(255),
            zone_type TEXT CHECK(zone_type IN ('تجارية', 'سكنية')),
            floors_count INTEGER,
            license_material VARCHAR(100),
            shops_prev_count INTEGER,
            shops_req_count INTEGER,
            parking_area DECIMAL(10,2),
            block_type TEXT CHECK(block_type IN ('صخرية', 'ترابية')),
            karf_data VARCHAR(255),
            central_setback VARCHAR(255),
            flood_location VARCHAR(100),
            croki_image_path VARCHAR(255),
            engineer_opinion TEXT,
            region_engineer_name VARCHAR(100),
            region_engineer_signature VARCHAR(100),
            review_engineer_name VARCHAR(100),
            review_engineer_signature VARCHAR(100),
            head_of_dept_name VARCHAR(100),
            head_of_dept_signature VARCHAR(100),
            created_by INTEGER,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
        )
    ");

    // إضافة مستخدم افتراضي (admin / password: admin123) - يمكنك تغييره لاحقاً
    $hashed = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT OR IGNORE INTO users (username, password) VALUES (?, ?)");
    $stmt->execute(['admin', $hashed]);

    echo "تم إنشاء قاعدة البيانات بنجاح!\n";
} catch (PDOException $e) {
    die("خطأ في إنشاء الجداول: " . $e->getMessage());
}
