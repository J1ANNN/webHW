<?php
require_once 'db.php';

try {
  $sql = "SELECT * FROM job";
  $result = mysqli_query($conn, $sql);

  if ($result) {
    // 逐筆讀取並用關聯式陣列顯示
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<pre>";
      print_r($row);
      echo "</pre>";
    }
    mysqli_free_result($result);
  } else {
    echo "查詢失敗: " . mysqli_error($conn);
  }
  mysqli_close($conn);
}
catch(Exception $e) {
  echo "無法連線: {$e->getMessage()}";
}
?>