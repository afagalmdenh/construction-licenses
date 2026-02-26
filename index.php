<?php
require_once 'includes/functions.php';
if (isLoggedIn()) {
    header('Location: pages/index.php');
} else {
    header('Location: login.php');
}
exit;?>
<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../login.php');
}

// البحث والفلترة
$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? '';

$sql = "SELECT * FROM requests WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (request_number LIKE ? OR applicant_name LIKE ? OR region LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($filter) && in_array($filter, ['بناء', 'تسوير'])) {
    $sql .= " AND license_type = ?";
    $params[] = $filter;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الطلبات</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/print.css" media="print">
    <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
    <style>
        .table-actions a { margin: 0 5px; }
    </style>
</head>
<body>
    <!-- شريط التنقل -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">نظام تراخيص البناء</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">الطلبات</a></li>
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
            <h4>قائمة طلبات الترخيص</h4>
            <a href="form.php" class="btn btn-success"><i class="fas fa-plus"></i> إضافة طلب جديد</a>
        </div>

        <!-- شريط البحث والفلترة -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="get" class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="بحث برقم الطلب، الاسم، المنطقة..." value="<?php echo escape($search); ?>">
                    </div>
                    <div class="col-md-4">
                        <select name="filter" class="form-select">
                            <option value="">جميع الأنواع</option>
                            <option value="بناء" <?php echo $filter == 'بناء' ? 'selected' : ''; ?>>بناء</option>
                            <option value="تسوير" <?php echo $filter == 'تسوير' ? 'selected' : ''; ?>>تسوير</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> بحث</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- جدول الطلبات -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>رقم الطلب</th>
                                <th>التاريخ الهجري</th>
                                <th>مقدم الطلب</th>
                                <th>المنطقة</th>
                                <th>النوع</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($requests) > 0): ?>
                                <?php foreach ($requests as $req): ?>
                                <tr>
                                    <td><?php echo escape($req['request_number']); ?></td>
                                    <td><?php echo escape($req['date_hijri']); ?></td>
                                    <td><?php echo escape($req['applicant_name']); ?></td>
                                    <td><?php echo escape($req['region']); ?></td>
                                    <td><?php echo escape($req['license_type']); ?></td>
                                    <td class="table-actions">
                                        <a href="view.php?id=<?php echo $req['id']; ?>" class="text-info" title="عرض"><i class="fas fa-eye"></i></a>
                                        <a href="form.php?id=<?php echo $req['id']; ?>" class="text-warning" title="تعديل"><i class="fas fa-edit"></i></a>
                                        <a href="#" onclick="confirmDelete(<?php echo $req['id']; ?>)" class="text-danger" title="حذف"><i class="fas fa-trash"></i></a>
                                        <a href="print.php?id=<?php echo $req['id']; ?>" target="_blank" class="text-secondary" title="طباعة"><i class="fas fa-print"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center">لا توجد طلبات</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            if (confirm('هل أنت متأكد من حذف هذا الطلب؟')) {
                window.location.href = '../actions/delete_request.php?id=' + id;
            }
        }
    </script>
</body>
</html>
