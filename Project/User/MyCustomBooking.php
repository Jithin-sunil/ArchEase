<?php
include('../Assets/Connection/Connection.php');
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: My Custom Bookings</title>
</head>
<body>
<h2 align="center">My Custom Bookings</h2>
<table border="1" cellpadding="8" align="center" width="100%">
  <tr>
    <th>SI No</th>
    <th>Date</th>
    <th>Content</th>
    <th>File</th>
    <th>Architect</th>
    <th>Work Type</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
<?php
$i=0;
$sel="SELECT * FROM tbl_customwork c
      INNER JOIN tbl_worktype wt ON c.worktype_id=wt.worktype_id
      INNER JOIN tbl_architect a ON c.architect_id=a.architect_id
      WHERE c.user_id='".$_SESSION['uid']."'";
$res=$con->query($sel);

while($row=$res->fetch_assoc()) {
    $i++;
?>
<tr>
  <td><?php echo $i; ?></td>
  <td><?php echo $row['customwork_date']; ?></td>
  <td><?php echo $row['customwork_content']; ?></td>
  <td>
    <?php if($row['customwork_file']!="") { ?>
      <a href="../Assets/Files/Booking/<?php echo $row['customwork_file']; ?>" target="_blank">View File</a>
    <?php } else { echo "No File"; } ?>
  </td>
  <td><?php echo $row['architect_name']; ?></td>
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
        echo 'Waiting for Architect';
        echo ' | <a href="Chat.php?aid='.$row['architect_id'].'">Chat</a>';
    } 
    else if($row['customwork_status']==1) {
        echo '<a href="Payment.php?cid='.$row['customwork_id'].'">Make Payment</a>';
        echo ' | <a href="Chat.php?aid='.$row['architect_id'].'">Chat</a>';
    } 
    else if($row['customwork_status']==3) {
        echo 'Payment Done';
        echo ' | <a href="Chat.php?aid='.$row['architect_id'].'">Chat</a>';
    } 
    else if($row['customwork_status']==4) {
        echo 'Work in Progress';
        echo ' | <a href="Chat.php?aid='.$row['architect_id'].'">Chat</a>';
    } 
    else if($row['customwork_status']==5) {
        echo '✔ Completed';
        echo ' | <a href="Chat.php?aid='.$row['architect_id'].'">Chat</a>';
    }
    ?>
  </td>
</tr>
<?php } ?>
</table>
</body>
</html>
