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
  height: 100px;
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
                     <h2>Our Hotel</h2>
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
			<?php
						$i = 1;
						$sel ="select * from hotel_reg ";
						$res = mysqli_query($con,$sel);
						while($row = mysqli_fetch_array($res))
						{
						?>
               <div class="col-md-4 col-sm-6">
                  <div id="serv_hover"  class="room">
                     <div class="room_img">
                        <figure> <a target="_blank" href="../admin/<?php echo $row['hlogo'];?>">
      <img src="../admin/<?php echo $row['hlogo'];?>"  width="100px" height="100px">
    </a></figure>
                     </div>
                     <div class="bed_room">
                        <!--<h3>Bed Room</h3>-->
                        <div class="desc"><h4><b style="color:red"><?php echo $row['hname'];?></b></h4></div>
	<div class="desc"><h4><b style="color:blue"><?php echo $row['haddress'];?> </b></h4></div>
	<?php /*?><div class="desc"><h4><a href="searchroom.php?book=<?php echo $row['hid'];?>&hname=<?php echo $row['hname'];?>"><b style="color:white" class="btn btn-success">View Room</b></a></h4></div><?php */?>
	<div class="desc"><h4><a href="searchroom.php?book=<?php echo $row['hid'];?>"><b style="color:white" class="btn btn-success">View Room</b></a></h4></div>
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