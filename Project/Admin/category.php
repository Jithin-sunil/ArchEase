<?php
include('../Assets/Connection/Connection.php');
if(isset($_POST["btn_submit"]))
{
	$category=$_POST['txt_category'];
	$ins="insert into tbl_category (category_name) values('".$category."')";
	if($con->query($ins))
	{
		?>
        <script>
		alert("Data Inserted")
		window.location="category.php"
		</script>
        <?php
	}
}	
if(isset($_GET["cid"]))
{
	$delQry="delete from tbl_category where category_id=".$_GET['cid'];
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted Succesfully")
		window.location="category.php"
		</script>
  		<?php
		
	}
}
?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::Architect Category</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="Category.php">
  <table width="200" border="1">
    <tr>
      <td>Category</td>
      <td><label for="txt_category"></label>
      <input type="text" name="txt_category" id="txt_category" required="required" /></td>
    </tr>
    <tr>
      <td height="23" colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit"/>
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>#</td>
      <td>Category</td>
      <td>Action</td>
    </tr>
    <?php  
	$selQry="select * from tbl_category";
	$i=0;
	$result=$con->query($selQry);
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php  echo $i;?></td>
      <td><?php echo $row["category_name"];?></td>
      <td><a href="Category.php?cid=<?php echo $row["category_id"];?>">DELETE</a></td>
    </tr>
    <?php
	}
	?>
  </table>
</form>
</body>
</html>