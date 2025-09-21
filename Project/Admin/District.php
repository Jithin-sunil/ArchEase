<?php
include('../Assets/Connection/Connection.php');
$district_name=$district_id="";
if(isset($_POST['btn_district']))
{
	$district=$_POST["txt_district"];
	$district_id=$_POST['txt_hidden'];
	if($district_id != "")
	{
		$up="update tbl_district set district_name='".$district."' where district_id=".$district_id;
		if($con->query($up))
		{
			?>
			<script>
			alert("Data Updated..")
			window.location="District.php"
			</script>
			<?php
		}
	}
	else
	{
		$ins="insert into tbl_district(district_name)values('".$district."')";
		if($con->query($ins))
		{
			?>
			<script>
			alert("Data Inserted")
			window.location="District.php"
			</script>
			<?php
		}
	}
}
if (isset($_GET["did"]))
{
	$delQry="delete from tbl_district where district_id=".$_GET["did"];
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted Succesfully")
		window.location="District.php";
		</script>
        <?php
	}
}
if(isset($_GET['edid']))
{
	$edit="select * from tbl_district where district_id=".$_GET['edid'];
	$res=$con->query($edit);
	$data=$res->fetch_assoc();
	$district_name=$data['district_name'];
	$district_id=$data['district_id'];
	
}
	
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::District</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>District</td>
      <td><label for="txt_district"></label>
      <input type="text" name="txt_district" id="txt_district" value="<?php echo $district_name;?>" required="required" />
      <input type="hidden" name="txt_hidden" id="txt_hidden" value="<?php echo $district_id;?>"/></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_district" id="btn_district" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td height="32">#</td>
      <td>District</td>
      <td colspan="2"><div align="center">Action</div></td>
    </tr>
    <?php
	$i=0;
	$selQry="select * from tbl_district";
	$result=$con->query($selQry);
	if (!$result) 
	{
    die("Query failed: " . $con->error);
	}
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
    <tr>
    
      <td height="38"><?php echo $i;?></td>
      <td><?php echo $row["district_name"];?></td>
      <td><a href="District.php?did=<?php echo $row['district_id'];?>">Delete</a></td>
      <td><a href="District.php?edid=<?php echo $row['district_id'];?>">Edit</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>

</form>
</body>
</html>