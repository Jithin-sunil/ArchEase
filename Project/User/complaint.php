<?php
include('../Assets/Connection/Connection.php');
if(isset($_POST['btn_submit']))
{
	$title=$_POST['txt_title'];
	$content=$_POST['txt_content'];
	$insQry="insert into tbl_complaint('complaint_title','complaint_content')values('".$title."','".$content."')";
	if($con->query($insQry))
	{
		?>
        <script>
		alert("Values Inserted")
		</script>
        <?php
	}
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
      <td>Title</td>
      <td><label for="txt_title"></label>
      <input type="text" name="txt_title" id="txt_title" /></td>
    </tr>
    <tr>
      <td>Content</td>
      <td><label for="txt_content"></label>
      <textarea name="txt_content" id="txt_content" cols="45" rows="5"></textarea></td>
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
      <td>S.No</td>
      <td>Title</td>
      <td>Content</td>
      <td>Reply</td>
      <td>Action</td>
    </tr>
    <tr>
    <?php
	$selQry="select * from tbl_complaint";
	$result=$con->query($selQry);
	$i=0;
	while($row=$result->fetch_assoc())
	{
		$i++;
		?>
      <td><?php echo $i; ?></td>
      <td><?php echo $row["complaint_title"]; ?></td>
      <td><?php echo $row["complaint_content"]; ?></td>
      <td></td>
      <td></td>
    </tr>
    <?php
	}
	?>
 </table>
  <p>&nbsp;</p>
</form>
</body>
</html>