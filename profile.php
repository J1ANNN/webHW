<?php

require_once 'headd.php';

try {

  require_once 'db.php';

  // 必須已登入

  if (!isset($_SESSION['account'])) {

    header('Location: login.php');

    exit;

  }



  $account = $_SESSION['account'];

  $msg = '';

  $msg_type = 'info';



  // 先取出現有資料

  $sql = "SELECT account, name, password, role FROM user WHERE account = ? LIMIT 1";

  $stmt = mysqli_stmt_init($conn);

  if (!mysqli_stmt_prepare($stmt, $sql)) {

    throw new Exception('Prepare failed: ' . mysqli_error($conn));

  }

  mysqli_stmt_bind_param($stmt, 's', $account);

  mysqli_stmt_execute($stmt);

  $result = mysqli_stmt_get_result($stmt);

  $row = mysqli_fetch_assoc($result);

  if (!$row) throw new Exception('找不到使用者資料');



  $cur_name = $row['name'];

  $cur_password = $row['password']; // 可能為明文或雜湊



  // 處理表單提交

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');

    $old_password = $_POST['old_password'] ?? '';

    $new_password = $_POST['new_password'] ?? '';

    $new_password_confirm = $_POST['new_password_confirm'] ?? '';



    // 基本驗證：姓名不可為空

    if ($name === '') {

      $msg = '姓名不可為空';

      $msg_type = 'danger';

    } else {

      $change_pwd = ($new_password !== '' || $new_password_confirm !== '');

      if ($change_pwd) {
    if ($old_password === '') {
        $msg = '修改密碼時請輸入舊密碼';
        $msg_type = 'danger';
    } else {
          $old_ok = false;
          // 檢查舊密碼是否正確（支援明文與雜湊）
          if (is_string($cur_password) && $cur_password !== '') {
            // 若為 password_hash 雜湊（通常以 $ 開頭），使用 password_verify
            if (strpos($cur_password, '$') === 0) {
              if (password_verify($old_password, $cur_password)) {
                $old_ok = true;
              }
            } else {
              // 否則當作舊系統明文比對
              if ($old_password === $cur_password) {
                $old_ok = true;
              }
            }
          }
        
        // 驗證舊密碼
        if (password_verify($old_password, $cur_password)) {
            $old_ok = true;
        } elseif ($old_password === $cur_password) {
            // 相容舊明文密碼
            $old_ok = true;
        }
        
        if (!$old_ok) {
            $msg = '舊密碼不正確';
            $msg_type = 'danger';
        } elseif ($new_password !== $new_password_confirm) {
            $msg = '新密碼與確認密碼不相符';
            $msg_type = 'danger';
        } else {


            $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

            $sql = "UPDATE user SET name = ?, password = ? WHERE account = ?";

            $stmt = mysqli_stmt_init($conn);

            if (!mysqli_stmt_prepare($stmt, $sql)) {

              throw new Exception('Prepare failed: ' . mysqli_error($conn));

            }

            mysqli_stmt_bind_param($stmt, 'sss', $name, $new_hash, $account);

            $res = mysqli_stmt_execute($stmt);

            if ($res) {

              $_SESSION['name'] = $name;

              $msg = '更新成功';

              $msg_type = 'success';

              // 更新目前快取的密碼值，供同一頁繼續操作時比對

              $cur_password = $new_hash;

              $cur_name = $name;

            } else {

              $msg = '更新失敗';

              $msg_type = 'danger';

            }

          }

        }

      } else {

        // 只更新姓名

        $sql = "UPDATE user SET name = ? WHERE account = ?";

        $stmt = mysqli_stmt_init($conn);

        if (!mysqli_stmt_prepare($stmt, $sql)) {

          throw new Exception('Prepare failed: ' . mysqli_error($conn));

        }

        mysqli_stmt_bind_param($stmt, 'ss', $name, $account);

        $res = mysqli_stmt_execute($stmt);

        if ($res) {

          $_SESSION['name'] = $name;

          $msg = '姓名更新成功';

          $msg_type = 'success';

          $cur_name = $name;

        } else {

          $msg = '更新失敗';

          $msg_type = 'danger';

        }

      }

    }

  }



  mysqli_close($conn);

}

catch(Exception $e) {

  $msg = '錯誤: ' . $e->getMessage();

}

?>



<div class="container">

  <h3>編輯個人資料</h3>

  <form method="post" action="profile.php">

    <div class="mb-3 row">

      <label class="col-sm-2 col-form-label">帳號(不可修改)</label>

      <div class="col-sm-10">

        <input type="text" class="form-control" value="<?= htmlspecialchars($account) ?>" disabled>

      </div>

    </div>

    <div class="mb-3 row">

      <label for="_name" class="col-sm-2 col-form-label">姓名</label>

      <div class="col-sm-10">

        <input type="text" class="form-control" id="_name" name="name" value="<?= htmlspecialchars($cur_name) ?>" required>

      </div>

    </div>



    <hr>

    <p>若要修改密碼，請填寫下列三個欄位（否則留空即只修改姓名）：</p>

    <div class="mb-3 row">

      <label for="old_password" class="col-sm-2 col-form-label">舊密碼</label>

      <div class="col-sm-10">

        <input type="password" class="form-control" id="old_password" name="old_password">

      </div>

    </div>

    <div class="mb-3 row">

      <label for="new_password" class="col-sm-2 col-form-label">新密碼</label>

      <div class="col-sm-10">

        <input type="password" class="form-control" id="new_password" name="new_password">

      </div>

    </div>

    <div class="mb-3 row">

      <label for="new_password_confirm" class="col-sm-2 col-form-label">確認新密碼</label>

      <div class="col-sm-10">

        <input type="password" class="form-control" id="new_password_confirm" name="new_password_confirm">

      </div>

    </div>



    <div class="mb-3">

      <button type="submit" class="btn btn-primary">儲存變更</button>

      <a href="intron.php" class="btn btn-secondary ms-2">取消</a>

    </div>



    <?php if (!empty($msg)): ?>

      <div class="alert alert-<?= htmlspecialchars($msg_type) ?>"><?= htmlspecialchars($msg) ?></div>

    <?php endif; ?>

  </form>

</div>