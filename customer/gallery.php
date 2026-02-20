<?php
include("conncetion.php");
include("customer_session.php");
?>
<!DOCTYPE html>
<html lang="en">
   <head>
   <?php
      include("link.php");
      ?>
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
                    <h2>gallery</h2>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- gallery -->
      <div  class="gallery">
         <div class="container">
           
            <div class="row">
			<?php  
                                        $selii="SELECT * FROM  hotel_gallery";
                                        $result2=mysqli_query($con,$selii);
                                        while($row=mysqli_fetch_array($result2))
                                        {
                                            ?> 
               <div class="col-md-3 col-sm-6">
                  <div class="gallery_img">
				   
                     <figure><img src="../admin/<?php echo $row['hgallery'];?>"  height="100px" width="100px"/></figure>
					  
                  </div>
               </div>
              <?php
                                        }
                                        ?>
             
       
            </div>
         </div>
      </div>
      <!-- end gallery -->
    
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