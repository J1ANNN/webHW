<?php
$servername = "localhost";
$dbname = "practice";
$dbUsername = "root";
$dbPassword = "";
$conn = mysqli_connect($servername, $dbUsername, $dbPassword, $dbname);
if (!$conn) {
    die("資料庫連線失敗: " . mysqli_connect_error());
}
// 使用 utf8mb4 編碼，避免儲存或讀取含特殊字元（或密碼雜湊）時出現亂碼
mysqli_set_charset($conn, 'utf8mb4');
?>