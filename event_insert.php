<?php
require_once 'headd.php';
try {
    require_once 'db.php';
    // 權限檢查：僅管理員可新增活動
    if (!isset($_SESSION['role_code']) || $_SESSION['role_code'] !== 'M') {
        http_response_code(403);
        $msg = '403 Forbidden: 權限不足，僅管理員可以新增活動';
        echo '<div class="alert alert-danger">' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</div>';
        exit;
    }
    $msg = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if ($name === '' || $description === '') {
            $msg = '請填寫名稱與描述';
        } else {
            $sql = "insert into event (name, description) values (?, ?)";
            $stmt = mysqli_stmt_init($conn);
            if (!mysqli_stmt_prepare($stmt, $sql)) {
                throw new Exception('Prepare failed: ' . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt, 'ss', $name, $description);
            $res = mysqli_stmt_execute($stmt);
            if ($res) {
                mysqli_close($conn);
                header('Location: intron.php');
                exit;
            } else {
                $msg = '無法新增活動';
            }
        }
    }
    mysqli_close($conn);
}
catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
}
?>

<div class="container">
<h3>新增活動</h3>
<form action="event_insert.php" method="post">
  <div class="mb-3">
    <label for="_name" class="form-label">活動名稱</label>
    <input type="text" class="form-control" id="_name" name="name" required>
  </div>
  <div class="mb-3">
    <label for="_description" class="form-label">活動描述</label>
    <textarea class="form-control" id="_description" name="description" rows="6" required></textarea>
  </div>
  <input class="btn btn-primary" type="submit" value="送出">
  <?=htmlspecialchars($msg)?>
</form>
</div>

<?php
require_once 'footer.php';
?>
