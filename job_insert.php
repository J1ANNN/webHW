<?php
require_once "headd.php";
try {
  require_once 'db.php';
  $msg="";
  // 權限檢查：僅管理員可新增職缺
    if (!isset($_SESSION['role_code']) || $_SESSION['role_code'] !== 'M') {
    http_response_code(403);
    $msg = '403 Forbidden: 權限不足，僅管理員可以新增職缺';
    echo '<div class="alert alert-danger">' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</div>';
    exit;
  }
  // 處理 POST 提交：使用 prepared statement 避免 SQL injection
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company = trim($_POST['company'] ?? '');
    $content = trim($_POST['content'] ?? '');

    // 基本驗證
    if ($company === '' || $content === '') {
      $msg = '請填寫公司與內容';
    } else {
      $sql = "insert into job (company, content, pdate) values (?, ?, now())";
      $stmt = mysqli_stmt_init($conn);
      if (!mysqli_stmt_prepare($stmt, $sql)) {
        throw new Exception('Prepare failed: ' . mysqli_error($conn));
      }
      mysqli_stmt_bind_param($stmt, "ss", $company, $content);
      $res = mysqli_stmt_execute($stmt);
      if ($res) {
        // 新增成功，導回列表頁
        header('Location: job.php');
        exit;
      } else {
        $msg = '無法新增資料';
      }
    }
  }
?>


<?php
  mysqli_close($conn);
}
//catch exception
catch(Exception $e) {
  echo 'Message: ' .$e->getMessage();
}
?>

<div class="container">
<form action="job_insert.php" method="post">
  <div class="mb-3 row">
    <label for="_company" class="col-sm-2 col-form-label">求才廠商</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" name="company" id="_company" placeholder="公司名稱" required>
    </div>
  </div>
  <div class="mb-3">
    <label for="_content" class="form-label">求才內容</label>
    <textarea class="form-control" name="content" id="_content" rows="10" required></textarea>
  </div>
  <input class="btn btn-primary" type="submit" value="送出">
  <?=htmlspecialchars($msg)?>
</form>
</div>