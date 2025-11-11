<?php include_once 'headd.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Status Form</title>
</head>
<body>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
  
  body {
    padding: 0px;
    padding-bottom: 80px;
  }
  
  form {
    margin: 10px auto;
    padding: 15px;
    background-color: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 4px;
    max-width: 600px;
  }
  
  h2 {
    margin: 15px auto;
    max-width: 600px;
  }
  
  .result-box {
    margin: 10px auto;
    padding: 15px;
    background-color: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 4px;
    max-width: 600px;
  }
  
  label {
    display: inline-block;
    margin-bottom: 5px;
  }
  
  input[type="text"] {
    width: 100%;
    max-width: 300px;
    padding: 6px;
    margin-bottom: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }
  
  input[type="submit"] {
    padding: 8px 16px;
    background-color: #3498db;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }
  
  input[type="submit"]:hover {
    background-color: #2980b9;
  }
  
  fieldset {
    border: 1px solid #ddd;
    padding: 10px;
    margin: 10px 0;
    border-radius: 4px;
  }
</style>


<?php
// 檢查是否登入
if (!isset($_SESSION["account"])) {
  header("Location: login.php");
  exit;
}

// 處理表單提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // 直接從 session 取得
  $name = htmlspecialchars($_SESSION["name"] ?? "", ENT_QUOTES, 'UTF-8');
  $role = $_SESSION["role"] ?? "student";
  $role_code = $_SESSION['role_code'] ?? '';
  $status_display = array(
    "teacher" => "教職員",
    "student" => "學生"
  );
  $status = $status_display[$role] ?? "未選擇";

  // 晚餐選擇
  $has_dinner = isset($_POST["dinner"]);

  // 計算費用
  $price = 0;
  $dinner_text = "";

  // 教職員免費，學會幹部 (role_code === 'M') 也視同教職員
  $is_teacher_like = ($role === "teacher" || $role_code === 'M');
  if ($is_teacher_like) {
    $price_display = "<p style='color: green; font-weight: bold; font-size: 18px;'>教職員免費!</p>";
    $dinner_text = $has_dinner ? "需要晚餐" : "不需要晚餐";
  } else {
    if ($has_dinner) {
      $price = 60;
      $price_display = "<p><strong>費用: $60 元</strong> (用餐費)</p>";
      $dinner_text = "需要晚餐 ($60)";
    } else {
      $price_display = "<p style='color: green; font-weight: bold;'>不用餐免費!</p>";
      $dinner_text = "不需要晚餐";
    }
  }

  echo "<div class='result-box'>";
  echo "<h2>提交結果</h2>";
  echo "<p><strong>姓名:</strong> " . $name . "</p>";
  echo "<p><strong>身份:</strong> " . $status . "</p>";
  echo "<p><strong>晚餐:</strong> " . $dinner_text . "</p>";
  echo $price_display;
  echo '<br/><a href="' . $_SERVER['PHP_SELF'] . '">返回表單</a>';
  echo "</div>";

} else {
  // 顯示表單
  $name = htmlspecialchars($_SESSION["name"] ?? "", ENT_QUOTES, 'UTF-8');
  $role = $_SESSION["role"] ?? "student";
  $status_display = array(
    "teacher" => "教職員",
    "student" => "學生"
  );
  $status = $status_display[$role] ?? "未選擇";
?>

  <h2>狀態登記表</h2>
  <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
    <p><strong>姓名：</strong><?= $name ?></p>
    <p><strong>身份：</strong><?= $status ?></p>
    <fieldset>
      <legend>晚餐選擇:</legend>
      <input type="checkbox" id="dinner" name="dinner" value="dinner" checked />
      <label for="dinner">需要晚餐(學生60，教師免費)</label>
    </fieldset>
    <br/>
    <input type="submit" value="送出" />
  </form>

<?php
}
?>

</body>

</html>