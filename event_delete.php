<?php
require_once 'headd.php';
try {
    // 權限檢查：僅管理員可刪除活動
    if (!isset($_SESSION['role_code']) || $_SESSION['role_code'] !== 'M') {
        http_response_code(403);
        $msg = '403 Forbidden: 權限不足，僅管理員可以刪除活動';
        echo '<div class="alert alert-danger">' . htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') . '</div>';
        exit;
    }

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id === null || $id === false) {
        header('Location: intron.php');
        exit;
    }

    require_once 'db.php';
    $sql = "delete from event where id=?";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        throw new Exception('Prepare failed: ' . mysqli_error($conn));
    }
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception('Execute failed: ' . mysqli_stmt_error($stmt));
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    header('Location: intron.php');
    exit;
}
catch(Exception $e) {
    echo 'Message: ' . $e->getMessage();
}
?>
