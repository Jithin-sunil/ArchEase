<?php
include('../Assets/Connection/Connection.php');
session_start();
if(isset($_POST['submit']))
{
	$admin_name=$_POST['admin_name'];
	$admin_email=$_POST['admin_email'];
	$admin_password=$_POST['admin_password'];
	$ins="insert into tbl_admin(admin_name,admin_email,admin_password) values ('$admin_name','$admin_email','$admin_password')";
	if($con->query($ins))
	{
		?>
        <script>
		alert("Data inserted")
		window.location="AdminReg.php"
		</script>
        <?php
	}
}



if(isset($_GET["cid"]))
{
	$delQry="delete from tbl_admin where admin_id=".$_GET['cid'];
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted Succesfully")
		window.location="AdminReg.php"
		</script>
  		<?php
		
	}
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::Admin Registration</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">

<table width="200" border="1">
  <tr>
    <td>Name</td>
    <td><label for="admin_name"></label>
      <input type="text" name="admin_name" id="admin_name" placeholder="Enter Name" required="required" /></td>
  </tr>
  <tr>
    <td>Email</td>
    <td><label for="admin_email"></label>
      <input type="Email" name="admin_email" id="admin_email" placeholder="Enter Email" required="required"/></td>
  </tr>
  <tr>
    <td>Password</td>
    <td><label for="admin_password"></label>
      <input type="password" name="admin_password" id="admin_password" placeholder="Enter Password" required="required" /></td>
  </tr>
  <tr>
    <td colspan="2"><div align="center">
      <input type="submit" name="submit" id="submit" value="Submit" />
    </div></td>
    </tr>
</table>
<p>&nbsp;</p>
<table width="222" border="1">
  <tr>
    <td width="19">#</td>
    <td width="73">Name</td>
    <td width="66">Email</td>
    <td width="36">Action</td>
  </tr>
  <?php
  $selQry="select * from tbl_admin";
  $result=$con->query($selQry);
  $i=0;
  while($row=$result->fetch_assoc())
  {
	  $i++;
	  ?>
      
  <tr>
    <td><?php echo $i;?></td>
    <td><?php echo $row["admin_name"];?></td>
    <td><?php echo $row["admin_email"];?></td>
     <td><a href="AdminReg.php?cid=<?php echo $row["admin_id"];?>">DELETE</a></td>
  </tr>
  <?php
  }
  ?>
</table>
<p>&nbsp;</p>

</form>
</body>
</html>