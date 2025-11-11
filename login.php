<?php
include 'headd.php'; 

$host = "localhost";
$dbname = "practice";
$user = "root";
$pass = "";
$msg = $_GET["msg"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $account = $_POST["account"] ?? "";
  $password = $_POST["password"] ?? "";

  $conn = mysqli_connect($host, $user, $pass, $dbname);
  if (!$conn) {
    die("資料庫連線失敗：" . mysqli_connect_error());
  }

  // SQL injection
  $account = mysqli_real_escape_string($conn, $account);
  $password = mysqli_real_escape_string($conn, $password);

  $sql = "SELECT * FROM user WHERE account = '$account'";
  $result = mysqli_query($conn, $sql);
  $row = mysqli_fetch_assoc($result);

  if ($row) {
    $stored = $row["password"];
    $password_ok = false;
    // 如果欄位看起來像 password_hash 的雜湊字串，使用 password_verify
    if (is_string($stored) && preg_match('/^\$2[ayb]\$\d{2}\$/', $stored)) {
      if (password_verify($password, $stored)) {
        $password_ok = true;
      }
    } else {
      // 舊系統可能以明文儲存，先比對明文
      if ($stored === $password) {
        $password_ok = true;
      }
    }

    if ($password_ok) {
      // 登入成功：將 session 設定
      $_SESSION["account"] = $row["account"];
      $_SESSION["name"] = $row["name"];
      if ($row["role"] === "T") {
        $_SESSION["role"] = "teacher";
      } elseif ($row["role"] === "M") {
        $_SESSION["role"] = "admin";
      } else {
        $_SESSION["role"] = "student";
      }
        // 原始 DB role code（大寫，如 M/T/S）
        $_SESSION['role_code'] = strtoupper($row['role'] ?? '');

    

      header("Location: success.php");
      exit;
    }
  }

  header("Location: login.php?msg=" . urlencode("帳號或密碼錯誤"));
  exit;
}
?>



<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>登入</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="mb-4 text-center">登入系統</h2>
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card shadow">
        <div class="card-body">
          <h4 class="card-title mb-4">登入</h4>
          <form method="post" action="login.php">
            <div class="mb-3">
              <label for="account" class="form-label">帳號</label>
              <input type="text" class="form-control" id="account" name="account" required>
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">密碼</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">登入</button>
          </form>
          <?php if ($msg): ?>
            <div class="alert alert-danger mt-3" role="alert">
              <?=htmlspecialchars($msg)?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
