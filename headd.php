<?php
// week02/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
function nav_active($file) {
    $current = basename($_SERVER['PHP_SELF']);
    return $current === $file ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>資管一日營報名系統</title>
  <!-- Bootstrap 5 CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-color: #2c3e50;
      --secondary-color: #3498db;
      --background-color: #f4f6f7;
      --text-color: #2c3e50;
      --light-gray: #ecf0f1;
    }
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--background-color);
      color: var(--text-color);
      line-height: 1.6;
    }
    .container {
      width: 90%;
      max-width: 60rem;
      margin: 5vh auto;
      background-color: white;
      border-radius: 0.5rem;
      box-shadow: 0 0.2rem 0.5rem rgba(0, 0, 0, 0.1);
      overflow: hidden;
    }
    .header {
      background-color: var(--primary-color);
      color: white;
      padding: 2rem;
      text-align: center;
    }
    .header h1 {
      font-size: 2rem;
    }
    .main-content {
      padding: 1.5rem;
      background-color: var(--light-gray);
    }
    .rightcolumn {
      background-color: white;
      border-radius: 0.5rem;
      padding: 1rem;
    }
    iframe {
      width: 100%;
      height: 60vh;
      border: 0.15rem solid var(--primary-color);
      border-radius: 0.5rem;
      background: #fff;
    }

  </style>
</head>
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #2c3e50;">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">活動報名系統</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-3">
        <li class="nav-item">
          <a class="nav-link<?php echo nav_active('intron.php'); ?>" href="intron.php">首頁</a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?php echo nav_active('conference.php'); ?>" href="conference.php">資管一日營</a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?php echo nav_active('status.php'); ?>" href="status.php">三系合辦宿營</a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?php echo nav_active('job.php'); ?>" href="job.php">求才資訊</a>
      </ul>
      <div class="d-flex ms-auto justify-content-end">
        <?php if (isset($_SESSION["account"])): ?>
          <span class="navbar-text text-white me-2">歡迎, <?= htmlspecialchars($_SESSION["name"] ?? $_SESSION["account"]) ?></span>
          <a href="profile.php" class="btn btn-outline-light me-2">個人資料</a>
          <a href="logout.php" class="btn btn-outline-light">登出</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-outline-light">登入</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
