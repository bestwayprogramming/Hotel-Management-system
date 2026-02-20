<?php
	include("../conncetion.php");
	include("session.php");
	$page_heading = 'View Customer Room Booking Accept Detail';
	$i=1;
	$s="select * from cust_booking join room_entry on room_entry.room_id=cust_booking.roomid join hotel_type on hotel_type.htid=room_entry.ht_id where room_entry.hotelid='$userid' and hotelstatus='booking Accept'";
	$r=mysqli_query($con,$s);
	
	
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
        <h3><i class="fa fa-angle-right"></i> <?php echo $page_heading ?></h3>
        <div class="row mt">
          <!--  DATE PICKERS -->
         
		  
		  <div class="col-lg-12">
          	<div class="form-panel">
				<h4 class="mb"><i class="fa fa-angle-right"></i> Details </h4>
				
				  <table class="table table-bordered table-hover table-striped">
							  <thead>
								<tr>
									<th>Booking Id</th>
									<th>Customer Name</th>
									<th>Address</th>
									<th>Email</th>
									<th>Contact</th>
									<th>Pincode</th>
									<th>Room No</th>
									<th>Booking date</th>
									<th>Checkout Date</th>
									<th>Advance Payment</th>
									<th>Booking Status</th>				
								</tr>
							</thead>
							<tbody>
								<?php
								
									while($row=mysqli_fetch_array($r)) 
									{
								?>
								<tr>
									<td><?php echo $row["bookingid"];?></td>
									<td><?php echo $row["cname"];?><br><b style="color:green">Adult: <?php echo $row['adult'];?>  Child: <?php echo $row['child'];?></b></td>
									<td><?php echo $row["caddress"];?></td>
									<td><?php echo $row["cemail"];?></td>
									<td><?php echo $row["ccontact"];?></td>
									<td><?php echo $row["cpincode"];?></td>
									<td><?php echo $row["htype"];?> <br><?php echo $row["floor_type"];?> - <?php echo $row["roomno"];?><br><?php echo $row["price"];?> Rs.</td>
									<td><?php echo $row["bookingdate"];?></td>
									<td><?php echo $row["checkoutdate"];?></td>
									<td><?php echo $row["advancepayment"];?> Rs.</td>
									<td class="btn btn-success"><?php echo $row["hotelstatus"];?></td>
								</tr>
								<?php
								//$i++;
									}
								?>
							</tbody>
							  
							  </table>
			</div>
		  </div>
            <!--custom chart end-->
        </div>
        <!-- /row -->
      </section>
    </section>
    <!--main content end-->
  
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
