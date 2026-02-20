<?php
include("conncetion.php");
include("session_admin.php");
	if(isset($_REQUEST['delete']))
{
    $stateid=$_REQUEST['delete'];
    $sel="DELETE FROM hotel_reg WHERE hid='$stateid'";
    $result=mysqli_query($con,$sel);
    header("location:registration_detail.php");
}
if(isset($_REQUEST['edit']))
{
    $empid1=$_REQUEST['edit'];
    $sel1="SELECT * FROM hotel_reg join state_master on state_master.state_id=hotel_reg.hstateid join city_master on city_master.city_id=hotel_reg.hcityid WHERE hid='$empid1'";
    $result1=mysqli_query($con,$sel1);
    $row1=mysqli_fetch_array($result1);
}
if(isset($_REQUEST['btnsubmit']))
{
      $empid1=$_REQUEST['edit'];
    	$hname = $_REQUEST['hname'];
		$haddress = $_REQUEST['haddress'];
	    $mobileno = $_REQUEST['mobileno'];
	  
		 $name=$_FILES['hlogo']['name'];
		 $type=$_FILES['hlogo']['type'];
		 $tmp_name=$_FILES['hlogo']['tmp_name'];
		 $size=$_FILES['hlogo']['size'];
		 $path="image/".$name;
	    //$path="uploadimg/".$name;
        move_uploaded_file($tmp_name,$path);
	     $hmap = $_REQUEST['hmap']; 
 
    $sel = "UPDATE hotel_reg SET hname='$hname',haddress='$haddress',mobileno='$mobileno',hlogo='$path',hmap='$hmap' WHERE hid='$empid1'";
	mysqli_query($con,$sel);
	header("location:registration_detail.php");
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
													 
                                                       <input type="text" id="hotel_name" name="hname" placeholder="Enter Hotel Name"  class="form-control" required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" / value="<?php echo $row1['hname'];?>"></br>
                                                         <label> Enter Hotel Name</label>
                                                    </div>
										        </div>
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="text" id="Hotel_address" name="haddress" placeholder="Enter Hotel Address "  class="form-control" required value="<?php echo $row1['haddress'];?>" required /></br>
                                                         <label> Enter Hotel Address</label>
                                                    </div>
										        </div>
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="text" pattern="[0-9]{10,10}"  name="mobileno" placeholder="Enter Hotel Number"  class="form-control" value="<?php echo $row1['mobileno'];?>"  /></br>
                                                         <label>Enter Mobile Number</label>
                                                    </div>
										        </div>
												
                                       <div class="col-md-8">
                                          <div class="form-floating mb-3 mb-md-0">
													<input type="text"  name="hemailid" placeholder="Enter Email Address"  class="form-control" value="<?php echo $row1['state_name']?>" readonly /></br>
													<label> State Name</label>
								                  </div>
										        </div>
												
												 <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													<input type="text"  name="hemailid" placeholder="Enter Email Address"  class="form-control" value="<?php echo $row1['city_name']?>" readonly /></br><label> City Name</label>
								                  </div>
										        </div>
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
                                  <input type="email"  name="hemailid" placeholder="Enter Email Address"  class="form-control" value="<?php echo $row1['hemailid']?>" readonly /></br> <label> Enter Email Address</label>
                                               </div>
										        </div>
                                                
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="file" required  name="hlogo" placeholder="Enter Hotel Logo"  class="form-control"/></br><img src="<?php echo $row1['hlogo'];?>" height="100px" width="100px" required><br><br>
                                                         <label> Enter Hotel Logo</label>
                                                    </div>
										        </div><br><br>
                                                <div class="col-md-8">
                                                    <div class="form-floating mb-3 mb-md-0">
													 
                                                       <input type="text"  name="hmap" placeholder="Select Map Address"  class="form-control"  required /></br>
													  <?php echo $row1['hmap'];?> 
                                                         <label> Enter Hotel Map</label>
                                                    </div>
										        </div><br>
                                                 <!-- <div id="state_id">  -->
												   <div class="col-md-8">
												 <input type="submit" class="btn btn-info" value="Edit" name="btnsubmit">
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
