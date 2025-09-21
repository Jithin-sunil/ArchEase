<option value="">SELECT</option>
<?php
include("../connection/Connection.php");  
		$sel="select * from tbl_place where district_id='".$_GET['did']."'";
		$res=$con->query($sel);
		while($row=$res->fetch_assoc())
			{
				?>
                <option value="<?php echo $row["place_id"]?>">
                <?php echo $row["place_name"]?>
                </option>
                <?php
			}
?>