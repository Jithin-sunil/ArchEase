<?php
include('../Assets/Connection/Connection.php');
if(isset($_POST['btn_submit']))
{
	$name=$_POST['txt_name'];
	$email=$_POST['txt_email'];
	$contact=$_POST['txt_contact'];
	
	$photo=$_FILES["photo"]["name"];
	$tempPhoto=$_FILES["photo"]["tmp_name"];
	move_uploaded_file($tempPhoto,"../Assets/Files/Architects/photos/".$photo);
	
	
	$certificate=$_FILES["certificate"]["name"];
	$tempCertificate=$_FILES["certificate"]["tmp_name"];
	move_uploaded_file($tempCertificate,"../Assets/Files/Architects/certificates/".$certificate);
	
	$proof=$_FILES["proof"]["name"];
	$tempProof=$_FILES["proof"]["tmp_name"];
	move_uploaded_file($tempProof,"../Assets/Files/Architects/proofs/".$proof);
	
	$experience=$_POST['txt_experience'];
	$password=$_POST['txt_password'];
	$district=$_POST['district'];
	$place_id=$_POST['place'];
	$ins="insert into tbl_architect(architect_name,architect_email,architect_contact,architect_photo,architect_certificate,architect_proof,architect_password,architect_experience,place_id)values('".$name."','".$email."','".$contact."','".$photo."','".$certificate."','".$proof."','".$password."','".$experience."','".$place_id."')";
	if($con->query($ins))
	{
		?>
        <script>
		alert("Data Inseted")
		window.location("ArchitectRegistration.php")
		</script>
	<?php
	}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::Registration</title>
</head>

<body>
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table width="200" border="1">
  <tr>
    <td>Name</td>
    <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" placeholder="Enter Name" required="required" /></td>
  </tr>
  <tr>
    <td>Email</td>
    <td><label for="txt_email"></label>
      <input type="Email" name="txt_email" id="txt_email" placeholder="Enter Email" required="required" /></td>
  </tr>
  <tr>
    <td>Contact</td>
    <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" placeholder="Enter Contact Number" required="required" /></td>
  </tr>
  <tr>
    <td>Photo</td>
    <td><label for="photo"></label>
      <input type="file" name="photo" id="photo" required="required" /></td>
  </tr>
  <tr>
    <td>Certificate</td>
    <td><label for="certificate"></label>
      <input type="file" name="certificate" id="certificate" required="required" /></td>
  </tr>
  <tr>
    <td>Proof</td>
    <td><label for="proof"></label>
      <input type="file" name="proof" id="proof" required="required" /></td>
  </tr>
  <tr>
    <td>Experience</td>
    <td><label for="txt_experience"></label>
      <input type="text" name="txt_experience" id="txt_experience" placeholder="Enter Experience" required="required"/></td>
  </tr>
  <tr>
    <td>District</td>
    <td><label for="district"></label>
      <select name="district" id="district" onChange="getPlace(this.value)">
      <option value="">Select</option>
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
    <td>Place</td>
    <td><label for="place"></label>
      <select name="place" id="place">
      </select></td>
  </tr>
  <tr>
    <td>Password</td>
    <td><label for="txt_password"></label>
      <input type="password" name="txt_password" id="txt_password" placeholder="Enter Password" required="required"/></td>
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

        $("#place").html(result);
      }
    });
  }
</script>