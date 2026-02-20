<?php
include("conncetion.php");
include("session_admin.php");
if(isset($_REQUEST['btnsubmit']))
{
    $state_name1 = $_REQUEST['txt_name'];
	$city_name = $_REQUEST['city_name'];
    $sel ="INSERT into city_master VALUES(null,'$state_name1','$city_name')";
    mysqli_query($con, $sel);
}
if(isset($_REQUEST['delete']))
{
    $city_id=$_REQUEST['delete'];
    $sel="DELETE FROM city_master WHERE city_id='$city_id'";
    $result=mysqli_query($con,$sel);
    header("location:city_master.php");
}
if(isset($_REQUEST['edit'])){
    $city_id11=$_REQUEST['edit']; 
    $sel="SELECT * FROM city_master join state_master on state_master.state_id=city_master.state_id  WHERE city_id='$city_id11'";
	
    $res=mysqli_query($con,$sel);
    $row=mysqli_fetch_array($res);

}
if(isset($_REQUEST['btnupdate'])){
    $id11=$_REQUEST['edit']; 
	$state_name1 = $_REQUEST['txt_name'];
	$city_name11= $_REQUEST['city_name'];
    $sel11="UPDATE city_master SET city_name='$city_name11' WHERE city_id='$id11'";
    mysqli_query($con,$sel11);
    header("location:city_master.php");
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
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">City Master</h3></div>
					
                                    <div class="card-body">
									<?php
							if(isset($_REQUEST['edit']))
                    			{
                   				?>
									 <form method="post">
                                            <div class="row mb-3">
                                                <div class="col-md-8">
												 <input type="text" class="form-control"  disabled value="<?php echo $row['state_name']?>" /></br>
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="text" id="city_name" name="city_name" placeholder="Enter City Name"  class="form-control" required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" value="<?php echo $row['city_name']?>" /></br>
                                                         <label>City Name</label>
                                                    </div>
                                                   
										 </div>
                                                 <div id="city_id"> 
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
                                                <select  name="txt_name" class="form-control" aria-label="Default select example" required>
                            <option required>Select Your State Name</option>
                                <?php
								  $sel="SELECT * FROM state_master ";
                                        $result=mysqli_query($con,$sel)or die("query unfiled");
                                        while($row=mysqli_fetch_array($result))
                                        {
                                            ?> 
                                   
                                     <option value="<?php echo $row['state_id'];?>"><?php echo $row['state_name'];?></option>
                                    <?php
                                      }
                                    ?>
                                     
                             </select></br>
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="text" id="city_name" name="city_name" placeholder="Enter City Name"  class="form-control" required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" /></br>
                                                         <label>City Name</label>
                                                    </div>
                                                   
										 </div>
                                                 <div id="city_id"> 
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
                                            <th>CITY NAME</th>
                                            <th>ACTION</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                           <th>ID</th>
                                            <th>STATE NAME</th>
                                            <th>CITY NAME</th>
                                            <th>ACTION</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                       <?php  
                                                                               
                                         $sel="SELECT * FROM city_master join state_master on state_master.state_id=city_master.state_id";                                       
                                          $result=mysqli_query($con,$sel);
                                         while($row=mysqli_fetch_array($result))
                                         {
                                             ?> 
                                         <tr>
                                              <td><?php echo $row['city_id'] ?></td>
                                               <td><?php echo $row['state_name'] ?></td>
                                               <td><?php echo $row['city_name']?></td>
                                              <td> <a class="btn btn-success" href="city_master.php?edit=<?php echo $row['city_id'];?>">Edit</a>
                                                 <a class="btn btn-danger" href="city_master.php?delete=<?php echo $row['city_id'];?>" onClick="return confirm('Are u sure Delete')">Delete</a>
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
                $('#city_name').keyup(function(){
                var city_id = $('#city_name').val();
                if(city_id != '')
                {
                $.ajax({
                    url:"ajax11.php",
                    method:"GET",
                    data:{value:city_id,id:'city_id'},
                    success:function(data)
                    {
                    $('#city_id').html(data);
                    }
                });
                }
                });
                   });
</script>
    </body>
</html>
