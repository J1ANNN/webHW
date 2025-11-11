<?php
include 'headd.php';

// 檢查是否登入
if (!isset($_SESSION["account"])) {
  header("Location: login.php");
  exit;
}

// 處理表單提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $program_price = array(0, 150, 100, 60);
  $program_name = array(0 => '', 1 => '上午場', 2 => '下午場', 3 => '午餐');

  // 直接從 session 取得
  $name = htmlspecialchars($_SESSION["name"], ENT_QUOTES, 'UTF-8');
  $role = $_SESSION["role"] ?? "student";
  $role_code = $_SESSION['role_code'] ?? '';
  $status_display = array(
    "teacher" => "教職員",
    "student" => "學生"
  );
  $status = $status_display[$role] ?? "學生";

  // 報名項目
  $programlist = $_POST["program"] ?? [];

  $price = 0;
  echo "<h2>報名確認</h2>";
  echo "<p><strong>姓名:</strong> $name</p>";
  echo "<p><strong>身份:</strong> $status</p>";
  echo "<p><strong>報名項目:</strong></p><ul>";

  foreach($programlist as $program) {
    $program = intval($program);
    if (isset($program_price[$program]) && $program > 0) {
      $price += $program_price[$program];
      echo "<li>{$program_name[$program]} (\${$program_price[$program]})</li>";
    }
  }
  echo "</ul>";

  // 教職員免費，學會幹部 (role_code === 'M') 也視同教職員
  $is_teacher_like = ($role === "teacher" || $role_code === 'M');
  if ($is_teacher_like) {
    echo "<p style='color: green; font-weight: bold; font-size: 18px;'>教職員免費!</p>";
    echo "<p><strong>總金額: $0 元</strong></p>";
  } else {

  }
  echo '<br/><a href="' . $_SERVER['PHP_SELF'] . '">返回表單</a>';

} else {
  // 顯示表單
  $name = htmlspecialchars($_SESSION["name"], ENT_QUOTES, 'UTF-8');
  $role = $_SESSION["role"] ?? "student";
  $status_display = array(
    "teacher" => "教職員",
    "student" => "學生"
  );
  $status = $status_display[$role] ?? "學生";
?>

  <h2>資管一日營</h2>
  <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
    <p><strong>姓名：</strong><?= $name ?></p>
    <p><strong>身份：</strong><?= $status ?></p>
    <fieldset>
      <legend>報名項目:</legend>
      <input type="checkbox" id="program1" name="program[]" value="1" checked />
      <label for="program1">上午場 ($150)</label><br/>
      <input type="checkbox" id="program2" name="program[]" value="2" />
      <label for="program2">下午場 ($100)</label><br/>
      <input type="checkbox" id="program3" name="program[]" value="3" checked />
      <label for="program3">午餐 ($60)</label><br/>
    </fieldset>
    <br/>
    <input type="submit" value="送出報名" />
  </form>

<?php
}
?>

</html>