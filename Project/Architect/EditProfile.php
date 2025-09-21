<?php 
include('../Assets/Connection/Connection.php');
session_start();

$selQry="select * from tbl_architect where architect_id='".$_SESSION['arid']."'";
$result=$con->query($selQry);
$row=$result->fetch_assoc();
if(isset($_POST["btn_update"]))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];
	$photo=$_POST['photo'];
	$upQry="update tbl_architect set architect_name = '".$name."',architect_email='".$email."',architect_contact='".$contact."',architect_photo='".$photo."' where architect_id='".$_SESSION['arid']."'";
	if($con->query($upQry))
	{
		?>
        <script>
		alert("Updated")
		window.location="MyProfile.php"
		</script>
        <?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::Edit Profile</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" value="<?php echo $row["architect_name"]; ?>"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="text" name="txt_email" id="txt_email" value="<?php echo $row["architect_email"]; ?>"/></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" value="<?php echo $row["architect_contact"]; ?>"/></td>
    </tr>
     <tr>
    <td>Photo</td>
    <td><label for="photo"></label>
      <input type="file" name="photo" id="photo"/></td>
  </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_update" id="btn_update" value="Update" />
      </div></td>
    </tr>
    
  </table>
  
</form>
</body>
</html>