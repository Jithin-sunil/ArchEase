<?php
include('../Assets/Connection/Connection.php');
session_start();
$selQry="Select * from tbl_architect u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where architect_id='".$_SESSION['arid']."'" ;
$result=$con->query($selQry);
$row=$result->fetch_assoc();

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::My Profile</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="220" border="1">
    <tr>
      <td colspan="2"><div align="center"><img src="../Assets/Files/UserPhotos/<?php echo $row["architect_photo"]; ?>" width="100px" height="100px" /></div></td>
    </tr>
    <tr>
      <td width="90">Name</td>
      <td width="114"><?php echo $row["architect_name"]; ?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $row["architect_email"]; ?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $row["architect_contact"]; ?></td>
    </tr>
    <tr>
      <td>District</td>
      <td><?php echo $row["district_name"]; ?></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><?php echo $row["place_name"]; ?></td>
    </tr>
    <tr>
      <td><a href="EditProfile.php">Edit Profile</a></td>
      <td><a href="ChangePassword.php">Change Password</a></td>
    </tr>
  </table>
</form>
</body>
</html>