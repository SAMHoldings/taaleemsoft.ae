<?php
get_blank_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='printapp'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'dashboard'.'');
	exit();	
}

if(isset($_GET['finyear']))
{
	$finyear = $_GET['finyear'];
}

if(isset($_GET['std']))
{
	$std = $_GET['std'];
}

if(isset($_GET['category']))
{
	$category = $_GET['category'];
}

if(isset($_GET['app_status']))
{
	$app_status = $_GET['app_status'];
}
?>


<style>
 .container
 {
	 color:#000;
	 padding: 0px;
 }

table
{
	
	color:#000;
	 border-spacing: 0;
    border-collapse: collapse;
	font-size:12px;
	text-align:center;
}
th
{
	
	padding-left:2px;
	padding-right:2px;
	text-align:center;
	font-size:12px;
	
}
.hdcls th
{
	padding-bottom: 5px;
	padding-top:5px;
}
.hdcls1 th
{
	padding-bottom: 5px;
	padding-top:5px;
}
td
{
	
	padding-left:2px;
	padding-right:2px;
	text-align:left;
	font-size:12px;
	font-family:Arial, Helvetica, sans-serif;
	font-weight:normal;
}


@media print {
    span.sp_red {
		color: #f00 !important;
        -webkit-print-color-adjust: exact; 
		-webkit-background-adjust: exact; 
    }
	
}

@media print {
    .container {page-break-inside: avoid;}
	
	.wm_img
	{
		width: 65% !important; margin-top:20px; position: absolute; margin-left:140px;
	}
}

</style>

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

<?php if($action_type == 'printapp') { 

//$app_status = 'S';


		 $cnt = 1;
		 search_applications_for_print($finyear, $category, $app_status, $std);
		 //echo $searchapplication1;
		 //echo $searchapplication;
		 while($row = mysqli_fetch_array($searchapplication)) {
			 
	      get_application_details($row['id']);
?>

                
    <div class="container" id="printpanel" style="float:left; width:210mm; height:297mm; background-color:#fff;">

        <div class="row">
            
            <div class="col-xs-12 col-sm-12 col-md-1" style="width: 100%; top: 0px; left: 0px;">
                <div class="form-horizontal">
                  <table style="width:100%;">
                       <tbody>
                       <tr style="width:100%;"> 
                         <td  style="width:100%; text-align:center">
                              <img style="float:none;  width:4%; display:inline-block; text-align:center;" src="<?php echo WB_STYLE_URL; ?>assets/img/form-logo.png" alt=" " class="img-responsive">
                            <?php get_fin_year_details($app_fin_year); ?>
                            <?php get_std_details($std_id); ?>
                            <span style="font-size:18px; text-align:center; font-weight:bold; float:none; display:inline-block; text-align:center; width:100%;">Application for <?php echo $std_name; ?> Admission <?php echo $n_fin_from_to; ?></span>
                        <div class="frm_nos">
                    
                    <h4 style="font-style: italic; margin-top:5px; margin-bottom:5px; font-weight: bold; text-align:center; font-family: Verdana; font-size: 16px; color: blue;">Form No. :- <?php echo $application_no; ?></h4>
                    <p></p>
                    
                    </div>

                         </td>
                       </tr>
                           <tr>
                              
                              
                          
                               <td style=" float:left; width:100%; text-align:center;">
                        
                        <?php if(!empty($photo_with_parent)) { ?>
                        <img style="max-width:684px; margin-left:0px auto; float:none; display:inline-block; text-align:center; height:320px" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $photo_with_parent; ?>">
                        <?php } ?>
                    </td>
                    <td style=" float:left; width:20%;"></td>
                    <td>
                    
                    
                    </td>
</tr>
</tbody>
</table>
                    <div style="float:left; width:100%;">
                    <h4 style="font-style: italic;font-weight: bold; font-family: Verdana; font-size: 14px; color: blue;">Student Information</h4>
                    
                    </div>
                    <div>
                        <table class="table table-striped table-bordered dataTable no-footer" style="color: Black">
                            <tbody>
                                
                               

                                <tr style="font-size: small">
                                    <td>1.</td>
                                    <td style="font-weight:bold;">Student Name:</td>
                                    <td>
                                       <?php echo strtoupper($student_name); ?> 
                                    </td>
                                
                                    <td>2.</td>
                                    <td style="font-weight:bold;">Gender:</td>
                                    <td>
                                        <?php echo strtoupper($sex) ?>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>3.</td>
                                    <td>
                                        <span style="font-weight:bold;">Date Of Birth:</span></td>
                                    <td>
                                        <span><?php echo date('d M Y', strtotime($dob)); ?></span></td>
                                
                                    <td>4.</td>
                                    <td style="font-weight:bold;">Place of birth:</td>
                                    <td>
                                        <span><?php echo strtoupper($birth_place); ?> </span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>5.</td>
                                    <td style="font-weight:bold;">District:</td>
                                    <td>
                                        <span><?php echo strtoupper($birth_district); ?> </span>
                                    </td>
                                
                                    <td>6.</td>
                                    <td style="font-weight:bold;">State:</td>
                                    <td>
                                        <span><?php echo strtoupper($birth_state); ?> </span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>7.</td>
                                    <td style="font-weight:bold;">Religion:</td>
                                    <td>
                                        <span> <?php  get_religion_details($religion_id); echo strtoupper($religion_name); ?></span>
                                    </td>
                                
                                    <td>8.</td>
                                    <td style="font-weight:bold;">Caste:</td>
                                    <td>
                                        <span><?php get_caste_details($caste_id); echo strtoupper($caste_name); ?></span>
                                    </td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>9.</td>
                                    <td style="font-weight:bold;">Category:</td>
                                    <td>
                                        <span><?php  get_category_details($category_id); echo substr(strtoupper($category_name), 0, 60); ?> </span>
                                    </td>
                                   <td></td>
                                   <td style="font-weight:bold;"><?php
									      if($category_id == "10")
										  {
											  echo "Sibling's Class";
										  }
										?>  
								   </td>
                                   <td>
                                       <?php
									      if($category_id == "10")
										  {
											  get_std_details($sibling_std);
											  echo '<span style="color:#f00; font-size: 14px; font-weight: bold;"> '.strtoupper($std_name);
											  
											  get_section_details($sibling_section);
											  echo ' '.strtoupper($section_name).'</span>';
										  }
									   ?>
                                   </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div>
                    <h4 style="font-style: italic; font-weight: bold; font-family: Verdana; font-size: 14px; color: blue;" class="center">Parent Details </h4>
                        <table class="table table-striped table-bordered dataTable no-footer" style="color: Black">
                            <tbody>
                                
                               

                                <tr style="font-size: small">
                                    <td>10.</td>
                                    <td style="font-weight:bold;" width="160px">Father's Name:</td>
                                    <td>
                                        <span><?php echo strtoupper($father_name); ?></span></td>
                                
                                    <td>11.</td>
                                    <td style="font-weight:bold;" width="160px">Father's Qualification:</td>
                                    <td>
                                        <span><?php echo strtoupper($father_qualification); ?></span></td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>12.</td>
                                    <td style="font-weight:bold;">Father's Occupation:</td>
                                    <td>
                                        <span><?php echo strtoupper($father_occupation) ; ?></span></td>
                                
                                    <td>13.</td>
                                    <td style="width: 25%;font-weight:bold;">Father's Firm:</td>
                                    <td>
                                        <span><?php echo strtoupper($father_firm_name) ; ?></span></td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>14.</td>
                                    <td style=" font-size: small;font-weight:bold;"><span style="font-size: small">Father's Mobile No.:</span></td>
                                    <td>
                                        <span><?php echo $mobile_no ; ?></span></td>
                                     <td>15.</td>
                                
                                    <td style=" font-size: small;font-weight:bold;"><span style="font-size: small">Father's Email Id:</span></td>
                                    <td>
                                        <span><?php echo $email_id ; ?></span></td>
                                </tr>

                                <tr style="font-size: small">
                                    <td>16.</td>
                                    <td style="font-weight:bold;">Mother's Name:</td>
                                    <td>
                                        <span><?php echo strtoupper($mother_name) ; ?></span></td>
                                
                                    <td>17.</td>
                                    <td style="font-weight:bold;">Mother's Qualification:</td>
                                    <td>
                                        <span><?php echo strtoupper($mother_qualification) ; ?></span></td>
                                </tr>
                                
                                <tr style="font-size: small">
                                    <td>18.</td>
                                    <td style="font-weight:bold;">Mother's Occupation:</td>
                                    <td>
                                        <span><?php echo strtoupper($mother_occupation) ; ?></span></td>
                                
                                    <td>19.</td>
                                    <td style="font-weight:bold;">Mother's Firm:</td>
                                   <td>
                                        <span><?php echo strtoupper($mother_firm_name) ; ?></span></td>
                                </tr>                            


                                <tr style="font-size: small">
                                    <td>20.</td>
                                    <td style=" font-size: small;font-weight:bold;"><span style="font-size: small">Mother's Mobile No.:</span></td>
                                    <td>
                                        <span><?php echo $mother_mobile_no ; ?></span></td>
                                     <td>21.</td>
                                
                                    <td style=" font-size: small;font-weight:bold;"><span style="font-size: small">Mother's Email Id:</span></td>
                                    <td><span><?php echo $mother_email_id ; ?></span></td>
                                </tr>
                                
                                <tr style="vertical-align: top; font-size: small">
                                    <td>22.</td>
                                    <td>
                                        <span style="font-size: small;font-weight:bold;">Phone Res (P&T):</span>
                                    </td>
                                    <td>
                                        <span><?php echo $res_phone ; ?></span>
                                    </td>
                                </tr>
                                
                                <tr style="vertical-align: top; font-size: small">
                                    <td>23.</td>
                                    <td>
                                        <span style="font-size: small;font-weight:bold;">Phone Office (P&T):</span>
                                    </td>
                                    <td>
                                        <span><?php echo $office_phone; ?></span>
                                    </td>
                                </tr>
                                
                                <tr style="vertical-align: top; font-size: small">
                                    <td>24.</td>
                                    <td>
                                        <span style="font-size: small;font-weight:bold;">Residential Address:</span>
                                    </td>
                                    <td>
                                       <span><?php echo strtoupper($res_address); ?>, <?php echo strtoupper($res_district); ?>, <?php echo strtoupper($res_city); ?>, <?php echo strtoupper($res_state); ?> - <?php echo strtoupper($res_pincode); ?></span>
                                    </td>
                                
                                    <td>25.</td>
                                    <td>
                                        <span style="font-size: small;font-weight:bold;">Permanent Address:</span>
                                    </td>
                                    <td>
                                        <span><?php echo strtoupper($address); ?>, <?php echo strtoupper($district); ?>, <?php echo strtoupper($city); ?>, <?php echo strtoupper($state); ?> - <?php echo strtoupper($pincode); ?></span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
        
    </div>
    
    <div class="container" id="printpanel" style="float:left; width:210mm; height:297mm; background-color:#fff;">
          <?php if(!empty($document_file)) { ?>
               <img style="max-width:684px; margin-left:50px;" width="85%" src="<?php echo WB_UPLOAD_PICS_URL; ?>temp/<?php echo $document_file; ?>">
          <?php } ?>
    </div>

<?php 
    } 

}
?>

<?php 
get_blank_footer();
?>