<?php

include("connection1.php");

if(isset($_REQUEST['btnsubmit']))
{
$s=$_REQUEST['a'];
$insert="insert into reg values (null,'$s')";
mysqli_query($conn,$insert);

}

if(isset($_REQUEST['del']))
{
$d=$_REQUEST['del'];
 $delete="delete from reg where id='$d'";
mysqli_query($conn,$delete);
header("location:insert1.php");
}

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Insert & view Data</title>
 <!-- Global stylesheets -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,300,100,500,700,900" rel="stylesheet" type="text/css">
    <link href="admin_public/css/icons/icomoon/styles.min.css" rel="stylesheet" type="text/css">
    <link href="admin_public/assets/css/all.min.css" rel="stylesheet" type="text/css">
    <!-- /global stylesheets -->

    <!-- Core JS files -->
    <script src="admin_public/js/main/jquery.min.js"></script>
    <script src="admin_public/js/main/bootstrap.bundle.min.js"></script>
    <!-- /core JS files -->
 <script type="text/javascript">     
    function PrintDiv() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank', 'width=700,height=700');
       popupWin.document.open();
       popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
        popupWin.document.close();
            }
 </script>
<style>

#overflowTest {
  width: auto;
  height:auto;
  overflow: scroll;
}
label {
  text-transform: uppercase;
}

div::first-letter {
  text-transform: uppercase;
}
</style>

    <!-- Theme JS files -->
    <script src="admin_public/js/plugins/visualization/d3/d3.min.js"></script>
    <script src="admin_public/js/plugins/visualization/d3/d3_tooltip.js"></script>
    <script src="admin_public/js/plugins/ui/moment/moment.min.js"></script>
    <script src="admin_public/js/plugins/pickers/daterangepicker.js"></script>


    <script src="admin_public/assets/js/app.js"></script>
    <script src="admin_public/js/demo_pages/dashboard.js"></script>
    <script src="admin_public/js/demo_charts/pages/dashboard/light/streamgraph.js"></script>
    <script src="admin_public/js/demo_charts/pages/dashboard/light/donuts.js"></script>
    <script src="admin_public/js/demo_charts/pages/dashboard/light/progress.js"></script>
    <script src="admin_public/js/demo_charts/pages/dashboard/light/heatmaps.js"></script>
    <script src="admin_public/js/demo_charts/pages/dashboard/light/pies.js"></script>
    <script src="admin_public/js/plugins/forms/validation/validate.min.js"></script>
    <script src="admin_public/js/demo_pages/form_validation.js"></script>
    <script src="admin_public/js/plugins/forms/inputs/touchspin.min.js"></script>
    <script src="admin_public/js/plugins/forms/selects/select2.min.js"></script>
    <script src="admin_public/js/demo_pages/form_select2.js"></script>
    <script src="admin_public/js/plugins/uploaders/bs_custom_file_input.min.js"></script>
    <!-- /theme JS files -->
    <!---Data Table JS--->
    <script src="admin_public/js/plugins/tables/datatables/datatables.min.js"></script>
    <script src="admin_public/js/plugins/tables/datatables/extensions/pdfmake/pdfmake.min.js"></script>
    <script src="admin_public/js/plugins/tables/datatables/extensions/pdfmake/vfs_fonts.min.js"></script>
    <script src="admin_public/js/plugins/tables/datatables/extensions/buttons.min.js"></script>
    <script src="admin_public/js/demo_pages/datatables_extension_buttons_html5.js"></script>
    <!---Modal-->
    <script src="admin_public/js/demo_pages/components_modals.js"></script>
    <script src="admin_public/js/plugins/notifications/bootbox.min.js"></script>
    <link href="admin_public/css/extras/animate.min.css" rel="stylesheet" type="text/css">
    <script src="admin_public/js/demo_pages/animations_css3.js"></script>
    <script>
        $(function() {
            setTimeout(function() { $("#hideDiv").fadeOut(1500); }, 2000)

            });
    </script>
</head>

<body>
<center>
<form method="post">

Name:<input type="text" name="a" id="name" required="" onKeyPress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" />
<br /><br />

<br /><br />
<div id="id">
											<input type="submit" value="SAVE" name="btnsubmit" class="btn btn-success">
											<input type="reset" value="RESET" class="btn btn-danger">
										</div>


</form>
</center><br /><br />
<center>
<h2>view Detail</h2>
<table border="1">
<tr>
<td>Id</td>
<td>Name</td>
<td>Delete</td>
</tr>

<?php

$select="select * from reg";
$res=mysqli_query($conn,$select);
while($row=mysqli_fetch_array($res))
{
?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><a href="insert1.php?del=<?php echo $row['id']; ?>" onclick="return confirm('Are u sure delete')">Delete</a></td>
</tr>
<?php
}
?>
</table>	
</center>
		<script>
                $(document).ready(function(){
                $('#name').keyup(function(){
                var id = $('#name').val();
                if(id != '')
                {
                $.ajax({
                    url:"ajax.php",
                    method:"GET",
                    data:{value:id,id:'id'},
                    success:function(data)
                    {
                    $('#id').html(data);
                    }
                });
                }
                });
                   });
</script>
 </body>
</html>
