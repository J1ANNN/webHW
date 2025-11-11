<?php
require_once 'headd.php';
try {
  require_once 'db.php';
  // 權限檢查：僅管理員可編輯職缺（使用 DB role code 'M'）
  if (!isset($_SESSION['role_code']) || $_SESSION['role_code'] !== 'M') {
    http_response_code(403);
    $msg = '403 Forbidden: 權限不足，僅管理員可以編輯職缺';
    echo '<div class="alert alert-danger">' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</div>';
    exit;
  }
  $msg = '';
  // 取得 postid（優先取 GET），並確保為整數
  $postid = isset($_GET['postid']) ? (int)$_GET['postid'] : (isset($_POST['postid']) ? (int)$_POST['postid'] : 0);
  if (!$postid) {
    throw new Exception('缺少 postid');
  }

  // 當表單送出且 action=confirmed 時執行更新
  if (isset($_GET['action']) && $_GET['action'] === 'confirmed' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // 明確從 GET/POST 取得參數
    $postid = isset($_GET['postid']) ? (int)$_GET['postid'] : $postid;
    $company = isset($_POST['company']) ? trim($_POST['company']) : '';
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';

    if ($company === '' || $content === '') {
      $msg = '請填寫公司與內容';
    } else {
      $sql = "update job set company = ?, content = ? where postid = ?";
      $stmt = mysqli_stmt_init($conn);
      if (!mysqli_stmt_prepare($stmt, $sql)) {
        throw new Exception('Prepare failed: ' . mysqli_error($conn));
      }
      mysqli_stmt_bind_param($stmt, 'ssi', $company, $content, $postid);
      $res = mysqli_stmt_execute($stmt);
      if ($res) {
        // 更新成功，導回列表
        mysqli_close($conn);
        header('Location: job.php');
        exit;
      } else {
        $msg = '更新失敗';
      }
    }
  } else {
    // 初次載入：從資料庫讀出該筆的現有資料
    $sql = "select company, content from job where postid = ? limit 1";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
      throw new Exception('Prepare failed: ' . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, 'i', $postid);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    if (!$row) {
      throw new Exception('找不到指定的資料');
    }
    $company = $row['company'];
    $content = $row['content'];
  }

  mysqli_close($conn);
}
catch(Exception $e) {
  echo 'Message: ' . $e->getMessage();
}
?>

<div class="container">
  <h3>編輯求才資料</h3>
  <form action="job_update.php?postid=<?= (int)$postid ?>&amp;action=confirmed" method="post">
    <input type="hidden" name="postid" value="<?= (int)$postid ?>">
    <div class="mb-3 row">
      <label for="_company" class="col-sm-2 col-form-label">求才廠商</label>
      <div class="col-sm-10">
        <input type="text" class="form-control" name="company" id="_company" 
          placeholder="公司名稱" value="<?= htmlspecialchars($company) ?>" required>
      </div>
    </div>
    <div class="mb-3">
      <label for="_content" class="form-label">求才內容</label>
      <textarea class="form-control" id="_content" name="content" rows="10" required><?= htmlspecialchars($content) ?></textarea>
    </div>
    <div class="mb-3">
      <input class="btn btn-primary" type="submit" value="送出">
      <a href="job.php" class="btn btn-secondary ms-2">返回列表</a>
    </div>
    <?php if (!empty($msg)) { echo '<div class="alert alert-warning">' . htmlspecialchars($msg) . '</div>'; } ?>
  </form>
</div>