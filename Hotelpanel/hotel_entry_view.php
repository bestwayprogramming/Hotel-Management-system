<?php
	include("../conncetion.php");
	include("session.php");
	$page_heading = 'Hotel Room Entry';
	if(isset($_REQUEST['btn_submit']))
	{
		$name = $_REQUEST['txt_bname'];
		$floortype= $_REQUEST['txt_flor'];
		$roomno = $_REQUEST['txt_roomno'];
		$price = $_REQUEST['txt_price'];
		$descr = $_REQUEST['txt_desc'];
		
		
		$name1=$_FILES['userfile1']['name'];
	   $tmp1=$_FILES['userfile1']['tmp_name'];
	   $type1=$_FILES['userfile1']['type'];
	   $size1=$_FILES['userfile1']['size'];
	   $path1="abc/".$name1;
	    move_uploaded_file($tmp1,$path1);
		
		$name2=$_FILES['userfile2']['name'];
	   $tmp2=$_FILES['userfile2']['tmp_name'];
	   $type2=$_FILES['userfile2']['type'];
	   $size2=$_FILES['userfile2']['size'];
	   $path2="abc/".$name2;
	    move_uploaded_file($tmp2,$path2);
		
		$name3=$_FILES['userfile3']['name'];
	   $tmp3=$_FILES['userfile3']['tmp_name'];
	   $type3=$_FILES['userfile3']['type'];
	   $size3=$_FILES['userfile3']['size'];
	   $path3="abc/".$name3;
	    move_uploaded_file($tmp3,$path3);
		
		$name4=$_FILES['userfile4']['name'];
	   $tmp4=$_FILES['userfile4']['tmp_name'];
	   $type4=$_FILES['userfile4']['type'];
	   $size4=$_FILES['userfile4']['size'];
	   $path4="abc/".$name4;
	    move_uploaded_file($tmp4,$path4);
		
		$name5=$_FILES['userfile5']['name'];
	   $tmp5=$_FILES['userfile5']['tmp_name'];
	   $type5=$_FILES['userfile5']['type'];
	   $size5=$_FILES['userfile5']['size'];
	   $path5="abc/".$name5;
	    move_uploaded_file($tmp5,$path5);
		
		
		//$status = $_REQUEST['status'];
		$status = "Active";
		
		$insert = "insert into room_entry values('','$name','$floortype','$roomno','$descr','$price','$path1','$path2','$path3','$path4','$path5','$status','$userid')";
		mysqli_query($con,$insert);
		
		header("location:hotel_entry.php");
	}
	if(isset($_REQUEST['id']))
	{
		$beid = $_REQUEST['id'];
		
		$del = "delete from room_entry where room_id = '$etid'";
		mysqli_query($con,$del);
		
		header("location:hotel_entry.php");
	}
	
	if(isset($_REQUEST['id']))
	{
		$bid = $_REQUEST['id'];
		
		$del = "delete from room_entry where room_id = '$bid'";
		mysqli_query($con,$del);
		
		header("location:hotel_entry.php");
	}
	if(isset($_REQUEST['btn_update']))
	{
		$txt_bid = $_REQUEST['txt_bid'];
		$nam = $_REQUEST['txt_bname'];
		$descr = $_REQUEST['txt_desc'];
		
		$name1=$_FILES['userfile1']['name'];
	   $tmp1=$_FILES['userfile1']['tmp_name'];
	   $type1=$_FILES['userfile1']['type'];
	   $size1=$_FILES['userfile1']['size'];
	   $path1="abc/".$name1;
	    move_uploaded_file($tmp1,$path1);
		
		$name2=$_FILES['userfile2']['name'];
	   $tmp2=$_FILES['userfile2']['tmp_name'];
	   $type2=$_FILES['userfile2']['type'];
	   $size2=$_FILES['userfile2']['size'];
	   $path2="abc/".$name2;
	    move_uploaded_file($tmp2,$path2);
		
		$name3=$_FILES['userfile3']['name'];
	   $tmp3=$_FILES['userfile3']['tmp_name'];
	   $type3=$_FILES['userfile3']['type'];
	   $size3=$_FILES['userfile3']['size'];
	   $path3="abc/".$name3;
	    move_uploaded_file($tmp3,$path3);
		
		$name4=$_FILES['userfile4']['name'];
	   $tmp4=$_FILES['userfile4']['tmp_name'];
	   $type4=$_FILES['userfile4']['type'];
	   $size4=$_FILES['userfile4']['size'];
	   $path4="abc/".$name4;
	    move_uploaded_file($tmp4,$path4);
		
		$name5=$_FILES['userfile5']['name'];
	   $tmp5=$_FILES['userfile5']['tmp_name'];
	   $type5=$_FILES['userfile5']['type'];
	   $size5=$_FILES['userfile5']['size'];
	   $path5="abc/".$name5;
	    move_uploaded_file($tmp5,$path5);
		
		
		$status = $_REQUEST['status'];
		
		$update = "update room_entry set price = '$nam',description = '$descr',image1 = '$path1',image2 = '$path2',image3 = '$path3',image4 = '$path4',image5 = '$path5',status='$status' where room_id = '$txt_bid'";
		mysqli_query($con,$update);
		
		header("location:hotel_entry.php");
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
				<h4 class="mb"><i class="fa fa-angle-right"></i> Details </h4>
				
				<table class="table table-bordered table-hover table-striped">
					<thead>
						<tr>
							<th>No</th>
							<th>Hotel Room Type</th>
							<th>Floor</th>
							<th>Room No</th>
							<th>Description</th>
							<th>Price</th>
							<th>Image1</th>
							<th>Image2</th>
							<th>Image3</th>
							<th>Image4</th>
							<th>Image5</th>
							<th>status</th>												                             <th>Edit</th>
							 <th>Delete</th>
						</tr>
					</thead>
					<tbody>
					<?php 
					$i=1;
					$q="select * from room_entry join hotel_type on hotel_type.htid=room_entry.ht_id where room_entry.hotelid='$userid'";
					$res=mysqli_query($con,$q);
					
					while($row = mysqli_fetch_array($res))
					{
					?>
					<tr align="center">
						<td><?php echo $i ?></td>
						<td><b class="btn btn-primary"><?php echo $row['htype'] ?></b><br><br><b class="btn btn-success">Adult- <?php echo $row['adult'] ?></b><br><br><b class="btn btn-info">Child- <?php echo $row['child'] ?></b></td>
						<td><?php echo $row['floor_type']  ?></td>
					<td><?php echo $row['roomno']  ?></td>
					<td><?php echo $row['description']  ?></td>
					<td><?php echo $row['price']  ?> Rs.</td>
					
					<td><img src="<?php echo $row['image1'] ?>" style="height:80px;width:80px;"/></td>
					<td><img src="<?php echo $row['image2'] ?>" style="height:80px;width:80px;"/></td>
					<td><img src="<?php echo $row['image3'] ?>" style="height:80px;width:80px;"/></td>
					<td><img src="<?php echo $row['image4'] ?>" style="height:80px;width:80px;"/></td>
					<td><img src="<?php echo $row['image5'] ?>" style="height:80px;width:80px;"/></td>
					<td class="btn btn-success"><?php echo $row['status'] ?></td>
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
						<form class="form-horizontal style-form" method="post" enctype="multipart/form-data">
						<div class="modal-body">
							<input type="hidden" name="txt_bid" value="<?php echo $row['room_id'] ?>">
							<div class="form-group">
							  <label class="col-sm-4 col-sm-4 control-label">Hotel Room Type</label>
							  <div class="col-sm-8">
								<input type="text" name="txt_bname" value="<?php echo $row['price'] ?>" pattern="[0-9]" min="1" class="form-control">
							  </div>
							</div>
								
						<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Description</label>
					  <div class="col-sm-10">
					  <?php echo $row['description']  ?>
					  <textarea name="txt_desc"  class="form-control" placeholder="Enter Description" required></textarea>
						
					  </div>
					</div>
					
					
					
					
					<img src="<?php echo $row['image1'] ?>" style="height:80px;width:80px;"/>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room Image 1</label>
					  <div class="col-sm-10">
						<input type="file" name="userfile1" class="form-control" required>
					  </div>
					</div>
					<img src="<?php echo $row['image2'] ?>" style="height:80px;width:80px;"/>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room Image 2</label>
					  <div class="col-sm-10">
						<input type="file" name="userfile2" class="form-control" required>
					  </div>
					</div>
					<img src="<?php echo $row['image3'] ?>" style="height:80px;width:80px;"/>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room Image 3</label>
					  <div class="col-sm-10">
						<input type="file" name="userfile3" class="form-control" required>
					  </div>
					</div>
					<img src="<?php echo $row['image4'] ?>" style="height:80px;width:80px;"/>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room Image 4</label>
					  <div class="col-sm-10">
						<input type="file" name="userfile4" class="form-control" required>
					  </div>
					</div>
					<img src="<?php echo $row['image5'] ?>" style="height:80px;width:80px;"/>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room Image 5</label>
					  <div class="col-sm-10">
						<input type="file" name="userfile5" class="form-control" required>
					  </div>
					</div>
						
						<div class="form-group">
							  <label class="col-sm-4 col-sm-4 control-label">Status</label>
							  <div class="col-sm-8">
							  <?php 
							  if($row['status']=="Active")
							  { ?>
							    <input type="radio" name="status" id="optionsRadios1" value="Active"checked>Active
				 	  <input type="radio" name="status" id="optionsRadios1" value="Deactive" >Deactive

							 
							  <?php }
							  else
							  { ?>
							  	  <input type="radio" name="status" id="optionsRadios1" value="Active" >Active
				 	  <input type="radio" name="status" id="optionsRadios1" checked value="Deactive" >Deactive

							  <?php } ?>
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
							
							<a href="hotel_entry.php?id=<?php echo $row['room_id'] ?>" onClick="return confirm('Are U Sure Delete Room..?')" class="btn btn-danger btn-sm"><i class="fa fa-remove"></i> Delete</a> 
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
