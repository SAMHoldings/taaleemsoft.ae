<?php
get_blank_header();

if(isset($_REQUEST['appreq']))
{
	$fin_year = '';
	$category = '';
	$status = '';
	$index = 0;
	$app_id = $_REQUEST['appreq'];
}
else
{
	$fin_year = $_REQUEST['finyear'];
	
	$category = '';
	if(isset($_REQUEST['cat']))
	{
		$category = $_REQUEST['cat'];
	}
	
	$status = '';
	if(isset($_REQUEST['status']))
	{
		$status = $_REQUEST['status'];
	}
	
	$index = 0;
	if(isset($_REQUEST['index']))
	{
		$index = $_REQUEST['index'];
	}
	
	$app_id = '';
	if(isset($_SESSION['NewApplicaions'][$index])) {
	$app_id = $_SESSION['NewApplicaions'][$index];
	}

}

get_application_details($app_id);
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>

<script>
$(document).ready(function() {
	
$("#AppScrutiny").submit(function(e) {
	
		    var ResponsePanel = $('#response_txt'); // Get the ID of the result where we gonna display the results
		    ResponsePanel.html('<div class="progress progress-striped active"><div class="bar" style="width: 60%;"></div></div>');
			
			var url = "<?php echo WB_URL.'users/manageScrutiny/'; ?>"; // the script where you handle the form input.
			
			var formData = new FormData(this);
			/*$("#AppScrutiny").serialize()*/
			$.ajax({
				   type: "POST",
				   url: url,
				   data: formData, // serializes the form's elements.
				   success: function(data)
				   {
					   var res_txt = data.trim();
					   /*var result = res_txt.split('|');*/
					   if(res_txt == 'SUCCESS')
					   {
						   var url = '<?php echo WB_URL; ?>';
						    ResponsePanel.html('<div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4></div>');
							
					   }
					   else
					   {
							ResponsePanel.html(data);
					   }
				   }
				 });
		
			e.preventDefault(); // avoid to execute the actual submit of the form.
	});	
});
</script>

<?php if($action_type == 'view') { ?>
       
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/bootstrap.css">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/appstyle.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
<link href="<?php echo WB_STYLE_URL; ?>css/lightgallery.css" rel="stylesheet">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>

<form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageScrutiny/' ?>" id="AppScrutiny" name="basic_form">
        <?php  if(isset($_REQUEST['appreq'])) { ?>
            <input type="hidden" name="action" id="action" value="Reject_Application">
         <?php } else { ?>   
            <input type="hidden" name="action" id="action" value="Approve_Application">
         <?php } ?>
            <input type="hidden" name="finyear" id="finyear" value="<?php echo $fin_year; ?>">
            <input type="hidden" name="category" id="category" value="<?php echo $category; ?>">
            <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
            <input type="hidden" name="index" id="index" value="<?php echo $index; ?>">
            <input type="hidden" name="ApplID" id="ApplID" value="<?php echo $app_id; ?>">    
    <div class="header">
        <div class="container">
            <div class="col-md-12">
            	<img style="width:100px" src="<?php echo WB_STYLE_URL.'web/assets/images/'; ?>logo.png" alt="KPS logo" title="School logo" class="img-responsive">
            </div>
        </div>
    </div>
    <div id="response_txt"></div> 
    <div class="student-area">
    	<div class="col-md-8">
            <div class="student">
            	<h1 style="font-size:15px;">Preview Of Application Form
                  
                  <?php if($app_status == "A") { ?>
                     <span style="color:#0F0;">(Approved)</span>
                  <?php } else if($app_status == "H") {  ?>
                      <span style="color:#fdcc10;">(Hold)</span>
                  <?php }  else if($app_status == "R") { ?>
                      <span style="color:#F00;">(Rejected)</span>
                  <?php } ?>
                  
                </h1>
                
                <h2 style="margin-top:10px;"><span>Candidate Details : <?php echo $application_no; ?></span></h2>
                <div class="student-section">
                <div class="row">
                <div class="col-md-12">
                <p><strong>Name of Candidate</strong> <span1> <?php echo $student_name; ?></span1></p>
                </div>
                <div class="col-md-4">
                    <p><strong>Gender</strong> <span> <?php echo $sex; ?></span></p>
                    <p><strong>Date Of Birth</strong> <span>  <?php echo date('d M Y', strtotime($dob)); ?></span></p>
                    <p><strong>Place of Birth</strong> <span> <?php echo $birth_place; ?></span></p>
                </div>
                <div class="col-md-4">   
                    <p><strong>District</strong> <span> <?php echo $birth_district; ?></span></p>
                    <p><strong>State</strong> <span><?php echo $birth_state; ?></span></p>
                    <p><strong>Candidate's Aadhar</strong> <span> <?php echo $student_aadhar; ?></span></p>
                </div>
                
                <div class="col-md-4">    
                    <p><strong>Religion</strong> <span> 
					<?php 
					echo $religion_name;
					?>
                    </span></p>
                    
                    <p><strong>Caste</strong> <span>
                    <?php 
					echo $caste_name;
					?>
                    </span></p>
                    
                    <p><strong>Category</strong> <span>
                    <?php 
					echo $category_name;
					?>
                    </span></p>
                    
                    
                    <?php if($category_id == 10) { ?>
                     
                     <p><strong>Sibling's Details</strong> <span>
						<?php 
                         echo $sibling_name;
						
						 get_std_details($sibling_std);
                         echo $std_name; 
						 
						 get_section_details($sibling_section);
                         echo ' '.$section_name; 
                        ?>
                        </span></p>
                   <?php } ?>
                                     
                        <?php if($category_id == 7) { ?>       
                        <p><strong>Name of Alumni</strong> <span>
						<?php 
                         echo $staff_name;
                        ?>
                        </span></p>
                        
                        <p><strong>LAA Membership No.</strong> <span>
						<?php 
                         echo $uan_no;
                        ?>
                        </span></p>
                        <?php } ?>
                        
                        
                        <?php if($category_id == 12) { ?>       
                        <p><strong>Name of Staff</strong> <span>
						<?php 
                         echo $staff_name;
                        ?>
                        </span></p>
                        
                        <p><strong>UAN No.</strong> <span>
						<?php 
                         echo $uan_no;
                        ?>
                        </span></p>
                        <?php } ?>
                        
                   
                </div>
                 <?php if($tatasteel_emp == 'Y') { ?>
                 <div class="col-md-12">   
                 <p style="color:#f00"><strong>TATA STEEL Employee's Details</strong></p>
                </div>     
                <div class="col-md-4">   
                    <p><strong>Personal No.</strong> <span> <?php echo $t_personal_no; ?></span></p>
                 </div>
                <div class="col-md-4">   
                    <p><strong>Mobile No.</strong> <span><?php echo $t_mobile_no; ?></span></p>
                </div>
                <div class="col-md-4">   
                    <p><strong>Dept. No.</strong> <span> <?php echo $t_dept_no; ?></span></p>
                </div>
                <div class="col-md-4">   
                    <p><strong>Medical No.</strong> <span> <?php echo $t_medical_no; ?></span></p>
                </div>
                 <?php } else { ?>
                  <div class="col-md-12">   
                 <p style="color:#f00"><strong>TATA STEEL Employee: </strong> No</p>
                </div>
                 <?php } ?>
                 
                 <?php if($sibling_studying == 'Y') { ?>
                 <div class="col-md-12">   
                 <p style="color:#f00"><strong>Sibling's Details</strong></p>
                </div>     
                <div class="col-md-4">   
                    <p><strong>Reg. No.</strong> <span> <?php echo $sibling_regno; ?></span></p>
                 </div>
                <div class="col-md-4">   
                    <p><strong>Sibling's Name</strong> <span><?php echo $sibling_name; ?></span></p>
                </div>
                <div class="col-md-4">   
                    <p><strong>Class</strong> <span> <?php get_std_details($sibling_std); echo $std_name;  get_section_details($sibling_section); echo ' '.$section_name; ?></span></p>
                </div>
               
                  <?php } else { ?>
                  <div class="col-md-12">   
                 <p style="color:#f00"><strong>Siblings: </strong> No</p>
                </div>
                 <?php } ?>
                 
                 
                </div>
                </div>
                
                <h2><span>Parent Details</span></h2>
                <div class="student-section">
                <div class="row">
                <div class="col-md-12">
                <p><strong>Father's Name</strong> <span1> <?php echo $father_name; ?></span1></p>
                </div>
                <div class="col-md-4">
                    <p><strong>Father's Qualification:</strong> <span><?php echo $father_qualification; ?></span></p>
                </div>
                <div class="col-md-4">    
                    <p><strong>Father's Occupation:</strong> <span><?php echo $father_occupation; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Father's Firm:</strong> <span><?php echo $father_firm_name; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Father's Designation:</strong> <span><?php echo $father_designation; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Father's Annual Income:</strong> <span><?php echo $father_income; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Father's Mobile No.:</strong> <span><?php echo $mobile_no; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Father's Email Id:</strong> <span><?php echo $email_id; ?></span></p>
                 </div> 
                 
                <div class="col-md-12">
                <p><strong>Mother's Name</strong> <span1> <?php echo $mother_name; ?></span1></p>
                </div>
                
                <div class="col-md-4">
                    <p><strong>Mother's Qualification:</strong> <span><?php echo $mother_qualification; ?></span></p>
                </div>
                
                <div class="col-md-4">    
                    <p><strong>Mother's Occupation:</strong> <span><?php echo $mother_occupation; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Mother's Firm:</strong> <span><?php echo $mother_firm_name; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Mother's Designation:</strong> <span><?php echo $mother_designation; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Mother's Annual Income:</strong> <span><?php echo $mother_income; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Mother's Mobile No.:</strong> <span><?php echo $mother_mobile_no; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Mother's Email Id:</strong> <span><?php echo $mother_email_id; ?></span></p>
                 </div>
                
                 <div class="col-md-12">  
                    <p><strong>Residential Address</strong> <span><?php echo $res_address; ?>, <?php echo $res_district; ?>, <?php echo $res_city; ?>, <?php echo $res_state; ?> - <?php echo $res_pincode; ?></p>
                    <p><strong>Permanent Address</strong> <span><?php echo $address; ?>, <?php echo $district; ?>, <?php echo $city; ?>, <?php echo $state; ?> - <?php echo $pincode; ?></p>
                </div>
                
                 <?php if($g_local_grd == 'Y') { ?>
                <div class="col-md-12">
                <p><strong style="color:#f00">Guardian's Name</strong> <span1> <?php echo $g_f_name; ?> <?php echo $g_m_name; ?> <?php echo $g_l_name; ?></span1></p>
                </div>
                <div class="col-md-4">
                    <p><strong>Relationship with the candidate:</strong> <span><?php echo $g_relation_w_cand; ?></span></p>
                </div>
                <div class="col-md-4">    
                    <p><strong>Guardian's Occupation:</strong> <span><?php echo $g_occupation; ?></span></p>
                 </div> 
                
                 
                 <div class="col-md-4">    
                    <p><strong>Guardian's Designation:</strong> <span><?php echo $g_designation; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Guardian's Annual Income:</strong> <span><?php echo $g_annual_income; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Guardian's Mobile No.:</strong> <span><?php echo $g_mobile_no; ?></span></p>
                 </div> 
                 
                 <div class="col-md-4">    
                    <p><strong>Guardian's Email Id:</strong> <span><?php echo $g_email_id; ?></span></p>
                 </div> 
                <?php } ?>
                
                </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
        	<div class="student height">
            	<h1 style="font-size:18px;">Candidate Documents</h1>
                <div class="document">
                <div class="demo-gallery">
            <ul id="lightgallery" class="list-unstyled row">
             <?php
			 if(!empty($photo)) {
				 ?>
                <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$photo; ?>" data-sub-html="">
                <h2><span>Student Photo</span></h2>
                    <a href="">
						<img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$photo; ?>" alt="">
                    </a>
                </li>
			<?php
             }
            ?>
            
			<?php
             if(!empty($photo_with_parent)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$photo_with_parent; ?>" data-sub-html="">
            <h2><span>Photo With Parent</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$photo_with_parent; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
            
            <?php
             if(!empty($document_file)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$document_file; ?>" data-sub-html="">
            <h2><span>Birth Certificate</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$document_file; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
            
            <?php
             if(!empty($religion_image)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$religion_image; ?>" data-sub-html="">
            <h2><span>Baptism Certificate</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$religion_image; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
            
            <?php
             if(!empty($caste_image)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$caste_image; ?>" data-sub-html="">
            <h2><span>Caste Certificate</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$caste_image; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
            
            <?php
             if(!empty($category_image)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$category_image; ?>" data-sub-html="">
            <h2><span>Category Certificate</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$category_image; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
            
            <?php
             if(!empty($alumni_image)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$alumni_image; ?>" data-sub-html="">
            <h2><span>Alumni Registration</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$alumni_image; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
            
             <?php
             if(!empty($tc_image)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$tc_image; ?>" data-sub-html="">
            <h2><span>T C</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$tc_image; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
            
            <?php
             if(!empty($rc_image)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$rc_image; ?>" data-sub-html="">
            <h2><span>Report Card</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$rc_image; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
            
            <?php
             if(!empty($aadhar_image)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$aadhar_image; ?>" data-sub-html="">
            <h2><span>Aadhar Card</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$aadhar_image; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
            
            <?php
             if(!empty($tatasteel_image)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$tatasteel_image; ?>" data-sub-html="">
            <h2><span>TATA STEEL Medical Book First Page</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$tatasteel_image; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
            
            
            <?php
             if(!empty($sibling_image)) {
            ?>
            <li class="col-xs-6 col-sm-4 col-md-3" data-responsive="img/student.jpg 375, img/student.jpg 480, img/student.jpg 800" data-src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$sibling_image; ?>" data-sub-html="">
            <h2><span>Sibling's school diary</span></h2>
                <a href="">
                    
                         <img class="img-responsive" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$sibling_image; ?>" alt="">
                         
                </a>
            </li>
            <?php
             }
            ?>
             
            </ul>
        </div>
                
            </div>
        </div>
        </div>
    </div>
    
    <?php if(!isset($_REQUEST['appreq'])) { ?>
    <div class="footer">

    <button type="submit" name="approve" class="green">Approve / Next</button>
    <button type="submit" name="hold" class="yellow">Hold</button>
    <button type="submit" name="reject" class="red">Reject</button>
    </div>
    <?php } else { ?>
      <div class="footer">
        <button type="submit" name="reject" class="red">Reject</button>
      </div>   
    <?php } ?>
    
   
   </form>
    
    
    <script type="text/javascript">
        $(document).ready(function(){
            $('#lightgallery').lightGallery();
        });
        </script>
        <script src="https://cdn.jsdelivr.net/picturefill/2.3.1/picturefill.min.js"></script>
        <script src="<?php echo WB_STYLE_URL; ?>js/lightgallery-all.min.js"></script>
        <script src="<?php echo WB_STYLE_URL; ?>js/jquery.mousewheel.min.js"></script>

<?php } ?>


<?php 
get_blank_footer();
?>