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
				<h2 class="container mt-3"> Inquiry Detail View</h2>
                    <div class="container-fluid px-4">
                        <div class="container mt-3">
                    </div>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                               Inquiry Detail View
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th> Name</th>
                                            <th>Phone Number</th>
											<th>Message</th>
                                            <th>Status</th>
											 <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Id</th>
                                            <th> Name</th>
                                            <th>Phone Number</th>
											<th>Message</th>
                                            <th>Status</th>
											 <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                       <?php  
                                        $sel11="SELECT * FROM inquire";
                                        $result11=mysqli_query($con,$sel11);
                                        while($row=mysqli_fetch_array($result11))
                                        {
                                            ?> 
                                        <tr>
                                             <td><?php echo $row['iid'] ?></td>
                                              <td><?php echo $row['iname'];?></td>
											  <td><?php echo $row['inumber'] ?></td>
                                              <td><?php echo $row['imessage'] ?></td>
											  <td><a class="btn btn-primary" > <?php echo $row['istatus'] ?></a></td>
                                              <td> 
                                               <a class="btn btn-danger" href="inquire_update.php?delete=<?php echo $row['iid'];?>" onClick="return confirm('Are u sure Delete')">Delete</a>
                                              </td>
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
