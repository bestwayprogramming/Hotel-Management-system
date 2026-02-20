<?php
	include("../conncetion.php");
	
	include("session.php");
	$page_heading = 'View Customer  Bill';
	
	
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
