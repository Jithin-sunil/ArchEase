<?php
include('../Assets/Connection/Connection.php');
session_start();

if(isset($_POST['btn_submit']))
{
    $title     = $_POST['txt_work_title'];
    $content   = $_POST['txt_work_content'];
    $work_type = $_POST['sel_work_type'];

    $photo     = $_FILES["work_photo"]["name"];
    $tempPhoto = $_FILES["work_photo"]["tmp_name"];
    move_uploaded_file($tempPhoto,"../Assets/Files/WorkPhotos/".$photo);

    $ins = "INSERT INTO tbl_work(work_title, work_content, work_photo, worktype_id, architect_id) 
            VALUES ('".$title."', '".$content."', '".$photo."', '".$work_type."', '".$_SESSION['arid']."')";
    
    if($con->query($ins)) {
        ?>
        <script>alert("Work Inserted!");</script>
        <?php
    }
}

if(isset($_GET['did']))
{
    $delQry = "DELETE FROM tbl_work WHERE work_id='".$_GET["did"]."'";
    if($con->query($delQry)) {
        ?>
        <script>
        alert("Deleted Successfully");
        window.location="AddWork.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: Add Work</title>
</head>
<body>
<form action="" method="post" enctype="multipart/form-data">
  <table border="1" cellpadding="8"  align="center">
    <tr>
      <td>Title</td>
      <td><input type="text" name="txt_work_title" id="txt_work_title" required /></td>
    </tr>
    <tr>
      <td>Content</td>
      <td><textarea name="txt_work_content" id="txt_work_content" cols="45" rows="5" required></textarea></td>
    </tr>
    <tr>
      <td>Work Type</td>
      <td>
        <select name="sel_work_type" id="sel_work_type" required>
          <option value="">Select</option>
          <?php
          $sel="SELECT * FROM tbl_worktype";
          $res=$con->query($sel);
          while($row=$res->fetch_assoc()) {
              ?>
              <option value="<?php echo $row["worktype_id"]; ?>">
                <?php echo $row["worktype_name"]; ?>
              </option>
              <?php
          }
          ?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><input type="file" name="work_photo" id="work_photo" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" value="Submit" /></td>
    </tr>
  </table>

  <h2 align="center">My Works</h2>
  <table border="1" cellpadding="8"  align="center">
    <tr>
      <th>SI No</th>
      <th>Title</th>
      <th>Content</th>
      <th>Work Type</th>
      <th>Photo</th>
      <th>Action</th>
    </tr>
    <?php
    $i=0;
    $sel="SELECT * FROM tbl_work w 
          INNER JOIN tbl_worktype wt ON w.worktype_id=wt.worktype_id 
          WHERE w.architect_id='".$_SESSION['arid']."'";
    $res=$con->query($sel);
    while($row=$res->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $row['work_title']; ?></td>
          <td><?php echo $row['work_content']; ?></td>
          <td><?php echo $row['worktype_name']; ?></td>
          <td><img src="../Assets/Files/WorkPhotos/<?php echo $row['work_photo']; ?>" width="150" height="150"/></td>
          <td>
            <a href="AddWork.php?did=<?php echo $row["work_id"];?>">Delete</a> | 
            <a href="AddGallery.php?wid=<?php echo $row["work_id"];?>">Add Gallery</a>
          </td>
        </tr>
        <?php
    }
    ?>
  </table>
</form>
</body>
</html>
