	<?php
	include("conncetion.php");
		$value=$_REQUEST['value'];
		$id=$_REQUEST['id'];
		if($id=="cust_id")
		{
		 $q="select * from cust_reg where Email='$value'";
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
		<!-- <input type="submit" class="btn btn-info" name="btnsubmit"> -->
		 <input type="submit" id="btn" onclick="printmsg()" class="btn btn-info"  name="btnsubmit">  
			<?php
			}
			?>
	<?php
			}
?>			
			
		