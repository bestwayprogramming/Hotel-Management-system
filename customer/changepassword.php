<?php
 $err="";
include("conncetion.php");
include("customer_session.php");
if(isset($_REQUEST['btn_submit']))
{
    
    $selc="select * from cust_reg WHERE password ='".$_REQUEST['oldpass']."' and Email ='".$_SESSION['c']."'";
    $r=mysqli_query($con,$selc);
    if(mysqli_num_rows($r)>0)
    {
      if($_REQUEST['newpass'] == $_REQUEST['cpass'])
      {
        $q1="UPDATE cust_reg SET password ='".$_REQUEST['newpass']."' where  Email='".$_SESSION['c']."'";
        mysqli_query($con ,$q1);
        $err="password change";
      }
      else               
      {
        $err="New and Conform password Are Not Same";
      }
    }
    else
    {
  $err="old Password is Invalid";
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
    <body class="sb-nav-fixed">
     
       
         <?php
      include("header.php");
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
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Change Password</h3></div>
					          <div class="card-body">
							<?php echo $err; ?>
								 <form method="post">
                                       
                                <div class="d-flex flex-row align-items-center mb-4">
                             
                                <div class="form-outline flex-fill mb-0">
                                <label class="form-label" for="form3Example1c">Enter Old Password</label>
                                <input type="text" name="oldpass" class="form-control" required />
                                </div>
                            </div>
                            <div class="d-flex flex-row align-items-center mb-4">
                               
                                <div class="form-outline flex-fill mb-0">
                                <label class="form-label" for="form3Example1c">NEW Password</label>
                                <input type="text" name="newpass" class="form-control" required />
                                </div>
                            </div>
                               
                                <div class="d-flex flex-row align-items-center mb-4">
                               
                                <div class="form-outline flex-fill mb-0">
                                <label class="form-label" for="form3Example4c">Enter Confirm Password</label>
                                <input type="password" name="cpass" class="form-control" required />
                                </div>
                            </div>
                              <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                              <input type="submit" class="btn btn-primary btn-lg" name="btn_submit" value="submit">&nbsp;
                            </div>               
               </form>
								
								 
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
				<br><br><br>

                        
                <?php
                    include("footer.php");
                ?>

    </body>
</html>





