<?php
include("conncetion.php");
include("customer_session.php");

$aa=$_REQUEST['book'];
//$d1=$_REQUEST['todate'];
//$d3=$_REQUEST['todate1'];
if(isset($_REQUEST['h_search']))
{
    $hotelid=$_REQUEST['hotelid'];
    $bookingdate=$_REQUEST['cin'];
    $checkoutdate=$_REQUEST['cout'];
    $adult=$_REQUEST['cadult'];
    $child=$_REQUEST['cchild'];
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
                     <h2>Search Hotel Room</h2>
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
            <div>
			<center>
			<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12 col-md-12">
					<!-- general form elements -->
					<div class="card card-primary">
					  <div class="card-header">
						
					  </div>
					  <!-- /.card-header -->
					  <!-- form start -->
					  <form role="form" method="post" action="room.php">
						<div class="card-body">
					<div class="row">
                <div class="col-lg-6">
                  <input type="hidden" value="<?php echo $_REQUEST['book'];?>" name="hotelid">
                 Check In:  <input type="date" name="cin" required min="<?php echo date('Y-m-d'); ?>" class="form-control"> 
				 Check Out:  <input type="date" name="cout" required min="<?php echo date('Y-m-d'); ?>" class="form-control"> <br>
				
                 
                </div>
				<div class="col-lg-6">
				Adult:  <input type="number" name="cadult" required min="0" class="form-control"> 
				Child:  <input type="number" name="cchild" required min="0" class="form-control"> 
                
                
				
				</div>
				 <button type="submit" name="h_search" value="Search" class="btn btn-primary">Search</button>
				</div>
					</div>
							  
					<!-- /.card -->
						<!-- /.card-body -->
					  </form>
					</div>
					<!-- /.card -->
				</div>
			</div>
			<!-- /.row (main row) -->
		</div><!-- /.container-fluid -->
	</section>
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