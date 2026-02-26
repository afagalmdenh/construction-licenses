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

$stmt = $db->prepare("SELECT * FROM requests WHERE id = ?");
$stmt->execute([$id]);
$request = $stmt->fetch();
if (!$request) {
    die('الطلب غير موجود');
}

$directions = json_decode($request['directions_data'], true) ?: [];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض الطلب رقم <?php echo escape($request['request_number']); ?></title>
    <link rel="stylesheet" href="../assets/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/print.css" media="print">
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</head>
<body>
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
            <h4>تفاصيل الطلب رقم: <?php echo escape($request['request_number']); ?></h4>
            <div>
                <a href="form.php?id=<?php echo $id; ?>" class="btn btn-warning"><i class="fas fa-edit"></i> تعديل</a>
                <a href="print.php?id=<?php echo $id; ?>" target="_blank" class="btn btn-secondary"><i class="fas fa-print"></i> طباعة</a>
                <a href="index.php" class="btn btn-primary"><i class="fas fa-arrow-right"></i> العودة</a>
            </div>
        </div>

        <!-- بطاقة المعلومات الأساسية -->
        <div class="card view-section">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-info-circle"></i> معلومات أساسية
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">رقم الطلب</div>
                        <div class="view-value"><?php echo escape($request['request_number']); ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">التاريخ هجري</div>
                        <div class="view-value"><?php echo escape($request['date_hijri']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">التاريخ ميلادي</div>
                        <div class="view-value"><?php echo escape($request['date_gregorian']) ?: '—'; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- بيانات الطلب ومقدمه -->
        <div class="card view-section">
            <div class="card-header bg-success text-white">
                <i class="fas fa-user"></i> بيانات الطلب ومقدمه
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">نوع الرخصة</div>
                        <div class="view-value"><?php echo escape($request['license_type']); ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">المنطقة</div>
                        <div class="view-value"><?php echo escape($request['region']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">وحدة جوار</div>
                        <div class="view-value"><?php echo escape($request['neighborhood_unit']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">الدور المراد بناؤه</div>
                        <div class="view-value"><?php echo escape($request['building_floor']) ?: '—'; ?></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">اسم مقدم الطلب</div>
                        <div class="view-value"><?php echo escape($request['applicant_name']); ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">رقم التلفون</div>
                        <div class="view-value"><?php echo escape($request['applicant_phone']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">التوقيع</div>
                        <div class="view-value"><?php echo escape($request['applicant_signature']) ?: '—'; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- توجيه المهندس -->
        <div class="card view-section">
            <div class="card-header bg-warning text-dark">
                <i class="fas fa-hard-hat"></i> توجيه المهندس
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="view-label">اسم المهندس الموجه للكشف</div>
                        <div class="view-value"><?php echo escape($request['directed_engineer_name']) ?: '—'; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- جدول الاتجاهات -->
        <div class="card view-section">
            <div class="card-header bg-info text-white">
                <i class="fas fa-compass"></i> جدول الاتجاهات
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
                            $dirMap = ['north' => 'شمالاً', 'south' => 'جنوباً', 'east' => 'شرقاً', 'west' => 'غرباً'];
                            $fields = ['land_border', 'land_dimension', 'building_setback', 'building_dimension',
                                       'street_width', 'street_number', 'street_type',
                                       'parking_border', 'parking_dimension', 'parking_area'];
                            foreach ($dirMap as $key => $label):
                            ?>
                            <tr>
                                <td><?php echo $label; ?></td>
                                <?php foreach ($fields as $field): ?>
                                    <td><?php echo isset($directions[$key][$field]) ? escape($directions[$key][$field]) : '—'; ?></td>
                                <?php endforeach; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- المساحات والبيانات الفنية -->
        <div class="card view-section">
            <div class="card-header bg-secondary text-white">
                <i class="fas fa-chart-area"></i> المساحات والبيانات الفنية
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">مساحة الأرض حسب البصيرة (م²)</div>
                        <div class="view-value"><?php echo escape($request['land_area_deed']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">مساحة الأرض حسب الإسقاط (م²)</div>
                        <div class="view-value"><?php echo escape($request['land_area_projection']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">مساحة البناء (م²)</div>
                        <div class="view-value"><?php echo escape($request['building_area']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">البناء الموجود على الأرض</div>
                        <div class="view-value"><?php echo escape($request['existing_building_desc']) ?: '—'; ?></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">نوع مادة البناء للطوابق السابقة</div>
                        <div class="view-value"><?php echo escape($request['prev_floors_material']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">الغرض من الترخيص</div>
                        <div class="view-value"><?php echo escape($request['license_purpose']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">نوع المنطقة</div>
                        <div class="view-value"><?php echo escape($request['zone_type']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">الطوابق المراد الترخيص لها</div>
                        <div class="view-value"><?php echo escape($request['floors_count']) ?: '—'; ?></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">المادة المرخصة للبناء</div>
                        <div class="view-value"><?php echo escape($request['license_material']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">عدد فتحات الدكاكين السابقة</div>
                        <div class="view-value"><?php echo escape($request['shops_prev_count']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">عدد فتحات الدكاكين المطلوب ترخيصها</div>
                        <div class="view-value"><?php echo escape($request['shops_req_count']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">مساحة مواقف السيارات (م²)</div>
                        <div class="view-value"><?php echo escape($request['parking_area']) ?: '—'; ?></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-3">
                        <div class="view-label">نوع البلك</div>
                        <div class="view-value"><?php echo escape($request['block_type']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">الكرف</div>
                        <div class="view-value"><?php echo escape($request['karf_data']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">الارتداد في الوسط</div>
                        <div class="view-value"><?php echo escape($request['central_setback']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="view-label">موقع الأرض من مجاري السيول</div>
                        <div class="view-value"><?php echo escape($request['flood_location']) ?: '—'; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- الكروكي -->
        <?php if (!empty($request['croki_image_path'])): ?>
        <div class="card view-section">
            <div class="card-header bg-dark text-white">
                <i class="fas fa-image"></i> الكروكي
            </div>
            <div class="card-body">
                <img src="../<?php echo $request['croki_image_path']; ?>" alt="الكروكي" class="img-preview" style="max-width: 100%; max-height: 400px;">
            </div>
        </div>
        <?php endif; ?>

        <!-- آراء وتواقيع -->
        <div class="card view-section">
            <div class="card-header bg-danger text-white">
                <i class="fas fa-pen"></i> آراء وتواقيع
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="view-label">رأي المهندس</div>
                        <div class="view-value"><?php echo nl2br(escape($request['engineer_opinion'])) ?: '—'; ?></div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">اسم مهندس المنطقة</div>
                        <div class="view-value"><?php echo escape($request['region_engineer_name']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">توقيع مهندس المنطقة</div>
                        <div class="view-value"><?php echo escape($request['region_engineer_signature']) ?: '—'; ?></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">اسم مهندس المراجعة</div>
                        <div class="view-value"><?php echo escape($request['review_engineer_name']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">توقيع مهندس المراجعة</div>
                        <div class="view-value"><?php echo escape($request['review_engineer_signature']) ?: '—'; ?></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="view-label">اسم رئيس القسم</div>
                        <div class="view-value"><?php echo escape($request['head_of_dept_name']) ?: '—'; ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="view-label">توقيع رئيس القسم</div>
                        <div class="view-value"><?php echo escape($request['head_of_dept_signature']) ?: '—'; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>