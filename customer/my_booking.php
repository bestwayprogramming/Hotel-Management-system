<?php
include("conncetion.php");
include("customer_session.php");


	
	if(isset($_REQUEST['btn_update']))
	{
		$pid=$_REQUEST['txt_prid'];
		$pid1=$_REQUEST['txt_prid1'];
	   $st=$_REQUEST['txt_prst'];
	   $qry="update cust_booking set hotelstatus ='$st' where bookingid='$pid' ";
	   mysqli_query($con,$qry);
	   
	   $qry1="update room_entry set status ='Active' where room_id='$pid1' ";
	   mysqli_query($con,$qry1);
	   
		header("location:my_booking.php");
	}
?>
<!DOCTYPE html>
<html lang="en">
   <head>
   <?php
      include("link.php");
      ?>
	  
   <style>
div.gallery {
  border: 1px solid #ccc;
}

div.gallery:hover {
  border: 1px solid #777;
}

div.gallery img {
  width: 100%;
  height: 250px;
}

div.desc {
  padding: 1px;
  text-align: center;
}

* {
  box-sizing: border-box;
}

.responsive {
  padding: 0 6px;
  float: left;
  width: 24.99999%;
}

@media only screen and (max-width: 700px) {
  .responsive {
    width: 49.99999%;
    margin: 6px 0;
  }
}

@media only screen and (max-width: 500px) {
  .responsive {
    width: 100%;
  }
}

.clearfix:after {
  content: "";
  display: table;
  clear: both;
}
</style>
   </head>
   <!-- body -->
   <body class="main-layout">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <!-- end loader -->
      <!-- header -->
      <?php
      include("header.php");
      ?><br>
      <!-- end header inner -->
      <!-- end header -->
      <div class="back_re">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="title">
                     <h2>View Hotel Room Booking Detail</h2>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- our_room -->
      <div  class="our_room">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="titlepage">
                    <!-- <p  class="margin_0">Lorem Ipsum available, but the majority have suffered </p>-->
                  </div>
               </div>
            </div>
            <div class="row">
			<table class="table table-bordered table-hover table-striped">
							  <thead>
								<tr>
									<th>Booking Id</th>
									<th>Customer Name</th>
									<th>Contact Detail</th>
									
									<th>Hotel Name</th>
									<th>Room No</th>
									<th>Booking date</th>
									<th>Checkout Date</th>
									
									<th>Advance Payment</th>
									<th>Days</th>
									<th>Booking Status</th>
									<th> Payment</th>				
								</tr>
							</thead>
							<tbody>
								<?php
								$i=1;
								$s="select * from cust_booking join room_entry on room_entry.room_id=cust_booking.roomid join hotel_type on hotel_type.htid=room_entry.ht_id join hotel_reg on hotel_reg.hid=room_entry.hotelid where cemail = '$custemail'";
	$r=mysqli_query($con,$s);
									while($row1=mysqli_fetch_array($r)) 
									{
								?>
								<tr>
									<td><?php echo $row1["bookingid"];?></td>
									<td><?php echo $row1["cname"];?><br><b style="color:green">Adult: <?php echo $row1['adult'];?>  Child: <?php echo $row1['child'];?></b></td>
									<td>Addres: <?php echo $row1["caddress"];?><br> <?php //echo $row1["cpincode"];?> <!--<br>--><?php echo $row1["cemail"];?><br><?php echo $row1["ccontact"];?></td>
									
									
									
									<td><b class="btn btn-info"><?php echo $row1["hname"];?></b></td>
									<td><?php echo $row1["htype"];?> <br><?php echo $row1["floor_type"];?> - <b class="btn btn-primary"><?php echo $row1["roomno"];?></b></td>
									<td><?php echo $row1["bookingdate"];?></td>
									<td><?php echo $row1["checkoutdate"];?></td>
									
									<td><b class="btn btn-primary"><?php echo $row1["advancepayment"];?> Rs.</b></td>
									<td><?php echo $row1["days"];?></td>
									<td>
									
									<?php
						if($row1['hotelstatus']=='booking Pending')
						{
						?>
						<button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-lg<?php  echo $i?>"><i class="fa fa-unlock"> booking Pending</i></button>
						<?php
						}
						elseif($row1['hotelstatus']=='booking Cancel')
						{
						?>
					 <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-lg<?php  //echo $i?>"><i class="fa fa-lock"> booking Cancel</i></button>
						<?php
						}
						elseif($row1['hotelstatus']=='booking Accept')
						{
						?>	
						 <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modal-lg<?php  //echo $i?>"><i class="fa fa-star"> booking Accept</i></button>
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
											
											<input type="hidden" name="txt_prid" value="<?php  echo $row1['bookingid']?>" >
											<input type="hidden" name="txt_prid1" value="<?php  echo $row1['roomid']?>" >
											<?php
											if($row1['hotelstatus']=='booking Pending')
											{
												$ad = 'booking Cancel';
											?>
											<input type="hidden" name="txt_prst" value="booking Cancel" >
											<?php
											}
											else
											{
												$ad = 'booking Cancel';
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
									<td>
									<?php
						if($row1['remainingpayment']=='Remaining Payment Accept')
						{
						?>
						<b class="btn btn-info"> Remaining Payment : <?php echo $row1["remainpayment"];?> Rs.</b><br><br><b class="btn btn-danger"> Total Payment : <?php $aa=$row1["remainpayment"]; $aa1=$row1["advancepayment"]; echo $aaa=$aa+$aa1; ?> Rs.</b><br><br><center><a href="bill.php?b=<?php echo $row1["bookingid"];?>"  class="btn btn-warning btn-bg">View Bill</a></center>
						<?php
						}
						?>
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
      </div>
      <!-- end our_room -->
     
      <!--  footer -->
      <?php
      include("footer.php");
      ?>
      <!-- end footer -->
      <!-- Javascript files-->
      <script src="js/jquery.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/jquery-3.0.0.min.js"></script>
      <!-- sidebar -->
      <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
      <script src="js/custom.js"></script>
   </body>
</html>