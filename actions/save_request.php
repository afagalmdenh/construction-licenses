<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'غير مصرح']);
    exit;
}

// التحقق من طريقة الإرسال
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('طريقة طلب غير صحيحة');
}

// استلام البيانات
$isEdit = isset($_POST['id']) && !empty($_POST['id']);
$id = $isEdit ? (int)$_POST['id'] : null;

// البيانات الأساسية
$request_number = $_POST['request_number'] ?? '';
$date_hijri = $_POST['date_hijri'] ?? '';
$date_gregorian = $_POST['date_gregorian'] ?? '';
$license_type = $_POST['license_type'] ?? '';
$region = $_POST['region'] ?? '';
$neighborhood_unit = $_POST['neighborhood_unit'] ?? '';
$building_floor = $_POST['building_floor'] ?? '';
$applicant_name = $_POST['applicant_name'] ?? '';
$applicant_phone = $_POST['applicant_phone'] ?? '';
$applicant_signature = $_POST['applicant_signature'] ?? '';
$directed_engineer_name = $_POST['directed_engineer_name'] ?? '';

// بيانات الاتجاهات (JSON)
$directions = isset($_POST['directions']) ? $_POST['directions'] : [];
$directions_json = json_encode($directions, JSON_UNESCAPED_UNICODE);

// بيانات إضافية
$land_area_deed = $_POST['land_area_deed'] ?? null;
$land_area_projection = $_POST['land_area_projection'] ?? null;
$building_area = $_POST['building_area'] ?? null;
$existing_building_desc = $_POST['existing_building_desc'] ?? '';
$prev_floors_material = $_POST['prev_floors_material'] ?? '';
$license_purpose = $_POST['license_purpose'] ?? '';
$zone_type = $_POST['zone_type'] ?? '';
$floors_count = $_POST['floors_count'] ?? null;
$license_material = $_POST['license_material'] ?? '';
$shops_prev_count = $_POST['shops_prev_count'] ?? null;
$shops_req_count = $_POST['shops_req_count'] ?? null;
$parking_area = $_POST['parking_area'] ?? null;
$block_type = $_POST['block_type'] ?? '';
$karf_data = $_POST['karf_data'] ?? '';
$central_setback = $_POST['central_setback'] ?? '';
$flood_location = $_POST['flood_location'] ?? '';

// آراء وتواقيع
$engineer_opinion = $_POST['engineer_opinion'] ?? '';
$region_engineer_name = $_POST['region_engineer_name'] ?? '';
$region_engineer_signature = $_POST['region_engineer_signature'] ?? '';
$review_engineer_name = $_POST['review_engineer_name'] ?? '';
$review_engineer_signature = $_POST['review_engineer_signature'] ?? '';
$head_of_dept_name = $_POST['head_of_dept_name'] ?? '';
$head_of_dept_signature = $_POST['head_of_dept_signature'] ?? '';

// معالجة رفع الصورة
$croki_image_path = '';
if ($isEdit) {
    // جلب المسار القديم لحذفه إذا رفع صورة جديدة
    $stmt = $db->prepare("SELECT croki_image_path FROM requests WHERE id = ?");
    $stmt->execute([$id]);
    $old = $stmt->fetchColumn();
} else {
    $old = null;
}

if (isset($_FILES['croki_image']) && $_FILES['croki_image']['error'] == UPLOAD_ERR_OK) {
    $upload = uploadImage($_FILES['croki_image'], $old ? '../' . $old : null);
    if ($upload['success']) {
        $croki_image_path = $upload['path'];
    } else {
        // فشل الرفع، نستخدم القديم إن وجد
        $croki_image_path = $isEdit ? $old : '';
        // يمكن تسجيل الخطأ
    }
} else {
    // لم يتم رفع صورة جديدة
    $croki_image_path = $isEdit ? $old : '';
}

// التحقق من الحقول الإجبارية
if (empty($request_number) || empty($license_type) || empty($applicant_name)) {
    die('الرجاء ملء جميع الحقول الإجبارية');
}

try {
    if ($isEdit) {
        // تحديث
        $sql = "UPDATE requests SET
                request_number = ?, date_hijri = ?, date_gregorian = ?, license_type = ?,
                region = ?, neighborhood_unit = ?, building_floor = ?, applicant_name = ?,
                applicant_phone = ?, applicant_signature = ?, directed_engineer_name = ?,
                directions_data = ?, land_area_deed = ?, land_area_projection = ?, building_area = ?,
                existing_building_desc = ?, prev_floors_material = ?, license_purpose = ?,
                zone_type = ?, floors_count = ?, license_material = ?, shops_prev_count = ?,
                shops_req_count = ?, parking_area = ?, block_type = ?, karf_data = ?,
                central_setback = ?, flood_location = ?, engineer_opinion = ?,
                region_engineer_name = ?, region_engineer_signature = ?, review_engineer_name = ?,
                review_engineer_signature = ?, head_of_dept_name = ?, head_of_dept_signature = ?,
                croki_image_path = ?
                WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $request_number, $date_hijri, $date_gregorian, $license_type,
            $region, $neighborhood_unit, $building_floor, $applicant_name,
            $applicant_phone, $applicant_signature, $directed_engineer_name,
            $directions_json, $land_area_deed, $land_area_projection, $building_area,
            $existing_building_desc, $prev_floors_material, $license_purpose,
            $zone_type, $floors_count, $license_material, $shops_prev_count,
            $shops_req_count, $parking_area, $block_type, $karf_data,
            $central_setback, $flood_location, $engineer_opinion,
            $region_engineer_name, $region_engineer_signature, $review_engineer_name,
            $review_engineer_signature, $head_of_dept_name, $head_of_dept_signature,
            $croki_image_path, $id
        ]);
        $newId = $id;
    } else {
        // إدراج جديد
        $sql = "INSERT INTO requests (
                request_number, date_hijri, date_gregorian, license_type,
                region, neighborhood_unit, building_floor, applicant_name,
                applicant_phone, applicant_signature, directed_engineer_name,
                directions_data, land_area_deed, land_area_projection, building_area,
                existing_building_desc, prev_floors_material, license_purpose,
                zone_type, floors_count, license_material, shops_prev_count,
                shops_req_count, parking_area, block_type, karf_data,
                central_setback, flood_location, engineer_opinion,
                region_engineer_name, region_engineer_signature, review_engineer_name,
                review_engineer_signature, head_of_dept_name, head_of_dept_signature,
                croki_image_path, created_by
            ) VALUES (
                ?, ?, ?, ?,
                ?, ?, ?, ?,
                ?, ?, ?,
                ?, ?, ?, ?,
                ?, ?, ?,
                ?, ?, ?, ?,
                ?, ?, ?, ?,
                ?, ?, ?,
                ?, ?, ?,
                ?, ?, ?,
                ?, ?
            )";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $request_number, $date_hijri, $date_gregorian, $license_type,
            $region, $neighborhood_unit, $building_floor, $applicant_name,
            $applicant_phone, $applicant_signature, $directed_engineer_name,
            $directions_json, $land_area_deed, $land_area_projection, $building_area,
            $existing_building_desc, $prev_floors_material, $license_purpose,
            $zone_type, $floors_count, $license_material, $shops_prev_count,
            $shops_req_count, $parking_area, $block_type, $karf_data,
            $central_setback, $flood_location, $engineer_opinion,
            $region_engineer_name, $region_engineer_signature, $review_engineer_name,
            $review_engineer_signature, $head_of_dept_name, $head_of_dept_signature,
            $croki_image_path, $_SESSION['user_id']
        ]);
        $newId = $db->lastInsertId();
    }

    // التوجيه إلى صفحة العرض
    header("Location: ../pages/view.php?id=$newId");
    exit;

} catch (PDOException $e) {
    // في بيئة الإنتاج، سجل الخطأ ولا تعرضه
    die("حدث خطأ في قاعدة البيانات: " . $e->getMessage());
}
