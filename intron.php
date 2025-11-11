
<?php
include 'headd.php';
require_once 'db.php';

// 從資料庫讀取活動資料
$sql = "SELECT * FROM event ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>

<div class="container my-5">
  <div class="row mb-4">
    <div class="d-flex justify-content-end mb-3">
      <a href="event_insert.php" class="btn btn-primary">+ 新增活動</a>
    </div>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="col-md-6">
        <div class="card h-100 bg-white text-dark">
          <div class="card-body d-flex flex-column">
            <h3 class="card-title"><?= htmlspecialchars($row["name"]) ?></h3>
            <p class="card-text"><?= nl2br(htmlspecialchars($row["description"])) ?></p>
            <div class="mt-auto text-end">
              <a href="event_edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-secondary btn-sm me-2">編輯</a>
              <a href="event_delete.php?id=<?= (int)$row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('確定要刪除這筆活動嗎？');">刪除</a>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<?php
mysqli_close($conn);
?>



