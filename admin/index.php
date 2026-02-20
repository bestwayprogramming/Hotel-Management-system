<?php
include("conncetion.php");
include("session_admin.php");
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
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active"></li>
                        </ol>
                        <div class="row">
						<b class="btn btn-success">
                             <?php
				$q = "select * from hotel_reg";
				$res = mysqli_query($con,$q);
				$no = mysqli_num_rows($res);
 			  ?>Total Hotel :->  <?php echo $no; ?></b>
			  <br>
			  <b class="btn btn-danger">
			  <?php
				$q = "select * from cust_reg";
				$res = mysqli_query($con,$q);
				$no = mysqli_num_rows($res);
 			  ?>Total Customer :->  <?php echo $no; ?></b>
                            </div>
                        </div>
                    </div>
                </main>
                <?php
                    include("footer.php");
                ?>
            </div>
        </div>
        
    </body>
</html>
