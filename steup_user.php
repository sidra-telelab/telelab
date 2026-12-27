<?php
include 'connect.php';

$sql = "INSERT INTO users (full_name, email, password, role, age, gender) 
        VALUES ('سدرة', 'sidra@test.com', '1234', 'patient', 24, 'female')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ تم تسجيل المستخدم بنجاح!</h2>";
    echo "<a href='dashboard.php'>اضغطي هنا لفتح لوحة التحكم</a>";
} else {
    echo "خطأ: " . $conn->error;
}
?>