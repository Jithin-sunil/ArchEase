<?php
include('../Assets/Connection/Connection.php');

$sel = "SELECT * FROM tbl_work w 
        INNER JOIN tbl_worktype wt ON w.worktype_id=wt.worktype_id 
        WHERE w.architect_id='".$_GET['aid']."'";
$res = $con->query($sel);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: View Works</title>
</head>
<body>
<table border="1" cellpadding="8"  align="center" width="100%">
  <tr>
    <th>SI No</th>
    <th>Title</th>
    <th>Content</th>
    <th>Photo</th>
    <th>Work Type</th>
    <th>Action</th>
  </tr>
  <?php
  $i=0;
  while($row=$res->fetch_assoc())
  {
      $i++;
  ?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $row['work_title']; ?></td>
    <td><?php echo $row['work_content']; ?></td>
    <td><img src="../Assets/Files/WorkPhotos/<?php echo $row['work_photo']; ?>" width="150" height="150"/></td>
    <td><?php echo $row['worktype_name']; ?></td>
    <td>
      <a href="viewWorkGallery.php?wid=<?php echo $row['work_id']; ?>">View Gallery</a> | 
      <a href="Booking.php?wid=<?php echo $row['work_id']; ?>">Book</a>
    </td>
  </tr>
  <?php
  }
  ?>
</table>
</body>
</html>
