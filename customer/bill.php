<?php
include("conncetion.php");
include("customer_session.php");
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
                     <h2>View Bill</h2>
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
			<center>
			<center>
			  <table border="1" cellspacing="0" cellpadding="0">
                  <tr>
                    <td width="623" colspan="4" valign="top"><p align="center"><center><h2><u>Hotel Invoice</u></h2></center><br>
                            <u> </u></p></td>
                  </tr>
                  <?php
				  $b=$_REQUEST['b'];
								$sel="SELECT * FROM cust_booking join room_entry on room_entry.room_id=cust_booking.roomid where cust_booking.bookingid='$b'";
                $r=mysqli_query($con,$sel);
                while($row=mysqli_fetch_array($r)) 
                {
                     ?>
                  <tr>
                    <td width="123" valign="top"><p align="center"><strong>Bill No:</strong></p></td>
                    <td width="274" valign="top"><p>&nbsp;  <?php echo $row["bookingid"];?></p></td>
                    <td width="94" valign="top"><p align="center">Check In:</p></td>
                    <td width="132" valign="top"><p>&nbsp;<?php echo $row["bookingdate"];?></p></td>
                  </tr>
                  <tr>
                    <td width="123" valign="top"><p align="center"><strong>Customer Name:</strong></p></td>
                    <td width="274" valign="top"><p>&nbsp;<?php echo $row["cname"];?></p></td>
                    <td width="94" valign="top"><p align="center">Check Out:</p></td>
                    <td width="132" valign="top"><p>&nbsp;<?php echo $row["checkoutdate"];?></p></td>
                  </tr>
                  <tr>
                    <td width="123" valign="top"><p align="center"><strong>Address:</strong></p></td>
                    <td width="500" colspan="3" valign="top"><p>&nbsp;<?php echo $row["caddress"];?></p></td>
                  </tr>
                  <tr>
                    <td width="123" valign="top"><p align="center"><strong>Mobile No:</strong></p></td>
                    <td width="500" colspan="3" valign="top"><p>&nbsp;<?php echo $row["ccontact"];?></p></td>
                  </tr>
                  <tr>
                    <td width="123" valign="top"><p align="center"><strong>Room Detail:</strong></p></td>
                    <td width="500" colspan="3" valign="top"><p>&nbsp;<?php echo $row["floor_type"];?> <?php echo $row["roomno"];?></p></td>
                  </tr>
                  <tr>
                    <td width="123" valign="top"><p align="center"><strong>Payment Detail</strong></p></td>
                    <td width="500" colspan="3" valign="top"><p>advancepayment :- <?php echo $row["advancepayment"];?> Rs. <br> remainpayment :- <?php echo $row["remainpayment"];?>  Rs.</p></td>
                  </tr>
           
              <?php
             
                }
              ?>
                </table>
				</center>
            </center>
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