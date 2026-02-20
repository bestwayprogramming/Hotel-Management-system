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
		$adult = $_REQUEST['txt_adult'];
		$child = $_REQUEST['txt_child'];
		$insert = "insert into room_entry values('','$name','$floortype','$roomno','$descr','$price','$path1','$path2','$path3','$path4','$path5','$status','$userid','$adult','$child')";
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
				
<form class="form-horizontal style-form" method="post" enctype="multipart/form-data">
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Hotel Room Type</label>
					  <div class="col-sm-10">
					  <select name="txt_bname" class="form-control" required>
								<option selected="selected" value="">-- Select Hotel Room Type --</option>
								<?php
								$q1 = "select * from hotel_type ";
								
								$res=mysqli_query($con,$q1);
					
								while($row1 = mysqli_fetch_array($res))
								{
								?>
								<option value="<?php echo $row1['htid']; ?>"><?php echo $row1['htype']; ?></option>
								<?php
								}
								?>
							</select>
							</div>
							</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Floor</label>
					  <div class="col-sm-10">
						<select name="txt_flor" class="form-control"required>
						<option>Ground Floor</option>
						<option>First Floor</option>
						<option>Second Floor</option>
						<option>Third Floor</option>
						</select>
					  </div>
					</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room No</label>
					  <div class="col-sm-10">
						<input type="text" name="txt_roomno" class="form-control" placeholder="Enter Room No" required>
					  </div>
					</div>
					
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">price</label>
					  <div class="col-sm-10">
						<input type="number" name="txt_price" class="form-control" placeholder="Enter Price" required>
					  </div>
					</div>
					
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Description</label>
					  <div class="col-sm-10">
					  <textarea name="txt_desc" class="form-control" placeholder="Enter Description" required></textarea>
						
					  </div>
					</div>
					
					
					
					
					
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room Image 1</label>
					  <div class="col-sm-10">
						<input type="file" name="userfile1" class="form-control" required>
					  </div>
					</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room Image 2</label>
					  <div class="col-sm-10">
						<input type="file" name="userfile2" class="form-control" required>
					  </div>
					</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room Image 3</label>
					  <div class="col-sm-10">
						<input type="file" name="userfile3" class="form-control" required>
					  </div>
					</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room Image 4</label>
					  <div class="col-sm-10">
						<input type="file" name="userfile4" class="form-control" required>
					  </div>
					</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Room Image 5</label>
					  <div class="col-sm-10">
						<input type="file" name="userfile5" class="form-control" required>
					  </div>
					</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Adult</label>
					  <div class="col-sm-10">
						<input type="number" name="txt_adult" class="form-control" placeholder="Enter Adult" min="1" required>
					  </div>
					</div>
					<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label">Child</label>
					  <div class="col-sm-10">
						<input type="number" name="txt_child" class="form-control" placeholder="Enter Child" required>
					  </div>
					</div>
					<!--<div class="form-group">
					  <label class="col-sm-2 col-sm-2 control-label"></label>
					  <div class="col-sm-10">
						<input type="hidden" name="status" id="optionsRadios1" value="Active" checked>
				 	  <input type="hidden" name="status" id="optionsRadios1" value="Deactive" >
              		  
					  </div>
					</div>-->
					
					<div class="form-group">
						<div class="col-sm-12">
						<button type="submit" name="btn_submit" class="btn btn-primary">Submit</button>
						</div>
					</div>	
				</form>

			</div>
		  </div>
		  
		  
		  
		  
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
