<?php

if(isset($_SESSION['a']))
{
   $emailid=$_SESSION['a'];


}
else
{
    header("location:../login.php");
}
?>
