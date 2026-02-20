<?php
	include("../conncetion.php");
	
	include("session.php");
	$page_heading = 'View Customer  Payment';
	$i=1;
	$s="select * from cust_booking join room_entry on room_entry.room_id=cust_booking.roomid join hotel_type on hotel_type.htid=room_entry.ht_id where room_entry.hotelid='$userid' and hotelstatus='booking Accept'";
	$r=mysqli_query($con,$s);
	
	if(isset($_REQUEST['btn_update']))
	{
		$pid=$_REQUEST['txt_prid'];
	   $st=$_REQUEST['txt_prst'];
	   $rstatus=$_REQUEST['status1'];
	   $d=date('Y-m-d');
	   $qry="update cust_booking set remainingpayment ='$st',remaipaymentdate='$d',remainingpaymenttype='$rstatus' where bookingid='$pid' ";
	   mysqli_query($con,$qry);
		header("location:view_cust_room_booking_detail1.php");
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
									<th>Total Days</th>
									<th>Payment</th>
									<th>Payment Update</th>				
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
									<td><?php echo $row["htype"];?> <br><?php echo $row["floor_type"];?> - <?php echo $row["roomno"];?><br><?php  echo $row["price"];?> Rs.</td>
									<td><?php echo $row["bookingdate"];?></td>
									<td><?php echo $row["checkoutdate"];?></td>
									<td><?php echo $row["days"];?> </td>
									<td><b class="btn btn-info"> Advance Payment : <?php echo $row["advancepayment"];?> Rs.</b><br><br>
									
									<?php
						if($row['remainingpayment']=='Remaining Payment Accept')
						{
						?>
									<b class="btn btn-success"> Remaining Payment : <?php echo $row["remainpayment"];?> Rs.</b><br><br><b class="btn btn-danger"> Total Payment : <?php $aa=$row["remainpayment"]; $aa1=$row["advancepayment"]; echo $aaa=$aa+$aa1; ?> Rs.</b>
									<?php
									}
									?>
									
									</td>
									<td>
									<?php
						if($row['remainingpayment']=='Remaining Payment Pending')
						{
						?>
						<button type="button" class="btn btn-danger btn-bg" data-toggle="modal" data-target="#modal-lg<?php  echo $i?>"><i class="fa fa-unlock"> Remaining Payment Pending</i></button>
						<?php
						}
						else if($row['remainingpayment']=='Remaining Payment Accept')
						{
						?>
					 <button type="button" class="btn btn-success btn-bg" data-toggle="modal" data-target="#modal-lg<?php  //echo $i?>"><i class="fa fa-lock"> Remaining Payment Accept</i></button><br><br>
					 <center><b>Payment Type:</b> </center><br><button type="button" class="btn btn-primary btn-bg" data-toggle="modal" data-target="#modal-lg<?php  //echo $i?>"><i class="fa fa-star"> <?php echo $row["remainingpaymenttype"];?> </i></button>&nbsp;&nbsp;<button type="button" class="btn btn-info btn-bg" data-toggle="modal" data-target="#modal-lg<?php  //echo $i?>"><i class="fa fa-star"> <?php echo $row["remaipaymentdate"];?></i></button><br><br><center><a href="bill.php?b=<?php echo $row["bookingid"];?>"  class="btn btn-warning btn-bg">View Bill</a></center>
					 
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
											<h4>
											<div class="form-group">
								<span><b>Payment Type</span><br><br>
							<input type="radio" name="status1" required  value="Google Pay"> Google Pay
								<input type="radio" name="status1" required class="form-group" value="PayTM"> PayTM
								<input type="radio" name="status1" required class="form-group" value="Cash"> Cash</b></h4>
								
									</div>
							<div>
											<?php
											if($row['remainingpayment']=='Remaining Payment Pending')
											{
												$ad = 'Remaining Payment Accept';
											?>
											<input type="hidden" name="txt_prst" value="Remaining Payment Accept" >
											<?php
											}
											else
											{
												$ad = 'Remaining Payment Remaining';
											?>
											<input type="hidden" name="txt_prst" value="Remaining Payment Remaining" >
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
