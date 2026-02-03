<html lang="en"><head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="../img/icon.ico" rel="icon">
  <link href="../img/icon.ico" rel="icon">






  <title>ยืม-คืนอุปกรณ์</title>

<link rel="stylesheet" href="../dist/css/bootstrap-select.css">
    <!-- Bootstrap core CSS -->


    <script src="../dist/js/bootstrap-select.js"></script>

    <!-- Custom styles for this template -->

<link href="https://fonts.googleapis.com/css?family=Mitr" rel="stylesheet">
    <!-- Custom styles for this template -->

    <?php
      include '../connect.php';
      include  'nav.php';
    ?>
  </head>

  <body style="font-family: 'Mitr', sans-serif;">


    <div class="pricing-header px-3 py-3 pt-md-5 pb-md-4 mx-auto text-center">
      <h1 class="display-4">ตารางการยืม จอง และคืน อุปกรณ์</h1>
    <p class="lead"><?php echo $_SESSION['fullname']; echo " ("; echo $_SESSION['position']; echo ") ";?></p>
    </div>

    <div class="container">
      <div class="card-deck mb-3 text-center">
      <table class="table table-bg table-bordered table-hover" style="text-align:center; font-size:12px;">
  <thead class="thead-dark">
    <tr>
      <th scope="col">#</th>
      <th scope="col">วันที่ลงบันทึก</th>
      <th scope="col">อุปกรณ์ที่ยืม</th>
      <th scope="col">ชื่อผู้แจ้งยืม</th>
      <th scope="col">วัตถุประสงค์</th>
      <th scope="col">วันที่ยืม</th>
      <th scope="col">วันที่คืน</th>
      <th scope="col">ชื่อผู้รับแจ้ง</th>
      <th scope="col">สถานะ</th>
      <th scope="col">หมายเหตุ</th>
      <th scope="col"><center>การจัดการ<center></th>
    </tr>
  </thead>
  <tbody>
    <?php
$name = $_SESSION['fullname'];
      $sql = "SELECT r.id,
                     r.date,
                     h.name_device,
                     r.name,
                     r.reason,
                     r.date_y,
                     r.date_k,
                     r.name_admin,
                     r.status_id,
                     r.cancel_detail
              FROM request AS r INNER JOIN hardware AS h ON r.name like '$name' and r.device_id = h.device_id and r.status_id = 2
              order by r.status_id asc";
      $result=$connect->query($sql);

      $i=1;
      while($row=mysqli_fetch_array($result)){

    ?>
    <tr>
      <td><?php echo $row['id'];?></td>
      <td><?php echo $row['date'];?></td>
      <td><?php echo $row['name_device'];?></td>
      <td><?php echo $row['name'];?></td>
      <td><?php echo $row['reason'];?></td>
      <td><?php echo $row['date_y'];?></td>
      <td><?php echo $row['date_k'];?></td>
      <td><?php echo $row['name_admin'];?></td>
      <td><?php if($row['status_id']=='1'){
        echo "<p class=\"saving success\" style=\"color: #FFD700	;\">กำลังยืนคำร้องยืม<span>.</span><span>.</span><span>.</span></p>";
      }else if($row['status_id']=='2'){
        echo "<p class=\"saving success\" style=\"color: #32CD32	;\">ยืมอุปกรณ์แล้ว</p>";
      }else if($row['status_id']=='3'){
        echo "<p class=\"saving success\" style=\"color: #FF0000	 	;\">ยกเลิกการยืม</p>";
      }else if($row['status_id']=='4'){
        echo "<p class=\"saving success\" style=\"color: #FFD700	 	;\">กำลังยืนคำร้องขอจอง</p>";
      }else if($row['status_id']=='5'){
        echo "<p class=\"saving success\" style=\"color: #32CD32	 	;\">จองอุปกรณ์แล้ว</p>";
      }else if($row['status_id']=='6'){
        echo "<p class=\"saving success\" style=\"color: #FF0000	 	;\">ยกเลิกการจอง</p>";
      }
      ?></td>
      <td><?php echo $row['cancel_detail'];?></td>
      <td align="center">
        <?php if($row['name_admin'] == "")
        {
          ?>
          <a href="delete_list.php?id=<?php echo $row['id']?>" style="text-decoration:none;color:red">[ยกเลิกและลบ]</a>
          <?php
        }elseif ($row['status_id'] == '3' || $row['status_id'] == '6')
        {
          ?>
          <a href="delete_list.php?id=<?php echo $row['id']?>" style="text-decoration:none;color:red">[ยกเลิกและลบ]</a>
          <?php
        }elseif ($row['name_admin'] != "" && $row['status_id'] != '3'  && $row['status_id'] != '6')
        {
          ?>
          <a href="edit_regis_y.php?id=<?php echo $row['id']?>" style="text-decoration:none;color:orange">[คืนอุปกรณ์]</a>
          <?php
        }
        ?>

          </td>





    </tr>
    <?php
    $i++;
    }
    ?>

  </tbody>
  <table class="table table-bg table-bordered table-hover" style="text-align:center; font-size:12px;">
<thead class="thead-dark">
<tr>
  <th scope="col">#</th>
  <th scope="col">วันที่ลงบันทึก</th>
  <th scope="col">อุปกรณ์ที่ยืม</th>
  <th scope="col">ชื่อผู้แจ้งยืม</th>
  <th scope="col">วัตถุประสงค์</th>
  <th scope="col">วันที่ยืม</th>
  <th scope="col">วันที่คืน</th>
  <th scope="col">ชื่อผู้รับแจ้ง</th>
  <th scope="col">สถานะ</th>
  <th scope="col">หมายเหตุ</th>
  <th scope="col"><center>การจัดการ<center></th>
</tr>
</thead>
<tbody>
<?php
$name = $_SESSION['fullname'];
  $sql = "SELECT r.id,
                 r.date,
                 h.name_device,
                 r.name,
                 r.reason,
                 r.date_y,
                 r.date_k,
                 r.name_admin,
                 r.status_id,
                 r.cancel_detail
          FROM request AS r INNER JOIN hardware AS h ON r.name like '$name' and r.device_id = h.device_id and r.status_id = 7
          order by r.status_id asc";
  $result=$connect->query($sql);

  $i=1;
  while($row=mysqli_fetch_array($result)){

?>
<tr>
  <td><?php echo $row['id'];?></td>
  <td><?php echo $row['date'];?></td>
  <td><?php echo $row['name_device'];?></td>
  <td><?php echo $row['name'];?></td>
  <td><?php echo $row['reason'];?></td>
  <td><?php echo $row['date_y'];?></td>
  <td><?php echo $row['date_k'];?></td>
  <td><?php echo $row['name_admin'];?></td>
  <td><?php if($row['status_id']=='1'){
    echo "<p class=\"saving success\" style=\"color: #FFD700	;\">กำลังยืนคำร้องยืม<span>.</span><span>.</span><span>.</span></p>";
  }else if($row['status_id']=='2'){
    echo "<p class=\"saving success\" style=\"color: #32CD32	;\">ยืมอุปกรณ์แล้ว</p>";
  }else if($row['status_id']=='3'){
    echo "<p class=\"saving success\" style=\"color: #FF0000	 	;\">ยกเลิกการยืม</p>";
  }else if($row['status_id']=='4'){
    echo "<p class=\"saving success\" style=\"color: #FFD700	 	;\">กำลังยืนคำร้องขอจอง</p>";
  }else if($row['status_id']=='5'){
    echo "<p class=\"saving success\" style=\"color: #32CD32	 	;\">จองอุปกรณ์แล้ว</p>";
  }else if($row['status_id']=='6'){
    echo "<p class=\"saving success\" style=\"color: #FF0000	 	;\">ยกเลิกการจอง</p>";
  }else if($row['status_id']=='7'){
    echo "<p class=\"saving Warning\" style=\"color:#778899;\">คืนอุปกรณ์แล้ว</p>";
  }
  ?></td>
  <td><?php echo $row['cancel_detail'];?></td>
  <td align="center">
    <?php if($row['name_admin'] == "")
    {
      ?>
      <a href="delete_list.php?id=<?php echo $row['id']?>" style="text-decoration:none;color:red">[ยกเลิกและลบ]</a>
      <?php
    }elseif ($row['status_id'] == '3' || $row['status_id'] == '6' || $row['status_id'] == '7')
    {
      ?>
      <a href="delete_list.php?id=<?php echo $row['id']?>" style="text-decoration:none;color:red">[ยกเลิกและลบ]</a>
      <?php
    }elseif ($row['name_admin'] != "" && $row['status_id'] != '3'  && $row['status_id'] != '6')
    {
      ?>
      <a href="edit_regis_y.php?id=<?php echo $row['id']?>" style="text-decoration:none;color:orange">[คืนอุปกรณ์]</a>
      <?php
    }
    ?>

      </td>





</tr>
<?php
$i++;
}
?>

</tbody>

</table>
</table>


      </div>
    </div>


    <!-- Bootstrap core JavaScript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"></script>
    <script>window.jQuery || document.write('<script src="../../assets/js/vendor/jquery-slim.min.js"><\/script>')</script>
    <script src="../../assets/js/vendor/popper.min.js"></script>
    <script src="../../dist/js/bootstrap.min.js"></script>
    <script src="../../assets/js/vendor/holder.min.js"></script>
    <script>
      Holder.addTheme('thumb', {
        bg: '#55595c',
        fg: '#eceeef',
        text: 'Thumbnail'
      });
    </script>


</body></html>
