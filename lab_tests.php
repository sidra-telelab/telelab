
      <?php
include 'connect.php';
$user_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $test_name = $_POST['test_name'];
    $val = floatval($_POST['result_value']);
    $ranges = [
        "Vitamin D" => [30, 100, "ng/mL"],
        "Vitamin B12" => [200, 900, "pg/mL"],
        "Hemoglobin (قوة الدم)" => [12, 16, "g/dL"],
        "Ferritin (مخزون الحديد)" => [15, 150, "ng/mL"],
    ];
    if (isset($ranges[$test_name])) {
        [$min, $max, $unit] = $ranges[$test_name];
        if ($val < $min) {
            $eval = "⚠️ أقل من الطبيعي، راجع الطبيب";
            $color = "#dc3545";
        } elseif ($val > $max) {
            $eval = "⚡ أعلى من الطبيعي، راجع الطبيب";
            $color = "#e0a800";
        } else {
            $eval = "✅ ضمن الطبيعي";
            $color = "#28a745";
        }
        $stmt = $conn->prepare("INSERT INTO lab_reports (user_id, test_name, result_value, evaluation, unit, normal_min, normal_max) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isdssdd", $user_id, $test_name, $val, $eval, $unit, $min, $max);
        if ($stmt->execute()) {
            $message = "<div style='background:$color; color:white; padding:15px; border-radius:8px; margin-bottom:20px;'>$eval ($min - $max $unit)</div>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تحليل الدم والفيتامينات - TeleLab</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f0f4f8; margin: 0; padding: 20px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .nav { text-align: center; margin-bottom: 20px; }
        .nav a { text-decoration: none; color: #0066cc; font-weight: bold; margin: 0 15px; padding: 8px 15px; border: 1px solid #0066cc; border-radius: 6px; }
        .nav a:hover { background: #0066cc; color: white; }
        h2 { color: #0066cc; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 16px; }
        button { width: 100%; padding: 12px; background: #0066cc; color: white; border: none; border-radius: 6px; font-size: 18px; cursor: pointer; font-weight: bold; }
        button:hover { background: #0052a3; }
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        th { background: #0066cc; color: white; }
    </style>
</head>
<body>
<p style="text-align:center"><a href="logout.php">تسجيل خروج</a></p>
<div class="container">
    <div class="nav">
        <a href="dashboard.php">🩺 الضغط والسكر</a>
        <a href="lab_tests.php" style="background:#0066cc; color:white;">🧪 تحليل الدم والفيتامينات</a>
    </div>

    <h2>🧪 تحليل وتفسير فحوصات الدم والفيتامينات</h2>
    
    <?php echo $message; ?>

    <form method="POST">
        <div class="form-group">
            <label>اختر نوع الفحص من ورقة المختبر:</label>
            <select name="test_name" required>
                <option value="Vitamin D">فيتامين د (Vitamin D)</option>
                <option value="Vitamin B12">فيتامين ب12 (Vitamin B12)</option>
                <option value="Hemoglobin (قوة الدم)">الهيموغلوبين - قوة الدم (Hemoglobin)</option>
                <option value="Ferritin (مخزون الحديد)">مخزون الحديد (Ferritin)</option>
            </select>
        </div>
        <div class="form-group">
            <label>أدخل الرقم الظاهر في التقرير:</label>
            <input type="number" step="0.01" name="result_value" required placeholder="مثال: 18.5">
        </div>
        <button type="submit">تفسير التحليل وحفظه</button>
    </form>

    <h3>📋 سجل التحاليل المخبرية السابقة</h3>
    <table>
<tr><th>اسم الفحص</th><th>النتيجة</th><th>التفسير الطبي</th><th>التاريخ</th><th>رد الطبيب</th></tr>
<?php
$result = $conn->query("SELECT lab_reports.*,
    (SELECT doctor_note FROM consultations WHERE report_id = lab_reports.id ORDER BY id DESC LIMIT 1) AS reply
    FROM lab_reports WHERE user_id = $user_id ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
?>
<tr>
    <td><?= htmlspecialchars($row['test_name']) ?></td>
    <td><?= $row['result_value'] ?></td>
    <td><?= htmlspecialchars($row['evaluation']) ?></td>
    <td><?= $row['created_at'] ?></td>
    <td><?= htmlspecialchars($row['reply'] ?? 'بانتظار الطبيب') ?></td>
</tr>
<?php } ?>
</table>
</div>

</body>
</html>