<?php
include('../Assets/Connection/Connection.php');
if(isset($_POST['btn_submit']))
{
	$work_type=$_POST['txt_work_type'];
	$ins="insert into tbl_worktype(worktype_name) values('".$work_type."')";
	if($con->query($ins))
	{
		?>
        <script>
		alert("Value Inserted")
		window.location="workType.php"
		</script>
        <?php
	}
}
if(isset($_GET['did']))
{
	$delQry="delete from tbl_worktype where worktype_id=".$_GET["did"];
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted Succesfully")
		window.location="workType.php";
		</script>
        <?php
	}
}

	
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::Work Type</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="WorkType.php">
  <table width="200" border="1">
    <tr>
      <td><p>Work Type Name</p></td>
      <td><label for="work_type"></label>
      <input type="text" name="txt_work_type" id="txt_work_type" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>SI No</td>
      <td>Work Type Name</td>
      <td>Action</td>
    </tr>
    <?php
	$sel="Select * from tbl_worktype";
	$result=$con->query($sel);
	$i=0;
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row['worktype_name'];?></td>
      <td><a href="WorkType.php?did=<?php echo $row["worktype_id"];?>">Delete</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>