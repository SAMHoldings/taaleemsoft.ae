<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='application' && $action_type !=='step1' && $action_type !=='step2' && $action_type !=='step3' && $action_type !=='step4' && $action_type !=='step5' && $action_type !=='step6'){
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
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	} 
}
if($action_type == 'step3')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_admission_no']) || empty($_SESSION['a_admission_no']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['OTPVerify']) || $_SESSION['OTPVerify'] != 'Y')
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step4')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_admission_no']) || empty($_SESSION['a_admission_no']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['OTPVerify']) || $_SESSION['OTPVerify'] != 'Y')
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_stream_code']) || empty($_SESSION['a_stream_code']))
	{
		$_SESSION['err'] = "Please fill subject details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step5')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_admission_no']) || empty($_SESSION['a_admission_no']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['OTPVerify']) || $_SESSION['OTPVerify'] != 'Y')
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_stream_code']) || empty($_SESSION['a_stream_code']))
	{
		$_SESSION['err'] = "Please fill subject details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_ImageStr']) || empty($_SESSION['a_ImageStr']))
	{
		$_SESSION['err'] = "Please upload images and files.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step4&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step6')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_admission_no']) || empty($_SESSION['a_admission_no']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['OTPVerify']) || $_SESSION['OTPVerify'] != 'Y')
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_stream_code']) || empty($_SESSION['a_stream_code']))
	{
		$_SESSION['err'] = "Please fill subject details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_ImageStr']) || empty($_SESSION['a_ImageStr']))
	{
		$_SESSION['err'] = "Please upload images and files.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step4&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['new_appl_id']) || empty($_SESSION['new_appl_id']))
	{
		$_SESSION['err'] = "Please fill the details.";
		header('location:'.WB_URL.'e_application?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
}
//-----
check_active_application_link($applink_id);
if (empty($applink_id) || empty($recv_applink_id)){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

get_application_link_details($applink_id);

get_active_application_link_std($link_std_id);
$approws_count = mysqli_num_rows($getactiveapplicationlink);
if($approws_count <= 0)
{
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
get_view_header();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	$("#ProceedOTP").click(function() {
        var admission_no = $('#admission_no').val();
		var mobile_no = $('#mobile_no').val();
		var applnk_id = $('#applnk').val();
		
		if(admission_no=='')
		{
			alert('Please enter Admission No.');
			return false;
		}
		if(mobile_no==''||mobile_no.length!=10)
		{
			alert('Please enter Valid Mobile No.');
			return false;
		}
	
		var divResult = $('#OTPDetails'); 
		var divResult1 = $('#StudentDetails'); 
		divResult1.html('');
		$('#StudentDetailsBtnDiv').hide();
		
		divResult.html('<img style="width:30%" src="<?php echo WB_STYLE_URL.'img/loader.gif'; ?>" alt="">');
			var UrlToPass = 'action=verify_student_details&applnk='+applnk_id+'&admission_no='+admission_no+'&mobile_no='+mobile_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/findApplFunc/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
    });
	
	
	$(document).on('click', '#VerifyOTP', function() {
        var admission_no = $('#admission_no').val();
		var mobile_no = $('#mobile_no').val();
		var applnk_id = $('#applnk').val();
		
		var otp_no = $('#otp_no').val();
		
		if(admission_no=='')
		{
			alert('Please enter Admission No.');
			return false;
		}
		if(mobile_no==''||mobile_no.length!=10)
		{
			alert('Please enter Valid Mobile No.');
			return false;
		}
		if(otp_no=='')
		{
			alert('Please enter OTP.');
			return false;
		}
	
		var divResult = $('#StudentDetails'); 
		
		divResult.html('<img style="width:30%" src="<?php echo WB_STYLE_URL.'img/loader.gif'; ?>" alt="">');
			var UrlToPass = 'action=verify_otp&applnk='+applnk_id+'&admission_no='+admission_no+'&mobile_no='+mobile_no+'&otp_no='+otp_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/findApplFunc/' ?>',
			success: function(responseText){ 
					
					 var arrtmp = responseText.split('|');
					 
					 var status = arrtmp[0];
					 if(status=="SUCCESS")
					 {
					 	divResult.html(arrtmp[1]);
						$('#OTPDetails').html('');
						$('#StudentDetailsBtnDiv').show();
						$('#ProceedOTP').hide();
						
						$('#admission_no').attr('readonly', true);
						$('#mobile_no').attr('readonly', true);
					 }
					 else
					 {
						 divResult.html(responseText);
					 }
					
			}
			});
		
    });
	
	
	$("#admission_no111").keyup(function() {
        var adm_no = $(this).val();
		if(adm_no.length==6)
		{
		var divResult = $('#StudentDetails'); 
		divResult.html('<img style="width:30%" src="<?php echo WB_STYLE_URL.'img/loader.gif'; ?>" alt="">');
			var UrlToPass = 'action=get_student_details&adm_no='+adm_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/findApplFunc/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
		}
    });
	
	$("#stream_code").change(function() {
        var stream_code = $(this).val();
		if(stream_code.length==3)
		{
			var divResult = $('#StreamDetails'); 
			divResult.html('<img style="width:30%" src="<?php echo WB_STYLE_URL.'img/loader.gif'; ?>" alt="">');
				var UrlToPass = 'action=get_stream_details&stream_code='+stream_code;
				$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				url  : '<?php echo WB_URL.'users/findApplFunc/' ?>',
				success: function(responseText){ 
						divResult.html(responseText);
				}
				});
		}
    });
	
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
		var res_district = $('#res_district').val();
		var res_city = $('#res_city').val();
		var res_state = $('#res_state').val();
		var res_pincode = $('#res_pincode').val();
		
		if ($('#same_as').is(':checked')) {
			$('#address').val(res_address);
			$('#district').val(res_district);
			$('#city').val(res_city);
			$('#state').val(res_state);
			$('#pincode').val(res_pincode);
		}
		else
		{
			$('#address').val('');
			$('#district').val('');
			$('#city').val('');
			$('#state').val('');
			$('#pincode').val('');
		}
     });
	 
	 
	 $("#religion").change(function() {
		var relgion = $('#religion').val();
		if(relgion == '2')
		{
			 $('#sub_religion_div').show();
		}
		else
		{
			$('#sub_religion_div').hide();
		}
     });
	 
	 $("#category").change(function() {
		var category = $('#category').val();
		
		if(category == '10')
		{
			 $('#sibling_div').show();
			 $('#staff_div').hide();
		}
		else if(category == '7')
		{
			 $('#sibling_div').hide();
			 $('#staff_div').show();
			 $('#staff_label').html('Name of the Alumni <span class="required">*</span>');
			 $('#laa_label').html('LAA Membership No. (Alumni) <span class="required">*</span>');
		}
		else if(category == '12')
		{
			$('#sibling_div').hide();
			 $('#staff_div').show();
			 $('#staff_label').html('Name of the Staff <span class="required">*</span>');
			 $('#laa_label').html('UAN No. (STAFF) <span class="required">*</span>');
		}
		else
		{
			$('#sibling_div').hide();
			$('#staff_div').hide();
		}
     });
		
});

function preview_student_image() 
{
	var fileInput = document.getElementById('photo');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("photo").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#student_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
    }
}

function preview_parent_image() 
{
	var fileInput = document.getElementById('photoparent');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("photoparent").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#parent_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_birth_image() 
{
	var fileInput = document.getElementById('documentfile');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("documentfile").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#birth_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_religion_image() 
{
	var fileInput = document.getElementById('religionimage');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("religionimage").files.length;
		 for(var i=0;i<total_file;i++)
		 {
			$('#religion_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_caste_image() 
{
	var fileInput = document.getElementById('casteimage');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("casteimage").files.length;
		 for(var i=0;i<total_file;i++)
		 {
			$('#caste_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_category_image() 
{
	var fileInput = document.getElementById('categoryimage');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("categoryimage").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#category_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_alumni_image() 
{
	var fileInput = document.getElementById('alumniimage');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("alumniimage").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#alumni_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

</script>



<script>
$(document).ready(function() {
	$(document).keydown(function(e){
    if(e.which === 123){
       return false;
    }
});

document.onkeydown = function(e) {
if(event.keyCode == 123) {
return false;
}
if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)){
return false;
}
if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)){
return false;
}
if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)){
return false;
}
}

$(document).bind("contextmenu",function(e) { 
	e.preventDefault();
 
});
	
});
</script>

<script>
$(document).ready(function() {
	$('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
});
</script>



<style>
body{
  background:#f9f9f9;
}
/* Form Module */
.form-module {
  position: relative;
  background: #ffffff;
  max-width: 420px;
  float:none;
  display:inline-block;
  width: 100%;
  border-top: 5px solid #003399;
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
  color: #003399;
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
  background: #003399 !important;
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
  color: #003399;;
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
	padding: 5px;
}

.required
{
	color:#F00;
}

.borderbox
{
	background: #fff; 
    padding:12px 15px;
    margin-bottom: 10px;
    background-color: #f1f1f1;
    box-shadow: 0 2px 4px 0 rgba(0,0,0,0.16),0 2px 10px 0 rgba(0,0,0,0.12)!important;
}

.BlueBtn
{
	background-color: #003399;
    border: 1px solid #06164e;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 4px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #1b1a1a;
    text-decoration: none;
	color:#fff;
}

input:read-only { 
    background-color: #f1f1f1;
}

.error_info
{
	color:#f00;
	text-align:center;
	text-align: center;
    margin-left: 42px;
    font-weight: bold;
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
               
                           
                                <div class="plogin">
                                <div class="module form-module">
                                <div class="form">
                                <h2>New Candidate Registration</h2>
                                <?php /*?><h5><?php echo $link_title; ?></h5><?php */?>
                                <form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'e_application?token='.$reqtoken.'&q=step1&applnk='.$applink_id; ?>">
                                
                                <div class="row">
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step1 : Terms and Conditions</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step2 : Student's Details</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step3 : Subject's Details</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step4 : Upload Photo</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step5 : Preview Details</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step6 : Pay Application Fee</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step7 : Print Application Form</div></p>
                                <p><div class="col-md-12">
                                
                                <input type="submit" value="Apply for <?php echo $link_finyear-1; ?>" class="submit">
                                
                                </div></p>
                                </div>
                                </form>
                                </div>
                                
                                </div>
                                </div>
						</div>
                        
                        <div class="col-md-6">
               
                          
                                <div class="plogin">
                                <div class="module form-module">
                                <div class="form">
                                <h2>Already Applied</h2>
                                <form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/manageEApplication/' ?>" onsubmit="return validateForm();">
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
        
        <div class="page-middle" >
            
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
                  <div class="bs-wizard-info text-center">Subject Details</div>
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
            
            <div class="container" style="background:#fff;">
                <div class="middle">
                    <div class="col-md-12">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageEApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Application_Terms">
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                             
                              
                              <div class="controls-row" style=" font-size:14px; color:#333">
                              
                              
<b>INFORMATION REGARDING ADMISSION TO Std. XI FOR THE YEAR <?php echo $n_fin_from_to; ?></b><br/><br/>

<b>1.</b>	This application is only for students of Loyola School, Jamshedpur. In specifying the combination you want to choose, please select only the CODE number.<br/><br/>


<table border="1" cellpadding="0" cellspacing="0" style="width:90.0%; border:1px solid #ddd;" width="90%" class="catgtbl">
	<tbody>
		<tr>
			<td style="width:2.0%;">
				<p>
					<strong>Stream</strong></p>
			</td>
			<td style="width:2.0%;">
				<p>
					<strong>Code</strong></p>
			</td>
			
            <td colspan="5" style="width:70.0%; margin-left:5px;">
				<p>
					<strong>Compulsory Subjects</strong></p>
			</td>
            <td style="width:25.0%; margin-left:5px;">
				<p>
					<strong>Optional</strong></p>
			</td>
		</tr>
		<tr>
			<td>
				<p>
					<b>Arts</b></p>
			</td>
			<td>
				<p>001</p>
			</td>
			<td>
				<p>English</p>
			</td>
            <td>
				<p>Political Science</p>
			</td>
            <td>
				<p>Economics</p>
			</td>
            <td>
				<p>History</p>
			</td>
            <td>
				<p>Psychology</p>
			</td>
            <td>
				<p>Hindi</p>
			</td>
		</tr>
        <tr>
			<td>
				<p>
					<b>Commerce</b></p>
			</td>
			<td>
				<p>002</p>
			</td>
			<td>
				<p>English</p>
			</td>
            <td>
				<p>Accounts</p>
			</td>
            <td>
				<p>Economics</p>
			</td>
            <td>
				<p>Commerce</p>
			</td>
            <td>
				<p>Maths</p>
			</td>
            <td>
				<p>Computer Science</p>
			</td>
		</tr>
        <tr>
			<td>
				<p>
					<b>Commerce</b></p>
			</td>
			<td>
				<p>003</p>
			</td>
			<td>
				<p>English</p>
			</td>
            <td>
				<p>Accounts</p>
			</td>
            <td>
				<p>Economics</p>
			</td>
            <td>
				<p>Commerce</p>
			</td>
            <td>
				<p>Maths</p>
			</td>
            <td>
				<p>Hindi</p>
			</td>
		</tr>
        <tr>
			<td>
				<p>
					<b>Science</b></p>
			</td>
			<td>
				<p>004</p>
			</td>
			<td>
				<p>English</p>
			</td>
            <td>
				<p>Physics</p>
			</td>
            <td>
				<p>Chemistry</p>
			</td>
            <td>
				<p>Biology</p>
			</td>
            <td>
				<p>_</p>
			</td>
            <td>
				<p>Maths/Computer Science</p>
			</td>
		</tr>
        <tr>
			<td>
				<p>
					<b>Science</b></p>
			</td>
			<td>
				<p>005</p>
			</td>
			<td>
				<p>English</p>
			</td>
            <td>
				<p>Physics</p>
			</td>
            <td>
				<p>Chemistry</p>
			</td>
            <td>
				<p>Maths</p>
			</td>
            <td>
				<p>Computer Science</p>
			</td>
            <td>
				<p></p>
			</td>
		</tr>
		
	</tbody>
</table><br/><br/>


For those opting for Computer Science there will be a NON-Refundable FEE FOR TWO YEARS, payable in advance, at the time of admission.<br/><br/>

<b>ELIGIBILITY</b><br/><br/>

<b>IN STD. 9 & 10 :</b><br/>

<b>Code 1 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b> An average of 55% marks in English, History Civics & Geography.<br/>
<b>Code 2&3 &nbsp;:</b> An average of 55% marks in English, Maths, Economic App. / Computer App.<br/>
<b>Code 4 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b> An average of 60 % marks in English, Science  (Phy/Chem/Bio) & Maths .<br/>
<b>Code 5 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:</b> An average of 60% marks in English, Maths, Science (Phy & Chem.) & Computer Applications.<br/><br/>

<!--<b>2.</b>	Only Loyola Students are eligible for the Science Stream.<br/><br/>-->

<b>2.</b>	The Application Form must be complete in all respects. Your name and date of birth should be exactly as they appear in your ICSE Admit Card. Please contact the School Office if there is any discrepancy.<br/><br/>

<b>3.</b>	Admission is based purely on the performance in Std. 9 & 10. Marks scored in ICSE will not be accepted. No request for change of stream will be entertained after the ICSE Results.<br/><br/>

<!--<br/>
<br/>
<b>	We declare that the above information is correct and agree to be disqualified if false information has
been given and if any pressure is put on the School through recommendations.
We also understand that Students have to clear Std. XI in the first attempt as there is absolutely no
provision for repeating Std. XI.</b><br/>-->

<style>
.catgtbl td
{
	 border:1px solid #333;
	 padding:5px;
	 text-align:center;
}
</style>

<br/><br/>
<b>Wishing you all the best,<br/><br/>
<img src="<?php echo WB_STYLE_URL.'images/'; ?>fr_signature.jpg" style="width: 15%; margin-left: 0px;">
 <br/><br/>
Fr. Pius Fernandes, S.J.<br/>
Principal</b>

                                   
                                   
                                  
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
                  <div class="bs-wizard-info text-center">Subject Details</div>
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

<script type="text/javascript">
function validateform() {
   
   var religion = document.getElementById('religion').value;
   var caste = document.getElementById('caste').value;
   var address = document.getElementById('address').value;
   var district = document.getElementById('district').value;
   var city = document.getElementById('city').value;
   var state = document.getElementById('state').value;
   var pincode = document.getElementById('pincode').value;
   
   if (religion == '')
   {
	  alert("Please enter religion");
      return false;
   }
   if (caste == '')
   {
	  alert("Please enter caste");
      return false;
   }
   if (address == '')
   {
	  alert("Please enter address");
      return false;
   }
   if (district == '')
   {
	  alert("Please enter district");
      return false;
   }
   if (city == '')
   {
	  alert("Please enter city");
      return false;
   }
   if (state == '')
   {
	  alert("Please enter state");
      return false;
   }
   if (pincode == '')
   {
	  alert("Please enter pincode");
      return false;
   }
   
}
</script>

            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageEApplication/' ?>" name="basic_form" onsubmit="return validateform();">
                            <input type="hidden" name="action" value="Add_Application_Student">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" id="applnk" value="<?php echo $applink_id; ?>">
                              
                          <div class="controls-row">
                               <div class="full-row">
                               <p style="text-align: center; color: #055c96; font-size: 14px;">Enter Admission No. and Registered Mobile No. to proceed</p>
                               <p style="text-align: center; color: #b38e00; font-size: 14px;">OTP will send to your registered mobile no.</p>
                               </div>
                          </div>
                          
           <?php
						     
			 $is_clicked_back_btn = 'N';
			 if(isset($_SESSION['a_admission_no']) && !empty($_SESSION['a_admission_no']) &&  isset($_SESSION['a_admission_no']) && $_SESSION['OTPVerify'] == 'Y')
			 {
				 $is_clicked_back_btn = 'Y';
			 }
							  
			?>
                          
                          <div class="controls-row">
                               <div class="half-row">
                                   <label class="control-label" style="padding-top:5px; margin-right:10px;"">Admission No.</label>
                                   <div class="controls">
                                   <input type="text" placeholder="" autocomplete="off" class="span6 m-wrap" name="admission_no" id="admission_no" value="<?php if(isset($_SESSION['a_admission_no'])) { echo $_SESSION['a_admission_no']; } ?>" <?php if($is_clicked_back_btn == 'Y') { echo 'readonly="readonly"'; } ?> >
                                   </div>
                               </div>
                               <div class="half-row">
                                   <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mobile No.</label>
                                   <div class="controls">
                                   <input type="text" placeholder="" autocomplete="off" class="span6 m-wrap" maxlength="10"  pattern="[0-9]{10}" name="mobile_no" id="mobile_no" value="<?php if(isset($_SESSION['a_mobile_no'])) { echo $_SESSION['a_mobile_no']; } ?>" <?php if($is_clicked_back_btn == 'Y') { echo 'readonly="readonly"'; } ?>>
                                   </div>
                               </div>
                          </div>
                          
                          
                          
                          <div class="controls-row" >
                               <div class="half-row">
                                   &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                   <a href="javascript:void(0);" id="ProceedOTP" class="BlueBtn" style="float:right; <?php if($is_clicked_back_btn == 'Y') { echo 'display:none;'; } ?>">Proceed</a>
                               </div>
                               <div class="half-row">
                                   
                               </div>
                          </div>
                              
                          <div class="controls-row" id="OTPDetails" <?php if($is_clicked_back_btn == 'Y') { echo 'style="display:none;"'; } ?>>
                               
                          </div>
                          
                          <div class="controls-row" id="StudentDetails">
                              <?php if($is_clicked_back_btn == 'Y') { ?>
      <input type="hidden" name="student_id" value="<?php if(isset($_SESSION['a_student_id'])) { echo $_SESSION['a_student_id']; } ?>">                             
     
     <div class="controls-row">
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;"">Student's Name</label>
               <div class="controls">
                <input type="text" placeholder="" class="span6 m-wrap" name="name" style="width:260px; text-transform:uppercase" readonly="readonly" value="<?php if(isset($_SESSION['a_name'])) { echo $_SESSION['a_name']; } ?>">
               </div>
           </div>
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;">DOB</label>
               <div class="controls">
                   <label class="control-radio">
                      <input type="text" placeholder="" class="span6 m-wrap" name="dob" style="width:260px; text-transform:uppercase" readonly="readonly" value="<?php if(isset($_SESSION['a_dob'])) { echo $_SESSION['a_dob']; } ?>">
               </div>     
           </div>
     </div>
     
     <div class="controls-row">
               <div class="full-row">
                   <label class="control-label" style="padding-top:5px; margin-right:10px;"">Address<span class="required">*</span>
                   
                   </label>
                   <div class="controls">
                     <textarea class="span6" name="address" id="address" style="width: 813px; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_address'])) { echo $_SESSION['a_address']; } ?></textarea>
                   </div>
               </div>
          </div>
          
          <div class="controls-row">
               <div class="half-row">
                   <label class="control-label" style="padding-top:5px; margin-right:10px;"">District <span class="required">*</span></label>
                   <div class="controls">
                       <input type="text" placeholder="" class="span6 m-wrap" name="district" id="district" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_district'])) { echo $_SESSION['a_district']; } ?>">
                   </div>
               </div>
               <div class="half-row">
                   <label class="control-label" style="padding-top:5px; margin-right:10px;">City <span class="required">*</span></label>
                   <div class="controls">
                       <input type="text" placeholder="" class="span6 m-wrap" name="city" id="city" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_city']) && !empty($_SESSION['a_city'])) { echo $_SESSION['a_city']; } else { echo ''; } ?>">
                   </div>     
               </div>
          </div>
          
          <div class="controls-row">
               <div class="half-row">
                   <label class="control-label" style="padding-top:5px; margin-right:10px;">State <span class="required">*</span></label>
                   <div class="controls">
                       <input type="text" placeholder="" class="span6 m-wrap" name="state" id="state" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_state']) && !empty($_SESSION['a_state'])) { echo $_SESSION['a_state']; } else { echo 'Jharkhand'; } ?>">
                   </div> 
               </div>
               <div class="half-row">
                   <label class="control-label" style="padding-top:5px; margin-right:10px;">Pincode <span class="required">*</span></label>
                   <div class="controls">
                       <input type="text" placeholder="" class="span6 m-wrap" name="pincode" id="pincode" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_pincode']) && !empty($_SESSION['a_pincode'])) { echo $_SESSION['a_pincode']; } else { echo ''; } ?>">
                   </div>     
               </div>
       </div>
                              <?php } ?>
                          </div>
                          
                          <div class="controls-row" id="StudentDetailsBtnDiv" <?php if($is_clicked_back_btn != 'Y') { echo 'style="display:none;"'; } ?>>
                              <div class="form-actions">
                                <input type="submit" value="Next" class="btn btn-blue" style="width:110px; margin-right:25px;">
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
                  <div class="bs-wizard-info text-center">Subject Details</div>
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
							  get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageEApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_Stream">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                            
                            <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Stream Code<span class="required">*</span></label>
                                       <div class="controls">
                                        
                                        
                            <select class="span6 m-wrap" name="stream_code" id="stream_code" required style="width:160px;">
                                 <option value="">--- Select One ---</option>
                                 <option value="001" <?php if(isset($_SESSION['a_stream_code']) && $_SESSION['a_stream_code'] == '001') { echo 'selected="selected"'; } ?> >001 - Arts</option>
                                 <option value="002" <?php if(isset($_SESSION['a_stream_code']) && $_SESSION['a_stream_code'] == '002') { echo 'selected="selected"'; } ?> >002 - Commerce</option>
                                 <option value="003" <?php if(isset($_SESSION['a_stream_code']) && $_SESSION['a_stream_code'] == '003') { echo 'selected="selected"'; } ?> >003 - Commerce</option>
                                 <option value="004" <?php if(isset($_SESSION['a_stream_code']) && $_SESSION['a_stream_code'] == '004') { echo 'selected="selected"'; } ?> >004 - Science</option>
                                 <option value="005" <?php if(isset($_SESSION['a_stream_code']) && $_SESSION['a_stream_code'] == '005') { echo 'selected="selected"'; } ?> >005 - Science</option>
                            </select> 
                                       </div>
                                   </div>
                            </div>
                            
                            
                            <div class="controls-row" id="StreamDetails">
                            
<?php  if(isset($_SESSION['a_stream_code']) && !empty($_SESSION['a_stream_code'])) { 
								    
$stream_code = $_SESSION['a_stream_code'];
$qry = mysqli_query($conn, "select * from stream where stream_code = '$stream_code'");
$row = mysqli_fetch_array($qry);
if($row) {
?>
    <div class="controls-row">
           <div class="full-row">
               
              
               
               <style>
			        th
					{
						padding:5px;
						border:1px solid #ddd;
						text-align:center;
						font-size:14px;
						font-weight:bold;
						color:#000;
					}
					td
					{
						padding:5px;
						border:1px solid #ddd;
						text-align:center;
						font-size:14px;
						font-weight:bold;
						color:#000;
					}
			   </style>
               <table border="1px" width="500px" style="color:#235fd6; margin-left:44px;">
                   <thead>
                      <tr>
                          <th colspan="5"><center>Compulsory Subjects</th>
                      </tr>
                   </thead>
                   <tbody>
                        <tr>
                          <td><?php echo $row['subject_1']; ?></td>
                          <td><?php echo $row['subject_2']; ?></td>
                          <td><?php echo $row['subject_3']; ?></td>
                          <td><?php echo $row['subject_4']; ?></td>
                          <td><?php echo $row['subject_5']; ?></td>
                         </tr>
                   </tbody>
                  
               </table>
               
               
           </div>
     </div>
     
     <?php if($row['optional_2'] == "" && $row['optional_1'] != "") { ?>
     <div class="controls-row">
           <div class="full-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;"">Optional Subject</label>
               <div class="controls">
                <select name="optional_1">
                    <option value="">--- None ---</option>
                    <?php
					   $qry_sub = mysqli_query($conn, "select * from subject_item where id = '$row[optional1_id]' ");
					   while($row_sub = mysqli_fetch_array($qry_sub)) {
					?>
                      <option value="<?php echo $row_sub['id']; ?>" <?php if(isset($_SESSION['a_optional_1']) && $_SESSION['a_optional_1'] == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?></option>
                    <?php } ?>  
                </select>
               </div>   
               
           </div>
     </div>
     <?php } else if($row['optional_1'] != "" && $row['optional_2'] != "")  { ?>
        
        <div class="controls-row">
           <div class="half-row">
               <label class="control-label" style="padding-top:5px; margin-right:10px;"">Optional Subject 1</label>
               <div class="controls">
                <select name="optional_1">
                    <option value="">--- None ---</option>
                    <?php
					   $qry_sub = mysqli_query($conn, "select * from subject_item where (id = '$row[optional1_id]' OR id = '$row[optional2_id]') ");
					   while($row_sub = mysqli_fetch_array($qry_sub)) {
					?>
                      <option value="<?php echo $row_sub['id']; ?>" <?php if(isset($_SESSION['a_optional_1']) && $_SESSION['a_optional_1'] == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?></option>
                    <?php } ?>  
                </select>
               </div>
           </div>
           <div class="half-row">
                 <label class="control-label" style="padding-top:5px; margin-right:10px;"">Optional Subject 2</label>
               <div class="controls">
                <select name="optional_2">
                    <option value="">--- None ---</option>
                    <?php
					   $qry_sub = mysqli_query($conn, "select * from subject_item where (id = '$row[optional1_id]' OR id = '$row[optional2_id]') ");
					   while($row_sub = mysqli_fetch_array($qry_sub)) {
					?>
                      <option value="<?php echo $row_sub['id']; ?>" <?php if(isset($_SESSION['a_optional_2']) && $_SESSION['a_optional_2'] == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?></option>
                    <?php } ?>  
                </select>
              </div>
             </div>
         </div>    
        
     <?php } ?>
                                    
								      
<?php         
}
}
?>
 
                            </div>
                            
                              
                              
                              <div class="controls-row">
                                  <div class="form-actions">
                                    <input type="submit" value="Next" class="btn btn-blue" style="width:110px; margin-right:25px;">
                                    
                                    <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a>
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
                  <div class="bs-wizard-info text-center">Subject Details</div>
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
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          <p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff7d03; font-weight: bold; margin-bottom: 10px;" >The Image Size should be less than 120 KB and the extension of image should be .jpeg/.jpg</p>
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageEApplication/' ?>" name="basic_form" onsubmit="return validateform();">
                            <input type="hidden" name="action" value="Add_Application_File">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Candidate's Photo <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="photo" id="photo" onchange="preview_student_image();" <?php if(!isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) { echo 'required'; } ?>  />
                                         <div id="student_image_preview">
                                           <?php
										     if(isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) {
												 ?>
                                                 <img width="180" height="180" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStr']; ?>" alt="">
                                                  <input type="hidden" name="val_photo" id="val_photo" value="<?php echo $_SESSION['a_ImageStr']; ?>" />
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
                                    
                                    <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'e_application?token='.$reqtoken.'&q=step3&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a>
                                    
                                  </div>
                              </div> 
                            </form>
                         
                </div>
              
         
          
						</div>
                    </div>
                </div>
            </div>
        </div>
        

<script type="text/javascript">
function validateform() {

   var photo = document.getElementById('photo'); 

   if (!photo) {
        alert("couldn't find the fileinput");
        return false;
    }  
	
	var val_photo = '';
	if(document.getElementById('val_photo'))
	{
		val_photo = document.getElementById('val_photo').value;
	}
	
if(val_photo == '')
{	
   if(photo.value == '')
	   {
		   alert("Please upload Photo");
           return false;
	   }
}

	var photo_file = photo.files[0];
	if(parseFloat(photo_file.size) > 120000)
	{
		alert("Student Image Size should be less than 120 KB.");
        return false;
	}
	
}
</script>
        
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
                  <div class="bs-wizard-info text-center">Subject Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <?php  if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') {  ?>
                         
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
                                          
                <?php } else { ?>
                   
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
                   
                <?php } ?>
                
                
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="container">
                <div class="middle">
                    <div class="col-md-12">
                       <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageEApplication/' ?>" name="basic_form">
                           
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
                                          Student Photo : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                           <?php
										     if(isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) {
												 ?>
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                      </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Admission No. : </span> <?php echo $_SESSION['a_admission_no']; ?></td>
                                         
                                     </tr>
                                                                          
                                     <tr> 
                                         
                                         <td>Candidate's Name : </span> <?php echo $_SESSION['a_name']; ?></td>
                                         <td><span>Mobile No. : </span> <?php echo $_SESSION['a_mobile_no']; ?></td>
                                     </tr>
                                     
                                     
                                     
                                     <tr> 
                                         <td colspan="2"><span>Address : </span> <?php echo $_SESSION['a_address']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>District : </span> <?php echo $_SESSION['a_district']; ?></td>
                                         <td><span>City : </span> <?php echo $_SESSION['a_city']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>State : </span> <?php echo $_SESSION['a_state']; ?></td>
                                         <td class="alt"><span>Pincode : </span> <?php echo $_SESSION['a_pincode']; ?></td>
                                     </tr>
                                     
                                     <tr>
                                       <td colspan="2">
                                             <?php
											    $qry = mysqli_query($conn, "select * from stream where stream_code = '$_SESSION[a_stream_code]'");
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
                                                              <td>
                                                              <?php if($row['optional_2'] == "" && $row['optional_1'] != "") { ?>
                                                              <?php if(!empty($_SESSION['a_optional_1'])) {
                                                                     get_subject_item_details($_SESSION['a_optional_1']);
																	 echo 'Optional : '.$subject_item_name;
																  } ?>
                                                              <?php } else if($row['optional_1'] != "" && $row['optional_2'] != "")  { 
															      if(!empty($_SESSION['a_optional_1'])) {
                                                                     get_subject_item_details($_SESSION['a_optional_1']);
																	 echo 'Optional 1 : '.$subject_item_name;
																  }
																  if(!empty($_SESSION['a_optional_2'])) {
                                                                     get_subject_item_details($_SESSION['a_optional_2']);
																	 echo ', Optional 2 : '.$subject_item_name;
																  }
                                                               } ?>
                                                               </td>
                                                             </tr>
                                                       </tbody>
                                                      
                                                   </table>
                                             <?php } ?>
                                       </td>
                                     </tr>
                                     
                                </table>
                                
                          <div class="controls-row">
                              <b>	We declare that the above information is correct and agree to be disqualified if false information has
been given and if any pressure is put on the School through recommendations.
We also understand that Students have to clear Std. XI in the first attempt as there is absolutely no
provision for repeating Std. XI.</b>
                          </div>      
                                
                           <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    
                                    <?php if(isset($_SESSION['update_appl_id']) && !empty($_SESSION['update_appl_id'])) { 
									
										 if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') { ?>
										      <input type="submit" value="Print" name="acceptval" class="btn btn-blue" style="width:110px; margin-right:25px;">
										 <?php } else {  ?>
                                               <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-blue" style="width:153px; margin-right:25px;">
                                               <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
                                         <?php } ?>   
                                         
                                   <?php } else { ?>         
                                      <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-blue" style="width:153px; margin-right:25px;">
                                      <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'e_application?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
                                   <?php } ?>
                                    
                                    
                                    
                                  </div>
                              </div> 
                            </form>
						
                    
                </div>
            </div>
        </div>
         <?php } ?>
         
    </section>

<?php 
get_view_footer_1();
?>