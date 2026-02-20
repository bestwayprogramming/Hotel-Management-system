<?php
include("conncetion.php");
include("customer_session.php");

if(isset($_REQUEST['edit']))
{
    $id=$_REQUEST['edit'];
    $sel1="SELECT * FROM cust_reg WHERE cust_id='$id'";
    $result1=mysqli_query($con,$sel1);
    $row=mysqli_fetch_array($result1);
}
if(isset($_REQUEST['btnupdate']))
{
    $id11=$_REQUEST['edit'];
	$fname=$_REQUEST['fname'];
	$mname=$_REQUEST['mname'];
	$lname=$_REQUEST['lname'];
	$gender=$_REQUEST['gender'];
	$address=$_REQUEST['address'];
	$mnumber=$_REQUEST['mnumber'];
    $dob=$_REQUEST['dob'];
	$state=$_REQUEST['hstateid'];
	$city=$_REQUEST['sel_city'];
	
	      $name=$_FILES['image']['name'];
		 $type=$_FILES['image']['type'];
		 $tmp_name=$_FILES['image']['tmp_name'];
		 $size=$_FILES['image']['size'];
		 $path="images/".$name;
	    //$path="uploadimg/".$name;
        move_uploaded_file($tmp_name,$path);
        $sql="UPDATE cust_reg SET fname='$fname',mname='$mname',lname='$lname',gender='$gender',address='$address',mnumber='$mnumber',state='$state',city='$city',dob='$dob',image='$path' WHERE cust_id='$id11'";
        mysqli_query($con,$sql);
        header("location:custome_profile.php");
}

?>		

<!DOCTYPE html>
<html lang="en">
   <head>
   <?php
      include("link.php");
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
		abc.open('get',"../reg_ax.php?state="+str,true);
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
   <!-- body -->
   <body class="main-layout inner_page">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <!-- end loader -->
      <!-- header -->
      <?php
      include("header.php");
      ?><br>
      <!-- end header inner -->
      <!-- end header -->
      <div class="back_re">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="title">
                    <h2>Profile Update</h2>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <main>
                    
                    <div class="contact" >
             <div class="container mr-3">
                <div class="row">
                   <div class="col-md-6">
                      <form class="main_form" method="post" enctype="multipart/form-data">
                         <div class="row">
                         <div class="col-md-12">
                               <input class="contactus" placeholder="First Name" type="text" name="fname" value="<?php echo $row['fname'];?>"> 
                            </div>
                            <div class="col-md-12">
                               <input class="contactus" placeholder="Middle Name" type="text" name="mname" value="<?php echo $row['mname'];?>"> 
                            </div>
                            <div class="col-md-12">
                               <input class="contactus" placeholder="Last Name" type="text"  name="lname" value="<?php echo $row['lname'] ?>">  
                            </div>
                  <?php
                  if($row['gender'] =='Male')
                   {
                    ?>
                  <div class="col-md-12">
                                    <div class="contactus" >
                                        <label>Select Gender</label>&nbsp;
                                    <input  type="radio" name="gender"  checked="checked"   value="Male">MALE 
                                    <input  type="radio" name="gender" value="Female">FEMALE 
                                    </div>
                                    </div>
                    <?php
                   }
                   else
                   {
                   ?>
                     <div class="col-md-12">   
                   <div class="contactus" >
                       <label>Select Gender</label>&nbsp;
                   <input placeholder=" " type="radio" name="gender"    value="Male">MALE 
                   <input  placeholder="" type="radio" name="gender" checked="checked"  value="Female">FEMALE 
                   </div>
                   </div>
                    <?php
                   }
                   ?>
                   <div class="col-md-12">
                      <input class="contactus" placeholder="Address"  type="text" name="address" value="<?php echo $row['address'] ?>"> 
                   </div>
                   <div class="col-md-12">
                      <input class="contactus" placeholder="Mobile No"  pattern="[0-9]{10,10}" title="Enter 10 Degits"  type="text" name="mnumber" value="<?php echo $row['mnumber'] ?>"> 
                   </div>
                   <div class="col-md-12">
                        <select name="hstateid" class="contactus" required  onChange="showstate(this.value)">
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
                          <div class="col-md-12">            
							    <div id="city" ></div>
						   </div>
                               <div class="col-md-12">
                               <input class="contactus" placeholder="Date Of Birth" type="date" name="dob" value="<?php echo $row['dob'] ?>"> 
                            </div>
                          
                            <div class="col-md-12">
                               <input class="contactus" placeholder="Upload Image" type="file" name="image" > 
                               <img src="../<?php echo $row['image'];?>" height="100px" width="100px">
                            </div>                      
                            <div class="col-md-12">                
                            <br>  <input type="submit" class="btn btn-info" value="Save" name="btnupdate" >                
                          </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                </main>
    
      <!--  footer -->
      <?php
      include("footer.php");
      ?>
      <!-- end footer -->
      <!-- Javascript files-->
      <script src="js/jquery.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/jquery-3.0.0.min.js"></script>
      <!-- sidebar -->
      <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
      <script src="js/custom.js"></script>
   </body>
</html>
