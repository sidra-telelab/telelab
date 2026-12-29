<?php
include 'connect.php';
session_start();
if (($_SESSION['role'] ?? '') != 'patient') { header("Location: login.php"); exit; }
$user_id = $_SESSION['user_id'];$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sys = intval($_POST['systolic']);
    $dia = intval($_POST['diastolic']);
    $sugar = intval($_POST['blood_sugar']);

    if ($sys >= 140 || $dia >= 90 || $sugar >= 200) {
        $status = "⚠️ خطر - يحتاج متابعة طبيب";
        $color = "#dc3545";
    } elseif ($sys >= 130 || $dia >= 85 || $sugar >= 140) {
        $status = "⚡ مرتفع قليلاً - انتبه";
        $color = "#ffc107";
    } else {
        $status = "✅ طبيعي ومستقر";
        $color = "#28a745";
    }

    $stmt = $conn->prepare("INSERT INTO vitals (user_id, systolic, diastolic, blood_sugar, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiis", $user_id, $sys, $dia, $sugar, $status);
    
    if ($stmt->execute()) {
        $message = "<div style='background:$color; color:white; padding:15px; border-radius:8px; margin-bottom:20px; font-weight:bold;'>تم حفظ القراءة! التقييم: $status</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة متابعة المريض - TeleLab</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f0f4f8; margin: 0; padding: 20px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        h2 { color: #0066cc; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; font-size: 16px; }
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
    <h2>🩺 تسجيل قراءات الضغط والسكر عن بُعد</h2>
    
    <?php echo $message; ?>

    <form method="POST">
        <div class="form-group">
            <label>الضغط الانقباضي (العالي - مثال: 120):</label>
            <input type="number" name="systolic" required placeholder="أدخل الرقم العالي">
        </div>
        <div class="form-group">
            <label>الضغط الانبساطي (الواطي - مثال: 80):</label>
            <input type="number" name="diastolic" required placeholder="أدخل الرقم الواطي">
        </div>
        <div class="form-group">
            <label>نسبة السكر في الدم (mg/dL - مثال: 105):</label>
            <input type="number" name="blood_sugar" required placeholder="أدخل قراءة السكر">
        </div>
        <button type="submit">حفظ وتحليل القراءة الآن</button>
    </form>

    <h3>📊 سجل القراءات السابقة</h3>
    <table>
        <tr>
            <th>الضغط</th>
            <th>السكر</th>
            <th>التقييم الذكي</th>
            <th>التاريخ</th>
        </tr>
        <?php
        $result = $conn->query("SELECT * FROM vitals WHERE user_id = $user_id ORDER BY id DESC");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['systolic']} / {$row['diastolic']}</td>
                    <td>{$row['blood_sugar']}</td>
                    <td>{$row['status']}</td>
                    <td>{$row['created_at']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>

</body>
</html>