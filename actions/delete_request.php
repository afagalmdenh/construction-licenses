<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    die('معرف الطلب غير صحيح');
}

// يمكن حذف الصورة المرتبطة أولاً
$stmt = $db->prepare("SELECT croki_image_path FROM requests WHERE id = ?");
$stmt->execute([$id]);
$imagePath = $stmt->fetchColumn();
if ($imagePath && file_exists('../' . $imagePath)) {
    unlink('../' . $imagePath);
}

// حذف الطلب
$stmt = $db->prepare("DELETE FROM requests WHERE id = ?");
$stmt->execute([$id]);

redirect('../pages/index.php');
