<?php
session_start();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::Admin</title>
</head>

<body>
<table width="200" border="1">
  <tr>
    <td>Welcome :: <?php echo $_SESSION['aname']?> </td>
  </tr>
  <tr>
    <td><a href="AdminReg.php">AdminRegistartion</a></td>
  </tr>
  <tr>
    <td><a href="District.php">District</a></td>
  </tr>
  <tr>
   <td><a href="place.php">Place</a></td>
  </tr>
  <tr>
   <td><a href="workType.php">WorkType</a></td>
  </tr>
  <tr>
    <td><a href="category.php">ArchitectCategory</a></td>
  </tr>
  <tr>
    <td><a href="ArchitectVerification.php">ArchitectVerification</a></td>
  </tr>
  <tr>
     <td><a href="UserList.php">UserList</a></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  </tr>
</table>
</body>
</html>