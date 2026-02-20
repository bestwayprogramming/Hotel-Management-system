<?php
	if(isset($_SESSION['h']))
	{
		$user = $_SESSION['h'];
		$usersel = "select * from hotel_reg where hemailid='$user'";
		$userres = mysqli_query($con,$usersel);
		$userrow = mysqli_fetch_array($userres);
		$userid = $userrow['hid'];
		$useremailid = $userrow['hemailid'];
		$username = $userrow['hname'];
	}
	else
	{
		header("location:../login.php");
	}
?>