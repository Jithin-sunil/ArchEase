<?php
include('../Assets/Connection/Connection.php');
session_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8" />
<title>DesignAura :: View Architects</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>

</head>
<body>
<table border="1" cellpadding="8"  align="center">
  <tr>
    <th>SI NO</th>
    <th>Name</th>
    <th>Email</th>
    <th>Contact</th>
    <th>Photo</th>
    <th>District</th>
    <th>Place</th>
    <th>Rating</th>
    <th>Action</th>
  </tr>
  <?php
  $i=0;
  $sel="SELECT * FROM tbl_architect ar 
        INNER JOIN tbl_place p ON ar.place_id=p.place_id 
        INNER JOIN tbl_district d ON p.district_id=d.district_id";
  $res=$con->query($sel);
  while($row=$res->fetch_assoc())
  {
      $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['architect_name']; ?></td>
        <td><?php echo $row['architect_email']; ?></td>
        <td><?php echo $row['architect_contact']; ?></td>
        <td>
          <img src="./Assets/Files/Architects/photos/<?php echo $row["architect_photo"]; ?>" width="100" height="100" />
        </td>
        <td><?php echo $row['district_name']; ?></td>
        <td><?php echo $row['place_name']; ?></td> 
        <td>
        <?php
        $average_rating = 0;
        $total_review = 0;
        $query = "SELECT AVG(rating_data) as avg_rate, COUNT(rating_id) as count_rate FROM tbl_rating WHERE architect_id = '" . $row["architect_id"] . "'";
        $result = $con->query($query)->fetch_assoc();
        if($result['count_rate']>0)
        {
            $average_rating = $result['avg_rate'];
            $total_review = $result['count_rate'];
        }
        ?>
        <p align="center" style="color:#F96; font-size:20px; margin: 0;">
          <?php
            $full_stars = floor($average_rating);
            $decimal_part = $average_rating - $full_stars;
            for ($s = 1; $s <= 5; $s++) {
                if ($s <= $full_stars) { echo '<i class="fas fa-star" style="color:#FC3"></i>'; }
                else if ($s == ($full_stars + 1) && $decimal_part >= 0.25) { echo '<i class="fas fa-star-half-alt" style="color:#FC3"></i>'; }
                else { echo '<i class="far fa-star" style="color:#999"></i>'; }
            }
          ?>
        </p>
        <div style="text-align:center; font-size:12px; color:#555;">
            <?php echo number_format($average_rating, 1) . ' (' . $total_review . ' reviews)'; ?>
        </div>
      </td>
        <td>
          <a href="ViewWork.php?aid=<?php echo $row["architect_id"];?>">View Works</a> |
          <a href="CustomWork.php?aid=<?php echo $row['architect_id']; ?>">Customize a Work</a> 
          
        </td>
      </tr>
      <?php
  }
  ?>
</table>
</body>
</html>
