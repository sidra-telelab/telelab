<?php
include 'connect.php';
$hash = password_hash('1234', PASSWORD_DEFAULT);
$conn->query("INSERT INTO users (full_name, email, password, role, age, gender) VALUES
    ('سدرة', 'sidra@test.com', '$hash', 'patient', 24, 'female'),
    ('الطبيب', 'doctor@test.com', '$hash', 'doctor', 40, 'male')
    ON DUPLICATE KEY UPDATE password = VALUES(password)");
echo "تم";