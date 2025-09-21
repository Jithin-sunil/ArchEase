<?php
include('../Assets/Connection/Connection.php');
session_start();

$msg = "";

if(isset($_POST['btn_submit'])) {
    $amount = $_POST['txt_amount'];

    if(isset($_GET['bid'])) {
        $bid = $_GET['bid'];
        $upd = "UPDATE tbl_booking 
                SET booking_status='1', booking_amount='".$amount."' 
                WHERE booking_id='".$bid."'";
        if($con->query($upd)) {
            $msg = "Booking Accepted with Amount!";
            echo "<script>alert('$msg'); window.location='ViewBooking.php';</script>";
        }
    }

    else if(isset($_GET['cid'])) {
        $cid = $_GET['cid'];
        $upd = "UPDATE tbl_customwork 
                SET customwork_status='1', customwork_amount='".$amount."' 
                WHERE customwork_id='".$cid."'";
        if($con->query($upd)) {
            $msg = "Custom Booking Accepted with Amount!";
            echo "<script>alert('$msg'); window.location='ViewCustomBooking.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: Set Amount</title>
</head>
<body>
<h2 align="center">
  <?php if(isset($_GET['bid'])) echo "Set Amount for Booking";
        else if(isset($_GET['cid'])) echo "Set Amount for Custom Booking"; ?>
</h2>

<form method="post">
  <table border="1" cellpadding="8" align="center">
    <tr>
      <td>Enter Amount (₹)</td>
      <td><input type="number" name="txt_amount" required /></td>
    </tr>
    <tr>
      <td colspan="2" align="center">
        <input type="submit" name="btn_submit" value="Accept & Save" />
      </td>
    </tr>
  </table>
</form>
</body>
</html>
