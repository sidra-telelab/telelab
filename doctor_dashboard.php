<?php
session_start();
if (($_SESSION['role'] ?? '') != 'doctor') { header("Location: login.php"); exit; }
include 'connect.php';
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id = intval($_POST['patient_id']);
    $note = $_POST['doctor_note'];
    $report_id = !empty($_POST['report_id']) ? intval($_POST['report_id']) : null;

    $stmt = $conn->prepare("INSERT INTO consultations (user_id, doctor_note, report_id) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $patient_id, $note, $report_id);
    if ($stmt->execute()) {
        $message = "<div style='background:#28a745; color:white; padding:15px; border-radius:8px;'>✅ تم إرسال رد الطبيب</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة تحكم الطبيب - TeleLab</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #eef2f5; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #004d99; padding-bottom: 15px; margin-bottom: 25px; }
        h2 { color: #004d99; margin: 0; }
        .btn-patient { text-decoration: none; background: #0066cc; color: white; padding: 8px 15px; border-radius: 6px; font-weight: bold; }
        h3 { color: #333; margin-top: 30px; border-right: 4px solid #004d99; padding-right: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        th { background: #004d99; color: white; }
        .note-box { background: #f8f9fa; padding: 20px; border-radius: 8px; border: 1px solid #ddd; margin-top: 30px; }
        textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 16px; height: 80px; }
        button { background: #004d99; color: white; border: none; padding: 12px 25px; border-radius: 6px; font-size: 16px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        button:hover { background: #003366; }
    </style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <h2>👨‍⚕️ لوحة تحكم الطبيب - المتابعة عن بُعد</h2>
        <a href="dashboard.php" class="btn-patient">الانتقال لواجهة المريض</a>
    </div>

    <?php echo $message; ?>

    <h3>🚨 أحدث قراءات الضغط والسكر للمرضى</h3>
    <table>
        <tr>
            <th>اسم المريض</th>
            <th>الضغط</th>
            <th>السكر</th>
            <th>التقييم الذكي</th>
            <th>وقت القياس</th>
        </tr>
        <?php
        $sql_vitals = "SELECT users.full_name, vitals.* FROM vitals JOIN users ON vitals.user_id = users.id ORDER BY vitals.id DESC";
        $res_vitals = $conn->query($sql_vitals);
        while ($row = $res_vitals->fetch_assoc()) {
            echo "<tr>
                    <td><strong>{$row['full_name']}</strong></td>
                    <td>{$row['systolic']} / {$row['diastolic']}</td>
                    <td>{$row['blood_sugar']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['created_at']}</td>
                  </tr>";
        }
        ?>
    </table>
<h3>🧪 أحدث تحاليل الدم والفيتامينات</h3>
<table>
<tr><th>اسم المريض</th><th>الفحص</th><th>النتيجة</th><th>التفسير</th><th>التاريخ</th><th>رد الطبيب</th></tr>
<?php
$res_labs = $conn->query("SELECT users.full_name, lab_reports.*,
    (SELECT doctor_note FROM consultations WHERE report_id = lab_reports.id ORDER BY id DESC LIMIT 1) AS reply
    FROM lab_reports JOIN users ON lab_reports.user_id = users.id
    ORDER BY lab_reports.created_at DESC");
while ($row = $res_labs->fetch_assoc()) {
?>
<tr>
    <td><strong><?= htmlspecialchars($row['full_name']) ?></strong></td>
    <td><?= htmlspecialchars($row['test_name']) ?></td>
    <td><?= $row['result_value'] ?></td>
    <td><?= htmlspecialchars($row['evaluation']) ?></td>
    <td><?= $row['created_at'] ?></td>
    <td>
        <p><?= htmlspecialchars($row['reply'] ?? '') ?></p>
        <form method="POST">
            <input type="hidden" name="patient_id" value="<?= $row['user_id'] ?>">
            <input type="hidden" name="report_id" value="<?= $row['id'] ?>">
            <textarea name="doctor_note" required placeholder="اكتب شرحك"></textarea>
            <button type="submit">إرسال</button>
        </form>
    </td>
</tr>
<?php } ?>
</table>
    <div class="note-box">
        <h3>✍️ إرسال توصية طبية للمريض (سدرة)</h3>
        <form method="POST">
            <input type="hidden" name="patient_id" value="1">
            <textarea name="doctor_note" required placeholder="اكتب النصيحة الطبية أو الجرعة العلاجية هنا ليراها المريض..."></textarea>
            <button type="submit">إرسال التوصية للمريض</button>
        </form>
    </div>
</div>

</body>
</html>