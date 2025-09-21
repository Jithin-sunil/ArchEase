<?php
include('../Assets/Connection/Connection.php');
session_start();


// Handle status updates
if(isset($_GET['cid']) && isset($_GET['status'])) {
    $cid = $_GET['cid'];
    $status = $_GET['status'];

    $upd = "UPDATE tbl_customwork SET customwork_status='".$status."' WHERE customwork_id='".$cid."'";
    if($con->query($upd)) {
        ?>
        <script>
        alert("Custom booking status updated!");
        window.location="ViewCustomBooking.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: Architect View Custom Bookings</title>
</head>
<body>
<h2 align="center">Custom Bookings For Me</h2>
<table border="1" cellpadding="8" align="center" width="100%">
  <tr>
    <th>SI No</th>
    <th>Date</th>
    <th>User</th>
    <th>Contact</th>
    <th>Content</th>
    <th>File</th>
    <th>Work Type</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
<?php
$i=0;
$sel="SELECT * FROM tbl_customwork c
      INNER JOIN tbl_worktype wt ON c.worktype_id=wt.worktype_id
      INNER JOIN tbl_user u ON c.user_id=u.user_id
      WHERE c.architect_id='".$_SESSION['arid']."'";
$res=$con->query($sel);

while($row=$res->fetch_assoc()) {
    $i++;
?>
<tr>
  <td><?php echo $i; ?></td>
  <td><?php echo $row['customwork_date']; ?></td>
  <td><?php echo $row['user_name']; ?></td>
  <td><?php echo $row['user_contact']; ?></td>
  <td><?php echo $row['customwork_content']; ?></td>
  <td>
    <?php if($row['customwork_file']!="") { ?>
      <a href="../Assets/Files/Booking/<?php echo $row['customwork_file']; ?>" target="_blank">View File</a>
    <?php } else { echo "No File"; } ?>
  </td>
  <td><?php echo $row['worktype_name']; ?></td>
  <td>
    <?php 
      if($row['customwork_amount'] > 0) { echo "₹".$row['customwork_amount']; } 
      else { echo "-"; } 
    ?>
  </td>
  <td>
    <?php
    if($row['customwork_status']==0) echo "Pending";
    else if($row['customwork_status']==1) echo "Accepted (Waiting for Payment)";
    else if($row['customwork_status']==2) echo "Rejected";
    else if($row['customwork_status']==3) echo "Payment Completed";
    else if($row['customwork_status']==4) echo "Work Started";
    else if($row['customwork_status']==5) echo "Work Completed";
    ?>
  </td>
  <td>
    <?php
    if($row['customwork_status']==0) {
        echo '<a href="Amount.php?cid='.$row['customwork_id'].'">Accept & Set Amount</a> | 
              <a href="ViewCustomBooking.php?cid='.$row['customwork_id'].'&status=2">Reject</a>';
        echo ' | <a href="Chat.php?uid='.$row['user_id'].'">Chat</a>';
    } 
    else if($row['customwork_status']==1) {
        echo "Waiting for Payment";
        echo ' | <a href="Chat.php?uid='.$row['user_id'].'">Chat</a>';
    }
    else if($row['customwork_status']==3) {
        echo '<a href="ViewCustomBooking.php?cid='.$row['customwork_id'].'&status=4">Start Work</a>';
        echo ' | <a href="Chat.php?uid='.$row['user_id'].'">Chat</a>';
    }
    else if($row['customwork_status']==4) {
        echo '<a href="ViewCustomBooking.php?cid='.$row['customwork_id'].'&status=5">Mark Completed</a>';
        echo ' | <a href="Chat.php?uid='.$row['user_id'].'">Chat</a>';
    }
    else if($row['customwork_status']==5) {
        echo '✔ Completed';
        echo ' | <a href="Chat.php?uid='.$row['user_id'].'">Chat</a>';
    }
    ?>
  </td>
</tr>
<?php } ?>
</table>
</body>
</html>
