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
                <main><br /></br>
				<h2 class="container mt-3">  Registration Detail View</h2>
                    <div class="container-fluid px-4">
                        <div class="container mt-3">
                    </div>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Detail View
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                       
											 <th>Map Address</th>
                                            
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                          
											 <th>Map Address</th>
											 
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                       <?php  
									    $a=$_REQUEST['map'];
                                        $sel="SELECT * FROM hotel_reg where hid='$a'";
                                        $result=mysqli_query($con,$sel);
                                        while($row=mysqli_fetch_array($result))
                                        {
                                            ?> 
                                        <tr>
                                            
											  <td><?php echo $row['hmap'];?></td>
                                              
                                            
                                        </tr>
										
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
                <?php
                    include("footer.php");
                ?>		
    </body>
</html>
