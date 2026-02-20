<?php
	include("../connection.php");
	include("session.php");
	$page_heading = 'Hotel Room Type';
	if(isset($_REQUEST['btn_submit']))
	{
		$name = $_REQUEST['txt_bname'];
		
		$insert = "insert into hotel_type values('','$name')";
		mysqli_query($conn,$insert);
		
		header("location:hotel_type.php");
	}
	if(isset($_REQUEST['id']))
	{
		$bid = $_REQUEST['id'];
		
		$del = "delete from hotel_type where ht_id = '$bid'";
		mysqli_query($conn,$del);
		
		header("location:hotel_type.php");
	}
	if(isset($_REQUEST['btn_update']))
	{
		$txt_bid = $_REQUEST['txt_bid'];
		$name = $_REQUEST['txt_bname'];
		
		$update = "update hotel_type set h_type = '$name' where ht_id = '$txt_bid'";
		mysqli_query($conn,$update);
		
		header("location:hotel_type.php");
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
				
				<form class="form-horizontal style-form" method="post">
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Hotel Room Type</label>
					  <div class="col-sm-10">
						<input type="text" name="txt_bname" class="form-control" placeholder="Enter Hotel Room Type" required style="width:300px">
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
							<th>Hotel Room Type</th>
							
							<th>Edit</th>
							<th>Delete</th>
						</tr>
					</thead>
					<tbody>
					<?php 
					$i=1;
					$q="select * from hotel_type";
					$res=mysqli_query($conn,$q);
					
					while($row = mysqli_fetch_array($res))
					{
					?>
					<tr align="center">
						<td><?php echo $i ?></td>
						<td><?php echo $row['h_type'] ?></td>
						<!-- status--->
										
						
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
							<input type="hidden" name="txt_bid" value="<?php echo $row['ht_id'] ?>">
							<div class="form-group">
							  <label class="col-sm-4 col-sm-4 control-label">Hotel Room Type</label>
							  <div class="col-sm-8">
								<input type="text" name="txt_bname" value="<?php echo $row['h_type'] ?>" class="form-control">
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
				  </td>
				  <!-- /*Modal -->			
					
							<td>
							
							<a href="hotel_type.php?id=<?php echo $row['ht_id'] ?>" onClick="return confirm('Are U Sure Delete Hotel Type..?')" class="btn btn-danger btn-sm"><i class="fa fa-remove"></i> Delete</a> 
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
