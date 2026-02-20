<?php
include("conncetion.php");
include("session_admin.php");
if(isset($_REQUEST['delete']))
{
    $cust_id11=$_REQUEST['delete'];
    $sel="DELETE FROM cust_reg WHERE cust_id='$cust_id11'";
    $result=mysqli_query($con,$sel);
    header("location:registration _data.php");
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
                <main><br /></br>
				<h2 class="container mt-3">Customer Detail View</h2>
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
                                            <th>First Name</th>
                                            <th>Middle Name</th>
                                            <th>Last Name</th>
                                            <th>Gender</th>
                                            <th>Address</th>
											 <th>Mobileno</th>
                                            <th>State Name</th>
                                            <th>City Name</th>
                                            <th>Date Of Birth</th>
											 <th>Email </th>
                                             <th>Upload Photos</th>
                                            <th>Status</th>
											 <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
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
											 <th>Email </th>
                                             <th>Upload Photos</th>
                                            <th>Status</th>
											 <th>Action</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                       <?php  
                                        $sel="SELECT * FROM cust_reg join state_master on state_master.state_id=cust_reg.state join city_master on city_master.city_id=cust_reg.city";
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
                                              <td><?php echo $row['Email'] ?></td>
											   <td><img src="../<?php echo $row['image'];?>" height="100px" width="100px"></td>
                                              <td ><a class="btn btn-info" ><?php echo $row['status'] ?></a></td>
                                              <td><a class="btn btn-danger" href="registration _data.php?delete=<?php echo $row['cust_id'];?>" onClick="return confirm('Are u sure Delete')">Delete</a>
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

