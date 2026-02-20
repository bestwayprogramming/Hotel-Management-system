<?php
	include("../conncetion.php");
	include("session.php");
	$page_heading = 'Customer Checkout Payment';
	$i=1;
	$s="select * from cust_booking join room_entry on room_entry.room_id=cust_booking.roomid join hotel_type on hotel_type.htid=room_entry.ht_id where room_entry.hotelid='$userid' and hotelstatus='booking Accept' and remainingpayment=''";
	$r=mysqli_query($con,$s);
	
	if(isset($_REQUEST['btn_update']))
	{
		$txt_bid = $_REQUEST['txt_bid'];
		$txt_room = $_REQUEST['txt_room'];
		$txt_price = $_REQUEST['txt_bid1'];
		$name = $_REQUEST['txt_bname'];
		$adv = $_REQUEST['txt_adv'];
		$c=$name * $txt_price;
		$total=$c-$adv;
		
		$update = "update cust_booking set remainpayment = '$total',days = '$name',remainingpayment='Remaining Payment Pending' where bookingid = '$txt_bid'";
		mysqli_query($con,$update);
		
		$sel11="UPDATE room_entry SET status='Active' WHERE room_id='$txt_room'";
    mysqli_query($con,$sel11);
		
		header("location:view_cust_room_booking_detail.php");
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
									<th>Remaining Payment</th>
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
									<td><?php echo $row["htype"];?> <br><?php echo $row["floor_type"];?> - <?php echo $row["roomno"];?><br><?php echo $row["price"];?> Rs.</td>
									<td><?php echo $row["bookingdate"];?></td>
									<td><?php echo $row["checkoutdate"];?></td>
									<td><?php echo $row["days"];?> </td>
									<td class="btn btn-success"><?php echo $row["payment"];?> Rs.</td>
									<td>
				  		<button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#myModal<?php echo $i ?>"><i class="fa fa-edit"></i> Payment Update</button>
				  <!-- Modal -->
				  <div class="modal fade" id="myModal<?php echo $i ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog">
					  <div class="modal-content">
						
						<div class="modal-header">
						  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						  <h4 class="modal-title" id="myModalLabel">Payment Update</h4>
						</div>
						<form class="form-horizontal style-form" method="post">
						<div class="modal-body">
							<input type="hidden" name="txt_bid" value="<?php echo $row['bookingid'] ?>">
							<input type="hidden" name="txt_room" value="<?php echo $row['room_id'] ?>">
							<input type="hidden" name="txt_bid1" value="<?php echo $row['price'] ?>">
							<input type="hidden" name="txt_adv" value="<?php echo $row['advancepayment'] ?>">
							<div class="form-group">
							  <label class="col-sm-4 col-sm-4 control-label">Enter Total Days</label>
							  <div class="col-sm-8">
								<input type="text" name="txt_bname" class="form-control" pattern="[1-9]" required>
							  </div>
							</div>
								
						</div>
						<div class="modal-footer">
						  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						  <button type="submit" name="btn_update" class="btn btn-primary">Save changes</button>
						</div>
						</form>
					  </div>
					</div>
				  </div>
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
