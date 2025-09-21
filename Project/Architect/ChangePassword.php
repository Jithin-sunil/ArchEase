<?php
include('../Assets/Connection/Connection.php');
session_start();
$selQry="select * from tbl_architect where architect_id='".$_SESSION['arid']."'";
$result=$con->query($selQry);
$row=$result->fetch_assoc();
if(isset($_POST["btn_chpasswd"]))
{
	$old=$_POST["txt_opasswd"];
	$new=$_POST["txt_npasswd"];
	$retype=$_POST["txt_repasswd"];
	if($row['architect_password']==$old)
	{
		if($new==$retype)
		{
			$upQry="update tbl_architect set architect_password='".$new."' where architect_id='".$_SESSION['arid']."'";
			if($con->query($upQry))
			{
				?>
                <script>
				alert("Password Changed")
				window.location="MyProfile.php"
				</script>
                <?php
			}
		}
	}
}
if(isset($_POST["btn_cancel"]))
{
	?>
    <script>
	window.location="MyProfile.php"
	</script>
    <?php
}
		
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td width="121">Old Password</td>
      <td width="63"><label for="txt_opasswd"></label>
      <input type="text" name="txt_opasswd" id="txt_opasswd" /></td>
    </tr>
    <tr>
      <td>New Password</td>
      <td><label for="txt_npasswd"></label>
      <input type="text" name="txt_npasswd" id="txt_npasswd" /></td>
    </tr>
    <tr>
      <td>Re-Type Password</td>
      <td><label for="txt_repasswd"></label>
      <input type="text" name="txt_repasswd" id="txt_repasswd" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_chpasswd" id="btn_chpasswd" value="Change Password" />
        <input type="submit" name="btn_Cancel" id="btn_Cancel" value="Cancel" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>