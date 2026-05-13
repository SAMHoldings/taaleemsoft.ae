<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='application' && $action_type !=='step1' && $action_type !=='step2' && $action_type !=='step3'  && $action_type !=='step4' && $action_type !=='step5' && $action_type !=='step6'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
$applink_id = "";
if(isset($_REQUEST['applnk']))
{
	$applink_id = $_REQUEST['applnk'];
}
if($action_type == 'step2')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header ('location:'.WB_URL.'index'.'');
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step3')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step4')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_father_name']) || empty($_SESSION['a_father_name']))
	{
		$_SESSION['err'] = "Please fill parent details.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step5')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_father_name']) || empty($_SESSION['a_father_name']))
	{
		$_SESSION['err'] = "Please fill parent details.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_ImageStr']) || empty($_SESSION['a_ImageStr']))
	{
		$_SESSION['err'] = "Please upload images and files.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step4&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step6')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_father_name']) || empty($_SESSION['a_father_name']))
	{
		$_SESSION['err'] = "Please fill parent details.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_ImageStr']) || empty($_SESSION['a_ImageStr']))
	{
		$_SESSION['err'] = "Please upload images and files.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step4&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['new_appl_id']) || empty($_SESSION['new_appl_id']))
	{
		$_SESSION['err'] = "Please fill the details.";
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
}
check_active_application_link($applink_id);
if (empty($applink_id) || empty($recv_applink_id)){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
get_application_link_details($applink_id);
get_view_header();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>

<script>

$(document).ready(function() {
	$("#std").change(function() {
		
		
        var std_id = $(this).val();
		
		var divResult = $('#div_section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
     });
	 
	 $("#stdsearch").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_sectionsearch'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section_rpt&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
     });
		
	  
		$(".otherimg1").change(function(e){
			var fileName = e.target.files[0].name;
			$(this).attr('name', 'document[]');
		    var thisclone = $(this).clone();
			var file = e.target.files[0];
			
		   $('#mult_cert').append('[replace1]');
           $('#mult_cert').append(thisclone);
		   $('#mult_cert').append(''+fileName+' <a style="color:#f00;" href="#" class="remove_field">Remove</a>');
		  
		   $('#mult_cert').html().replace("[replace1]", "<div>"); 
		   
		    var replaced = $("#mult_cert").html().replace('[replace1]','<div>');
            $("#mult_cert").html(replaced);
		   
		});
		
		$("#mult_cert").on("click",".remove_field", function(e){ //user click on remove text
           e.preventDefault(); $(this).parent('<div style="float: left; margin-left: 0px;">').remove(); x--;
        });
		
		
	$("#same_as").change(function() {
		
        var res_address = $('#res_address').val();
		if ($('#same_as').is(':checked')) {
			$('#address').val(res_address);
		}
     });
		
});

function preview_student_image() 
{
	 var total_file=document.getElementById("photo").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#student_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}

function preview_parent_image() 
{
	 var total_file=document.getElementById("photoparent").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#parent_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}

function preview_birth_image() 
{
	 var total_file=document.getElementById("documentfile").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#birth_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}

function preview_caste_image() 
{
	 var total_file=document.getElementById("casteimage").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#caste_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}

function preview_category_image() 
{
	 var total_file=document.getElementById("categoryimage").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#category_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}

</script>

<style>
body{
  background:#e9e9e9;
}
/* Form Module */
.form-module {
  position: relative;
  background: #ffffff;
  max-width: 420px;
  float:none;
  display:inline-block;
  width: 100%;
  border-top: 5px solid #33b5e5;
  -webkit-box-shadow: 0 1px 6px 0 rgba(0, 0, 0, 0.12), 0 1px 6px 0 rgba(0, 0, 0, 0.12);
    box-shadow: 0 1px 6px 0 rgba(0, 0, 0, 0.12), 0 1px 6px 0 rgba(0, 0, 0, 0.12);
  margin: 0 auto;
}
.form-module .form {
  padding: 40px 40px 10px 40px;
  float:left;
  width:100%;
  text-align:left;
}
.form-module .form:nth-child(2) {
  display: block;
}
.form-module h2 {
  margin: 0 0 20px;
  color: #33b5e5;
  font-size: 18px;
  font-weight: 400;
  line-height: 1;

}
.form-module input {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: 8px 0 20px 0px;
  float:left;
  padding: 10px 15px;
  border-radius: 0px 3px 3px 0px;
  box-sizing: border-box;
  font-wieght: 400;
  -webkit-transition: 0.3s ease;
  transition: 0.3s ease;
}
.form-module select{
  width:100%;
  border: 1px solid #d9d9d9 !important;
  padding: 8px 5px !important;
  box-sizing: border-box;
  font-wieght: 400;
  -webkit-transition: 0.3s ease;
  transition: 0.3s ease;
}
.form-module input:focus {
  border: 1px solid #33b5e5;
  color: #333333;
}
.form-module .submit{
  cursor: pointer !important;
  background: #33b5e5 !important;
  width: 100% !important;
  border: 0;
  font: 13.3333px Arial !important;
  text-transform:none !important;
  padding: 10px 15px !important;
  color: #ffffff !important;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}
.form-module button:hover {
  background: #178ab4 !important;
}
.form-module .cta {
  background: #f2f2f2;
  width: 100%;
  padding: 15px 40px;
  box-sizing: border-box;
  color: #666666;
  font-size: 12px;
  text-align: center;
  float:left;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}
.form-module .cta:hover {
  background: #178ab4 ;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}

.form-module .cta:hover a{
  color:#fff;
}
.form-module .cta a {
  color: #333333;
  text-decoration: none;
}
.row{
display:block;
}
.form-module span {
  background-color: #e9e9e9;
  border-radius: 3px 0px 0px 3px;
  border-right: 3px solid #d5d5d5;
  color: #36b5e4;;
  display: block;
  float: left;
  line-height: 40px;
  text-align: center;
  width: 15%;
  height: 40.5px;
}
@media (max-width: 992px) {
.col-md-12{
float:left;
width:100%;
padding:0px;
}
.col-md-3{
float:left;
width:100%;
padding:0px;
}
.col-md-4{
float:left;
width:100%;
padding:0px;
}
.col-md-5{
float:left;
width:100%;
padding:0px;
}
}
</style>

<style>
.bs-wizard
{
	float:left;
	width:100%;
	margin-top: 0px;
}

.col-xs-3
{
	width:15%;
}

.page-middle
{
	margin-top:15px;
	margin-bottom:25px;
}

h5
{
	color: #ff7d03;
    font-size: 15px;
    font-family: Verdana, Geneva, sans-serif;
    text-align: center;
}

input[placeholder], [placeholder], *[placeholder] {
    color: #000 !important;
}

.controls-row input {
    border: 1px solid #69adda;
}

.controls-row textarea {
    border: 1px solid #69adda;
}

.required
{
	color:#F00;
}

.borderbox
{
	background: #fff; 
    padding-top: 12px;
    margin-bottom: 10px;
    background-color: #f1f1f1;
    box-shadow: 0 2px 4px 0 rgba(0,0,0,0.16),0 2px 10px 0 rgba(0,0,0,0.12)!important;
}
</style>

<section class="page-container cf">
       
        <div class="container">
        <h5></h5>
        </div>
        
        <?php if($action_type == 'application') { ?>
        
            
      <div class="container">
         <div class="middle">
            <div class="col-md-12">
                        <div class="row">
          
                     <div class="col-md-6">
               
                            <?php
							   get_fin_year();
							   get_application_no($fin_year);
							?>
                             
                                <div class="plogin">
                                <div class="module form-module">
                                <div class="form">
                                <h2>New Candidate Registration</h2>
                                <?php /*?><h5><?php echo $link_title; ?></h5><?php */?>
                                <form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id; ?>">
                                
                                <div class="row">
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step1 : Accept Terms and Conditions</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step2 : Fill the Student Details</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step3 : Fill the Parent Details</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step4 : Upload Photo</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step5 : Preview the Details</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step6 : Pay the Application Fee</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step7 : Print Confirmation Page</div></p>
                                <p><div class="col-md-12">
                                
                                <input type="submit" value="Apply for 2018" class="submit">
                                
                                </div></p>
                                </div>
                                </form>
                                </div>
                                
                                </div>
                                </div>
						</div>
                        
                        <div class="col-md-6">
               
                            <?php
							   get_fin_year();
							   get_application_no($fin_year);
							?>
                          
                                <div class="plogin">
                                <div class="module form-module">
                                <div class="form">
                                <h2>Admission</h2>
                                <form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/manageApplication/' ?>" onsubmit="return validateForm();">
                                <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                                <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                                
                                <input type="hidden" name="action" value="Applicationlogin">
                                <div class="row">
                                <p><div class="col-md-12"><span><i class="fa fa-user"></i></span><input required type="text" name="AppNo" placeholder="Form No."></div></p>
                                <p><div class="col-md-12"><span><i class="fa fa-lock"></i></span><input required type="text" name="MobileNo" placeholder="Mobile No."></div></p>
                                
                                <p><div class="col-md-12">
                                
                                <input type="submit" value="LOGIN" class="submit">
                                
                                </div></p>
                                </div>
                                </form>
                                </div>
                                
                                </div>
                                </div>
						</div>
                        
                        
                    </div>
                </div>
            </div>
        </div>
         <?php } ?>
        
        <?php if($action_type == 'step1') { ?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step active">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms and Conditions</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="container">
                <div class="middle">
                    <div class="col-md-12">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							   get_fin_year();
							   get_application_no($fin_year);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Application_Terms">
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                             
                              
                              <div class="controls-row">
                                   <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                   
                                   <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum. Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
                                   
                                   
                                  
                              </div>
                              
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    <input type="submit" value="Accept" class="btn btn-blue" name="acceptval">
                                    <input type="submit" value="Cancel" class="btn btn-red" name="cancelval" style="margin-left:10px;">
                                  </div>
                              </div> 
                            </form>
                         
                </div>
              
         
          
						</div>
                    </div>
                </div>
            </div>
        </div>
         <?php } ?>
        
        <?php if($action_type == 'step2') { ?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step complete">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms and Conditions</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							   get_fin_year();
							   get_application_no($fin_year);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_Student">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                              
                              <div class="controls-row" style="display:none;">
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Application No.</label>
                                       <div class="controls">
                                       <input type="text" placeholder="" class="span6 m-wrap" name="application_no" value="<?php echo $new_application_no; ?>" readonly="readonly">
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Student Name <span class="required">*</span></label>
                                       <div class="controls">
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_name'])) { echo $_SESSION['a_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Gender <span class="required">*</span></label>
                                       <div class="controls">
                                           <label class="control-radio">
                                              <input type="radio" required name="sex" value="Boy" <?php if(isset($_SESSION['a_sex']) && !empty($_SESSION['a_sex'])) { if($_SESSION['a_sex'] == 'Boy') { echo 'checked="checked"'; }  } ?>    />
                                              Boy
                                            </label>
                                            <label class="control-radio">
                                            <input type="radio" required name="sex" value="Girl" <?php if(isset($_SESSION['a_sex'])) { if($_SESSION['a_sex'] == 'Girl') { echo 'checked="checked"'; }  } ?> />
                                              Girl
                                            </label>
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">DOB <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text"  style="width:260px; text-transform:uppercase" data-date="01-01-<?php echo date('Y', strtotime('-4 years')); ?>" data-date-format="dd-mm-yyyy" value="<?php if(isset($_SESSION['a_dob']) && !empty($_SESSION['a_dob'])) { echo date('d-m-Y', strtotime($_SESSION['a_dob'])); } else { echo '01-01-'.date('Y', strtotime('-4 years')); } ?>" class="datepicker span5" name="dob">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Place of birth <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="birth_place" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_birth_place'])) { echo $_SESSION['a_birth_place']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">District <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="district" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_district'])) { echo $_SESSION['a_district']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">State <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="state" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_state']) && !empty($_SESSION['a_state'])) { echo $_SESSION['a_state']; } else { echo 'Jharkhand'; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Religion <span class="required">*</span></label>
                                       <div class="controls">
                                         <select name="religion" required style="width:260px; text-transform:uppercase">
                                            <?php
                                              get_religion();
                                              while($row_religion = mysqli_fetch_array($getreligion)) {
                                            ?>
                                             <option value="<?php echo $row_religion['id'] ?>" <?php if(isset($_SESSION['a_religion'])) { if($_SESSION['a_religion'] == $row_religion['id']) { echo 'selected="selected"'; }  } ?> ><?php echo $row_religion['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Caste <span class="required">*</span></label>
                                       <div class="controls">
                                          <select name="caste" required style="width:260px; text-transform:uppercase">
                                            <?php
                                              get_caste();
                                              while($row_caste = mysqli_fetch_array($getcaste)) {
                                            ?>
                                             <option value="<?php echo $row_caste['id'] ?>" <?php if(isset($_SESSION['a_caste'])) { if($_SESSION['a_caste'] == $row_caste['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_caste['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       </div>     
                                   </div>
                              </div>
                              
                              
                              <div class="controls-row">
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Category <span class="required">*</span></label>
                                       <div class="controls">
                                        <select name="category" required style="width:260px; text-transform:uppercase">
                                            <?php
                                              get_category();
                                              while($row_category = mysqli_fetch_array($getcategory)) {
                                            ?>
                                             <option value="<?php echo $row_category['id'] ?>" <?php if(isset($_SESSION['a_category'])) { if($_SESSION['a_category'] == $row_category['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_category['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       </div>
                                   </div>
                                  
                              </div>
                              
                              
                              
                              <div class="controls-row">
                                  <div class="form-actions">
                                    <input type="submit" value="Next" class="btn btn-blue" style="width:110px; margin-right:25px;">
                                    <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a>
                                    
                                  </div>
                              </div> 
                            </form>
                         
                </div>
              
         
          
						</div>
                    </div>
                </div>
            </div>
        </div>
         <?php } ?>
         
         
         <?php if($action_type == 'step3') { ?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step complete">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms and Conditions</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							   get_fin_year();
							   get_application_no($fin_year);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_Parent">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father Name <span class="required">*</span></label>
                                       <div class="controls">
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_name" required style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_name'])) { echo $_SESSION['a_father_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Qualification</label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="father_qualification" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_qualification'])) { echo $_SESSION['a_father_qualification']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father Occupation</label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="father_occupation" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_occupation'])) { echo $_SESSION['a_father_occupation']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Firm Name</label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="father_firm_name" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_firm_name'])) { echo $_SESSION['a_father_firm_name']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother Name <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="mother_name" required style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_name'])) { echo $_SESSION['a_mother_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Qualification</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="mother_qualification" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_qualification'])) { echo $_SESSION['a_mother_qualification']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother Occupation</label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="mother_occupation" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_occupation'])) { echo $_SESSION['a_mother_occupation']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Firm Name</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="mother_firm_name" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_firm_name'])) { echo $_SESSION['a_mother_firm_name']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Residential Address<span class="required">*</span></label>
                                       <div class="controls">
                                         <textarea class="span6" name="res_address" id="res_address" style="width:340px; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_res_address'])) { echo $_SESSION['a_res_address']; } ?></textarea>
                                       </div>
                                   </div>
                                   
                                   <input type="checkbox" name="same_as" id="same_as" value="eql" />Same as Residential Address
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Permanent Address<span class="required">*</span>
                                       
                                       </label>
                                       <div class="controls">
                                         <textarea class="span6" name="address" id="address" style="width:340px; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_address'])) { echo $_SESSION['a_address']; } ?></textarea>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="full-row">
                                       
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Phone : Res (P&T)</label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="res_phone" value="<?php if(isset($_SESSION['a_res_phone'])) { echo $_SESSION['a_res_phone']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row" style="display:none">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Tisco</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="res_tisco" style="width:300px;" value="<?php if(isset($_SESSION['a_res_tisco'])) { echo $_SESSION['a_res_tisco']; } ?>">
                                       </div>     
                                   </div>
                                   
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Office (P&T)</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="office_phone" value="<?php if(isset($_SESSION['a_office_phone'])) { echo $_SESSION['a_office_phone']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row" style="display:none">
                                   <div class="half-row">
                                       
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Tisco</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="office_tisco" style="width:300px;" value="<?php if(isset($_SESSION['a_office_tisco'])) { echo $_SESSION['a_office_tisco']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mobile No. <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no" pattern="[0-9]{10}" style="margin-right:5px;" required value="<?php if(isset($_SESSION['a_mobile_no'])) { echo $_SESSION['a_mobile_no']; } ?>"><span class="help-inline">Mobile no. must be 10 digit</span>
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Email Id <span class="required">*</span></label>
                                       <div class="controls">
                                          <input type="email" placeholder="" class="span6 m-wrap" name="email_id" required style="width:340px;" value="<?php if(isset($_SESSION['a_email_id'])) { echo $_SESSION['a_email_id']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                  <div class="form-actions">
                                    <input type="submit" value="Next" class="btn btn-blue" style="width:110px; margin-right:25px;">
                                    
                                    <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a>
                                  </div>
                              </div> 
                            </form>
                         
                </div>
              
         
          
						</div>
                    </div>
                </div>
            </div>
        </div>
         <?php } ?>
         
         <?php if($action_type == 'step4') { ?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step complete">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms and Conditions</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							   get_fin_year();
							   get_application_no($fin_year);
							?>
                          <p style="font-family: Arial, Helvetica, sans-serif;
    font-size: 13px;
    margin: 0px auto;
    text-align: center;
    color: #ff7d03;
    font-weight: bold;
    margin-bottom: 10px;" >The Image Size should be less than 500 KB</p>
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_File">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Student Photo <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="photo" id="photo" onchange="preview_student_image();" <?php if(!isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) { echo 'required'; } ?>  />
                                         <div id="student_image_preview">
                                           <?php
										     if(isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Photo With Parent <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="photoparent" id="photoparent" onchange="preview_parent_image();" <?php if(!isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStrParent'])) { echo 'required'; } ?> />
                                         <div id="parent_image_preview">
                                            <?php
										     if(isset($_SESSION['a_ImageStrParent']) && !empty($_SESSION['a_ImageStrParent'])) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStrParent']; ?>" alt="">
                                                 <?php
											 }
										    ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Birth Certificate <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="documents" id="documentfile" onchange="preview_birth_image();" <?php if(!isset($_SESSION['a_documentStr']) && !empty($_SESSION['a_documentStr'])) { echo 'required'; } ?>  />
                                         <div id="birth_image_preview">
                                           <?php
										     if(isset($_SESSION['a_documentStr']) && !empty($_SESSION['a_documentStr'])) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_documentStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                       
                                       
                                   </div>
                              </div>
                              
                              <!--<div class="controls controls-row" id="mult_cert" style="margin-left: 0px; float: right; width: 355px;">
                                      
                              </div>-->
                              
                              <div class="controls-row">
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;"">Caste Certificate</label>
                                       <div class="controls">
                                       <span style="color:#ff7d03">Document for Caste (Not required for General)</span>
                                         <input type="file" class="span6" name="casteimage" id="casteimage" onchange="preview_caste_image();" />
                                         <div id="caste_image_preview">
                                            <?php
										     if(isset($_SESSION['a_casteImageStr']) && !empty($_SESSION['a_casteImageStr'])) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_casteImageStr']; ?>" alt="">
                                                 <?php
											 }
										    ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;"">Category Certificate</label>
                                       <div class="controls">
                                        <span style="color:#ff7d03">Document for Category (Not required for General)</span>
                                         <input type="file" class="span6" name="categoryimage" id="categoryimage" onchange="preview_category_image();" />
                                         <div id="category_image_preview">
                                            <?php
										     if(isset($_SESSION['a_categoryImageStr']) && !empty($_SESSION['a_categoryImageStr'])) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_categoryImageStr']; ?>" alt="">
                                                 <?php
											 }
										    ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                  <div class="form-actions">
                                   
                                    <input type="submit" value="Next" class="btn btn-blue" style="width:110px; margin-right:25px;">
                                    
                                    <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a>
                                    
                                  </div>
                              </div> 
                            </form>
                         
                </div>
              
         
          
						</div>
                    </div>
                </div>
            </div>
        </div>
         <?php } ?>
         
         
         <?php if($action_type == 'step5') { 
		 
		 //get_application_details($_SESSION['new_appl_id']);
		 ?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step complete">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms and Conditions</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="container">
                <div class="middle">
                    <div class="col-md-12">
                       <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form">
                           
                          <?php if(isset($_SESSION['update_appl_id']) && !empty($_SESSION['update_appl_id'])) { 
                                     if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') { ?>
                                         <input type="hidden" name="action" value="Application_Preview">
                                     <?php } else {  ?>
                                       <input type="hidden" name="action" value="Edit_Application">
                                     <?php } ?>
                          <?php } else { ?>  
                             <input type="hidden" name="action" value="Add_Application">
                          <?php } ?>
                            
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                       
                                <table class="preview">
                                     <tr>
                                      <th colspan="2">
                                          Preview
                                          
                                          
                                      </th>
                                      
                                     </tr>
                                     
                                     <?php 
                                          if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') {  ?>
                                          
                                           <tr>
                                             <td colspan="2" style="background:#0F0;">
                                                  <p style="margin-bottom:0px; color:#2d1717">Payment Paid</p>
                                             </td>
                                          </tr>   
                                            
                                     <?php } else { ?>
                                     
                                          <tr>
                                             <td colspan="2" style="background:#c30404;">
                                                  <p style="margin-bottom:0px; color:#e0e0e0">Payment Due</p>
                                             </td>
                                          </tr> 
                                     
                                     <?php } ?>
                                     
                                     <tr>
                                       <td>
                                          Student Photo : 
                                           <?php
										     if(isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) {
												 ?>
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                       <td>
                                         Photo With Parent : 
                                           <?php
										     if(isset($_SESSION['a_ImageStrParent']) && !empty($_SESSION['a_ImageStrParent'])) {
												 ?>
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStrParent']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                     </tr>
                                     
                                     <tr>
                                       <td>
                                          Birth Certificate : 
                                           <?php
										     if(isset($_SESSION['a_documentStr']) && !empty($_SESSION['a_documentStr'])) {
												 ?>
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_documentStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                       <td>
                                         
                                           <?php
										     if(isset($_SESSION['a_casteImageStr']) && !empty($_SESSION['a_casteImageStr'])) {
												 ?>
                                                 Caste Certificate : 
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_casteImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                     </tr>
                                     
                                     
                                     <tr>
                                       <td colspan="2">
                                          
                                           <?php
										     if(isset($_SESSION['a_categoryImageStr']) && !empty($_SESSION['a_categoryImageStr'])) {
												 ?>
                                                 Category Certificate : 
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_categoryImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Student Name : </span> <?php echo $_SESSION['a_name']; ?></td>
                                         <td><span>Gender : </span> <?php echo $_SESSION['a_sex']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>D.O.B : </span> <?php echo date('d M Y', strtotime($_SESSION['a_dob'])); ?></td>
                                         <td class="alt"><span>Place of birth : </span> <?php echo $_SESSION['a_birth_place']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>District : </span> <?php echo $_SESSION['a_district']; ?></td>
                                         <td><span>State : </span> <?php echo $_SESSION['a_state']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>Religion : </span> <?php  get_religion_details($_SESSION['a_religion']); echo $religion_name; ?></td>
                                         <td class="alt"><span>Caste : </span> <?php get_caste_details($_SESSION['a_caste']); echo $caste_name; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Category : </span> <?php  get_category_details($_SESSION['a_category']); echo $category_name; ?></td>
                                         <td></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>Father Name : </span> <?php echo $_SESSION['a_father_name']; ?></td>
                                         <td class="alt"><span><span>Father Qualification : </span><?php echo $_SESSION['a_father_qualification']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Father Occupation : </span> <?php echo $_SESSION['a_father_occupation']; ?></td>
                                         <td><span><span>Father Firm : </span><?php echo $_SESSION['a_father_firm_name']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>Mother Name : </span> <?php echo $_SESSION['a_mother_name']; ?></td>
                                         <td class="alt"><span><span>Mother Qualification : </span><?php echo $_SESSION['a_mother_qualification']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Mother Occupation : </span> <?php echo $_SESSION['a_mother_occupation']; ?></td>
                                         <td><span><span>Mother Firm : </span><?php echo $_SESSION['a_mother_firm_name']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt" colspan="2"><span>Residential Address : </span> <?php echo $_SESSION['a_res_address']; ?></td>
                                         
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Permanent Address : </span> <?php echo $_SESSION['a_address']; ?></td>
                                         
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>Phone : Res (P&T) : </span> <?php echo $_SESSION['a_res_phone']; ?></td>
                                         <td class="alt"><span>Office (P&T) : </span> <?php echo $_SESSION['a_office_phone']; ?></td>
                                     </tr>
                                     
                                   
                                     <?php /*?><tr> 
                                         <td class="alt"><span>Phone : Res (P&T) : </span> <?php echo $_SESSION['a_res_phone']; ?></td>
                                         <td class="alt"><span><span>Tisco : </span><?php echo $_SESSION['a_res_tisco']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Office (P&T) : </span> <?php echo $_SESSION['a_office_phone']; ?></td>
                                         <td><span>Tisco : </span> <?php echo $_SESSION['a_office_tisco']; ?></td>
                                     </tr><?php */?>
                                     
                                     <tr> 
                                         <td><span>Mobile No. : </span> <?php echo $_SESSION['a_mobile_no']; ?></td>
                                         <td><span>Email Id : </span> <?php echo $_SESSION['a_email_id']; ?></td>
                                     </tr>
                                     
                                     
                                </table>
                           <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    
                                    <?php if(isset($_SESSION['update_appl_id']) && !empty($_SESSION['update_appl_id'])) { 
									
										 if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') { ?>
										      <input type="submit" value="Print" name="acceptval" class="btn btn-blue" style="width:110px; margin-right:25px;">
										 <?php } else {  ?>
                                               <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-blue" style="width:153px; margin-right:25px;">
                                               <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
                                         <?php } ?>   
                                         
                                   <?php } else { ?>         
                                      <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-blue" style="width:153px; margin-right:25px;">
                                      <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
                                   <?php } ?>
                                    
                                    
                                    
                                  </div>
                              </div> 
                            </form>
						
                    
                </div>
            </div>
        </div>
         <?php } ?>
         
         <?php if($action_type == 'step6') { ?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step complete">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms and Conditions</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="container">
                <div class="middle">
                    <div class="col-md-12">
                    <?php
					  //get_application_details($_SESSION['new_appl_id']);
					  
					  //$ref_no = $_SESSION['new_appl_id'];
					  
					  $idr = '1234';
					  $ref_no = md5(uniqid($idr, true));
					?>
                    
                    <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_Payment">
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                                <table class="preview">
                                     <tr>
                                      <th colspan="2">
                                          Payment
                                      </th>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Student Name : </span> <b><?PHP echo $_SESSION['a_name']; ?></b></td>
                                        
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt" colspan="2"><span>Application Fee : </span> <b>Rs. 1200.00</b></td>
                                         
                                     </tr>
                                     
                                </table>
                                
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    <input type="submit" value="Make Payment" class="btn btn-blue" name="acceptval">
                                    <!--<input type="submit" value="Cancel" class="btn btn-red" name="cancelval" style="margin-left:10px;">-->
                                  </div>
                              </div> 
                            </form>
                    
                    
                       <?php /*?><form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/appfeeProcess/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Application_Payment">
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <?php $_SESSION['appTokens'] = $reqtoken; ?>
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                            
                            <INPUT TYPE="hidden" NAME="product" value="NSE">
                            <INPUT TYPE="hidden" NAME="TType" value="NBFundTransfer">
                            
                            <INPUT TYPE="hidden" NAME="clientcode" value="<?php echo $ref_no; ?>">
                            <INPUT TYPE="hidden" NAME="AccountNo" value="<?php echo $application_no; ?>">
                            
                            <?php //echo 'http://loyolatelco.com/users/paymentResponse?token='.$_SESSION['parentTokens']; ?>
                            <INPUT TYPE="hidden" NAME="ru" value="<?php echo 'http://localhost/school-fee/users/apppaymentResponse?token='.$_SESSION['appTokens']; ?>">
                            <input type="hidden" name="bookingid" value="<?php echo $ref_no; ?>"/>
                            
                             <input type="hidden" readonly="readonly" name="udf1" placeholder="Name" value="<?php echo $student_name; ?>">
                            <input type="hidden" readonly="readonly" name="udf2" placeholder="Email" value="<?php echo $email_id; ?>">
                            <input type="hidden" readonly="readonly" name="udf3" placeholder="Mobile" value="<?php echo $mobile_no; ?>">
                            <input type="hidden" readonly="readonly" name="udf4" placeholder="address" value="<?php echo $address; ?>">
                             
                             <input type="hidden" name="amount" id="total_amount" value="1200" />
                                <table class="preview">
                                     <tr>
                                      <th colspan="2">
                                          Payment
                                      </th>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Student Name : </span> <b><?PHP echo $_SESSION['a_name']; ?></b></td>
                                        
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt" colspan="2"><span>Application Fee : </span> <b>Rs. 1200.00</b></td>
                                         
                                     </tr>
                                     
                                </table>
                                
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    <input type="submit" value="Make Payment" class="btn btn-blue" name="acceptval">
                                    <!--<input type="submit" value="Cancel" class="btn btn-red" name="cancelval" style="margin-left:10px;">-->
                                  </div>
                              </div> 
                            </form><?php */?>
						
                    
                </div>
            </div>
        </div>
         <?php } ?>
    </section>

<?php 
get_view_footer();
?>