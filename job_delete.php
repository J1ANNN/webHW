<?php
require_once 'headd.php';
try {
  // 權限檢查：僅管理員可刪除職缺
    if (!isset($_SESSION['role_code']) || $_SESSION['role_code'] !== 'M') {
    http_response_code(403);
    $msg = '403 Forbidden: 權限不足，僅管理員可以刪除職缺';
    echo '<div class="alert alert-danger">' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</div>';
    exit;
  }

  // 取得並驗證 postid（只接受整數）
  $postid = filter_input(INPUT_GET, 'postid', FILTER_VALIDATE_INT);
  if ($postid === null || $postid === false) {
    // 無效的 id，直接導回列表
    header('Location: job.php');
    exit;
  }

  require_once 'db.php';

  // 使用 prepared statement 安全刪除
  $sql = "delete from job where postid=?";
  $stmt = mysqli_stmt_init($conn);
  if (!mysqli_stmt_prepare($stmt, $sql)) {
    throw new Exception('Prepare failed: ' . mysqli_error($conn));
  }
  mysqli_stmt_bind_param($stmt, "i", $postid);
  if (!mysqli_stmt_execute($stmt)) {
    throw new Exception('Execute failed: ' . mysqli_stmt_error($stmt));
  }

  mysqli_stmt_close($stmt);
  mysqli_close($conn);

  // 刪除成功，導回列表
  header('Location: job.php');
  exit;
}
//catch exception
catch(Exception $e) {
  // 顯示錯誤（或改為寫入日誌）
  echo 'Message: ' . $e->getMessage();
}
?>