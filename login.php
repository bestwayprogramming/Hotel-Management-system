
<?php
include("conncetion.php");
if(isset($_REQUEST['login']))
{
   $email = $_REQUEST['email'];
   $password = $_REQUEST['password'];
   
   $sel="SELECT * FROM admin_login WHERE email='$email' AND password='$password'";
   $res =mysqli_query($con,$sel);
   
   $sel11="SELECT * FROM hotel_reg WHERE hemailid='$email' AND hpassword='$password'";
   $res11 =mysqli_query($con,$sel11); 

   $query="SELECT * FROM cust_reg WHERE Email='$email' AND password='$password'";
   $result =mysqli_query($con,$query); 
   
   
   if(mysqli_num_rows($res) >0)
   {
      $_SESSION['a']= $email;
      header("location:admin/index.php");
   }
   else if(mysqli_num_rows($res11) >0)
   {
      $_SESSION['h']= $email;
      header("location:Hotelpanel/home.php");
   }
   else if(mysqli_num_rows($result) >0)
   {
      $_SESSION['c']= $email;
      header("location:customer/index.php");
   }
   else
   {
     echo "<script>alert('Invalid Email Id & Password')</script>";
   }

}

?>

<!DOCTYPE html>
<html lang="en">
   <head>
   <?php
      include("link.php");
      ?>
   </head>
   <!-- body -->
   <body class="main-layout">
      <!-- loader  -->
      <div class="loader_bg">
         <div class="loader"><img src="images/loading.gif" alt="#"/></div>
      </div>
      <!-- end loader -->
      <!-- header -->
      <?php
      include("header.php");
      ?>
       
      <!-- end header inner -->
      <!-- end header -->
     <div class="back_re">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="title">
                      <h2>Login</h2>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!--  Login -->
      <div class="contact" >
         <div class="container mr-3">
            <div class="row">
               <div class="col-md-6">
                  <form class="main_form" method="post">
                     <div class="row">
                        <div class="col-md-12">
                           <input class="contactus" placeholder="Email" type="text" name="email"> 
                        </div>
                        <div class="col-md-12 ">
                           <input class="contactus" placeholder="password" type="password" name="password"> 
                        </div>
                        <!-- <div class="col-md-12">
                           <input class="contactus" placeholder="Phone Number" type="type" name="Phone Number">                          
                        </div> -->
                        <!-- <div class="col-md-12">
                           <textarea class="textarea" placeholder="Message" type="type" Message="Name">Message</textarea>
                        </div> -->
                        <div class="col-md-12">
                           <input class="btn btn-info" type="submit" name="login" value="Login">
                        </div>
						
						  <p class="mb-3 pb-lg-2" style="color: #393f81;">Don't have an account? <a href="registration.php"
                      style="color: red;"><u >Register here</u></a></p>
					  <a href="forgot_password.php"
                      style="color: red;"><b ><br>Forgot Password</b></a>
                     
                     </div>
					 
                  </form>
               </div>
               
            </div>
         </div>
      </div>
      <!-- end contact -->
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