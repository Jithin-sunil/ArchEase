<?php
include('../Assets/Connection/Connection.php');
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: View My Bookings</title>
</head>
<body>
<h2 align="center">My Bookings</h2>
<table border="1" cellpadding="8"  align="center" width="100%">
  <tr>
    <th>SI No</th>
    <th>Booking Date</th>
    <th>Content</th>
    <th>File</th>
    <th>Work Title</th>
    <th>Work Content</th>
    <th>Architect Name</th>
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
      INNER JOIN tbl_architect ar ON w.architect_id=ar.architect_id 
      WHERE b.user_id='".$_SESSION['uid']."'";
$res=$con->query($sel);

while($row=$res->fetch_assoc())
{
    $i++;
    ?>
    <tr>
      <td><?php echo $i; ?></td>
      <td><?php echo $row['booking_date']; ?></td>
      <td><?php echo $row['booking_content']; ?></td>
      <td>
        <?php if($row['booking_file']!="") { ?>
          <a href="../Assets/Files/Booking/<?php echo $row['booking_file']; ?>" target="_blank">View File</a>
        <?php } else { echo "No File"; } ?>
      </td>
      <td><?php echo $row['work_title']; ?></td>
      <td><?php echo $row['work_content']; ?></td>
      <td><?php echo $row['architect_name']; ?></td>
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
            echo "Accepted (Awaiting Payment)";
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
            echo 'Waiting for Architect';
            echo ' | <a href="Chat.php?aid='.$row['architect_id'].'">Chat</a>';
        } 
        else if($row['booking_status']==1) {
            echo '<a href="Payment.php?bid='.$row['booking_id'].'">Make Payment</a>';
            echo ' | <a href="Chat.php?aid='.$row['architect_id'].'">Chat</a>';
        } 
        else if($row['booking_status']==3) {
            echo 'Payment Done';
            echo ' | <a href="Chat.php?aid='.$row['architect_id'].'">Chat</a>';
        } 
        else if($row['booking_status']==4) {
            echo 'Work in Progress';
            echo ' | <a href="Chat.php?aid='.$row['architect_id'].'">Chat</a>';
        } 
        else if($row['booking_status']==5) {
            echo '✔ Completed';
            echo ' | <a href="Chat.php?aid='.$row['architect_id'].'">Chat</a>';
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
