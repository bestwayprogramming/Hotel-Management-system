<?php
	include("../connection.php");
	include("session.php");
	$page_heading = 'View Customer Detail';
	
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
							<th>No</th>
							<th>NAME</th>
							<th>ADDRESS</th>
							<th>MOBILE NO.</th>
							<th>EMAIL</th>
							
						</tr>
					</thead>
					<tbody>
					<?php 
					$i=1;
					$q="select * from customer_reg ";
					$res=mysqli_query($conn,$q);
					
					while($row = mysqli_fetch_array($res))
					{
					?>
					<tr align="center">
						<td><?php echo $i ?></td>
						<td><?php echo $row['cr_fname'] ?> <?php echo $row['cr_mname'] ?> <?php echo $row['cr_lname'] ?></td>
						<td><?php echo $row['cr_address'] ?></td>
						<td><?php echo $row['cr_mobile'] ?></td>
						<td><?php echo $row['cr_email'] ?></td>
						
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
