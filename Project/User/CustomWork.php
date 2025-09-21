<?php
session_start();
include('../Assets/Connection/Connection.php');

if(isset($_POST['btn_send']))
{
    $content     = $_POST['txt_content'];
    $file        = $_FILES['custom_file']['name'];
    $tempFile    = $_FILES["custom_file"]["tmp_name"];
    if($file!="") {
        move_uploaded_file($tempFile,"../Assets/Files/Booking/".$file);
    }

    $work_type   = $_POST['sel_work_type'];
    $architect_id= $_GET['aid'];
    $user_id     = $_SESSION['uid'];

    $ins="INSERT INTO tbl_customwork 
          (customwork_content, customwork_date, customwork_file, worktype_id, architect_id, user_id) 
          VALUES ('".$content."', CURDATE(), '".$file."', '".$work_type."', '".$architect_id."', '".$user_id."')";
    if($con->query($ins)){
        ?>
        <script>
        alert("Custom Work Request Sent!");
        window.location="ViewArchitecture.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: Custom Booking</title>
</head>
<body>
<h2 align="center">Request Custom Work</h2>
<form action="" method="post" enctype="multipart/form-data">
  <table border="1" cellpadding="8"  align="center">
    <tr>
      <td>Content</td>
      <td><textarea name="txt_content" id="txt_content" cols="45" rows="5" required></textarea></td>
    </tr>
    <tr>
      <td>File</td>
      <td><input type="file" name="custom_file" id="custom_file" /></td>
    </tr>
    <tr>
      <td>Work Type</td>
      <td>
        <select name="sel_work_type" id="sel_work_type" required>
          <option value="">Select</option>
          <?php
          $sel="SELECT * FROM tbl_worktype";
          $res=$con->query($sel);
          while($row=$res->fetch_assoc())
          {
              ?>
              <option value="<?php echo $row["worktype_id"]?>">
                <?php echo $row["worktype_name"];?>
              </option>
              <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_send" value="Submit" />
      </td>
    </tr>
  </table>
</form>
</body>
</html>
