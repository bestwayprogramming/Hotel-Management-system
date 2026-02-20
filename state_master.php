<?php
include("conncetion.php");
include("session_admin.php");
if(isset($_REQUEST['btnsubmit']))
{
    $state_name1 = $_REQUEST['txt_name'];
    $sel = "INSERT into state_master VALUES(null,'$state_name1')";
    mysqli_query($con, $sel);
}


if(isset($_REQUEST['delete']))
{
    $stateid=$_REQUEST['delete'];
    $sel="DELETE FROM state_master WHERE state_id='$stateid'";
    $result=mysqli_query($con,$sel);
    header("location:state_master.php");
}


if(isset($_REQUEST['edit'])){
    $stateid=$_REQUEST['edit']; 
    $sel="SELECT * FROM state_master WHERE state_id='$stateid'";
    $res=mysqli_query($con,$sel);
    $row=mysqli_fetch_array($res);

}
if(isset($_REQUEST['btnupdate'])){
    $id11=$_REQUEST['edit']; 
	$state_name1 = $_REQUEST['txt_name'];
    $sel11="UPDATE state_master SET state_name='$state_name1' WHERE state_id='$id11' ";
    mysqli_query($con,$sel11);
    header("location:state_master.php");
}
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
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">State Master</h3></div>
					
                                    <div class="card-body">
									<?php
							if(isset($_REQUEST['edit']))
                    			{
                   				?>
								 <form method="post">
                                            <div class="row mb-3">
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="text" id="state_name" name="txt_name" placeholder="Enter State Name"  class="form-control" required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)"  value="<?php echo $row['state_name'] ?>"/></br>
                                                         <label>State Name</label>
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
								 <form method="post">
                                            <div class="row mb-3">
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="text" id="state_name" name="txt_name" placeholder="Enter State Name"  class="form-control" required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" /></br>
                                                         <label>State Name</label>
                                                    </div>
										 </div>
                                                 <div id="state_id"> 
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
                                            <th>ID</th>
                                            <th>STATE NAME</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                           <th>ID</th>
                                            <th>STATE NAME</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                       <?php  
                                        $sel="SELECT * FROM state_master";
                                        $result=mysqli_query($con,$sel);
                                        while($row=mysqli_fetch_array($result))
                                        {
                                            ?> 
                                      
                                        <tr>
                                             <td><?php echo $row['state_id'] ?></td>
                                              <td><?php echo $row['state_name'] ?></td>
											 
                                              <td> <a class="btn btn-success" href="state_master.php?edit=<?php echo $row['state_id'];?>">Edit</a>
                                                 <a class="btn btn-danger" href="state_master.php?delete=<?php echo $row['state_id'];?>" onClick="return confirm('Are u sure Delete')">Delete</a>
                                              </td>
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
				
				<script>
                $(document).ready(function(){
                $('#state_name').keyup(function(){
                var state_id = $('#state_name').val();
                if(state_id != '')
                {
                $.ajax({
                    url:"ajax.php",
                    method:"GET",
                    data:{value:state_id,id:'state_id'},
                    success:function(data)
                    {
                    $('#state_id').html(data);
                    }
                });
                }
                });
                   });
</script>
    </body>
</html>
