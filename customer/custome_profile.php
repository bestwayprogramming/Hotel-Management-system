<?php
include("conncetion.php");
include ("customer_session.php");
 
?> 
<!DOCTYPE html>
<html lang="en">
   <head>
   <?php
      include("link.php");
      ?>
	  <style>

</style>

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
      ?><br>
      <!-- end header inner -->
      <!-- end header -->
      <div class="back_re">
         <div class="container">
            <div class="row">
               <div class="col-md-12">
                  <div class="title">
                     <h2>Profile </h2>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- about -->
	   <div class="container text-center my-5 py-5">
        <div id="layoutSidenav_content">
        <div class="container-fluid px-4">      
         <div class="container-sm">
         
         <img src="<?php echo $row['image'];?>" height="300px" width="200px">
        <h4><?php echo $fname; ?></h4>

				 
                  <table class="table table-dark center">
				
                                    <thead>
                                        <tr>
                                             <th>ID</th>
                                            <th>First Name</th>
                                            <th>Middle Name</th>
                                            <th>Last Name</th>
                                            <th>Gender</th>
                                            <th>Address</th>
											 <th>Mobileno</th>
                                            <th>State Name</th>
                                            <th>City Name</th>
                                            <th>Date Of Birth</th>
                                           
                                            <th>Status</th>
											 <th>Action</th>
                                        </tr>
                                    </thead>
                                   
                                    <tbody>

                                     <?php  
                                         $sel="SELECT * FROM cust_reg join state_master on state_master.state_id=cust_reg.state join city_master on city_master.city_id=cust_reg.city WHERE Email='$Email'";
                                         $result=mysqli_query($con,$sel);
                                         while($row=mysqli_fetch_array($result))
                                         {
                                             ?> 
                                        <tr>
                                        <td><?php echo $row['cust_id'] ?></td>
                                             <td><?php echo $row['fname'] ?></td>
                                              <td><?php echo $row['mname'];?></td>
											  <td><?php echo $row['lname'] ?></td>
                                              <td><?php echo $row['gender'] ?></td>
                                              <td><?php echo $row['address'] ?></td>
                                              <td><?php echo $row['mnumber'] ?></td>
                                              <td><?php echo $row['state_name'] ?></td>
                                              <td><?php echo $row['city_name'] ?></td>
                                              <td><?php echo $row['dob'] ?></td>
                                              <td ><a class="btn btn-info" ><?php echo $row['status'] ?></a></td>
                                              <td> <a class="btn btn-success" href="update_profile.php?edit=<?php echo $row['cust_id'];?>">Edit</a></br>
                                              </td>
                                        </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
								<center><a href="changepassword.php" class="btn btn-danger">change password</a></center>
							
									

                  </div>
               </div>
			 
            </div>
         </div>
      </div>
      <!-- end about -->
     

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

