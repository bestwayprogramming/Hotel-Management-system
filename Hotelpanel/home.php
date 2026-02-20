<?php
	include("../conncetion.php");
	include("session.php");
	$page_heading = 'Page_Heading';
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
      <center>  <h3><b>Wel Come To Hotel Panel </b></h3></center>
        <div class="row mt">
          <!--  DATE PICKERS -->
          <div class="col-lg-12">
          	<div class="form-panel">
			<b class="btn btn-success">
			  <?php
				$q = "select * from cust_booking join room_entry on room_entry.room_id=cust_booking.roomid where hotelid='$userid' and hotelstatus='booking Accept'";
				$res = mysqli_query($con,$q);
				$no = mysqli_num_rows($res);
 			  ?>View Customer Booking :->  <?php echo $no; ?></b>
			  <br><br>
			  <b class="btn btn-danger">
			  <?php
				$q = "select * from cust_booking join room_entry on room_entry.room_id=cust_booking.roomid where hotelid='$userid' and hotelstatus='booking Cancel'";
				$res = mysqli_query($con,$q);
				$no = mysqli_num_rows($res);
 			  ?>View Customer Booking Cancel :->  <?php echo $no; ?></b>
			</div>
		  </div>
            <!--custom chart end-->
        </div>
        <!-- /row -->
      </section>
    </section>
	<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
	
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
