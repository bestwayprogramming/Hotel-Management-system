  <?php

include("conncetion.php");
	if(isset($_REQUEST['state']))
	{
		$id = $_REQUEST['state'];
		$sel = "select * from city_master where state_id = '$id'";
		
		$res = mysqli_query($con,$sel);
		?>
		<div class="form-group">
			
			
			<div class="col-md-12 ">
           
		   <div class="form-floating mb-3 mb-md-0">
			
			<select name="sel_city" required="" class="contactus" style="width:550px">
            <option selected="selected" value=""> Select City Name </option>
			<?php
			while($row = mysqli_fetch_array($res))
			{
			?>
			<option value="<?php echo $row['city_id'] ?>"><?php echo $row['city_name'] ?></option>
			<?php
			}
			?>
		</select><br>
			</div>
			</div>
		</div>
		<?php	
	}
?>