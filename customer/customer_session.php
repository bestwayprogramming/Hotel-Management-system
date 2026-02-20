<?php
// include("conncetion.php");
if(isset($_SESSION['c']))
{
    $Email=$_SESSION['c'];
    $sel="SELECT * FROM cust_reg WHERE Email='$Email'";
    $result=mysqli_query($con,$sel);
    $row=mysqli_fetch_array($result);
	$fname =$row['fname'];
    $lname =$row['lname'];
	$custemail =$row['Email'];
}
else
{
   header("location:../login.php");
}
?>
