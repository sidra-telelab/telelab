<?php
include 'connect.php';

$sql = "CREATE TABLE IF NOT EXISTS consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    doctor_note TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ تم تجهيز جدول استشارات الطبيب بنجاح!</h2>";
    echo "<a href='doctor_dashboard.php'>اضغطي هنا للدخول إلى لوحة تحكم الطبيب</a>";
} else {
    echo "خطأ: " . $conn->error;
}
?>