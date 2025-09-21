<?php
include('../Assets/Connection/Connection.php');
session_start();


// Handle status updates
if(isset($_GET['bid']) && isset($_GET['status'])) {
    $bid = $_GET['bid'];
    $status = $_GET['status'];

    $upd = "UPDATE tbl_booking SET booking_status='".$status."' WHERE booking_id='".$bid."'";
    if($con->query($upd)) {
        ?>
        <script>
        alert("Booking status updated!");
        window.location="ViewBooking.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: Architect View Bookings</title>
</head>
<body>
<h2 align="center">Bookings For My Works</h2>
<table border="1" cellpadding="8"  align="center" width="100%">
  <tr>
    <th>SI No</th>
    <th>Booking Date</th>
    <th>User Name</th>
    <th>User Contact</th>
    <th>Content</th>
    <th>File</th>
    <th>Work Title</th>
    <th>Work Type</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
<?php
$i=0;
$sel="SELECT * FROM tbl_booking b
      INNER JOIN tbl_work w ON b.work_id=w.work_id
      INNER JOIN tbl_worktype wt ON w.worktype_id=wt.worktype_id
      INNER JOIN tbl_user u ON b.user_id=u.user_id
      WHERE w.architect_id='".$_SESSION['arid']."'";
$res=$con->query($sel);

while($row=$res->fetch_assoc())
{
    $i++;
    ?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['booking_date']; ?></td>
      <td><?php echo $row['user_name']; ?></td>
      <td><?php echo $row['user_contact']; ?></td>
      <td><?php echo $row['booking_content']; ?></td>
      <td>
        <?php if($row['booking_file']!="") { ?>
          <a href="../Assets/Files/Booking/<?php echo $row['booking_file']; ?>" target="_blank">View File</a>
        <?php } else { echo "No File"; } ?>
      </td>
      <td><?php echo $row['work_title']; ?></td>
      <td><?php echo $row['worktype_name']; ?></td>
      <td>
        <?php 
          if($row['booking_amount'] > 0) { echo "₹".$row['booking_amount']; } 
          else { echo "-"; } 
        ?>
      </td>
      <td>
        <?php
        if($row['booking_status']==0) {
            echo "Pending";
        } else if($row['booking_status']==1) {
            echo "Accepted (Waiting for Payment)";
        } else if($row['booking_status']==2) {
            echo "Rejected";
        } else if($row['booking_status']==3) {
            echo "Payment Completed";
        } else if($row['booking_status']==4) {
            echo "Work Started";
        } else if($row['booking_status']==5) {
            echo "Work Completed";
        }
        ?>
      </td>
      <td>
        <?php
        if($row['booking_status']==0) {
            echo '<a href="Amount.php?bid='.$row['booking_id'].'">Accept & Set Amount</a> | 
                  <a href="ViewBooking.php?bid='.$row['booking_id'].'&status=2">Reject</a>';
            echo ' | <a href="Chat.php?uid='.$row['user_id'].'">Chat</a>';
        } 
        else if($row['booking_status']==1) {
            echo "Waiting for Payment";
            echo ' | <a href="Chat.php?uid='.$row['user_id'].'">Chat</a>';
        }
        else if($row['booking_status']==3) {
            echo '<a href="ViewBooking.php?bid='.$row['booking_id'].'&status=4">Start Work</a>';
            echo ' | <a href="Chat.php?uid='.$row['user_id'].'">Chat</a>';

        }
        else if($row['booking_status']==4) {
            echo '<a href="ViewBooking.php?bid='.$row['booking_id'].'&status=5">Mark Completed</a>';
            echo ' | <a href="Chat.php?uid='.$row['user_id'].'">Chat</a>';

        } 
        else if($row['booking_status']==5) {
            echo '✔ Completed';
            echo ' | <a href="Chat.php?uid='.$row['user_id'].'">Chat</a>';
        }
        else {
            echo '-';
        }
        ?>
      </td>
    </tr>
    <?php
}
?>
</table>
</body>
</html>
