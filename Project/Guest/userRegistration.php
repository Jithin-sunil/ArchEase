<?php
include('../Assets/Connection/Connection.php');

if(isset($_POST["btn_submit"]))
{
	$name=$_POST["u_name"];
	$email=$_POST["u_mail"];
	$contact=$_POST["u_contact"];
	$address=$_POST["u_address"];
	
	$place=$_POST["u_place"];
	
	$photo=$_FILES["u_photo"]["name"];
	$tempPhoto=$_FILES["u_photo"]["tmp_name"];
	move_uploaded_file($tempPhoto,"../Assets/Files/UserPhotos/".$photo);
	
	
	$password=$_POST["u_password"];
	
	$ins="insert into tbl_user(user_name,user_email,user_contact,user_address,user_photo,user_password,place_id)values('".$name."','".$email."','".$contact."','".$address."','".$photo."','".$password."','".$place."')";
	if($con->query($ins))
	{
		?>
        <script>
        alert("Data Inserted")
		</script>
        <?php
	}
	
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::User Registration</title>
</head>

<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">

<table width="200" border="1">
  <tr>
    <td>Name</td>
    <td><label for="u_name"></label>
      <input type="text" name="u_name" id="u_name" placeholder="Enter Name" required="required" /></td>
  </tr>
  <tr>
    <td>Email</td>
    <td><label for="u_mail"></label>
     <input type="Email" name="u_mail" id="u_mail" placeholder="Enter Email" required="required" />
    </td>
  </tr>
  <tr>
    <td>contact</td>
    <td><label for="u_contact"></label>
      <input type="text" name="u_contact" id="u_contact" placeholder="Enter Contact Number" required="required"/>
  </tr>
  <tr>
    <td>address</td>
    <td><label for="u_address"></label>
      <textarea name="u_address" id="u_address" cols="45" rows="5" placeholder="Enter Address" required="required"></textarea></td>
  </tr>
  <tr>
    <td>district</td>
    <td><label for="u_district"></label>
      <select name="u_district" id="u_district" onChange="getPlace(this.value)">
        <option value="">Select</option>
        <?php
		$sel="select * from tbl_district";
		$res=$con->query($sel);
		while($row=$res->fetch_assoc())
			{
				?>
                <option value="<?php echo $row["district_id"]?>">
                <?php echo $row["district_name"];?>
                </option>
                <?php
			}
			?>
      </select></td>
  </tr>
  <tr>
    <td>place</td>
    <td><label for="u_place"></label>
      <select name="u_place" id="u_place">
        <option>Select</option>
  
      </select></td>
  </tr>
  <tr>
    <td>photo</td>
    <td><label for="u_photo"></label>
      <input type="file" name="u_photo" id="u_photo" /></td>
  </tr>
  <tr>
    <td>password</td>
    <td><label for="u_password"></label>
      <input type="password" name="u_password" id="u_password" /></td>
  </tr>
  <tr>
    <td colspan="2"><div align="center">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
    </div></td>
    </tr>
</table>
</form>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {

        $("#u_place").html(result);
      }
    });
  }
</script>