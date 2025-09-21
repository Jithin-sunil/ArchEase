<?php
include('../Assets/Connection/Connection.php');

if(isset($_GET['aid']))
{
	$UpQry="update tbl_architect set architect_status = 1 where architect_id='".$_GET['aid']."'";
	if($con->query($UpQry))
	{
		?>
        <script>
			alert("Verifed.");
			window.location="ArchitectVerification.php";
		</script>
        <?php
	}
}



if(isset($_GET['rid']))
{
	$UpQry="update tbl_architect set architect_status = 2 where architect_id='".$_GET['rid']."'";
	if($con->query($UpQry))
	{
		?>
        <script>
			alert("Rejected.");
			window.location="ArchitectVerification.php";
		</script>
        <?php
	}
}



?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>DesignAura::Architect Verification</title>
</head>

<body>
<h3>New Architect</h3>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>SI. No</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Photo</td>
      <td>Certificate</td>
      <td>Proof</td>
      <td>Experience</td>
      <td>District</td>
      <td>Place</td>
      <td>Action</td>
    </tr>
    <?php 
	$i=0;
	$selarc="select * from 	tbl_architect a inner join tbl_place p  on a.place_id = p.place_id inner join tbl_district d on p.district_id = d.district_id where architect_status=0";
	$res=$con->query($selarc);
	while($row=$res->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['architect_name']; ?></td>
      <td><?php echo $row['architect_email']; ?></td>
      <td><?php echo $row['architect_contact']; ?></td>
      <td><img src="../Assets/Files/Architects/photos/<?php echo $row['architect_photo']; ?>" width="125" height="125" /></td>
    <td><img src="../Assets/Files/Architects/certificates/<?php echo $row['architect_certificate']; ?>" width="125" height="125""</td>
     <td><img src="../Assets/Files/Architects/proofs/<?php echo $row['architect_proof']; ?>" width="125" height="125" /></td>
      <td><?php echo $row['architect_experience']; ?></td>
      <td><?php echo $row['district_name']; ?></td>
      <td><?php echo $row['place_name']; ?></td>
      <td><a href="ArchitectVerification.php?aid=<?php echo $row["architect_id"];?>">Accept</a>
      <a href="ArchitectVerification.php?rid=<?php echo $row["architect_id"];?>">Reject</a>
      	
      </td>
    </tr>
    <?php
	}
	?>
  </table>
  
  <h3>Verified Architect</h3>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>SI. No</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Photo</td>
      <td>Certificate</td>
      <td>Proof</td>
      <td>Experience</td>
      <td>District</td>
      <td>Place</td>
      <td>Action</td>
    </tr>
    <?php 
	$i=0;
	$selarc="select * from 	tbl_architect a inner join tbl_place p  on a.place_id = p.place_id inner join tbl_district d on p.district_id = d.district_id where architect_status=1";
	$res=$con->query($selarc);
	while($row=$res->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['architect_name']; ?></td>
      <td><?php echo $row['architect_email']; ?></td>
      <td><?php echo $row['architect_contact']; ?></td>
      <td><img src="../Assets/Files/Architects/photos/<?php echo $row['architect_photo']; ?>" width="125" height="125" /></td>
      <td><img src="../Assets/Files/Architects/certificates/<?php echo $row['architect_certificate']; ?>" width="125" height="125""</td>
      <td><img src="../Assets/Files/Architects/proofs/<?php echo $row['architect_proof']; ?>" width="125" height="125" /></td>
      <td><?php echo $row['architect_experience']; ?></td>
      <td><?php echo $row['district_name']; ?></td>
      <td><?php echo $row['place_name']; ?></td>
      <td>
      <a href="ArchitectVerification.php?rid=<?php echo $row["architect_id"];?>">Reject</a>
      	
      </td>
    </tr>
    <?php
	}
	?>
  </table>
  
  
  
   <h3>Rejected Architect</h3>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>SI. No</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Photo</td>
      <td>Certificate</td>
      <td>Proof</td>
      <td>Experience</td>
      <td>District</td>
      <td>Place</td>
      <td>Action</td>
    </tr>
    <?php 
	$i=0;
	$selarc="select * from 	tbl_architect a inner join tbl_place p  on a.place_id = p.place_id inner join tbl_district d on p.district_id = d.district_id where architect_status=2";
	$res=$con->query($selarc);
	while($row=$res->fetch_assoc())
	{
		$i++;
	?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['architect_name']; ?></td>
      <td><?php echo $row['architect_email']; ?></td>
      <td><?php echo $row['architect_contact']; ?></td>
     <td><img src="../Assets/Files/Architects/photos/<?php echo $row['architect_photo']; ?>" width="125" height="125" /></td>
    <td><img src="../Assets/Files/Architects/certificates/<?php echo $row['architect_certificate']; ?>" width="125" height="125""</td>
     <td><img src="../Assets/Files/Architects/proofs/<?php echo $row['architect_proof']; ?>" width="125" height="125" /></td>
      <td><?php echo $row['architect_experience']; ?></td>
      <td><?php echo $row['district_name']; ?></td>
      <td><?php echo $row['place_name']; ?></td>
      <td>
      <a href="ArchitectVerification.php?aid=<?php echo $row["architect_id"];?>">Accept</a>
      	
      </td>
    </tr>
    <?php
	}
	?>
  </table>
  
</form>
</body>
</html>