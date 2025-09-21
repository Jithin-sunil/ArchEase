<?php
include('../Assets/Connection/Connection.php');

$workId = $_GET['wid'];
$sel = "SELECT * FROM tbl_gallery WHERE work_id='".$workId."'";
$res = $con->query($sel);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: View Work Gallery</title>
</head>
<body>
<h2 align="center">Work Gallery</h2>
<table border="1" cellpadding="8"  align="center">
  <tr>
    <th>SI NO</th>
    <th>Work Gallery Photo</th>
  </tr>
  <?php
  $i=0;
  while($row=$res->fetch_assoc())
  {
      $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><img src="../Assets/Files/WorkPhotos/<?php echo $row['gallery_file']; ?>" width="150" height="150"/></td>
      </tr>
      <?php
  }
  ?>
</table>
</body>
</html>
