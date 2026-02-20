<?php
include("conncetion.php");
include("customer_session.php");
//$sel1 ="select * from cust_booking join room_entry on room_entry.room_id=cust_booking.roomid join hotel_type on hotel_type.htid=room_entry.ht_id  where room_entry.hotelid='$d'";
						
						//$res1 = mysqli_query($con,$sel1);
if(isset($_REQUEST['h_search']))
{
    $hotelid=$_REQUEST['hotelid'];
    $bookingdate=$_REQUEST['cin'];
    $checkoutdate=$_REQUEST['cout'];
    $adult=$_REQUEST['cadult'];
    $child=$_REQUEST['cchild'];  
    $sel ="select * from room_entry join hotel_type on hotel_type.htid=room_entry.ht_id  where room_entry.hotelid='$hotelid' and (room_entry.adult <=$adult and room_entry.child<=$child)";					
	$res = mysqli_query($con,$sel);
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
                     <h2>View Hotel Room</h2>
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
            </div><center>
			<?php /*?><form method="post">
						<b>Check In: <input type="date" class="form-control" name="todate" min="<?php echo $d1=date('Y-m-d'); //echo $d2=date('Y-m-d',strtotime($d1. ' + 1 days')); ?>" required /> &nbsp;
			Check Out: </b><input type="date" class="form-control" name="todate1" min="<?php  echo $d3=date('Y-m-d'); //echo $d4=date('Y-m-d',strtotime($d3. ' + 2 days')); ?>"  required/>
			<br><br>
			<input type="hidden" value="<?php echo $_REQUEST['book']; ?>" class="btn btn-success"  />
			<input type="submit" name="btn_search" class="btn btn-success" value="search">
			</form><?php */?></center><br><br>
            <div class="row">
			
			<?php
			//if(isset($_REQUEST['btn_search']))
			//{
			            
						
						
						while($row = mysqli_fetch_array($res))
						{
                     $check="SELECT * FROM `cust_booking` where hotelstatus='booking Accept' and  roomid='".$row['room_id']."' and (bookingdate between '".$bookingdate."' and  '".$checkoutdate."' or checkoutdate between '".$bookingdate."' and  '".$checkoutdate."')";
                     $check_res=mysqli_query($con,$check);
                     $check_row=mysqli_num_rows($check_res);
                  ?>
               <div class="col-md-4 col-sm-6">
                  <div id="serv_hover"  class="room">
                     <div class="room_img">
                        <figure> <a target="_blank" href="../Hotelpanel/<?php echo $row['image1'];?>">
      <img src="../Hotelpanel/<?php echo $row['image1'];?>"  width="300px" height="200px">
    </a></figure>
                     </div>
                     <div class="bed_room">
                        <!--<h3>Bed Room</h3>-->
                        <div class="desc"><h4><b style="color:red"><?php echo $row['htype'];?>-<?php echo $row['roomno'];?></b></h4><b style="color:green">Adult: <?php echo $row['adult'];?> | Child: <?php echo $row['child'];?></b></div>
	<div class="desc"><h4><b style="color:blue"><?php echo $row['price'];?> Rs.</b></h4></div>
			
	<div class="desc">
	<?php
               
						if($check_row > 0)
						{
						?><h4><b style="color:white" class="btn btn-warning">ALL READY BOOK</b></a></h4>
	
	<h4><a href="viewdetailroom.php?book=<?php echo $row['room_id'];?>"><b style="color:white" class="btn btn-success">View Detail</b></a></h4>
	<?php
	}else
	{
	?>
	<h4><a href="booking.php?book=<?php echo $row['room_id'] ?>&pr=<?php echo $row['price'];?>&cin=<?php echo $bookingdate; ?>&cout=<?php echo $checkoutdate; ?>"><b style="color:white" class="btn btn-danger"> BOOK</b></a></h4>
	
	<h4><a href="viewdetailroom.php?book=<?php echo $row['room_id'];?>"><b style="color:white" class="btn btn-success">View Detail</b></a></h4>
	<?php
	}
	?>
	</div>
	
                     </div>
					 
                  </div>
               </div>
              <?php
	}
	?>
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