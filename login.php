<?php
session_start();
include 'connect.php';
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $_POST['email']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user && password_verify($_POST['password'], $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        header("Location: " . ($user['role'] == 'doctor' ? 'doctor_dashboard.php' : 'lab_tests.php'));
        exit;
    }
    $error = "الإيميل أو كلمة السر غلط";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>دخول - TeleLab</title></head>
<body style="font-family:Tahoma; max-width:320px; margin:80px auto; text-align:center">
    <h2>تسجيل الدخول</h2>
    <p style="color:red"><?= $error ?></p>
    <form method="POST">
        <p><input type="email" name="email" placeholder="الإيميل" required></p>
        <p><input type="password" name="password" placeholder="كلمة السر" required></p>
        <button type="submit">دخول</button>
    </form>
</body>
</html>