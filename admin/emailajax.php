	<?php
	include("conncetion.php");
	include("session_admin.php");

		$value=$_REQUEST['value'];
		$id=$_REQUEST['id'];
	
		
		if($id=="hid")
		{
		 $q="select * from  hotel_reg where hemailid ='$value'";
			$res=mysqli_query($con,$q);
			if(mysqli_num_rows($res)>0)
			{
				?>
			<button class="btn btn-danger" disabled="true">Email All Ready Exsist</button>
				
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
			
		