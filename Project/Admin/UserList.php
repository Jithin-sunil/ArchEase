<?php 
include('../Assets/Connection/Connection.php');
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::User List</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>S.No</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Address</td>
      <td>Photo</td>
      <td>District</td>
      <td>Place</td>
    </tr>
    <?php
	$i=0;
	$selQry="Select * from tbl_user u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id";
	$result=$con->query($selQry);
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $row['user_name'];?></td>
      <td><?php echo $row['user_email'];?></td>
      <td><?php echo $row['user_contact'];?></td>
      <td><?php echo $row['user_address'];?></td>
      <td><img src="../Assets/Files/UserPhotos/<?php echo $row['user_photo'];?>" width="100px" height="100px"/></td>
      <td><?php echo $row['district_name'];?></td>
      <td><?php echo $row['place_name'];?></td>
    </tr>
    <?php
	}
	?>
   
  </table>
</form>
</body>
</html>
