<?php
include('../Assets/Connection/Connection.php');
if(isset($_POST["submit"]))
{
	$district=$_POST["sel_district"];
	$place=$_POST["txt_place"];
	$insQry="insert into tbl_place(place_name,district_id) values('".$place."','".$district."')";
	
	if($con->query($insQry))
	{
		?>
        <script>
        alert("Data Inserted")
		</script>
        <?php
	}
}
if(isset($_GET["did"]))
{
	$delQry="delete from tbl_place where place_id=".$_GET["did"];
	if($con->query($delQry))
	{
		?>
        <script>
		alert("Deleted Succesfully")
		window.location="place.php";
		</script>
        <?php
	}

}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::Place</title>
</head>

<body>
<form method="POST">
<table width="200" border="1">
  <tr>
    <td>DISTRICT</td>
    <td><label for="sel_district"></label>
      <select name="sel_district" id="sel_district">
        <option>Select</option>
        <?php
			$sel="select * from tbl_district";
			$res=$con->query($sel);
			
			while($row=$res->fetch_assoc())
			{
				?>
                <option value="<?php echo $row["district_id"]?>">
                <?php echo $row["district_name"]?>
                </option>
                <?php
			}
			?>
        
      </select></td>
  </tr>
  <tr>
    <td>PLACE</td>
    <td><label for="txt_place"></label>
      <input type="text" name="txt_place" id="txt_place" placeholder="Enter Place" required="required" /></td>
  </tr>
  <tr>
    <td colspan="2"><div align="center">
      <input type="submit" name="submit" id="submit" value="Submit" />
    </div></td>
    </tr>
</table>
<p>&nbsp;</p>
<table width="200" border="1">
  <tr>
    <td>Sno</td>
    <td>District</td>
    <td>Place</td>
    <td>Action</td>
  </tr>
  <?php
  $i=0;
  $selQry="select * from tbl_place p inner join tbl_district d on p.district_id=d.district_id";
  $res=$con->query($selQry);
  while($row=$res->fetch_assoc())
  {
	  $i++;
	  ?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $row["district_name"]; ?></td>
    <td><?php echo $row["place_name"]; ?></td>
    <td><a href="Place.php?did=<?php echo $row["place_id"];?>">Delete</a></td>
  </tr>
  <?php
  }
  ?>
</table>
<p>&nbsp;</p>
</form>
</body>
</html>