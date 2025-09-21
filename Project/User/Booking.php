<?php
include('../Assets/Connection/Connection.php');
session_start();

if(isset($_POST['btn_submit']))
{
    $content = $_POST['txt_content'];

    $file = $_FILES["file_booking"]["name"];
    $tempFile = $_FILES["file_booking"]["tmp_name"];
    move_uploaded_file($tempFile,"../Assets/Files/Booking/".$file);

    $user_id = $_SESSION['uid'];
    $work_id = $_GET['wid'];

    $ins = "INSERT INTO tbl_booking (booking_date, booking_content, booking_file, work_id, user_id) 
            VALUES (CURDATE(), '".$content."', '".$file."', '".$work_id."', '".$user_id."')";
    
    if($con->query($ins)) {
        ?>
        <script>
        alert("Architect Booked!");
        window.location="HomePage.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: Book Architect</title>
</head>
<body>
<form action="" method="post" enctype="multipart/form-data">
  <table border="1" cellpadding="8" cellspacing="0" align="center">
    <tr>
      <td>Content</td>
      <td><textarea name="txt_content" id="txt_content" rows="4" cols="40" required></textarea></td>
    </tr>
    <tr>
      <td>File</td>
      <td><input type="file" name="file_booking" id="file_booking" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>
