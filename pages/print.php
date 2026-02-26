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
    <title>طباعة الطلب رقم <?php echo $request['request_number']; ?></title>
    <link rel="stylesheet" href="../assets/css/print.css">
 <style>
        @page {
            size: A4;
            margin: 2cm;
        }
        body {
            font-family: 'DejaVu Sans', 'Traditional Arabic', Arial, sans-serif;
            line-height: 1.6;
            color: #000;
            background: #fff;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 { font-size: 24px; margin: 0; }
        .header h3 { font-size: 18px; margin: 5px 0; color: #555; }
        .request-number {
            font-size: 16px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .section-title {
            background: #ddd;
            padding: 8px;
            margin: 15px 0 5px;
            font-weight: bold;
            font-size: 18px;
        }
        .info-row {
            display: flex;
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
            width: 200px;
        }
        .info-value {
            border-bottom: 1px dotted #000;
            flex: 1;
            padding: 0 5px;
        }
        .signature-row {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .signature-box {
            width: 30%;
        }
        .croki-image {
            max-width: 100%;
            max-height: 300px;
            border: 1px solid #ccc;
            margin: 10px 0;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>الجمهورية اليمنية</h1>
        <h3>وزارة النقل والأشغال العامة والطرق</h3>
        <h3>مكتب محافظة ذمار / فرع جهران - قسم الشؤون الفنية</h3>
        <div class="request-number">
            الرقم: (<?php echo $request['request_number']; ?>)<br>
            التاريخ: <?php echo $request['date_hijri']; ?> هـ<br>
            الموافق: <?php echo $request['date_gregorian']; ?> م
        </div>
        <h2>نموذج رقم 1 - استمارة طلب ترخيص</h2>
    </div>

    <!-- نص الطلب -->
    <div class="section-title">نص الطلب</div>
    <p>
        الأخ / مدير الشؤون الفنية (المحترم)<br>
        نود الإحاطة بأني أرغب في الحصول على رخصة (<?php echo $request['license_type']; ?>) لأرضيتي الواقعة في المنطقة (<?php echo $request['region']; ?>) وحدة جوار (<?php echo $request['neighborhood_unit']; ?>) وذلك لبناء الدور (<?php echo $request['building_floor']; ?>)، نرجو أمركم لإجراء المعاملة حسب النظام.
    </p>

    <!-- بيانات مقدم الطلب -->
    <div class="section-title">بيانات مقدم الطلب</div>
    <div class="info-row">
        <span class="info-label">اسم مقدم الطلب ثلاثياً:</span>
        <span class="info-value"><?php echo $request['applicant_name']; ?></span>
    </div>
    <div class="info-row">
        <span class="info-label">رقم التلفون:</span>
        <span class="info-value"><?php echo $request['applicant_phone']; ?></span>
    </div>
    <div class="info-row">
        <span class="info-label">التوقيع:</span>
        <span class="info-value"><?php echo $request['applicant_signature']; ?></span>
    </div>

    <!-- توجيه المهندس -->
    <div class="section-title">توجيه المهندس</div>
    <p>
        الأخ المهندس / <?php echo $request['directed_engineer_name']; ?> للنزول والكشف عن أرضية المذكور والواقعة في وحدة جوار (<?php echo $request['neighborhood_unit']; ?>) ومسحها وإسقاطها حسب المخطط العام والطبيعة.
    </p>
    <div class="info-row">
        <span class="info-label">مدير الشؤون الفنية:</span>
        <span class="info-value">..........................</span>
    </div>

    <!-- تقرير الكشف -->
    <div class="section-title">تقرير الكشف (المهندس)</div>
    <p>
        الأخ / مدير الشؤون الفنية المحترم<br>
        لقد تم الكشف على أرضية المواطن / <?php echo $request['applicant_name']; ?> الواقعة في المنطقة (<?php echo $request['region']; ?>) وحدة جوار (<?php echo $request['neighborhood_unit']; ?>) وتبين الآتي:
    </p>

    <!-- جدول الاتجاهات -->
    <table>
        <thead>
            <tr>
                <th>الاتجاهات</th>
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
                    <td><?php echo isset($directions[$key][$field]) ? $directions[$key][$field] : ''; ?></td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- بيانات إضافية -->
    <div class="section-title">بيانات إضافية</div>
    <div class="info-row"><span class="info-label">مساحة الأرض حسب البصيرة:</span><span class="info-value"><?php echo $request['land_area_deed']; ?> م²</span></div>
    <div class="info-row"><span class="info-label">مساحة الأرض حسب الإسقاط:</span><span class="info-value"><?php echo $request['land_area_projection']; ?> م²</span></div>
    <div class="info-row"><span class="info-label">مساحة البناء:</span><span class="info-value"><?php echo $request['building_area']; ?> م²</span></div>
    <div class="info-row"><span class="info-label">البناء الموجود على الأرض:</span><span class="info-value"><?php echo $request['existing_building_desc']; ?></span></div>
    <div class="info-row"><span class="info-label">نوع مادة البناء للطوابق السابقة:</span><span class="info-value"><?php echo $request['prev_floors_material']; ?></span></div>
    <div class="info-row"><span class="info-label">الغرض من الترخيص:</span><span class="info-value"><?php echo $request['license_purpose']; ?></span></div>
    <div class="info-row"><span class="info-label">نوع المنطقة:</span><span class="info-value"><?php echo $request['zone_type']; ?></span></div>
    <div class="info-row"><span class="info-label">الطوابق المراد الترخيص لها:</span><span class="info-value"><?php echo $request['floors_count']; ?></span></div>
    <div class="info-row"><span class="info-label">المادة المرخصة للبناء:</span><span class="info-value"><?php echo $request['license_material']; ?></span></div>
    <div class="info-row"><span class="info-label">عدد فتحات الدكاكين السابقة:</span><span class="info-value"><?php echo $request['shops_prev_count']; ?></span></div>
    <div class="info-row"><span class="info-label">عدد فتحات الدكاكين المطلوب ترخيصها:</span><span class="info-value"><?php echo $request['shops_req_count']; ?></span></div>
    <div class="info-row"><span class="info-label">مساحة مواقف السيارات:</span><span class="info-value"><?php echo $request['parking_area']; ?> م²</span></div>
    <div class="info-row"><span class="info-label">نوع البلك:</span><span class="info-value"><?php echo $request['block_type']; ?></span></div>
    <div class="info-row"><span class="info-label">الكرف:</span><span class="info-value"><?php echo $request['karf_data']; ?></span></div>
    <div class="info-row"><span class="info-label">الارتداد في الوسط:</span><span class="info-value"><?php echo $request['central_setback']; ?></span></div>
    <div class="info-row"><span class="info-label">موقع الأرض من مجاري السيول:</span><span class="info-value"><?php echo $request['flood_location']; ?></span></div>

    <!-- الكروكي -->
    <?php if (!empty($request['croki_image_path'])): ?>
    <div class="section-title">كروكي يوضح إسقاط الأرض</div>
    <img src="../<?php echo $request['croki_image_path']; ?>" class="croki-image" alt="الكروكي">
    <?php endif; ?>

    <!-- رأي المهندس -->
    <div class="section-title">رأي المهندس</div>
    <div class="info-row"><span class="info-label">رأي المهندس في الأرض المراد الترخيص لها:</span></div>
    <p><?php echo nl2br($request['engineer_opinion']); ?></p>
    <div class="signature-row">
        <div class="signature-box">مهندس المنطقة: <?php echo $request['region_engineer_name']; ?> - توقيع: <?php echo $request['region_engineer_signature']; ?></div>
    </div>

    <!-- مراجعة المهندس -->
    <div class="section-title">مراجعة المهندس</div>
    <p>مهندس المراجعة / تم الكشف عن الأرض واتضح أن الإسقاط سليم بحسب المخطط العام والطبيعة.</p>
    <div class="signature-row">
        <div class="signature-box">مهندس المراجعة: <?php echo $request['review_engineer_name']; ?> - توقيع: <?php echo $request['review_engineer_signature']; ?></div>
    </div>

    <!-- اعتماد رئيس القسم -->
    <div class="section-title">اعتماد رئيس القسم</div>
    <p>الأخ/ مدير الفرع المحترم<br>بعد الاطلاع على الملف وأفادة مهندس المنطقة والمراجعة تبين بأن الإسقاط سليم بحسب المخطط العام والطبيعة.</p>
    <div class="signature-row">
        <div class="signature-box">رئيس قسم الشؤون الفنية: <?php echo $request['head_of_dept_name']; ?> - توقيع: <?php echo $request['head_of_dept_signature']; ?></div>
    </div>

    <!-- ختم وتاريخ الطباعة -->
    <div style="margin-top: 30px; text-align: left; font-size: 12px;">
        تمت الطباعة بتاريخ: <?php echo date('Y-m-d H:i:s'); ?>
    </div>
</body>
</html>
