<?php
//get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='idcard'){
	$_SESSION['err'] = "UNKNOWN REQUEST1";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}

get_fin_year();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<script type="text/javascript">     
    function PrintDiv() {    
       var divToPrint = document.getElementById('divToPrint');
       var popupWin = window.open('', '_blank', 'width=1000,height=650');
       popupWin.document.open();
       popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
        popupWin.document.close();
            }
 </script>
 
<style>

</style> 

<?php if($action_type == 'idcard') { 
$std_id = ''; $section_id = '';
if(isset($_GET['print']))
{
	if(isset($_GET['stdsearch']))
	{
		$std_id = $_GET['stdsearch'];
	}
	if(isset($_GET['section']))
	{
		$section_id = $_GET['section'];
	}
}
?>


<style>
@import url('https://fonts.googleapis.com/css?family=Oswald:300,400,500,600');
body{
	float:none;
	width:100%;
	text-align:center;
	margin:0 auto;
	}
.all{
	float:left;
	width:1040px;
	}
.main{
	float:left;
	display:inline-block;
	text-align:center;
	width:86mm;
	position:relative;
	margin:1.5mm;
	height:55mm;
	}
.main h1{
	font-size:22px;
	text-align:center;
	color:#FFF;
	margin-bottom:0px;
	text-transform:uppercase;
	font-weight:800;
	margin-top:0px;
    letter-spacing: 1px;
	font-family: 'Oswald', sans-serif;
	}
.main h2{
	font-size:14px;
	text-align:center;
	color:#fff;
	margin-bottom:5px;
	text-transform:none;
	font-weight:normal;
	margin-top:5px;
	background:#395097;
	font-family: 'Oswald', sans-serif;
	}
.main h3 {
    font-size: 14px;
    text-align: center;
    color: #fff;
    text-transform: uppercase;
    font-weight: 400;
    margin-bottom: 0px;
    margin-top: 3px;
    background: #ec1b23;
    font-family: 'Oswald', sans-serif;
    width: auto;
    float: none;
    display: inline-block;
    padding: 0px 20px;
    border-radius: 4px;
}
.main p{
	font-size:11px;
	text-align:center;
	margin-bottom:0px;
	margin-top:-5px;
	color:#FFF;
	font-weight:500;
	font-family: 'Oswald', sans-serif;
	}
.bottom p{
	font-size:11px;
	text-align:justify;
	margin-bottom:0px;
	margin-left:10px !important;
	margin-top:3px;
	margin-right:5px;
	color:#000;
	font-weight:500;
	font-family: 'Oswald', sans-serif;
	}
.main span{
	font-size:12px;
	text-align:left;
	margin-top:0px;
    text-align:left !important;
	float:none;
	display:inline-block;
    width:100%;
    line-height:1;
	color:#000;
	font-weight:500;
	margin-top: 4px;
    float: left;
    width: 100%;
	}
.main span b{
	color:#000;
	}
.main-inner{
	float:none;
	display:inline-block;
	text-align:center;
	width:86mm;
	margin:0 auto;
	height:53mm;
	background:url(bg.png) no-repeat center center;
	background-size:cover;
	}

.lt{
	float:left;
	width:20mm;
    padding-left: 10px;
	}

.rt{
	float:left;
	width:60mm;
    padding-left: 10px;
	}
	
@media print
{
    * {-webkit-print-color-adjust:exact;}
}
</style>
       
       
<div class="all">


<?php
get_search_student($fin_year, $std_id, $section_id, '');
//get_search_student_admissionno($fin_year);
while($row = mysqli_fetch_array($getsearchstudent)) {
?>

<div class="main">
<div class="main-inner">
<img style="width:55px; float:left; position:absolute; left:5px; margin-left:5px; margin-right:10px; margin-top:5px;" src="logo.png">
<h1><?php echo $School_Name; ?></h1>
<p><?php echo $School_Short_Address; ?><br>
<h3>IDENTITY CARD</h3>
<div class="main-scnd">
<div class="lt">
    <img style="width:100%; height:90px; border:2px solid #243e90; border-radius:5px; float:none; display:inline-block; text-align:center;" src="<?php echo WB_UPLOAD_PICS_URL.''.$row['photo']; ?>">
    <p style="text-align:right; margin-top:0px; margin-right:10px; line-height:1;"><span style="text-align:right; margin-top:0px"><img style="width:34px;" src="p_sign.png"> <br>Principal</span></p>    

</div>



<div class="rt">
    <span><b>Name</b>       -       <?php echo strtoupper($row['name']); ?></span>
    <span><b>Class</b>      -       <?php echo $row['std_name']; ?> <?php echo $row['section_name']; ?></span>
    <span><b>F.Name</b>     -       <?php echo strtoupper($row['father_name']); ?></span>
    <span><b>M.Name</b>     -       <?php echo strtoupper($row['mother_name']); ?></span>
    <span><b>D.O.B.</b>     -       <?php echo date('d-m-Y', strtotime($row['dob'])); ?></span>
    <span><b>Address</b>    -       <?php echo strtoupper($row['address']); ?></span>
    <span><b>Phone</b>      -       <?php echo $row['mobile_no']; ?>, <?php echo $row['mobile_no_2']; ?></span>
    

</div>
</div>
</div>
</div>

<?php } ?>

</div>

<?php } ?>


<?php 
get_blank_footer();
?>