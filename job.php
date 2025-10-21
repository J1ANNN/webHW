<?php
require_once "headd.php";
try {
  require_once 'db.php';
  $sql="select * from job order by pdate desc";
  $result = mysqli_query($conn, $sql);
?>
<div class="container">
<table class="table table-bordered table-striped">
 <tr>
  <td>求才廠商</td>
  <td>求才內容</td>
  <td>日期</td>
 </tr>
 <?php
 while($row = mysqli_fetch_assoc($result)) {?>
 <tr>
  <td><?=$row["company"]?></td>
  <td><?=$row["content"]?></td>
  <td><?=$row["pdate"]?></td>
 </tr>
 <?php
  }
 ?>
</table>
<form action="job.php" method="post">
  <select name="order" aria-label="選擇排序欄位">
    <option selected value="">選擇排序欄位</option>
    <option value="company">求才廠商</option>
    <option value="content">求才內容</option>
    <option value="pdate">刊登日期</option>
  </select>
  <input class="btn btn-primary" type="submit" value="搜尋">
</form>

<select name="order" class="form-select" aria-label="選擇排序欄位">
  <option value="" <?=($order=='')?'selected':''?>>選擇排序欄位</option>
  <option value="company" <?=($order=="company")?"selected":""?>>求才廠商</option>
  <option value="content" <?=($order=="content")?"selected":""?>>求才內容</option>
  <option value="pdate" <?=($order=="pdate")?"selected":""?>>刊登日期</option>
</select>

</div>
<?php
  mysqli_close($conn);
}
//catch exception
catch(Exception $e) {
  echo 'Message: ' .$e->getMessage();
}
require_once "footer.php";

//利用$_POST接受選擇的排序欄位
 $order = $_POST["order"]??"";
  $sql="select * from job";
  if ($order){
    $sql.=" order by $order";
  }
  $result = mysqli_query($conn, $sql);
?>
  
  <div class="alert alert-danger mt-3" role="alert">  
  <?=htmlspecialchars($msg)?>
  </div>