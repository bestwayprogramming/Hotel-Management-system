<?php
include("conncetion.php");
include("session_admin.php");
if(isset($_REQUEST['btnsubmit']))
{
       $name=$_FILES['hgallery']['name'];
		 $type=$_FILES['hgallery']['type'];
		 $tmp_name=$_FILES['hgallery']['tmp_name'];
		 $size=$_FILES['hgallery']['size'];
		 $path="image/".$name;
        move_uploaded_file($tmp_name,$path);
        $seli = "INSERT into hotel_gallery VALUES(null,'$path')";
	     mysqli_query($con, $seli);
}
//---------------------- delete --------------------------------
	if(isset($_REQUEST['delete']))
{
    $stateid=$_REQUEST['delete'];
    $selqq="DELETE FROM hotel_gallery WHERE hg_id='$stateid'";
    $result=mysqli_query($con,$selqq);
    header("location:Gallery.php");
}
//----------------------- Update ------------------------------
if(isset($_REQUEST['edit']))
{
    $empid1=$_REQUEST['edit'];
    $sel="SELECT * FROM hotel_gallery WHERE hg_id='$empid1'";
    $result=mysqli_query($con,$sel);
    $row=mysqli_fetch_array($result);
}
if(isset($_REQUEST['btnupdate']))
{
    $empid1=$_REQUEST['edit'];
    $file_name=$_FILES['hgallery']['name'];
    $type=$_FILES['hgallery']['type'];
    $tmp_name=$_FILES['hgallery']['tmp_name'];
    $size=$_FILES['hgallery']['size'];
    $path="image/". $file_name;
    move_uploaded_file($tmp_name,$path);
    $sel11="UPDATE hotel_gallery SET hgallery='$path' WHERE hg_id='$empid1'";
    mysqli_query($con,$sel11);
     header("location:Gallery.php");
}
?>
?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <?php
        include("header.php");
        ?>
    </head>
    <body class="sb-nav-fixed">
        <?php
        include("navigation.php");
        ?>
            <div id="layoutSidenav_content">
                <main>  
                    <div class="container-fluid px-4">
                        <div class="container mt-3">
                    </div>
						 <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-9">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Gallery</h3></div>
					
                                    <div class="card-body">
									<?php
							if(isset($_REQUEST['edit']))
                    			{
                   				?>
								 <form method="post" enctype="multipart/form-data">
                                            <div class="row mb-3">
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                <input type="file" id="hgallery" name="hgallery" placeholder="Upload Image"  class="form-control" required/>
												<img src="<?php echo $row['hgallery'];?>" height="100px" width="100px" required></br>
												</br>	 
                                                         <label>Upload Image</label>
                                                    </div>
										 </div>
                                                 <div> 
												 <input type="submit" class="btn btn-info" value="Edit" name="btnupdate">
												 </div>
                                       </div>
                                        </form>
								<?php
								  }
                  			  else
                   				 {
                        		?>
								 <form method="post" enctype="multipart/form-data">
                                            <div class="row mb-3">
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0"> 
                                                      <input type="file"  id="hgallery" name="hgallery" placeholder="Upload Image"  class="form-control" required /></br>
                                                          <label>Upload Image</label>
                                                    </div>
										 </div>
                                                 <div id="htid"> 
												 <input type="submit" class="btn btn-info" value="Save" name="btnsubmit">
												 </div>
                                       </div>
                                        </form>
								<?php
								
								}
								?>
								 </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
				<br><br><br>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Detail View
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Gallery</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                           <th>Id</th>
                                            <th>Gallery</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                       <?php  
                                        $selii="SELECT * FROM  hotel_gallery";
                                        $result2=mysqli_query($con,$selii);
                                        while($row=mysqli_fetch_array($result2))
                                        {
                                            ?> 
                                        <tr>
                                             <td><?php echo $row['hg_id'] ?></td>
                                              <td><img src="<?php echo $row['hgallery'];?>" height="100px" width="100px"></td>
											 
                                              <td> <a class="btn btn-success" href="Gallery.php?edit=<?php echo $row['hg_id'];?>">Edit</a>
                                             <a class="btn btn-danger" href="Gallery.php?delete=<?php echo $row['hg_id'];?>" onClick="return confirm('Are u sure Delete')">Delete</a> </td>
                                        </tr>
										
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
                <?php
                    include("footer.php");
                ?>
    </body>
</html>
