<?php
include("conncetion.php");
use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    //joyiatbfsjyaofdz
    require "PHPMailer/src/Exception.php";
    require "PHPMailer/src/PHPMailer.php";
    require "PHPMailer/src/SMTP.php";

if(isset($_REQUEST['btnsubmit']))
{
	
	$fname=$_REQUEST['fname'];
	$mname=$_REQUEST['mname'];
	$lname=$_REQUEST['lname'];
	$gender=$_REQUEST['gender'];
	$address=$_REQUEST['address'];
	$mnumber=$_REQUEST['mnumber'];
	$state=$_REQUEST['hstateid'];
	$city=$_REQUEST['sel_city'];
	$dob=$_REQUEST['dob'];
	$Email=$_REQUEST['email'];
	$password=$_REQUEST['password'];
	  
	      $name=$_FILES['image']['name'];
		 $type=$_FILES['image']['type'];
		 $tmp_name=$_FILES['image']['tmp_name'];
		 $size=$_FILES['image']['size'];
		 $path="images/".$name;
	    //$path="uploadimg/".$name;
        move_uploaded_file($tmp_name,$path);
	
	$sqli="INSERT INTO cust_reg VALUES(null,'$fname','$mname','$lname','$gender','$address','$mnumber','$state','$city','$dob','$Email','$password','$path','Active')";
	mysqli_query($con,$sqli);
    
    
        $email= new PHPMailer;
        $email->isSMTP();
        $email->Host="smtp.gmail.com";
        $email->SMTPAuth=True;
        $email->Username="unistarsoftech@gmail.com";
        $email->Password="zzjlceuqhrguoixo";
        $email->SMTPSecure="ssl";
        $email->Port=465;
        $email->setFrom("unistarsoftech@gmail.com");
        $email->addAddress($_REQUEST['email']);
        $email->isHtml(true);
        $email->Subject="OTP";
        $otp=rand(1111,9999);
        $_SESSION['otp']=$otp;
        $email->Body="<div style='font-family: Helvetica,Arial,sans-serif;min-width:1000px;overflow:auto;line-height:2'>
        <div style='margin:50px auto;width:70%;padding:20px 0'>
          <div style='border-bottom:1px solid #eee'>
            <a href=' style='font-size:1.4em;color: #00466a;text-decoration:none;font-weight:600'>Online Hotel Booking System</a>
          </div>
          <p style='font-size:1.1em'>Hi,</p>
          <p>Thank you for choosing Online Hotel Booking System. Use the following Registration OTP to complete your Sign Up procedures. OTP is valid for 5 minutes</p>
          <h2 style='background: #00466a;margin: 0 auto;width: max-content;padding: 0 10px;color: #fff;border-radius: 4px;'>$otp</h2>
          <p style='font-size:0.9em;'>Regards,<br />Online Hotel Booking System</p>
          <hr style='border:none;border-top:1px solid #eee' />
          <div style='float:right;padding:8px 0;color:#aaa;font-size:0.8em;line-height:1;font-weight:300'>
            <p>Online Hotel Booking System Inc</p>
           
            <p>Bardoli</p>
          </div>
        </div>
      </div>";
        $email->send();
        header("location:verification.php");
}

?>
	
			
<!DOCTYPE html>
<html lang="en">
    <head>
    <?php
      include("link.php");
      ?>
	  <link rel="stylesheet" href="captcha.css">
	<link rel="stylesheet" href=
"https://use.fontawesome.com/releases/v5.15.3/css/all.css"
		integrity=
"sha384-SZXxX4whJ79/gErwcOYf+zWLeJdY/qpuqC4cAa9rOGUstPomtqpuNWT9wdPEn2fk"
		crossorigin="anonymous">
	<script src="captcha.js"></script>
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
    <body class="sb-nav-fixed" onLoad="generate()">
     
       
    <?php
      include("header.php");
      ?>
        <div class="back_re">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="title">
                      <h2>sign up</h2>
                  </div>
               </div>
            </div>
         </div>
      </div>
            <div id="layoutSidenav_content">
            
                <main>
                    
                <div class="contact" >
         <div class="container mr-3">
            <div class="row">
               <div class="col-md-6">
                  <form class="main_form" method="post" enctype="multipart/form-data">
                     <div class="row">
                     <div class="col-md-12">
                           <input class="contactus" placeholder="First Name" type="text" required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)"  name="fname"> 
                        </div>
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Middle Name" type="text" required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)"  name="mname"> 
                        </div>
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Last Name" type="text"  required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)"  name="lname"> 
                        </div>
                        <div class="col-md-12">
                        <div class="contactus" >
                            <label>Select Gender</label>&nbsp;
                           <input placeholder=" " type="radio" name="gender" value="Male">MALE 
                           <input  placeholder="" type="radio" name="gender" value="Female">FEMALE 
                        </div></div>
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Address"  required type="text" name="address" pattern="[A-Z a-Z 0-9]{3,}" required> 
                        </div>
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Mobile No"  pattern="[0-9]{10,10}" title="Enter 10 Degits" type="text" name="mnumber"> 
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
                          <div>            
							    <div id="city" ></div>
						   </div>
                           <div class="col-md-12">
                           <input class="contactus" placeholder="Date Of Birth" type="date" name="dob"> 
                        </div>
                        <div class="col-md-12">
                           <input class="contactus"  id="Email" placeholder="Enter Email" type="text" name="email"> 
                        </div>
								
                        <div class="col-md-12">
                           <input class="contactus"  id="hemailid" type="password" name="password"  pattern="^\S*(?=\S{8,})(?=\S*[a-z])(?=\S*[A-Z])(?=\S*[\d])\S*$"  placeholder="Enter Password" title="at least length 8 ,containing at least one lowercase and one uppercase letter , at least one number anchored to the end of the string" required> 
                        </div>                
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Upload Image" type="file" name="image"> 
                        </div>
						<div id="user-input" class="inline">
		<input type="text" id="submit" placeholder="Captcha code" required />
	</div>
	<div class="inline" onClick="generate()">
		<i class="fas fa-sync"></i>
	</div>

	<div id="image" class="inline" selectable="False">
	</div>  <div class="col-md-12">            
	 <p id="key" style="color:red"></p> </div>        
						<div class="col-md-12"> 
                        <div id="cust_id">                          
                        <input type="submit" id="btn" onClick="printmsg()" class="btn btn-info"  name="btnsubmit">                
                      </div></div>
					 
                                    </form>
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
                $('#Email').keyup(function(){
                var cust_id = $('#Email').val();
                if(cust_id != '')
                {
                $.ajax({
                    url:"emailajax.php",
                    method:"GET",
                    data:{value:cust_id,id:'cust_id'},
                    success:function(data)
                    {
                    $('#cust_id').html(data);
                    }
                });
                }
                });
                   });
</script>
    </body>
</html>
