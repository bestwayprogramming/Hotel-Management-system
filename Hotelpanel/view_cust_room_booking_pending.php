<?php
	include("../conncetion.php");
	include("session.php");
	$page_heading = 'View Customer Room Booking Pending Detail';
	$i=1;
	$s="select * from cust_booking join room_entry on room_entry.room_id=cust_booking.roomid join hotel_type on hotel_type.htid=room_entry.ht_id where room_entry.hotelid='$userid' and hotelstatus='booking Pending'";
	$r=mysqli_query($con,$s);
	if(isset($_REQUEST['btn_update']))
	{
		$pid=$_REQUEST['txt_prid'];
	   $st=$_REQUEST['txt_prst'];
	   $qry="update cust_booking set hotelstatus ='$st' where bookingid='$pid' ";
	   mysqli_query($con,$qry);
		header("location:view_cust_room_booking_accept.php");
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
									<td>
											<?php
						if($row['hotelstatus']=='booking Pending')
						{
						?>
						<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-lg<?php  echo $i?>"><i class="fa fa-unlock"> booking Pending</i></button>
						<?php
						}
						else
						{
						?>
					 <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-lg<?php  //echo $i?>"><i class="fa fa-lock"> booking Cancel</i></button>
						<?php
						}
						?>	  
							  
							  <div class="modal fade" id="modal-lg<?php  echo $i?>">
								<div class="modal-dialog modal-lg">
								  <div class="modal-content">
									<div class="modal-header">
									  <h4 class="modal-title">Customer Booking</h4>
									  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									  </button>
									</div>
									<form method="post">
									<div class="modal-body">
										
										<div class="form-group">
											
											<input type="hidden" name="txt_prid" value="<?php  echo $row['bookingid']?>" >
											<?php
											if($row['hotelstatus']=='booking Pending')
											{
												$ad = 'booking Accept';
											?>
											<input type="hidden" name="txt_prst" value="booking Accept" >
											<?php
											}
											else
											{
												$ad = 'booking Accept';
											?>
											<input type="hidden" name="txt_prst" value="booking Pending" >
											<?php
											}
											?>											
										</div>
										<h2>Are you sure want to <?php echo $ad ?></h2>
									</div>
									<div class="modal-footer justify-content-between">
									  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
									  <button type="submit" name="btn_update" class="btn btn-primary">Save changes</button>
									</div>
									</form>
								  </div>
								  <!-- /.modal-content -->
								</div>
								<!-- /.modal-dialog -->
							  </div>
							  <!-- /.modal -->
				  		
				  </td>
								</tr>
								<?php
								$i++;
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
