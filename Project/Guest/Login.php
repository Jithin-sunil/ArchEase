<?php
include('../Assets/Connection/Connection.php');
session_start();

if(isset($_POST["btn_submit"]))
{
	$email=$_POST["txt_email"];
	$password=$_POST["txt_password"];
	
    $selQry="select * from tbl_user where user_email='".$email."' and user_password='".$password."'";
	$selarch="select * from tbl_architect where architect_email='".$email."' and architect_password='".$password."'";
	$seladmin="select * from tbl_admin where admin_email='".$email."' and admin_password='".$password."'";
	
	$row=$con->query($selQry);
	$rowarc=$con->query($selarch);
	$rowadmin=$con->query($seladmin);
	
	if($userdata=$row->fetch_assoc())
	{
		$_SESSION['uid']=$userdata['user_id'];
		$_SESSION['uname']=$userdata['user_name'];
		header("location:../User/HomePage.php");
		
	}
	else if($arcdata=$rowarc->fetch_assoc())
	{
		$_SESSION['arid']=$arcdata['architect_id'];
		$_SESSION['arname']=$arcdata['architect_name'];
		header("location:../Architect/HomePage.php");
		
	}
	else if($admindata=$rowadmin->fetch_assoc())
	{
		$_SESSION['aid']=$admindata['admin_id'];
		$_SESSION['aname']=$admindata['admin_name'];
		header("location:../Admin/HomePage.php");
		
	}
	else
	{
		?>
        <script>
		alert("Your Email or Password is incorrect! Try Again");
		</script>
     	<?php
	}
	
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Architect::Login</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <div align="center">
    <table width="200" border="1">
      <tr>
        <td>Email</td>
        <td><label for="txt_email"></label>
        <input type="email" name="txt_email" id="txt_email" placeholder="Enter Email" required="required" /></td>
      </tr>
      <tr>
        <td>Password</td>
        <td><label for="txt_password"></label>
        <input type="password" name="txt_password" id="txt_password" placeholder="Enter Password" required="required" /></td>
      </tr>
      <tr>
        <td colspan="2"><div align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
        </div></td>
      </tr>
      <tr>
        <td colspan="2" align="center"><a href="ArchitectRegistration.php">NewArchitect</a>/<a href="userRegistration.php">NewUser</a></td>
      </tr>
    </table>
  </div>
</form>
</body>
</html>