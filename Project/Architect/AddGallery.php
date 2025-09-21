<?php
include('../Assets/Connection/Connection.php');

if(isset($_POST['btn_submit']))
{
    $file     = $_FILES["work_file"]["name"];
    $tempfile = $_FILES["work_file"]["tmp_name"];
    move_uploaded_file($tempfile,"../Assets/Files/WorkPhotos/".$file);    

    $workId = $_GET['wid'];
    $ins = "INSERT INTO tbl_gallery (gallery_file, work_id) VALUES ('".$file."', '".$workId."')";
    if($con->query($ins)) {
        ?>
        <script>
        alert("File Inserted");
        window.location="AddGallery.php?wid=<?php echo $_GET['wid']?>";
        </script>
        <?php
    }
}

if(isset($_GET['did']))
{
    $delQry = "DELETE FROM tbl_gallery WHERE gallery_id='".$_GET["did"]."'";
    if($con->query($delQry)) {
        ?>
        <script>
        alert("Deleted Successfully");
        window.location="AddGallery.php?wid=<?php echo $_GET['wid']?>";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: Add Gallery</title>
</head>
<body>
<form method="post" enctype="multipart/form-data">
  <table border="1" cellpadding="8"  align="center">
    <tr>
      <td>Work File</td>
      <td><input type="file" name="work_file" id="work_file" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" value="Submit" /></td>
    </tr>
  </table>

  <h2 align="center">Gallery Files</h2>
  <table border="1" cellpadding="8"  align="center">
    <tr>
      <th>SI No</th>
      <th>Work File</th>
      <th>Action</th>
    </tr>
    <?php
    $i=0;
    $sel="SELECT * FROM tbl_gallery WHERE work_id='".$_GET['wid']."'";
    $res=$con->query($sel);
    while($row=$res->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td>
            <img src="../Assets/Files/WorkPhotos/<?php echo $row['gallery_file']; ?>" width="120" height="120" alt="Gallery Image"/>
          </td>
          <td>
            <a href="AddGallery.php?did=<?php echo $row["gallery_id"];?>&wid=<?php echo $_GET['wid']?>">Delete</a>
          </td>
        </tr>
        <?php
    }
    ?>
  </table>
</form>
</body>
</html>
