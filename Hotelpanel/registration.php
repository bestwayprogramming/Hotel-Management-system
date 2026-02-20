<?php
	include("../connection.php");
	include("session.php");
	$page_heading = 'Registration';
	if(isset($_REQUEST['btn_submit']))
	{
		$name = $_REQUEST['txt_m'];
		
		$insert = "insert into maintenance values('','$name')";
		mysqli_query($conn,$insert);
		
		header("location:maintenance.php");
	}
	if(isset($_REQUEST['id']))
	{
		$mid = $_REQUEST['id'];
		
		$del = "delete from maintenance where m_id = '$mid'";
		mysqli_query($conn,$del);
		
		header("location:maintenance.php");
	}
	if(isset($_REQUEST['btn_update']))
	{
		$txtmid = $_REQUEST['txt_mid'];
		$name = $_REQUEST['txt_m'];
		
		$update = "update maintenance set m_name = '$name' where m_id = '$txtmid'";
		mysqli_query($conn,$update);
		
		header("location:maintenance.php");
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
				<h4 class="mb"><i class="fa fa-angle-right"></i> Form </h4>
				<form class="form-horizontal style-form" method="post">
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label"></label>
					  <div class="col-sm-10">
						<input type="text" name="txt_m" class="form-control">
					  </div>
					</div>
					
					<div class="form-group">
						<div class="col-sm-12">
						<button type="submit" name="btn_submit" class="btn btn-primary">Submit</button>
						</div>
					</div>	
				</form>

			</div>
		  </div>
		  
		  
		  
		  <div class="col-lg-12">
          	<div class="form-panel">
				<h4 class="mb"><i class="fa fa-angle-right"></i> Details </h4>
				
				<table class="table table-bordered table-hover table-striped">
					<thead>
						<tr>
							<th>No</th>
							<th>MAINTENANCE NAME</th>
							<th>ACTION</th>
						</tr>
					</thead>
					<tbody>
					<?php 
					$i=1;
					$q="select * from maintenance";
					$res=mysqli_query($conn,$q);
					
					while($row = mysqli_fetch_array($res))
					{
					?>
					<tr align="center">
						<td><?php echo $i ?></td>
						<td><?php echo $row['m_name'] ?></td>
						<td>
							<button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#myModal<?php echo $i ?>"><i class="fa fa-edit"></i> Edit</button>
				  <!-- Modal -->
				  <div class="modal fade" id="myModal<?php echo $i ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
					<div class="modal-dialog">
					  <div class="modal-content">
						
						<div class="modal-header">
						  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						  <h4 class="modal-title" id="myModalLabel">Edit</h4>
						</div>
						<form class="form-horizontal style-form" method="post">
						<div class="modal-body">
							<input type="hidden" name="txt_mid" value="<?php echo $row['m_id'] ?>">
							<div class="form-group">
							  <label class="col-sm-4 col-sm-4 control-label">Maintenance Name</label>
							  <div class="col-sm-8">
								<input type="text" name="txt_m" value="<?php echo $row['m_name'] ?>" class="form-control">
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
				  <!-- /*Modal -->			
					
							
						
							<a href="maintenance.php?id=<?php echo $row['m_id'] ?>" onClick="return confirm('Are U Sure..?')" class="btn btn-danger btn-sm"><i class="fa fa-remove"></i> Delete</a> 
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
    <!--footer start-->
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
