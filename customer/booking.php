<?php
include("conncetion.php");
include("customer_session.php");

$pageheading = 'Customer Booking';
	if(isset($_REQUEST['btn_submit']))
	{
		$bo = $_REQUEST['book'];
		$name = $_REQUEST['txt_name'];
		$address = $_REQUEST['txt_address'];
		$e = $_REQUEST['txt_email'];
		$cont = $_REQUEST['txt_contact'];
		$pinc = $_REQUEST['txt_pin'];
		$dat = $_REQUEST['txt_date'];
		$cdate = $_REQUEST['txt_checkdate'];
		$status1 = $_REQUEST['status1'];
		$advance = $_REQUEST['txt_advance'];
		$bookingdate=date('Y-m-d');
		$insert = "insert into cust_booking values('','$bo','$name','$address','$e','$cont','$pinc','$dat','$cdate','','','booking Pending','$status1','$bookingdate','$advance','','','','')";
		mysqli_query($con,$insert);
		
		$sel11="UPDATE room_entry SET status='booked' WHERE room_id='$bo'";
    mysqli_query($con,$sel11);
		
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
                     <h2>Hotel Room Booking</h2>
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
            <center>
					<div class="col-sm-6">
					
						<form method="post">
						
							<div class="form-group">
								<span>Customer Name</span>
								<input type="text" name="txt_name" class="form-control" placeholder="Enter Name" pattern="[A-Za-z ]{3,}" required>
							</div>
							<div class="form-group">
								<span>Address</span>
								<textarea name="txt_address" class="form-control" placeholder="Enter Address" pattern="[A-Za-z0-9 ]{3,}" required></textarea>
							</div>
							<div class="form-group">
								<span>Email</span>
								<input type="email" name="txt_email" class="form-control" value="<?php echo $custemail ?>" readonly>
							</div>
							<div class="form-group">
								<span>Contact</span>
								<input type="text" name="txt_contact" class="form-control" placeholder="Enter Contact No." pattern="[0-9]{10,10}" required>
							</div>
							<div class="form-group">
								<span>PinCode</span>
								<input type="text" name="txt_pin" pattern="[0-9]{6,6}" class="form-control" placeholder="Enter pincode" required>
							</div>
							<div class="form-group">
								<span>Check In Date</span>
								<input type="text" value="<?php echo $c=$_REQUEST['cin']; ?>"  name="txt_date" class="form-control" readonly=""   required>
							</div>
							<div class="form-group">
								<span>Checkout Date</span>
								<input type="text" name="txt_checkdate" class="form-control" value="<?php echo $c=$_REQUEST['cout']; ?>" readonly=""  required>
							</div>
							<div class="form-group">
								<span>Advance Payment(50 %)</span>
								<input type="text" name="txt_advance" class="form-control" value="<?php echo $a=$_REQUEST['pr'] / 2 ; ?>" readonly=""  required>
							</div>
							<div class="form-group">
								<span>Payment Type</span><br>
							<input type="radio" name="status1" required class="form-group" value="Google Pay"> Google Pay
								<input type="radio" name="status1" required class="form-group" value="PayTM"> PayTM
								<br>
								<img src="images/qrcode.png" height="100px" width="150px">							</div>
							<div>
								<button type="submit" class="btn btn-success" name="btn_submit">CheckOut</button>
								
							</div>
						</form>
						
					</div></center>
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