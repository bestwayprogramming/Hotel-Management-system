<?php
	include("conncetion.php");
	include("session_admin.php");

		$value=$_REQUEST['value'];
		$id=$_REQUEST['id'];
	
		
		if($id=="city_id")
		{
		 $q="select * from city_master where city_name='$value'";
			$res=mysqli_query($con,$q);
			
			if(mysqli_num_rows($res)>0)
			{
				?>
			<button class="btn btn-danger" disabled="true">City Name All Ready Exsist</button>
				
			<?php
			}
			else
			{
			?>
			
				<input type="submit" value="SAVE" name="btnsubmit" class="btn btn-success">
				
			<?php
			}
			?>
			
	<?php
			}
?>			
			
		
		