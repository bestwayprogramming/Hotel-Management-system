<?php 
	$err= "";
	
	include("../conncetion.php");
	include("session.php");
	$pageheading='Change Password';
	if(isset($_REQUEST['btn_submit']))
	{
		$q = "select * from hotel_reg where hpassword = '".$_REQUEST['txt_opass']."' and hemailid = '".$_SESSION['h']."'";
		$qq = mysqli_query($con,$q);
		if(mysqli_num_rows($qq) > 0)
		{
			if($_REQUEST['txt_npass'] == $_REQUEST['txt_cpass'])
			{

				$q1 = "update hotel_reg set hpassword = '".$_REQUEST['txt_npass']."' where hemailid = '".$_SESSION['h']."'";
				mysqli_query($con,$q1);
				$err="Pasword Changed!!!";
			}
			else
			{
				$err="New And Confirm Password Are Not Same";
			}
		}
		else
		{
			$err="old Password is Invalid";
		}
	} 
?>

<!DOCTYPE html>
<html lang="en">

<head>
	<?php
		include("link_css.php");
	?>
</head>

<body>
  <section id="container">
    <!-- **********************************************************************************************************************************************************
        TOP BAR CONTENT & NOTIFICATIONS
        *********************************************************************************************************************************************************** -->
    <!--header start-->
    <?php include("header.php") ?>
    <!--header end-->
    <!-- **********************************************************************************************************************************************************
        MAIN SIDEBAR MENU
        *********************************************************************************************************************************************************** -->
    <!--sidebar start-->
    <?php
		include("menu.php");
	?>
    <!--sidebar end-->
    <!-- **********************************************************************************************************************************************************
        MAIN CONTENT
        *********************************************************************************************************************************************************** -->
    <!--main content start-->
    <section id="main-content">
      <section class="wrapper">
        <h3><i class="fa fa-angle-right"></i> <?php echo $pageheading ?></h3>
        <div class="row mt">
          <!--  DATE PICKERS -->
          <div class="col-lg-12">
          	<div class="form-panel">
				<h4 class="mb"><i class="fa fa-angle-right"></i> Form </h4>
				<form class="form-horizontal style-form" method="post">
				<div id="sendmessage" style="color:#FF3300;padding-left:30px;margin-bottom:20px;">
					<?php
					if($err != '')
					{
						echo "* ".$err; 
					}
					?>
				</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label"> Enter Old Password </label>
					  <div class="col-sm-12">
						<input type="password" name="txt_opass" class="form-control" required>
					  </div>
					</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label"> Enter New Password </label>
					  <div class="col-sm-12">
						<input type="password" name="txt_npass" class="form-control" required>
					  </div>
					</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label"> Enter Confirm Password </label>
					  <div class="col-sm-12">
						<input type="password" name="txt_cpass" class="form-control" required>
					  </div>
					</div>
					<div class="form-group">
						<div class="col-sm-12">
						<button type="submit" name="btn_submit" class="btn btn-primary">Submit</button>
						</div>
					</div>	
				</form>

			</div>
		  </div>
		  
		  
		  
		 	</div>
		  </div>
            <!--custom chart end-->
        </div>
        <!-- /row -->
      </section>
    </section>
    <!--main content end-->
    <!--footer start-->
    <?php
		include("footer.php");
	?>
    <!--footer end-->
  </section>
  <!-- js placed at the end of the document so the pages load faster -->
  <?php
  	include("javascript.php");
  ?>
</body>

</html>
