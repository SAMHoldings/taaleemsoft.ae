<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='dashboard'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
//get_student_finyear();
$student_id = $_SESSION['student_id'];
get_student_details($student_id);

 if($std_id >= "19" && $std_id <= "30" ) { 
 }
 else
 {
	 exit();
 }
 
    global $student_due_fee_amount;
    global $student_one_month_amount;
	get_student_due_fee_amt($student_finyear, $student_id, '2020-11-15');

get_std_details($std_id);
get_section_details($section_id);

get_fin_year_details($student_finyear);

getClassTeacher_on_StdSection($student_finyear, $std_id, $section_id);

schoolGenSett();
?>


<style>
 @page {
    margin: 0;
}

@media print {
    .printing{
        display:none !important;
    }
    * {-webkit-print-color-adjust:exact;}
    
    span.sp_red {
		color: #f00 !important;
        -webkit-print-color-adjust: exact; 
		-webkit-background-adjust: exact; 
    }
	.watermark11
	{
		background:url(/loyola/inc/style.lib/images/loyola_logo_wm.png) #fff; background-repeat: no-repeat;  background-position: top 60px center; background-size:65%;
		display: block;
	}
	.printing{
        display:none;
    }
	
}

@media print {
    .container {page-break-inside: avoid;}
	
	.wm_img
	{
		width: 65% !important; margin-top:20px; position: absolute; margin-left:140px;
	}
	
.header-full {
        background-color: #dfdede !important;
        -webkit-print-color-adjust: exact; 
    }
    


}
.btn{
    padding: 10px 35px;
    background: blue;
    border-radius: 4px;
    color: #fff;
    text-decoration: none;
    font-family: arial;
    font-size: 14px;
}
</style>

<link rel="stylesheet" type="text/css" href="<?php echo  WB_STYLE_URL.'assets/css/'; ?>admit.css" />  

<?php if($action_type == 'view') { ?>

               
               <?php
                if($student_due_fee_amount > 0 && $category_id != '4') {
               ?>
                    
                    
                    <div class="box-header" style="padding-left: 50px;
    background: #efefef;
    padding-top: 5px;
    padding-bottom: 22px;">
                      <h3 class="box-title" style="font-family: 'Source Sans Pro';
    color: #204493; font-size:24px; text-align:center">Dear Parent, <br/> <br/>

You are requested to please clear the fees due till date to access this facility. <br/> <br/>

Thank you! <br/>
Principal<br/><br/>
                      
                      <a class="btn" href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Pay Fee</span></a>
                      </h3>
                    </div>
                    <?php
	              // exit();	
	            } else {
	            ?>
               
                    
   
<page size="A4">
	<div class="all-page">
		<div class="watermarked" data-watermark="KERALA PUBLIC SCHOOL">		
			<div class="prints">
			     <?php
                if($std_id == "28" ){
                 ?>
				<h2>PRE ICSE ADMIT CARD</h2>
				 <?php
	             	
	            }
	            ?>
	             <?php
                if($std_id == "30" ){
                 ?>
				<h2 class="ads">PRE ISC ADMIT CARD</h2>
				 <?php
	             	
	            }
	            ?>
			</div>
		<div class="header">
			<div class="logo">
				<img style="width:18%" src="<?php echo WB_STYLE_URL.'images/'; ?>logo.png" class="img-responsive">
				<span>
				     <h3 style="font-size: 34px;
    color: #236a0c;
    font-weight: 800;
    margin-bottom: 0px;
    margin-top: 0px;
    font-family: fantasy;"><?php echo strtoupper($School_Name); ?></h3>
				<p>(Affiliated to the Council for I.S.C Examinations, New Delhi)</p>
				<p>(An ISO 9001 - 2015 Certified Institution)</p>
					<h1 style="color:#000; font-size:24px"> <?php
                if($std_id == "28" ){
                 ?>
				<h1>PRE - ICSE <?php echo $n_fin_from_to; ?></h1>
				 <?php
	             	
	            }
	            ?>
	             <?php
                if($std_id == "30" ){
                 ?>
				<h1>PRE - ISC <?php echo $n_fin_from_to; ?></h1>
				 <?php
	             	
	            }
	            ?> </h1>
				</span>
			</div>
		</div>
			
		<div class="student-area">
			<table>
				<tr>
					<td>Full Name</td>
					<td><?php echo $student_name; ?></td>
				</tr>
				<tr>
					<td>Admission No.</td>
					<td><?php echo $admission_no; ?></td>
				</tr>
				<tr>
					<td>Class</td>
					<td><?php echo $std_name; ?></td>
				</tr>
				<tr>
					<td>Father Name</td>
					<td><?php echo $father_name; ?></td>
				</tr>
				<tr>
					<td>Date of Birth</td>
					<td><?php echo date('d/m/Y', strtotime($dob)); ?></td>
				</tr>
				<tr>
					<td>Gender</td>
					<td><?php if($sex == "Boy") { echo 'Male'; } else { echo 'Female'; } ?></td>
				</tr>
				
			</table>
			<div class="photo">
			</div>
		</div>
			<hr>
		
			
			
			<?php
                if($std_id == "28" ){
                 ?>
			 <div class="exam">
				<div class="schedule">
				<p>Date Of Examination : <b>08-02-2021 to 19-02-2021</b></p>
				<p>Reporting Time : <b>8:30 AM</b></p>
				<p>Exam Time : <b>9:00 AM to 11:30 AM</b></p>
				</div>
				<div class="signature">
				</div>
			</div>
				 <?php
	             	
	            }
	            ?>
	             <?php
                if($std_id == "30" ){
                 ?>
				<div class="exam">
    				<div class="schedule">
    				<p>Date Of Examination : <b>10-02-21 to 25-02-21</b></p>
    				<p>Reporting Time : <b>12:30 pm</b></p>
    				<p>Exam Time : <b>1:30 pm to 4:30 pm</b></p>
    				</div>
    				<div class="signature">
    				</div>
			    </div>
				 <?php
	             	
	            }
	            ?>
			
		
			<sr>
			<div class="sign">
				<h3>Date of Issue: 08/02/2021</h3>
				<h4><img src="<?php echo WB_STYLE_URL.'images/'; ?>princi_sign.png" style="width: 51%; margin-left: 0px;"> <br>Principal</h4>
			</div>
	</div>
		</div>
		</page>
		
		<a class="printing" href="javascript:void(0);" style="margin-top: 15px;
    margin-bottom: 15px; text-align:center; display: block;" id="print" onclick="this.style.display='none'; window.print(); this.style.display='block';">PRINT THIS</a>
		
		<script>
		Array.from(document.querySelectorAll('.watermarked')).forEach(function(el) {
  el.dataset.watermark = (el.dataset.watermark + ' ').repeat(30000);
});
	</script>
      <?php } ?>              
         					

<?php } ?>

<?php

?>