<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit = $id > 0;
$request = null;
$directions = [];

// إذا كان تعديلاً، نجلب البيانات
if ($isEdit) {
    $stmt = $db->prepare("SELECT * FROM requests WHERE id = ?");
    $stmt->execute([$id]);
    $request = $stmt->fetch();
    if (!$request) {
        die('الطلب غير موجود');
    }
    // فك تشفير JSON للاتجاهات
    $directions = json_decode($request['directions_data'], true) ?: [];
}

// توليد رقم اقتراح تلقائي للإضافة
$suggestedNumber = generateRequestNumber();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? 'تعديل' : 'إضافة'; ?> طلب ترخيص</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="assets/css/print.css" media="print">
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <style>
        .form-card { margin-bottom: 20px; }
        .directions-table th, .directions-table td { text-align: center; vertical-align: middle; }
        .directions-table input { width: 100%; min-width: 80px; }
    </style>
</head>
<body>
    <!-- شريط التنقل -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">نظام تراخيص البناء</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">الطلبات</a></li>
                </ul>
                <span class="navbar-text text-white ms-3">
                    <?php echo $_SESSION['username']; ?>
                </span>
                <a href="../logout.php" class="btn btn-outline-light btn-sm">تسجيل خروج</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4><?php echo $isEdit ? 'تعديل الطلب رقم: ' . escape($request['request_number']) : 'إضافة طلب جديد'; ?></h4>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> العودة للقائمة</a>
        </div>

        <form action="../actions/save_request.php" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?php echo $id; ?>">
            <?php endif; ?>

            <!-- البطاقة 1: معلومات أساسية -->
            <div class="card form-card">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-info-circle"></i> معلومات أساسية
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">رقم الطلب <span class="text-danger">*</span></label>
                            <input type="text" name="request_number" class="form-control" required
                                   value="<?php echo $isEdit ? escape($request['request_number']) : $suggestedNumber; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">التاريخ هجري</label>
                            <input type="text" name="date_hijri" class="form-control" placeholder="مثال: 15/07/1445"
                                   value="<?php echo $isEdit ? escape($request['date_hijri']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">التاريخ ميلادي</label>
                            <input type="date" name="date_gregorian" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['date_gregorian']) : ''; ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- البطاقة 2: بيانات الطلب ومقدمه -->
            <div class="card form-card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-user"></i> بيانات الطلب ومقدمه
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">نوع الرخصة <span class="text-danger">*</span></label>
                            <select name="license_type" class="form-select" required>
                                <option value="بناء" <?php echo ($isEdit && $request['license_type'] == 'بناء') ? 'selected' : ''; ?>>بناء</option>
                                <option value="تسوير" <?php echo ($isEdit && $request['license_type'] == 'تسوير') ? 'selected' : ''; ?>>تسوير</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">المنطقة</label>
                            <input type="text" name="region" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['region']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">وحدة جوار</label>
                            <input type="text" name="neighborhood_unit" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['neighborhood_unit']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">الدور المراد بناؤه</label>
                            <input type="text" name="building_floor" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['building_floor']) : ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">اسم مقدم الطلب ثلاثياً <span class="text-danger">*</span></label>
                            <input type="text" name="applicant_name" class="form-control" required
                                   value="<?php echo $isEdit ? escape($request['applicant_name']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">رقم التلفون</label>
                            <input type="text" name="applicant_phone" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['applicant_phone']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">التوقيع (نص)</label>
                            <input type="text" name="applicant_signature" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['applicant_signature']) : ''; ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- البطاقة 3: توجيه المهندس -->
            <div class="card form-card">
                <div class="card-header bg-warning text-dark">
                    <i class="fas fa-hard-hat"></i> توجيه المهندس
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">اسم المهندس الموجه للكشف</label>
                            <input type="text" name="directed_engineer_name" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['directed_engineer_name']) : ''; ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- البطاقة 4: جدول الاتجاهات (الأهم) -->
            <div class="card form-card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-compass"></i> جدول الاتجاهات والبيانات
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered directions-table">
                            <thead>
                                <tr>
                                    <th>الاتجاه</th>
                                    <th>بيانات الأرض (الحدود)</th>
                                    <th>بيانات الأرض (الأبعاد)</th>
                                    <th>بيانات البناء (الارتداد)</th>
                                    <th>بيانات البناء (الأبعاد)</th>
                                    <th>بيانات الشارع (العرض)</th>
                                    <th>بيانات الشارع (الرقم)</th>
                                    <th>بيانات الشارع (النوع)</th>
                                    <th>مواقف السيارات (الحدود)</th>
                                    <th>مواقف السيارات (الأبعاد)</th>
                                    <th>مواقف السيارات (المساحة)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $directionsList = ['شمالاً', 'جنوباً', 'شرقاً', 'غرباً'];
                                $fieldKeys = ['land_border', 'land_dimension', 'building_setback', 'building_dimension',
                                              'street_width', 'street_number', 'street_type',
                                              'parking_border', 'parking_dimension', 'parking_area'];
                                foreach ($directionsList as $dir):
                                    $dirKey = '';
                                    if ($dir == 'شمالاً') $dirKey = 'north';
                                    elseif ($dir == 'جنوباً') $dirKey = 'south';
                                    elseif ($dir == 'شرقاً') $dirKey = 'east';
                                    elseif ($dir == 'غرباً') $dirKey = 'west';
                                ?>
                                <tr>
                                    <td><?php echo $dir; ?></td>
                                    <?php foreach ($fieldKeys as $field): ?>
                                        <td>
                                            <input type="text" name="directions[<?php echo $dirKey; ?>][<?php echo $field; ?>]"
                                                   class="form-control"
                                                   value="<?php echo isset($directions[$dirKey][$field]) ? escape($directions[$dirKey][$field]) : ''; ?>">
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- البطاقة 5: المساحات والبيانات الفنية -->
            <div class="card form-card">
                <div class="card-header bg-secondary text-white">
                    <i class="fas fa-chart-area"></i> المساحات والبيانات الفنية
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">مساحة الأرض حسب البصيرة (م²)</label>
                            <input type="number" step="0.01" name="land_area_deed" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['land_area_deed']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">مساحة الأرض حسب الإسقاط (م²)</label>
                            <input type="number" step="0.01" name="land_area_projection" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['land_area_projection']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">مساحة البناء (م²)</label>
                            <input type="number" step="0.01" name="building_area" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['building_area']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">البناء الموجود على الأرض</label>
                            <input type="text" name="existing_building_desc" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['existing_building_desc']) : ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">نوع مادة البناء للطوابق السابقة</label>
                            <input type="text" name="prev_floors_material" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['prev_floors_material']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">الغرض من الترخيص</label>
                            <input type="text" name="license_purpose" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['license_purpose']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">نوع المنطقة</label>
                            <select name="zone_type" class="form-select">
                                <option value="">اختر</option>
                                <option value="تجارية" <?php echo ($isEdit && $request['zone_type'] == 'تجارية') ? 'selected' : ''; ?>>تجارية</option>
                                <option value="سكنية" <?php echo ($isEdit && $request['zone_type'] == 'سكنية') ? 'selected' : ''; ?>>سكنية</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">الطوابق المراد الترخيص لها</label>
                            <input type="number" name="floors_count" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['floors_count']) : ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">المادة المرخصة للبناء</label>
                            <input type="text" name="license_material" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['license_material']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">عدد فتحات الدكاكين السابقة</label>
                            <input type="number" name="shops_prev_count" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['shops_prev_count']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">عدد فتحات الدكاكين المطلوب ترخيصها</label>
                            <input type="number" name="shops_req_count" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['shops_req_count']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">مساحة مواقف السيارات (م²)</label>
                            <input type="number" step="0.01" name="parking_area" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['parking_area']) : ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">نوع البلك</label>
                            <select name="block_type" class="form-select">
                                <option value="">اختر</option>
                                <option value="صخرية" <?php echo ($isEdit && $request['block_type'] == 'صخرية') ? 'selected' : ''; ?>>صخرية</option>
                                <option value="ترابية" <?php echo ($isEdit && $request['block_type'] == 'ترابية') ? 'selected' : ''; ?>>ترابية</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">الكرف</label>
                            <input type="text" name="karf_data" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['karf_data']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">الارتداد في الوسط</label>
                            <input type="text" name="central_setback" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['central_setback']) : ''; ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">موقع الأرض من مجاري السيول</label>
                            <input type="text" name="flood_location" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['flood_location']) : ''; ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- البطاقة 6: الكروكي -->
            <div class="card form-card">
                <div class="card-header bg-dark text-white">
                    <i class="fas fa-image"></i> الكروكي
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">صورة الكروكي</label>
                            <input type="file" name="croki_image" class="form-control" accept="image/*" id="croki_image_input">
                            <?php if ($isEdit && !empty($request['croki_image_path'])): ?>
                                <div class="mt-2">
                                    <img src="../<?php echo $request['croki_image_path']; ?>" alt="الكروكي" class="img-preview" style="max-width: 200px; max-height: 200px;">
                                    <p class="text-muted">الصورة الحالية. يمكنك رفع صورة جديدة لاستبدالها.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- البطاقة 7: آراء وتواقيع -->
            <div class="card form-card">
                <div class="card-header bg-danger text-white">
                    <i class="fas fa-pen"></i> آراء وتواقيع
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">رأي المهندس</label>
                            <textarea name="engineer_opinion" rows="3" class="form-control"><?php echo $isEdit ? escape($request['engineer_opinion']) : ''; ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">اسم مهندس المنطقة</label>
                            <input type="text" name="region_engineer_name" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['region_engineer_name']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">توقيع مهندس المنطقة</label>
                            <input type="text" name="region_engineer_signature" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['region_engineer_signature']) : ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">اسم مهندس المراجعة</label>
                            <input type="text" name="review_engineer_name" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['review_engineer_name']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">توقيع مهندس المراجعة</label>
                            <input type="text" name="review_engineer_signature" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['review_engineer_signature']) : ''; ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">اسم رئيس القسم</label>
                            <input type="text" name="head_of_dept_name" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['head_of_dept_name']) : ''; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">توقيع رئيس القسم</label>
                            <input type="text" name="head_of_dept_signature" class="form-control"
                                   value="<?php echo $isEdit ? escape($request['head_of_dept_signature']) : ''; ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- أزرار التحكم -->
            <div class="mb-4">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i> <?php echo $isEdit ? 'تحديث الطلب' : 'حفظ الطلب'; ?>
                </button>
                <a href="index.php" class="btn btn-secondary btn-lg">إلغاء</a>
            </div>
        </form>
    </div>

    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>