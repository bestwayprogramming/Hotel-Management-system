<?php
include("conncetion.php");
include("session_admin.php");
	
if(isset($_REQUEST['btnsubmit']))
{
    	$hname = $_REQUEST['hname'];
		$haddress = $_REQUEST['haddress'];
	    $mobileno = $_REQUEST['mobileno'];
	    $hstateid = $_REQUEST['hstateid'];
	    $hcityid = $_REQUEST['sel_city'];
	    $hemailid = $_REQUEST['hemailid'];
	    $hpassword = $_REQUEST['hpassword'];
		 
		 $name=$_FILES['hlogo']['name'];
		 $type=$_FILES['hlogo']['type'];
		 $tmp_name=$_FILES['hlogo']['tmp_name'];
		 $size=$_FILES['hlogo']['size'];
		 $path="image/".$name;
	    //$path="uploadimg/".$name;
        move_uploaded_file($tmp_name,$path);
	     $hmap = $_REQUEST['hmap']; 
	
    $sel = "INSERT into hotel_reg VALUES(null,'$hname','$haddress','$mobileno','$hstateid','$hcityid','$hemailid','$hpassword','$path','$hmap','Active')";
    mysqli_query($con, $sel);
}
?>
	
			
<!DOCTYPE html>
<html lang="en">
    <head>
    <?php
        include("header.php");
        ?>
		<script type="text/javascript">
		function showstate(str)
		{
		var abc=null;
		//alert(str);
		
		if(window.XMLHttpRequest)
		{
			abc = new XMLHttpRequest();
		}
		else if(window.ActiveXObject)
		{
			abc= new ActiveXObject("Microsoft.XMLHTTP");
		}
		abc.open('get',"reg_ax.php?state="+str,true);
		abc.send();
		
		abc.onreadystatechange=function()
		{
			if(abc.readyState==4)
			{
				document.getElementById("city").innerHTML=abc.responseText;
			}
		}
	    }
	</script>
	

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
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Hotel Registration</h3></div>
					
                                    <div class="card-body">
									
								 <form method="post" enctype="multipart/form-data">
                                            <div class="row mb-3">
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="text" id="hotel_name" name="hname" placeholder="Enter Hotel Name"  class="form-control" required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" /></br>
                                                         <label> Enter Hotel Name</label>
                                                    </div>
										        </div>
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="text" id="Hotel_address" name="haddress" placeholder="Enter Hotel Address "  class="form-control" required/></br>
                                                         <label> Enter Hotel Address</label>
                                                    </div>
										        </div>
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="text" pattern="[0-9]{10,10}" title="Enter 10 Degits" id="mobileno" name="mobileno" placeholder="Enter Hotel Number"  class="form-control"  /></br>
                                                         <label>Enter Mobile Number</label>
                                                    </div>
										        </div>
                                                 <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
								  <select name="hstateid" class="form-control" required aria-label="Default select example"  onChange="showstate(this.value)">
                            <option selected="selected" value="">Select Your State Name</option>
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
							 
							  	
                                                    </div>
										        </div> 
												
                                                    <div class="form-floating mb-3 mb-md-0">
													
                                                    <div id="city" ></div>
										        </div>
						   
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                  <input type="email" id="hemailid" name="hemailid" placeholder="Enter Email Address"  class="form-control"  /></br>
                                                         <label> Enter Email Address</label>
                                                    </div>
										        </div>
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="password"  pattern="^\S*(?=\S{8,})(?=\S*[a-z])(?=\S*[A-Z])(?=\S*[\d])\S*$" required name="hpassword" placeholder="Enter Password"  class="form-control" title="at least length 8,containing at least one lowercase and one uppercase letter , at least one number anchored to the end of the string" /></br>
                                                         <label> Enter Password</label>
														 
                                                    </div>
										        </div>
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                  <input type="file" required id="hlogo" name="hlogo" placeholder="Enter Hotel Logo"  class="form-control"/></br>
                                                     <label> Enter Hotel Logo</label>
                                                    </div>
										        </div>
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                       <input type="text" id="hmap" name="hmap" placeholder="Select Map Address"  class="form-control" required /></br>
                                                         <label> Enter Hotel Map</label>
                                                    </div>
										        </div><br>
                                              <div class="col-md-8">
												 <div id="hid"> 
												 <input type="submit" class="btn btn-info" value="Save" name="btnsubmit">
												 </div>
                                            </div>
                                      
                                        </form>
								
								
                                       
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
				
               <?php
                    include("footer.php");
                ?>	   
                
				
						<script>
                $(document).ready(function(){
                $('#hemailid').keyup(function(){
                var hid = $('#hemailid').val();
                if(hid != '')
                {
                $.ajax({
                    url:"emailajax.php",
                    method:"GET",
                    data:{value:hid,id:'hid'},
                    success:function(data)
                    {
                    $('#hid').html(data);
                    }
                });
                }
                });
                   });
</script>
    </body>
</html>
