<?php
// 一鍵建立 activity 表（請在開發環境執行一次後刪除此檔）
require_once 'db.php';

$sql_file = __DIR__ . '/create_activity_table.sql';
if (!file_exists($sql_file)) {
    echo '找不到 SQL 檔案: ' . htmlspecialchars($sql_file);
    exit;
}

$sql = file_get_contents($sql_file);
if ($sql === false) {
    echo '無法讀取 SQL 檔案';
    exit;
}

if (mysqli_multi_query($conn, $sql)) {
    // 等待所有結果
    do {
        if ($result = mysqli_store_result($conn)) {
            mysqli_free_result($result);
        }
    } while (mysqli_more_results($conn) && mysqli_next_result($conn));
    echo '<div class="alert alert-success">activity 表已建立或已存在（若已存在則未重複建立）。</div>';
} else {
    echo '<div class="alert alert-danger">建立失敗: ' . htmlspecialchars(mysqli_error($conn)) . '</div>';
}

mysqli_close($conn);

?>

<p>執行完畢後建議刪除此檔以避免被重複執行。</p>
