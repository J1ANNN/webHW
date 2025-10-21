<?php
include 'headd.php';
require_once 'db.php';

// 從資料庫讀取活動資料
$sql = "SELECT * FROM event ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>

<div class="container my-5">
  <div class="row mb-4">
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="col-md-6">
        <div class="card h-100 bg-white text-dark">
          <div class="card-body d-flex flex-column">
            <h3 class="card-title"><?= htmlspecialchars($row["name"]) ?></h3>
            <p class="card-text"><?= nl2br(htmlspecialchars($row["description"])) ?></p>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<?php
mysqli_close($conn);
include 'footer.php';
?>

