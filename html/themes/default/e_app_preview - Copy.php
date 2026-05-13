<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

if(isset($_SESSION['new_appl_id']) && !empty($_SESSION['new_appl_id'])) {
$app_id = $_SESSION['new_appl_id'];
}
else
{
	$app_id = $_SESSION['AppId'];
}
//if(isset($_REQUEST['req']))
//{
//	$app_id = $_REQUEST['req'];
//}

get_application_xi_details($app_id);

if($app_paid != "Y")
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

if($app_paid_amt <= 0)
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

get_print_header();
?>


<?php if($action_type == 'view') { ?>



<style>
p{
	margin-bottom:10px;
	text-align:left;
	font-size:15px;
	}
.a-content span
{
	 padding-left: 10px;
    text-transform: uppercase;
    border-bottom: 1.5px dotted;
    width: 490px;
    float: left;
    font-weight: 600;
}
.a-content span1
{
	padding-bottom: 6px;
    background: #fff;
    float: left;
}
h4
{
	font-size: 15px !important;
}
</style>

<div style="width:900px" class="container white_bg">
    <div>
    	<span style="color:black; float:left; margin-bottom:10px; margin-top:0px; width:100%; text-align:center; font-weight: bold; font-size: 22px">LOYOLA SCHOOL, JAMSHEDPUR <br>
            <?php get_std_details($std_id); ?>
        	<span style="font-size:18px;">Application for <?php //echo $std_name; ?> Std. XI Admission 2019-2020</span>
    	</span>
    </div>
<div style="float:left; width:100%; padding:10px">
	<div style="width:120px; float:left;"><img src="<?php echo WB_STYLE_URL; ?>assets/img/form-logo.png" style=" margin-top:0; width:100%"></div>
	<div style="width:630px; padding:0px 10px; float:left;">
		<?php if(!empty($photo)) { ?>
        <img style=" margin-top:0px; max-width:100% max-width:684px; float:none; display:inline-block; text-align:center; height:410px" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $photo; ?>">
        <?php } ?>
    </div>
	<div class="frm_nos" style="width:110px; float:left; margin-top:5px;">
   <h4 style="font-style: italic;font-weight: bold; font-family: Verdana; font-size: 16px; color: blue;"> <?php echo $application_no; ?></h4>
    <p>&nbsp;</p><h4 style="font-style: italic;font-weight: bold; font-family: Verdana; font-size: 16px; color: blue;">Form No. </h4></div>
</div>

<div style="float:left; padding:20px 40px; width:100%;" class="a-content">
                    <h4 style="font-weight: bold; font-family: Verdana; font-size: 16px; color: black;"> I. CANDIDATE :</h4>
                    <p>Admission No. : <?php echo strtoupper($admission_no); ?></p>
                    <p>Full Name : <?php echo strtoupper($student_name); ?></p>
                    <p>Date Of Birth : <?php echo date('d M Y', strtotime($s_dob)); ?> </p>
              
         <h4 style="font-weight: bold; font-family: Verdana; font-size: 16px; color: black;"> II. PARENTS :</h4>
                     
         <p>Father's Name : <?php echo strtoupper($s_father_name); ?></p>
              
         <p>Mother's Name : <?php echo strtoupper($s_mother_name); ?></p>
                              
         <h4 style="font-weight: bold; font-family: Verdana; font-size: 16px; color: black;"> III. RELIGION : <?php echo $religion_name; ?></h4>
         <p>&nbsp;</p>
         
         <h4 style="font-weight: bold; font-family: Verdana; font-size: 16px; color: black;"> IV.  CASTE : <?php echo $caste_name; ?></h4>
         <p>&nbsp;</p>
         
         <p>Address :  <?php echo strtoupper($address); ?>, <?php echo strtoupper($district); ?>, <?php echo strtoupper($city); ?>, <?php echo strtoupper($state); ?> - <?php echo strtoupper($pincode); ?></p>
         <p>Mobile : <?php echo $mobile_no ; ?></p>
         <br/>
                     
              <p>
                 
				 <?php
                    $qry = mysqli_query($conn, "select * from stream where stream_code = '$stream_code'");
                    $row = mysqli_fetch_array($qry);
                    if($row) {
                 ?>
                      <table border="1px" width="100%" style="color:#235fd6; margin-left:0px;">
                           <thead>
                              <tr>
                                  <th>Stream</th>
                                  <th>Code</th>
                                  <th colspan="5">Compulsory Subjects</th>
                                  <th>Optional</th>
                              </tr>
                           </thead>
                           <tbody>
                                <tr>
                                  <td><?php echo $row['stream_name']; ?></td>
                                  <td><?php echo $row['stream_code']; ?></td>
                                  <td><?php echo $row['subject_1']; ?></td>
                                  <td><?php echo $row['subject_2']; ?></td>
                                  <td><?php echo $row['subject_3']; ?></td>
                                  <td><?php echo $row['subject_4']; ?></td>
                                  <td><?php echo $row['subject_5']; ?></td>
                                  <?php if($row['optional_2'] == "" && $row['optional_1'] != "") { ?>
                                  <td><?php echo $row['optional_1']; ?></td>
                                  <?php } else if($row['optional_1'] != "" && $row['optional_2'] != "")  { 
                                      if(!empty($optional_1)) {
                                         get_subject_item_details($optional_1);
                                         echo 'Optional 1 : '.$subject_item_name;
                                      }
                                      if(!empty($optional_2)) {
                                         get_subject_item_details($optional_2);
                                         echo 'Optional 2 : '.$subject_item_name;
                                      }
                                   } ?>
                                 </tr>
                           </tbody>
                          
                       </table>
                 <?php } ?>
                                       
              </p>       
                 
                  <!--<hr>
                     <p style="text-align:center; text-transform:uppercase; font-weight:600;">For Office Use Only</p>
                     <p>&nbsp;</p>
                    
                                       <p>Date of Admission : ........................................ Admission No : ........................................ Std : ............................... Sec: ...................... </p>-->

                    </div>

</div>

<a style="margin-left: 226px;
    background: #0e5cbd;
    padding: 2px;
    margin-top: 10px;
    color: #fff;
    padding-left: 10px;
    padding-right: 10px; margin-bottom:10px;" href="javascript:document.getElementById('print').style.visibility='hidden'; window.print(); bid('print').style.visibility='visible';" id="print">PRINT</a>

<?php } ?>

<?php 
get_print_footer();
?>