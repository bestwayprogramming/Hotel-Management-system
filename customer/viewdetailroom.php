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
            </div>
            <section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-12">
				  	  
           			<center><h3 class="title-single">View Room Detail</h3></center><hr>
					 <div class="card-body">
							  <div class="table-responsive">
							  <table class="table table-bordered table-hover table-striped">
							  <tr align="center">
								
								<th>Image 1 </th>
								<th>Image 2 </th>
								<th>Image 3 </th>
								<th>Image 4 </th>
								<th>Image 5 </th>
																
							</tr>
						<?php
						$i = 1;
						$a=$_REQUEST['book'];
						$sel ="select * from room_entry join hotel_type on hotel_type.htid=room_entry.ht_id where room_id='$a'";
						$res = mysqli_query($con,$sel);
						while($row = mysqli_fetch_array($res))
						{
						?>
						<tr align="center">
					
					<td><a target="_blank" href="../Hotelpanel/<?php echo $row['image1'];?>">
      <img src="../Hotelpanel/<?php echo $row['image1'];?>"  width="200px" height="200px">
    </a></td>
						<td><a target="_blank" href="../Hotelpanel/<?php echo $row['image2'];?>">
      <img src="../Hotelpanel/<?php echo $row['image2'];?>"  width="200px" height="200px">
    </a></td>
	<td><a target="_blank" href="../Hotelpanel/<?php echo $row['image3'];?>">
      <img src="../Hotelpanel/<?php echo $row['image3'];?>"  width="200px" height="200px">
    </a></td>
	<td><a target="_blank" href="../Hotelpanel/<?php echo $row['image4'];?>">
      <img src="../Hotelpanel/<?php echo $row['image4'];?>"  width="200px" height="200px">
    </a></td>
	<td><a target="_blank" href="../Hotelpanel/<?php echo $row['image5'];?>">
      <img src="../Hotelpanel/<?php echo $row['image5'];?>"  width="200px" height="200px">
    </a></td>
					
					
					</tr>
				<?php
					$i++;
				}
				?>
		</table>
						</div><!-- table-responsive -->
						  
					  </div>
					  <div class="card-body">
							  <div class="table-responsive">
							  <table class="table table-bordered table-hover table-striped">
							  	
							  <tr>
								<th>Room Details</th>
								</tr>
						<?php
						$i = 1;
						$a=$_REQUEST['book'];
						$sel ="select * from room_entry join hotel_type on hotel_type.htid=room_entry.ht_id where room_id='$a'";
						$res = mysqli_query($con,$sel);
						while($row = mysqli_fetch_array($res))
						{
						?>
						<tr align="center">
				<tr>
					<td><b>Room Type :</b></td><td> <?php echo $row['htype'];?></td></tr><tr>
					  <td><b>Floor Type :</b></td><td> <?php echo $row['floor_type'];?></td></tr><tr>
						<td><b>Room No : </b></td><td> <?php echo $row['roomno']; ?></td></tr><tr>
					<td><b>Description : </b> </td><td><?php echo $row['description']; ?></td></tr><tr>
						<td><b>Price : </b></td><td> <?php echo $row['price']; ?> Rs</td></tr><tr>
						<td><b style="color:green">Adult: <?php echo $row['adult'];?> | Child: <?php echo $row['child'];?></b></td>
						
					</td>
					</tr>
					</tr>
				<?php
					$i++;
				}
				?>
		</table>
		<center>
		<?php /*?><h4><a href="booking.php?book=<?php echo $row['room_id'] ?>"><b style="color:white" class="btn btn-danger">BOOK</b></a></h4></center><?php */?>
			</div><!-- table-responsive -->
						  
					  </div>
					  
				
					  <div class="card-footer">
					  
					  </div>
					</div>
					<!-- /.card -->
					
					
					
				</div>
			</div>
			<!-- /.row (main row) -->
		</div><!-- /.container-fluid -->
	</section>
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