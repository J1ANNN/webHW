<?php
require_once 'headd.php';
try {
    require_once 'db.php';
    // 權限檢查：僅管理員可編輯活動
    if (!isset($_SESSION['role_code']) || $_SESSION['role_code'] !== 'M') {
        http_response_code(403);
        $msg = '403 Forbidden: 權限不足，僅管理員可以編輯活動';
        echo '<div class="alert alert-danger">' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</div>';
        exit;
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id === null || $id === false) {
        header('Location: intron.php');
        exit;
    }

    $msg = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // 更新處理
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if ($name === '' || $description === '') {
            $msg = '請填寫名稱與描述';
        } else {
            $sql = "UPDATE event SET name = ?, description = ? WHERE id = ?";
            $stmt = mysqli_stmt_init($conn);
            if (!mysqli_stmt_prepare($stmt, $sql)) {
                throw new Exception('Prepare failed: ' . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt, 'ssi', $name, $description, $id);
            $res = mysqli_stmt_execute($stmt);
            if ($res) {
                mysqli_close($conn);
                header('Location: intron.php');
                exit;
            } else {
                $msg = '無法更新活動';
            }
        }
    } else {
        // GET: 讀取現有資料
        $sql = "SELECT * FROM event WHERE id = ? LIMIT 1";
        $stmt = mysqli_stmt_init($conn);
        if (!mysqli_stmt_prepare($stmt, $sql)) {
            throw new Exception('Prepare failed: ' . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        if (!$row) {
            mysqli_close($conn);
            header('Location: intron.php');
            exit;
        }
        $name = $row['name'];
        $description = $row['description'];
    }

    mysqli_close($conn);
}
catch(Exception $e) {
    echo 'Message: ' .$e->getMessage();
}
?>

<div class="container">
<h3>編輯活動</h3>
<form action="event_edit.php?id=<?= (int)$id ?>" method="post">
  <div class="mb-3">
    <label for="_name" class="form-label">活動名稱</label>
    <input type="text" class="form-control" id="_name" name="name" required value="<?= htmlspecialchars($name ?? '') ?>">
  </div>
  <div class="mb-3">
    <label for="_description" class="form-label">活動描述</label>
    <textarea class="form-control" id="_description" name="description" rows="6" required><?= htmlspecialchars($description ?? '') ?></textarea>
  </div>
  <input class="btn btn-primary" type="submit" value="更新">
  <a href="intron.php" class="btn btn-secondary ms-2">取消</a>
  <?=htmlspecialchars($msg ?? '')?>
</form>
</div>

<?php
require_once 'footer.php';
?>