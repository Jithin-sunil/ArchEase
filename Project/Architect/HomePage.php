<?php
session_start();
include("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: Architect Home</title>
</head>
<body>
<h2 align="center">Welcome Architect</h2>

<table border="1" cellpadding="12" align="center">
  <tr>
    <td><a href="AddWork.php">Add Works</a></td>
  </tr>
  <tr>
    <td><a href="ViewBooking.php">View Bookings</a></td>
  </tr>
  <tr>
    <td><a href="ViewCustomBooking.php">View Custom Bookings</a></td>
  </tr>

  <tr>
    <td><a href="MyProfile.php">My Profile</a></td>
  </tr>

</table>

</body>
</html>
