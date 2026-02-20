<?php
include("conncetion.php");
include("session_admin.php");
	if(isset($_REQUEST['delete']))
{
 $iid=$_REQUEST['delete'];
    $stateid=$_REQUEST['delete'];
    $sel="DELETE FROM inquire WHERE iid='$iid'";
    $result=mysqli_query($con,$sel);
    header("location:inquire_view.php");
}
if(isset($_REQUEST['edit']))
{
     $iid=$_REQUEST['edit'];
      $sel11="SELECT * FROM inquire WHERE iid='$iid'";
	  $result11=mysqli_query($con,$sel11);
      $row=mysqli_fetch_array($result11);
			
}
if(isset($_REQUEST['btnsubmit']))
{
        $iinqid=$_REQUEST['edit'];
        $iname =$_REQUEST['iname'];
	    $mobileno = $_REQUEST['inumber'];
	    $message = $_REQUEST['imessage'];

    $update= "UPDATE inquire SET iname='$iname',inumber='$mobileno',imessage='$message' WHERE iid='$iid'";
	mysqli_query($con,$update);
		header("location:inquire_view.php");   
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
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-9">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Hotel Registration</h3></div>
					
                                    <div class="card-body">
									  <form id="request" class="main_form" method="post">
                         <div class="row">
                        <div class="col-md-12 ">
                           <input class="form-control" placeholder="Name" required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" type="text" name="iname" value="<?php echo $row['iname'];?>"> 
                        </div><br />
                        <div class="col-md-12">
                          <br /> <input class="form-control" value="<?php echo $row['inumber'];?>" placeholder="Phone Number" pattern="[0-9]{10,10}" title="Enter 10 Degits" type="type" name="inumber">                          
                        </div>
                        <div class="col-md-12">
                          <br /> <input class="form-control" value="<?php echo $row['imessage'];?>" placeholder="Message" required type="text" name="imessage">
                        </div>
                        <div class="col-md-12">
                         <br />  <button class="btn btn-primary" name="btnsubmit">Send</button>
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
    </body>
</html>
