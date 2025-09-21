<?php
session_start();
include("../Assets/Connection/Connection.php");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: User Home</title>
</head>
<body>
<h2 align="center">Welcome User</h2>

<table border="1" cellpadding="12" align="center">
  <tr>
    <td><a href="ViewArchitecture.php">Browse Architects</a></td>
  </tr>
  <tr>
    <td><a href="MyBooking.php">My Bookings</a></td>
  </tr>
  <tr>
    <td><a href="MyCustomBooking.php">My Custom Bookings</a></td>
  </tr>
 

  <tr>
    <td><a href="complaint.php">Complaints</a></td>
   
 
  <tr>
    <td><a href="MyProfile.php">My Profile</a></td>
    
  </tr>
 
</table>

</body>
</html>
