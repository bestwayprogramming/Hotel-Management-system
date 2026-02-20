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
                                            <th>ID</th>
                                            <th>Hotel Name</th>
                                            <th>Hotel Address</th>
											 <th>Mobileno</th>
                                            <th>State Name</th>
                                            <th>City Name</th>
											 <th>Email </th>
                                            <th>Image</th>
											 <th>Map Address</th>
                                            <th>Status</th>
											 <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                          <th>ID</th>
                                            <th>Hotel Name</th>
                                            <th>Hotel Address</th>
											 <th>Mobileno</th>
                                            <th>State Name</th>
                                            <th>City Name</th>
											 <th>Email </th>
                                            <th>Image</th>
											 <th>Map Address</th>
											 <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                       <?php  
                                        $sel="SELECT * FROM hotel_reg join state_master on state_master.state_id=hotel_reg.hstateid join city_master on city_master.city_id=hotel_reg.hcityid";
                                        $result=mysqli_query($con,$sel);
                                        while($row=mysqli_fetch_array($result))
                                        {
                                            ?> 
                                        <tr>
                                             <td><?php echo $row['hid'] ?></td>
                                              <td><?php echo $row['hname'];?></td>
											  <td><?php echo $row['haddress'] ?></td>
                                              <td><?php echo $row['mobileno'] ?></td>
											  <td><?php echo $row['state_name'] ?></td>
                                              <td><?php echo $row['city_name'] ?></td>
											  <td><?php echo $row['hemailid']?></td>
											<td><img src="<?php echo $row['hlogo'];?>" height="100px" width="100px"></td>
											  <td><a  class="btn btn-primary" href="viewmap.php?map=<?php echo $row['hid'];?>">View Map</a></td>
                                              <td ><a class="btn btn-info" ><?php echo $row['hstatus'] ?></a></td>
                                              <td> <a class="btn btn-success" href="registration_update.php?edit=<?php echo $row['hid'];?>">Edit</a></br>
                                                </br> <a class="btn btn-danger" href="registration_update.php?delete=<?php echo $row['hid'];?>" onClick="return confirm('Are u sure Delete')">Delete</a>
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
