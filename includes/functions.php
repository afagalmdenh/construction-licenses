<?php
// دوال مساعدة

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function escape($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function generateRequestNumber() {
    return date('Y') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

// التحقق من صحة الصورة المرفوعة
function validateUploadedImage($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'message' => 'خطأ في رفع الملف'];
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['valid' => false, 'message' => 'حجم الملف يتجاوز 2 ميجابايت'];
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return ['valid' => false, 'message' => 'الامتداد غير مسموح به (مسموح: jpg, png, gif)'];
    }
    return ['valid' => true, 'ext' => $ext];
}

// حفظ الصورة
function uploadImage($file, $oldPath = null) {
    $result = validateUploadedImage($file);
    if (!$result['valid']) {
        return ['success' => false, 'message' => $result['message']];
    }
    
    // حذف الصورة القديمة إذا وجدت
    if ($oldPath && file_exists($oldPath)) {
        unlink($oldPath);
    }
    
    // إنشاء اسم فريد
    $filename = time() . '_' . uniqid() . '.' . $result['ext'];
    $targetPath = UPLOAD_DIR . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'path' => 'assets/uploads/' . $filename];
    } else {
        return ['success' => false, 'message' => 'فشل حفظ الملف'];
    }
}
?>
