<?php
	include("../connection.php");
	include("session.php");
	
	$value=$_REQUEST['value'];
	$id=$_REQUEST['id'];
	
	if($id=="cat_id")
		{
		    $q="select * from category where cat_name='$value'";
			$res=mysqli_query($conn,$q);
			if(mysqli_num_rows($res)>0)
			{
				?>
				<button class="btn btn-danger" disabled="true">Category Exsist</button>
				<input type="reset" value="RESET" class="btn btn-danger">
				<?php
			}
			else
			{
				?>
				<input type="submit" value="SAVE" name="btn_submit" class="btn btn-success">
				<input type="reset" value="RESET" class="btn btn-danger">
				<?php
			}
		}
		
	//-----------------------------------------------------------------------------------------
	
	if($id=="m_id")
		{
		    $q="select * from maintenance where m_name='$value'";
			$res=mysqli_query($conn,$q);
			if(mysqli_num_rows($res)>0)
			{
				?>
				<button class="btn btn-danger" disabled="true">Maintenance Exsist</button>
				<input type="reset" value="RESET" class="btn btn-danger">
				<?php
			}
			else
			{
				?>
				<input type="submit" value="SAVE" name="btn_submit" class="btn btn-success">
				<input type="reset" value="RESET" class="btn btn-danger">
				<?php
			}
		}
	//---------------------------------------------------------------------------------------------
	
	if($id=="e_id")
		{
		    $q="select * from event where e_name='$value'";
			$res=mysqli_query($conn,$q);
			if(mysqli_num_rows($res)>0)
			{
				?>
				<button class="btn btn-danger" disabled="true">Event Exsist</button>
				<input type="reset" value="RESET" class="btn btn-danger">
				<?php
			}
			else
			{
				?>
				<input type="submit" value="SAVE" name="btn_submit" class="btn btn-success">
				<input type="reset" value="RESET" class="btn btn-danger">
				<?php
			}
		}
	
	
	/*if($id=="m_id")
		{
		    $q="select * from manager where m_email='$value'";
			$res=mysqli_query($conn,$q);
			if(mysqli_num_rows($res)>0)
			{
				?>
				<button class="btn btn-danger" disabled="true">Already Exsist</button>
				<input type="reset" value="RESET" class="btn btn-danger">
				<?php
			}
			else
			{
				?>
				<input type="submit" value="SAVE" name="btn_submit" class="btn btn-success">
				<input type="reset" value="RESET" class="btn btn-danger">
				<?php
			}
		}*/
		
		
	
?>