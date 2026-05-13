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
		header('location:'.WB_URL.'newapplication?token='.$reqtoken.'&q=
        &applnk='.$applink_id);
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
	 
	 /*
	 $("#religion").change(function() {
		var relgion = $('#religion').val();
		alert(relgion)
		if(relgion == '8')
		{
			 $('#other_religion_div').show();
			 $('#div_religion_c').hide();
		}
		else if(relgion == '2')
		{
			$('#div_religion_c').show();
			$('#other_religion_div').hide();
		}
		else
		{
			$('#other_religion_div').hide();
			$('#div_religion_c').hide();
		}
     }); */
	 
	 
	 $("#category_c").change(function() {
		var category_c = $('#category_c').val();
		if(category_c == 'O')
		{
			 $('#category_c_other').show();
		}
		else
		{
			$('#category_c_other').hide();
		}
     });
     
     $("#category_t").change(function() {
		var category_t = $('#category_t').val();
		if(category_t == 'O')
		{
			 $('#category_t_other').show();
		}
		else
		{
			$('#category_t_other').hide();
		}
     });
	 
	 $("#category").change(function() {
		var category = $('#category').val();
		
		if(category == '10')
		{
			 //$('#sibling_div').show();
			 $('#staff_div').hide();
			 //$('#div_category_t').hide();
             $('#div_category_c').hide();
		}
		else if(category == '3')
		{
			 //$('#sibling_div').hide();
			 $('#staff_div').hide();
			 //$('#div_category_t').show();
             $('#div_category_c').hide();
		}
        else if(category == '11')
		{
			 //$('#sibling_div').hide();
			 $('#staff_div').hide();
			 //$('#div_category_t').hide();
             $('#div_category_c').show();
		}
		else if(category == '7')
		{
			 //$('#sibling_div').hide();
			 $('#staff_div').show();
			 $('#staff_label').html('Name of the Alumni <span class="required">*</span>');
			 $('#laa_label').html('LAA Membership No. (Alumni) <span class="required">*</span>');
			  //$('#div_category_t').hide();
             $('#div_category_c').hide();
		}
		else if(category == '12')
		{
			//$('#sibling_div').hide();
			 $('#staff_div').show();
			 $('#staff_label').html('Name of the Staff <span class="required">*</span>');
			 $('#laa_label').html('UAN No. (STAFF) <span class="required">*</span>');
			 // $('#div_category_t').hide();
             $('#div_category_c').hide();
		}
		else
		{
		//	$('#sibling_div').hide();
			$('#staff_div').hide();
            //$('#div_category_t').hide();
            $('#div_category_c').hide();
		}
     });
	 
		
		$('input').keyup(function()
		{
			var yourInput = $(this).val();
			re = /[`~!#$%^&*()_|+\=?;'"<>\{\}\[\]\\]/gi;
			
			var isSplChar = re.test(yourInput);
			if(isSplChar)
			{
				var no_spl_char = yourInput.replace(/[`~!#$%^&*()_|+\=?;'"<>\{\}\[\]\\]/gi, '');
				$(this).val(no_spl_char);
			}
		});
		
		$('textarea').keyup(function()
		{
			var yourInput = $(this).val();
			re = /[`~!#$%^&*()_|+\=?;'"<>\{\}\[\]\\]/gi;
			var isSplChar = re.test(yourInput);
			if(isSplChar)
			{
				var no_spl_char = yourInput.replace(/[`~!#$%^&*()_|+\=?;'"<>\{\}\[\]\\]/gi, '');
				$(this).val(no_spl_char);
			}
		});
		
		$(function() {
                $('.nospace').on('keypress', function(e) {
                    if (e.which == 32){
                        return false;
                    }
                });
        });
        
        $('input[type=radio][name=rd_local_grd]').change(function() {
            if (this.value == 'Y') {
                $('#dv_guardian').show();
            }
            else if (this.value == 'N') {
                $('#dv_guardian').hide();
            }
        });
        
        $('input[type=radio][name=tatasteel_emp]').change(function() {
            if (this.value == 'Y') {
                $('#div_category_t').show();
            }
            else if (this.value == 'N') {
                $('#div_category_t').hide();
            }
        });
        
        $('input[type=radio][name=sibling_studying]').change(function() {
            if (this.value == 'Y') {
                $('#sibling_div').show();
            }
            else if (this.value == 'N') {
                $('#sibling_div').hide();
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

function preview_aadhar_image() 
{
	var fileInput = document.getElementById('aadharimage');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("aadharimage").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#aadhar_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_tc_image() 
{
	var fileInput = document.getElementById('tcimage');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("tcimage").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#tc_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_rc_image() 
{
	var fileInput = document.getElementById('rcimage');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("rcimage").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#rc_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_tatasteel_image() 
{
	var fileInput = document.getElementById('tatasteelimage');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("tatasteelimage").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#tatasteel_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_sibling_image() 
{
	var fileInput = document.getElementById('siblingimage');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("siblingimage").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#sibling_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}
</script>



<!--<script>-->
<!--$(document).ready(function() {-->
<!--	$(document).keydown(function(e){-->
<!--    if(e.which === 123){-->
<!--       return false;-->
<!--    }-->
<!--});-->

<!--document.onkeydown = function(e) {-->
<!--if(event.keyCode == 123) {-->
<!--return false;-->
<!--}-->
<!--if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)){-->
<!--return false;-->
<!--}-->
<!--if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)){-->
<!--return false;-->
<!--}-->
<!--if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)){-->
<!--return false;-->
<!--}-->
<!--}-->

<!--$(document).bind("contextmenu",function(e) { -->
<!--	e.preventDefault();-->
 
<!--});-->
	
<!--});-->
<!--</script>-->

<script>
$(document).ready(function() {
	$('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
});
</script>



<style>
body{
  background:#ffffff;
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
h5 {
    color: #179f0e;
    font-size: 26px !important;
    font-family: Verdana, Geneva, sans-serif;
    text-align: center;
	background: url(../assets/img/line.jpg) no-repeat bottom center;
    font-weight: 600;
	margin-bottom:30px;
    text-shadow: 0px 3px 0px #ccc;
}
.over{
    overflow-x:scroll;
}
.form-module input {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: -1px 0 20px 0px;
  float:left;
  padding: 7px 15px;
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
@media (max-width: 600px) {
.preview td {
    border: 1px solid #c1dad7;
    width: 100% !important;
    float: left;
}
}

.control-radio input {
    border: 1px solid #69adda;
    padding-left: 5px;
    float: left;
    margin-top: 3px;
    margin-right: 5px;
}
.control-radio{
    margin-right:10px;
        font-size: 16px;
}
.controls-row input {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
    margin-bottom:10px;
}
select{
    margin-bottom:10px;
}
@media (max-width: 992px) {


.page-container {
    background: #fff;
	padding:0px;
    text-align: left;
}
table{
	width:100%;
	}
.controls-row select {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
    margin-bottom: 10px;
    
}
.controls-row input {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
}
.fls input{
    width:100%;
}
.btn {
    display: inline-block;
    padding: 10px 12px !important;
	width:95% !important;
    margin-bottom: 0;
    font-size: 14px;
    font-weight: normal;
    line-height: 1.42857143;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    -ms-touch-action: manipulation;
    touch-action: manipulation;
    cursor: pointer;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
    background-image: none;
    border: 1px solid transparent;
    border-radius: 4px;
}
.controls-row input[type="submit"] {
    width: 100% !important;
    margin-bottom: 20px !important;
    margin-top: 20px !important;
    float: left;
    margin-right: 0px !important;
    margin-left: 0px !important;
    max-width: 100% !important;
}
.btn {
    width: 100% !important;
    margin-bottom: 20px !important;
    margin-top: 0px !important;
    float: left;
    margin-right: 0px !important;
    margin-left: 0px !important;
    max-width: 100% !important;
}
.ms-panel-header h5 span1{
    color: blue;
    float:none !important;
    width: 100%;
    display: inline-block;
    margin-top: 10px;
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

.controls-row
{
    font-family:calibri;
}

.controls-row input {
    border: 1px solid #69adda;
    padding-left:5px;
}

.controls-row select {
    border: 1px solid #69adda;
    padding:11px;
    line-height:20px;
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
    display: block;
    padding: 30px 15px 1px;
    margin-top: 10px;
    background: #007eff0a;
    -webkit-box-align: center!important;
    -ms-flex-align: center!important;
    align-items: center!important;
    justify-content: center;
    vertical-align: middle;
    box-shadow: 0 1px 6px 1px rgb(69 65 78 / 18%);
}
@media (max-width: 991px) {

	.form-module{max-width:100% !important;}
	h5 {color: #ff7d03;font-size: 22px;font-family: Verdana, Geneva, sans-serif;text-align: center;font-weight: 600;text-shadow: 0px 3px 0px #ccc;}
.form-module input {margin: -1px 0 20px 0px;}
	}

.nav-switcher{
	float: none;
	display: inline-block;
	text-align: center;
	width: 100%;
	position: relative;
	margin: 0;
	padding: 0;
}
/*.nav-switcher:before{*/
/*	content: "";*/
/*	width:100%;*/
/*	height:3px;*/
/*	background: #000;*/
/*	position: absolute;*/
/*	top: 28%;*/
/*	left: 0;*/
/*	z-index: 1;*/
/*	left: 0;*/
/*}*/
.active-green{
	position: relative;
}
.active-green:before {
    content: "";
    width: 100%;
    height: 3px;
    background: #06a600 !important;
    position: absolute;
    top: 28%;
    left: 0;
    z-index: 1;
    left: 0;
}
.actives:before {
    content: "";
    width: 100%;
    height: 3px;
    background: #0089a6 !important;
    position: absolute;
    top: 28%;
    left: 0;
    z-index: 1;
    left: 0;
}
.nav-switcher li {
    list-style-type: none;
    float: none;
    position: relative;
    z-index: 9;
    width: 15.37%;
    display: inline-block;
    text-align: center;
}
.nav-switcher li:before {
    content: "";
    width: 110%;
    height: 3px;
    background: #ff0000;
    position: absolute;
    top: 28%;
    left: 0;
    z-index: 1;
    left: 0;
}
.nav-switcher li a{
	color: #333;
	float: none;
	display: inline-block;
	text-align: center;
	font-size: 12px;
}
.tex {
    float: left;
    width: 100%;
}

.col-md-4 input {
    width: 100%;
}

.active-green .num{
	background: #06a600;
	color: #fff;
}
.actives .num{
	background: #0089a6;
	color: #fff;
}
.actives .tex{
	color: #0089a6 ;
}
.num{
    width: 26px;
    height: 26px;
    background-color: #fff;
    border: 2px solid #bbb;
    font-size: 12px;
    font-weight: bold;
    transition: all 0.1s ease-in-out;
    padding: 2px;
	float: none;
	display: inline-block;
    margin: 0 auto;
    text-align: center;
    border-radius: 50%;
    cursor: pointer;
	z-index: 99999;
    position: relative;
}

.page-middle {
    margin-top: 15px;
    margin-bottom: 25px;
    float: none;
    display: inline-block;
    width: 100%;
}
.ms-panel {
    background: #fff;
    padding:15px 20px;
    -webkit-box-shadow: 0 1px 6px 1px rgb(69 65 78 / 10%);
    -moz-box-shadow: 0 1px 6px 1px rgba(69,65,78,0.1);
    box-shadow: 0 1px 6px 1px rgb(69 65 78 / 10%);
    margin-bottom: 30px;
    display:grid;
}
.middle{
    display:flex;
}
.controls-row .control-label{
    width:100%;
        margin-left: 15px;
    margin-bottom: 10px;
}
.controls-row .controls{
    width:100%;
    margin-left:0px;
}
@media (min-width: 0px) and (max-width: 999px)
{
    .nav-switcher li:before {
    top: 47%;
}
.tex {
    display: none;
}
.m-none{
    display:none;
}
}
.help-inline{
    font-size:12px;
    color:#f00;
    float:left;
    width:100%;
}
.form-panel{
    /*width:100%;*/
}
.ms-panel-header {
    position: relative;
    padding: 1rem 0;
    border-bottom: 1px solid rgba(0,0,0,0.1);
    margin-bottom:15px;
}
.ms-panel-header h5 {
    margin-bottom: 0;
    text-transform: none;
    font-weight: 700;
    color: #00bcd4;
    font-size: 14px !important;
    text-align: left !important;
    text-shadow: none !important;
}
.col-md-3 select {
    width: 100%;
    padding: 10px;
}
.col-md-4 select {
    width: 100%;
    padding: 10px;
}
.span6{
    width:100%;
}
.controls img{
    margin-bottom:15px;
}
.preview td {
    border: 1px solid #c1dad7;
}
label{
    text-align:left !important;
}
</style>

<section class="page-container cf">
       
        <div class="container">
        <h5><?php echo $link_title; ?></h5>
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
                                <form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id; ?>">
                                
                                <div class="row">
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step1 : Terms and Conditions</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step2 : Student's Details</div></p>
                                <p><div class="col-md-12" style="margin-bottom:7px;">Step3 : Parent's Details</div></p>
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
                                <form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/manageApplication/' ?>" onsubmit="return validateForm();">
                                <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                                <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                                
                                <input type="hidden" name="action" value="Applicationlogin">
                                <div class="row">
                                <p><div class="col-md-12"><span><i class="fa fa-user"></i></span><input required type="text" name="AppNo" placeholder="Ref. No. / Form No."></div></p>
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
            
            <div class="shadows">
		    
		    <div class="container">
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
                  <li class="actives"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class=""><a href="#"><span class="num">02</span> <span class="tex">Student Details</span></a></li>
                  <li class=""><a href="#"><span class="num">03</span> <span class="tex">Parent Details</span></a></li>
                  <li class=""><a href="#"><span class="num">04</span> <span class="tex">File Upload</span></a></li>
                  <li class=""><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class=""><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
               </ul>
                
            </div>
            </div>    
    	</div>
    </div>
            
            <div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                    <div class="row">
                    <div class="col-md-12">
               
                            <?php
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							   get_std_details($link_std_id);
							?>
                          
                          <div class="form-panel ms-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Application_Terms">
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                             
                              <div class="controls-row" style=" font-size:14px; color:#333; line-height:1.8;">
                              
<b>INFORMATION REGARDING ADMISSION TO <?php echo $std_name; ?> FOR THE YEAR <?php echo $n_fin_from_to; ?></b><br/>

<?php if($link_finyear == '2023') { ?>
At the outset I Thank you for your interest in Denobili <br/>
Please go through the sheet carefully, which will provide all the answers to your questions with regard to admission for
<?php echo $n_fin_from_to; ?> session.<br/>
<!--TATA STEEL employees children will get the first preference<br/>-->
<br/>

<table>
    <tr>
        <th colspan="2">AGE CRITERIA</th>
    </tr>
    <tr>
        <td></td>
        <!--<td>Age of the candidate should fall between: 1st October ’17 – 1st October  ’18.  (Age criteria: The child should be 3 ½  to 4 ½ years of age as on 1st April 2022.</td>-->
        <td><?php echo $link_age_req; ?></td>
    </tr>
</table>

<br/>

<!--<table>-->
<!--    <tr>-->
<!--        <th colspan="2">DETAILS OF ADMISSION SCHEDULE</th>-->
<!--    </tr>-->
<!--    <tr>-->
<!--        <td>Result declaration</td>-->
<!--        <td>24th Feb. 2022</td>-->
<!--    </tr>-->
<!--</table>-->
<!--<br/>-->
<b>FILLING UP THE APPLICATION FORM</b><br/>
1. Please fill up the application form in CAPITAL LETTER<br/>
2. A passport size photograph of the child must be pasted in the space provided<br/>
3. Age criteria must be strictly maintained. In any case, if the child’s age does not match with the class he/she is
 seeking admission to, the management holds the right to cancel the admission of the child.<br/>
4. Applications must be complete and information mentioned in the Application Form should be true.<br/>
5. Documents to be attached : (i) An attested photostat copy of the Birth Certificate (ii) SC/ST/OBC Certificate
 (iii) Child’s Aadhar card (Xerox)<br/>
On Submission of the form, an acknowledgement slip Autoresponse will be issued. Parents must preserve their
receipt carefully for all future reference. No duplicate slip will be issued.<br/>
<br/>
<!--<table>-->
<!--    <tr>-->
<!--        <th colspan="2">DETAILS OF THE SCHOOL FEES FOR <?php echo $std_name; ?> ADMISSION 2022-23</th>-->
<!--    </tr>-->
<!--    <tr>-->
<!--        <td>Tuition Fee for <?php echo $std_name; ?> </td>-->
<!--        <td>1570.00 (monthly)</td>-->
<!--    </tr>-->
<!--    <tr>-->
<!--        <td>Examination & Activity etc.</td>-->
<!--        <td>2500.00 (per annum)</td>-->
<!--    </tr>-->
<!--    <tr>-->
<!--        <td>Admission fee *</td>-->
<!--        <td>6000.00</td>-->
<!--    </tr>-->
<!--    <tr>-->
<!--        <td>Education Aid Fund *</td>-->
<!--        <td>3000.00</td>-->
<!--    </tr>-->
<!--</table>-->
<!--<b>*(Onetime / Non Refundable)</b>-->
<!--<br/><br/>-->
<!--Denobili School is an unaided private school and the fees realized from students is the only source of-->
<!--revenue. Therefore, to meet the rising costs and increase in salary, fees may have to be hiked by 10% annually.<br/>-->
<!---ONLY THOSE PARENTS WHO ARE READY TO ABIDE BY THE SPECIFICATIONS MENTIONED ABOVE NEED-->
<!--TO APPLY.<br/>-->

<!---INCOMPLETE FORMS/LATE SUBMISSION OF FORMS WILL NOT BE ACCEPTED.<br/>-->
<!---IF CANDIDATE FAILS TO TAKE ADMISSION ON THE STIPULATED DATE, HIS/HER SEAT WILL BE GIVEN TO-->
<!--THE WAIT-LISTED CANDIDATE.<br/>-->

<br/>
<b style="color:#f00">IMPORTANT INFORMATION TO THE PARENTS / GUARDIANS</b><br/>
1. In case of admission and/or any other matter related to the child, the School deals directly with the
 Parents or authorised Guardians of the candidates only.<br/>
2. The selection of the candidate for <?php echo $std_name; ?> will be strictly on vacancy. 
 Recommendations and other attempts to influence the School’s decision will prove futile and affect the 
 candidate’s chance of admission adversely<br/>
<br/>

<b style="color:#f00">UNDERTAKING OF PARENTS / GUARDIANS</b><br/>
1. I agree to abide by the RULES and REGULATIONS of the School.<br/>
2.  I also declare that all other particulars I have furnished above , are CORRECT and TRUE.<br/>
<b>
3.  I declare that the DATE OF BIRTH given above is CORRECT and shall not ask for its ALTERATION at
 any time in future.<br/>
 </b>
4.   I agree to the REMOVAL of the NAME of CHILD from the rolls of the School at any time in the School
 year if HIS/HER presence in the School becomes DETRIMENTAL to the SCHOOL or other STUDENTS,
 and I will ABIDE by the DECISION of the PRINCIPAL / MANAGEMENT regarding such matters.<br/>
5.  I understand and agree to comply to School’s Fees Details & Policies.<br/>
<br/>
<!--<b></b>	The application must be submitted online only. -->

<?php } ?>
<!--The last date for filling up the online form is 27th November 2020. -->
All supporting documents must be uploaded as required.
<br/>



<br/>
<b>Wishing you all the best,<br/><br/>
<!--<img src="<?php echo WB_STYLE_URL.'images/'; ?>princi_sign.png" style="width: 15%; margin-left: 0px;">-->
 <!--<br/><br/>-->
Principal</b>
                              </div>
                              
                              <div class="controls-row" style="background: #fff; padding: 10px;">
                              
                              <p style="font-family:arial; color:#d20808; font-size: 14px;">
                             <span style="float:left; height:150px; width:25px;">  <input type="checkbox" name="accept_terms" required /> </span>I confirm that i have read and understood the above information.
                              <br />
                              
                              I agree to abide by the rules for admission.
                              <br/>
                             I shall not be able to make changes to the details provided once my application form has been submitted.
                              </p>
                              
                              </div>
                              
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    <input type="submit" value="Accept" class="btn btn-blue" name="acceptval" style="width: 152px;margin-right:25px;background: green;color: #fff;">
                                    <!--<input type="submit" value="Cancel" class="btn btn-red" name="cancelval" style="margin-left:10px;">-->
                                  </div>
                              </div> 
                            </form>
                         
                </div>
              
         
          
						</div>
						
					<!--<div class="col-md-6">-->
					<!--	 <img src="<?php echo WB_STYLE_URL; ?>assets/img/adms.png" class="img-responsive m-none">-->
					<!--</div>-->
                    </div>
                    </div>
                </div>
            </div>
        </div>
         <?php } ?>
        
        <?php if($action_type == 'step2') { 
		
		
		 get_application_link_details($applink_id);
		 
		 $link_min_age_txt = date('d M Y', strtotime($link_min_age));
		 $link_max_age_txt = date('d M Y', strtotime($link_max_age));
		 
		 $link_min_age_year = date('Y', strtotime($link_min_age));
		 $link_min_age_month = date('m', strtotime($link_min_age));
		 $link_min_age_day = date('d', strtotime($link_min_age));
		 
		 $link_max_age_year = date('Y', strtotime($link_max_age));
		 $link_max_age_month = date('m', strtotime($link_max_age));
		 $link_max_age_day = date('d', strtotime($link_max_age));
		 
		 
		 get_fin_year_details($link_finyear);
		?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
                  <li class="active-green"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class="actives"><a href="#"><span class="num">02</span> <span class="tex">Student Details</span></a></li>
                  <li class=""><a href="#"><span class="num">03</span> <span class="tex">Parent Details</span></a></li>
                  <li class=""><a href="#"><span class="num">04</span> <span class="tex">File Upload</span></a></li>
                  <li class=""><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class=""><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
               </ul>
                
                
      
            </div>

	</div>
</div>

<script type="text/javascript">
function validateform() {
  
   var day = document.getElementById('dob_day').value;
   var month = document.getElementById('dob_month').value;
   var year = document.getElementById('dob_year').value;
   
   var min_age_txt = '<?php echo $link_min_age_txt; ?>';
   var max_age_txt = '<?php echo $link_max_age_txt; ?>';
   
   var date = new Date(year, month, day);
   var startDate = new Date(<?php echo $link_min_age_year; ?>, <?php echo $link_min_age_month; ?>, <?php echo $link_min_age_day; ?>);
   var endDate = new Date(<?php echo $link_max_age_year; ?>, <?php echo $link_max_age_month; ?>, <?php echo $link_max_age_day; ?>);   
	
  if (startDate <= date && date <= endDate) {
	  
	    day = Number(day);
		  month = Number(month);
		  year = Number(year);
		  
		var ndate = new Date(year,month-1,day); 
		var con_date =
		""+ndate.getFullYear() + (ndate.getMonth()+1) + ndate.getDate(); //converting the date
		var gdate = "" + year + month + day; //given date
		if ( gdate == con_date)
		{
			return true; 
		}
		else
		{
			alert("DOB is invalid.");
			return false;
		}
	    
  }
  else
  {
	  alert("Date of Birth should lie between "+min_age_txt+" & "+max_age_txt+".");
      return false;
  }
  
}
</script>

<div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
          
               <div class="col-md-12">
               
                          <div class="form-panel ms-panel col-md-6">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form" onsubmit="return validateform();">
                            <input type="hidden" name="action" value="Add_Application_Student">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                              
                              <div class="controls-row" style="display:none;">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Application No.</label>
                                       <div class="controls col-md-7">
                                       <input type="text" placeholder="" class="span6 m-wrap" name="application_no" value="<?php echo $new_application_no; ?>" readonly="readonly">
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Candidate's Name <span class="required">*</span></label>
                                       <div class="controls col-md-9 fls">
                                           <!--
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_name'])) { echo $_SESSION['a_name']; } ?>" required>
                                        -->
                                        <div class="col-md-4"><input type="text" class="m-wrap nospace" name="f_name" placeholder="FIRST NAME" style=" text-transform:uppercase"  value="<?php if(isset($_SESSION['a_f_name'])) { echo $_SESSION['a_f_name']; } ?>" required></div>
                                        <div class="col-md-4"><input type="text" class="m-wrap nospace" name="m_name" placeholder="MIDDLE NAME" style=" text-transform:uppercase"  value="<?php if(isset($_SESSION['a_m_name'])) { echo $_SESSION['a_m_name']; } ?>" /></div>
                                        <div class="col-md-4"><input type="text" class="m-wrap nospace" name="l_name" placeholder="LAST NAME" style=" text-transform:uppercase"  value="<?php if(isset($_SESSION['a_l_name'])) { echo $_SESSION['a_l_name']; } ?>"></div>
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Gender <span class="required">*</span></label>
                                       <div class="col-md-9">
                                       <div class="controls col-md-12">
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
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">DOB <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                           <div class="col-md-4"><select name="dob_day" id="dob_day" required>
                                               <option value="">Day</option>
                                               <?php for($i=1;$i<=31;$i++) { ?>
                                                   <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['a_dob_day'])) { if($_SESSION['a_dob_day'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                               <?php } ?>
                                           </select></div>
                                           
                                           <div class="col-md-4"><select name="dob_month" id="dob_month" required>
                                               <option value="">Month</option>
                                                   <option value="1" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 1) { echo 'selected="selected"'; } } ?>>January</option>
                                                   <option value="2" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 2) { echo 'selected="selected"'; } } ?>>February</option>
                                                   <option value="3" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 3) { echo 'selected="selected"'; } } ?>>March</option>
                                                   <option value="4" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 4) { echo 'selected="selected"'; } } ?>>April</option>
                                                   <option value="5" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 5) { echo 'selected="selected"'; } } ?>>May</option>
                                                   <option value="6" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 6) { echo 'selected="selected"'; } } ?>>June</option>
                                                   <option value="7" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 7) { echo 'selected="selected"'; } } ?>>July</option>
                                                   <option value="8" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 8) { echo 'selected="selected"'; } } ?>>August</option>
                                                   <option value="9" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 9) { echo 'selected="selected"'; } } ?>>September</option>
                                                   <option value="10" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 10) { echo 'selected="selected"'; } } ?>>October</option>
                                                   <option value="11" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 11) { echo 'selected="selected"'; } } ?>>November</option>
                                                   <option value="12" <?php if(isset($_SESSION['a_dob_month'])) { if($_SESSION['a_dob_month'] == 12) { echo 'selected="selected"'; } } ?>>December</option>
                                           </select></div>
                                           
                                           <div class="col-md-4"><select name="dob_year" id="dob_year" required>
                                               <option value="">Year</option>
                                               <?php for($i=$link_min_age_year;$i<=$link_max_age_year;$i++) { ?>
                                                   <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['a_dob_year'])) { if($_SESSION['a_dob_year'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                               <?php } ?>
                                           </select></div>
                                           <!--dd-mm-yyyy-->
                                       </div>
                                   </div>
                                   
                              </div>
                              
                              <div class="controls-row">
                                  <div class="col-md-12">
                                       <label class="control-label" style="padding-top:5px;margin-left:0px;">Place of birth <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="birth_place" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_birth_place'])) { echo $_SESSION['a_birth_place']; } ?>">
                                       </div>     
                                   </div>
                                  <div class="col-md-12">
                                       <label class="control-label" style="padding-top:5px;margin-left:0px;">District (Birth) <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="birth_district" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_birth_dist'])) { echo $_SESSION['a_birth_dist']; } ?>">
                                       </div>
                                   </div>
                                  <div class="col-md-12">
                                       <label class="control-label " style="padding-top:5px;margin-left:0px;">State (Birth) <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="birth_state" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_birth_state']) && !empty($_SESSION['a_birth_state'])) { echo $_SESSION['a_birth_state']; } else { echo ''; } ?>">
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                  <div class="col-md-6">
                                       <label class="control-label col-md-3" style="padding-top:5px;margin-left:0px;">Nationality <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="nationality" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_nationality'])) { echo $_SESSION['a_nationality']; } else { echo 'INDIAN'; } ?>">
                                       </div>
                                    </div>
                              
                                  <div class="col-md-6">
                                       <label class="control-label col-md-3" style="padding-top:5px;margin-left:0px;">Religion <span class="required">*</span></label>
                                       <div class="controls">
                                         <select name="religion" id="religion" required style="width:100%; text-transform:uppercase">
                                            <?php
                                              get_religion();
                                              while($row_religion = mysqli_fetch_array($getreligion)) {
                                            ?>
                                             <option value="<?php echo $row_religion['id'] ?>" <?php if(isset($_SESSION['a_religion'])) { if($_SESSION['a_religion'] == $row_religion['id']) { echo 'selected="selected"'; }  } ?> ><?php echo $row_religion['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label col-md-3" style="padding-top:5px;margin-left:0px;">Category <span class="required">*</span></label>
                                       <div class="controls">
                                        <select name="category" id="category" required style="width:100%; text-transform:uppercase">
                                         <option value="">Select Category</option>
                                            <?php
                                              get_category_for_app();
                                              while($row_category = mysqli_fetch_array($getcategory)) {
                                            ?>
                                             <option value="<?php echo $row_category['id'] ?>" <?php if(isset($_SESSION['a_category'])) { if($_SESSION['a_category'] == $row_category['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_category['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       </div>
                                   </div>
                                   
                                   <div class="col-md-6" style="display:none">
                                       <label class="control-label col-md-3" style="padding-top:5px;margin-left:0px;">Caste <span class="required">*</span></label>
                                       <div class="controls">
                                          <select name="caste" required style="width:100%; text-transform:uppercase">
                                            <?php
                                              get_caste();
                                              while($row_caste = mysqli_fetch_array($getcaste)) {
                                            ?>
                                             <option value="<?php echo $row_caste['id'] ?>" <?php if(isset($_SESSION['a_caste'])) { if($_SESSION['a_caste'] == $row_caste['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_caste['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       </div>     
                                   </div>
                             
                             
                             
                             
                             <?php if(isset($_SESSION['a_religion']) && $_SESSION['a_religion'] == 8) { ?>
                             
                             <?php } else { ?>		
                             
                              <style>
								#other_religion_div
								{
									display:none;
								}
						     </style>
                             
                             <?php } ?>
							
                              
                                   <!--<div class="col-md-6">-->
                                   <!--    <label class="control-label col-md-3" style="padding-top:5px;margin-left:0px;">Religion Name</label>-->
                                   <!--    <div class="controls">-->
                                        
                                   <!--     <span>-->
                                        
                                   <!--     <input name="other_religion" id="other_religion" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_other_religion'])) { echo $_SESSION['a_other_religion'];  } ?>" />-->
                                        
                                   <!--     </span> -->
                                   <!--    </div>-->
                                   </div>
                                   <div class="half-row">
                                       
                                   </div>

                                   
                                  </div>
                                  <div class="controls-row">
                                   <?php if($link_std_id > 17) { ?>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px;margin-left:0px;">Previous school studied in  <span class="required">*</span></label>
                                       <div class="controls">
                                          <input type="text" placeholder="" required class="span6 m-wrap" maxlength="50" name="prev_school" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_student_prev_school'])) { echo $_SESSION['a_student_prev_school']; } ?>">
                                       </div>     
                                   </div>
                                   <?php } ?>

                                   <?php if($link_std_id > 17) { ?>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px;margin-left:0px;">Previous class studied in <span class="required">*</span></label>
                                       <div class="controls">
                                          <select name="prev_std" id="prev_std" style="width:100%;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std_appl();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>" <?php if(isset($_SESSION['a_student_prev_std'])) { if($_SESSION['a_student_prev_std'] == $row_std['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       </div>     
                                   </div>
                                   <?php } ?>
                                   <div class="col-md-12">
                                       <label class="control-label" style="padding-top:5px;margin-left:0px;">Candidate's Aadhar No. </label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap numbersOnly" maxlength="12" pattern="[0-9]{12}" name="student_aadhar" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_student_aadhar'])) { echo $_SESSION['a_student_aadhar']; } ?>">
                                          <p style="color:#f00;">Aadhar Card details to be uploaded within the next two months in the same link to avoid inconveniences.</p>
                                       </div>     
                                   </div>
                              </div>
                             
                              
                              <!--chritian religion -->
                            <?php if(isset($_SESSION['a_category']) && $_SESSION['a_category'] == 11) { ?>
                             
                             <?php } else { ?>		
                             
                              <style>
								#div_category_c
								{
									display:none;
								}
						     </style>
                             
                             <?php } ?>
                                
                            <?php
                            if($_SESSION['a_category_c'] != "O")
                            {
                                ?>
                                    <style>
                                        #category_c_other
                                        {
                                            display:none;
                                        }
                                     </style>
                                <?php
                            }
                            ?>
                              <div class="controls-row" id="div_category_c" >
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">&nbsp;</label>
                                       <div class="controls">
                                        
                                        <span>
                                        
                                       <select name="category_c" id="category_c" required style=" width:260px; text-transform:uppercase">
                                            <option value="RC" <?php if($_SESSION['a_category_c'] == "RC") { echo 'selected'; } ?>>CATHOLIC</option>
                                            <option value="O" <?php if($_SESSION['a_category_c'] == "O") { echo 'selected'; } ?>>Others</option>
                                        </select>
                                        
                                          <input name="category_c_other" id="category_c_other" style="width:260px; text-transform:uppercase" placeholder="Please specify" value="<?php echo $_SESSION['a_category_c_other']; ?>" />
                                        
                                        </span> 
                                       </div>
                                   </div>
                                   <div class="half-row">
                                      
                                   </div>
                              </div>
                              
                              <!--tata -->
                            
                             <?php if($_SESSION['a_tatasteel_emp'] == "N") { ?>		
                             
                              <style>
								#div_category_t
								{
									display:none;
								}
						     </style>
						      <?php } else { ?>		
                             
                              <style>
								#div_category_t
								{
									display:none;
								}
						     </style>
                             <?php } ?>
                                
                            <?php
                            if($_SESSION['a_category_t'] != "O")
                            {
                                ?>
                                    <style>
                                        #category_t_other
                                        {
                                            display:none;
                                        }
                                     </style>
                                <?php
                            }
                            ?>
                            
                             <!--<div class="controls-row">-->
                             <!--     <div class="row">-->
                             <!--         <label class="control-label col-md-3" style="padding-top:5px; color: #256f00;">Employee?</label>-->
                             <!--          <div class="controls col-md-9">-->
                             <!--             <input style="margin:20px 0 8px" type="radio" placeholder="" class="m-wrap" name="tatasteel_emp" value="Y" <?php if($_SESSION['a_tatasteel_emp'] == 'Y') { echo 'checked'; } ?>>&nbsp;<span style=" display: inline-block; font-size: 20px; margin-left: 10px; margin-right: 25px; ">Yes</span> &nbsp;-->
                             <!--             <input style="margin:20px 0 8px" type="radio" placeholder="" class="m-wrap" name="tatasteel_emp" value="N" <?php if($_SESSION['a_tatasteel_emp'] == 'N') { echo 'checked'; } ?>>&nbsp;<span style=" display: inline-block; font-size: 20px; margin-left: 10px; margin-right: 25px; ">No</span>-->
                             <!--          </div> -->
                             <!--     </div>-->
                             <!-- </div>-->
                            
                              <div class="controls-row" id="div_category_t">
                                  <div class="row">
                                      <label class="control-label col-md-12" style="padding-top:5px; color: #256f00;">Employee Details</label>
                                    </div>
                                  <div class="row">
                                      <label class="control-label col-md-3" style="padding-top:5px;">Personal No.<span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                          <input type="text" placeholder="" class="span6 m-wrap" maxlength="20"  name="t_personal_no" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_t_personal_no'])) { echo $_SESSION['a_t_personal_no']; } ?>">
                                       </div> 
                                   </div>
                                   <div class="row">
                                      <label class="control-label col-md-3" style="padding-top:5px;">Phone No.<span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                          <input type="text" placeholder="" class="span6 m-wrap numbersOnly" maxlength="10" pattern="[0-9]{10}" name="t_mobile_no" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_t_mobile_no'])) { echo $_SESSION['a_t_mobile_no']; } ?>">
                                       </div> 
                                   </div>
                                   
                                   
                                   <div class="row">
                                      <label class="control-label col-md-3" style="padding-top:5px;">Dept. No.<span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                          <input type="text" placeholder="" class="span6 m-wrap" maxlength="20"  name="t_dept_no" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_t_dept_no'])) { echo $_SESSION['a_t_dept_no']; } ?>">
                                       </div> 
                                   </div>
                                   <div class="row">
                                      <label class="control-label col-md-3" style="padding-top:5px;">Medical book no. of the child<span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                          <input type="text" placeholder="" class="span6 m-wrap" maxlength="20"  name="t_medical_no" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_t_medical_no'])) { echo $_SESSION['a_t_medical_no']; } ?>">
                                       </div> 
                                   </div>
                                  
                                  
                                  <!-- <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">&nbsp;</label>
                                       <div class="controls">
                                        
                                        <span>
                                        
                                       <select style="display:none" name="category_t" id="category_t" required style=" width:260px; text-transform:uppercase">
                                            <option value="TS" <?php if($_SESSION['a_category_t'] == "TS") { echo 'selected'; } ?>>TATA STEEL</option>
                                            <option value="TM" <?php if($_SESSION['a_category_t'] == "TM") { echo 'selected'; } ?>>TATA MOTORS</option>
                                            <option value="J" <?php if($_SESSION['a_category_t'] == "J") { echo 'selected'; } ?>>JUSCO</option>
                                            <option value="TI" <?php if($_SESSION['a_category_t'] == "TS") { echo 'selected'; } ?>>TIMKEN</option>
                                            <option value="O" <?php if($_SESSION['a_category_t'] == "O") { echo 'selected'; } ?>>OTHERS</option>
                                        </select>
                                        
                                          <input name="category_t_other" id="category_t_other" style="width:100%; text-transform:uppercase" placeholder="Please specify" value="<?php echo $_SESSION['a_category_t_other']; ?>" />
                                        
                                        </span> 
                                       </div>
                                   </div>-->
                                   <!--<div class="half-row">-->
                                      
                                   <!--</div>-->
                              </div>
                              
                              
                             
                             <?php if($_SESSION['a_sibling_studying'] == 'N') { ?>
                             
                              <style>
								#sibling_div
								{
									display:none;
								}
						     </style>
                             
                             <?php } ?>
                             
                             <div class="controls-row">
                                  <div class="row">
                                      <label class="control-label col-md-3" style="padding-top:5px; color: #256f00;">Siblings studying in Loyola Baripada?</label>
                                       <div class="controls col-md-9">
                                          <input style="margin:20px 0 8px" type="radio" placeholder="" class="m-wrap" name="sibling_studying" value="Y" <?php if($_SESSION['a_sibling_studying'] == 'Y') { echo 'checked'; } ?>>&nbsp;<span style=" display: inline-block; font-size: 20px; margin-left: 10px; margin-right: 25px; ">Yes</span> &nbsp;
                                          <input style="margin:20px 0 8px" type="radio" placeholder="" class="m-wrap" name="sibling_studying" value="N" <?php if($_SESSION['a_sibling_studying'] == 'N') { echo 'checked'; } ?>>&nbsp;<span style=" display: inline-block; font-size: 20px; margin-left: 10px; margin-right: 25px; ">No</span>
                                       </div> 
                                  </div>
                              </div>
                              
                              <div class="controls-row" id="sibling_div">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px;margin-left:0px;">Registration No. of the sibling <span class="required">*</span></label>
                                       <div class="controls">                   
                                             <input type="text" placeholder="" class="span6 m-wrap" name="sibling_regno" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_sibling_regno'])) { echo $_SESSION['a_sibling_regno']; } ?>">
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px;margin-left:0px;">Name of Sibling <span class="required">*</span></label>
                                       <div class="controls">                   
                                               <input type="text" placeholder="" class="span6 m-wrap" name="sibling_name" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_sibling_name'])) { echo $_SESSION['a_sibling_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row col-md-12">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Sibling's Class <span class="required">*</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Section <span class="required">*</span></label>
                                       <div class="controls">                   
                                          <select name="std" id="std" style="width:140px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std_12();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>" <?php if(isset($_SESSION['a_sibling_std'])) { if($_SESSION['a_sibling_std'] == $row_std['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        
                                        <span id="div_section">
                                        <select name="section" id="section" style="width:140px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
											  $sibling_std = '';
											  if(isset($_SESSION['a_sibling_std']))
											  {
												  $sibling_std = $_SESSION['a_sibling_std'];
											  }
                                              get_std_section($sibling_std);
                                              while($row_sec = mysqli_fetch_array($getstdsection)) {
                                            ?>
                                             <option value="<?php echo $row_sec['id'] ?>" <?php if(isset($_SESSION['a_sibling_section'])) { if($_SESSION['a_sibling_section'] == $row_sec['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_sec['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="section" generated="true" class="error-inline" id="error_section" style="margin-left:0px; display:none;" ></span>
                                        </span>
                                       </div>
                                   </div>
                              </div>
                              
                              <?php if(isset($_SESSION['a_category']) && $_SESSION['a_category'] == 7) { ?>
                              
                              <?php } else if(isset($_SESSION['a_category']) && $_SESSION['a_category'] == 12)  { ?>		
                             
                             <?php } else { ?>		
                             
                              <style>
								#staff_div
								{
									display:none;
								}
						     </style>
                             
                             <?php } ?>
                              <div class="controls-row" id="staff_div">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;" id="staff_label">
                                       <?php  if(isset($_SESSION['a_category']) && $_SESSION['a_category'] == 7) {  ?>
                                       Name of the Alumni
                                       <?php } else if(isset($_SESSION['a_category']) && $_SESSION['a_category'] == 12) { ?>
                                       Name of the Staff 
                                       <?php } ?>
                                       <span class="required">*</span></label>
                                       <div class="controls">                   
                                               <input type="text" placeholder="" class="span6 m-wrap" name="staff_name" style="width:260px; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_staff_name'])) { echo $_SESSION['a_staff_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;" id="laa_label">
                                        <?php  if(isset($_SESSION['a_category']) && $_SESSION['a_category'] == 7) {  ?>
                                       LAA Membership No. (Alumni)
                                       <?php } else if(isset($_SESSION['a_category']) && $_SESSION['a_category'] == 12) { ?>
                                      UAN No. (STAFF)
                                       <?php } ?>
                                        <span class="required">*</span></label>
                                       <div class="controls">                   
                                               <input type="text" placeholder="" class="span6 m-wrap" name="uan_no" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_uan_no'])) { echo $_SESSION['a_uan_no']; } ?>">
                                       </div>
                                   </div>
                              </div>
                              
                              
                              
                              <div class="controls-row">
                                  <div class="form-actions">
                                    <input type="submit" value="Next" class="btn btn-blue" style="width: 152px;margin-right:25px;background: green;color: #fff;">
                                    <?php /*?><a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a><?php */?>
                                    
                                  </div>
                              </div> 
                            </form>
                         
                </div>
              
         
          
						
						<div class="col-md-6">
						    <img src="<?php echo WB_STYLE_URL; ?>assets/img/kps_admission_form.jpg" class="img-responsive m-none">
						</div>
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
		
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
                  <li class="active-green"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">02</span> <span class="tex">Student Details</span></a></li>
                  <li class="actives"><a href="#"><span class="num">03</span> <span class="tex">Parent Details</span></a></li>
                  <li class=""><a href="#"><span class="num">04</span> <span class="tex">File Upload</span></a></li>
                  <li class=""><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class=""><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
               </ul>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                    
                            <?php
							  get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal row" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_Parent">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                            
                            
                            <div class="col-md-12">
                                <div class=" ms-panel" style="padding-bottom:5px;">
                                 <p style="margin-bottom: 5px; font-size:12px; color:#f00">Note : In case of single parent the same number to be entered.</p>
                                 </div>
                                </div>
                            
                                <div class="col-md-6">
                              <div class=" ms-panel">
                                  <div class="ms-panel-header">
                                       <h5>Father's Information</h5>
                                  </div>
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Father's Name <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                        <!--<input type="text" placeholder="" class="span6 m-wrap" name="father_name" required style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_name'])) { echo $_SESSION['a_father_name']; } ?>">-->
                                        
                                        <input type="text" class="span6 m-wrap nospace" name="f_f_name" placeholder="FIRST NAME" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_f_f_name'])) { echo $_SESSION['a_f_f_name']; } ?>" required>
                                        <input type="text" class="span6 m-wrap nospace" name="f_m_name" placeholder="MIDDLE NAME" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_f_m_name'])) { echo $_SESSION['a_f_m_name']; } ?>" />
                                        <input type="text" class="span6 m-wrap nospace" name="f_l_name" placeholder="TITLE" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_f_l_name'])) { echo $_SESSION['a_f_l_name']; } ?>" />
                                      
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Father's Qualification<span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" required class="span6 m-wrap" name="father_qualification" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_qualification'])) { echo $_SESSION['a_father_qualification']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Father's Occupation<span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                         <input type="text" placeholder="" required class="span6 m-wrap" name="father_occupation" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_occupation'])) { echo $_SESSION['a_father_occupation']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Father's Firm Name</label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder=""  class="span6 m-wrap" name="father_firm_name" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_firm_name'])) { echo $_SESSION['a_father_firm_name']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Father's Designation<span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                         <input type="text" placeholder="" required class="span6 m-wrap" name="father_designation" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_designation'])) { echo $_SESSION['a_father_designation']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Father's Annual Income</label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="father_annual_income" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_annual_income'])) { echo $_SESSION['a_father_annual_income']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Father's Mobile No. <span class="required">*</span> <span class="help-inline small">[Mobile no. must be 10 digit]</span></label>
                                       <div class="controls col-md-9">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no" pattern="[0-9]{10}" style="margin-right:5px; width:100%" required value="<?php if(isset($_SESSION['a_mobile_no'])) { echo $_SESSION['a_mobile_no']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Father's Email Id <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                          <input type="email" placeholder="" class="span6 m-wrap" name="email_id" required style="width:100%;" value="<?php if(isset($_SESSION['a_email_id'])) { echo $_SESSION['a_email_id']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              </div>
                              </div>
                                <div class="col-md-6">
                              <div class=" ms-panel">
                                  <div class="ms-panel-header">
                                       <h5>Mother's Information</h5>
                                  </div>
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Mother's Name <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                         <!--<input type="text" placeholder="" class="span6 m-wrap" name="mother_name" required style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_name'])) { echo $_SESSION['a_mother_name']; } ?>">-->
                                         
                                         <input type="text" class="span6 m-wrap nospace" name="m_f_name" placeholder="FIRST NAME" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_m_f_name'])) { echo $_SESSION['a_m_f_name']; } ?>" required>
                                        <input type="text" class="span6 m-wrap nospace" name="m_m_name" placeholder="MIDDLE NAME" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_m_m_name'])) { echo $_SESSION['a_m_m_name']; } ?>" />
                                        <input type="text" class="span6 m-wrap nospace" name="m_l_name" placeholder="TITLE" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_m_l_name'])) { echo $_SESSION['a_m_l_name']; } ?>" />
                                      
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Mother's Qualification<span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                          <input type="text" placeholder="" required class="span6 m-wrap" name="mother_qualification" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_qualification'])) { echo $_SESSION['a_mother_qualification']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Mother's Occupation<span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                         <input type="text" placeholder="" required class="span6 m-wrap" name="mother_occupation" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_occupation'])) { echo $_SESSION['a_mother_occupation']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Mother's Firm Name</label>
                                       <div class="controls col-md-9">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="mother_firm_name" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_firm_name'])) { echo $_SESSION['a_mother_firm_name']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Mother's Designation<span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                         <input type="text" placeholder="" required class="span6 m-wrap" name="mother_designation" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_designation'])) { echo $_SESSION['a_mother_designation']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Mother's Annual Income</label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="mother_annual_income" style="width:100%; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_annual_income'])) { echo $_SESSION['a_mother_annual_income']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Mother's Mobile No. <span class="required">*</span><span class="help-inline small">[Mobile no. must be 10 digit]</span></label>
                                       <div class="controls col-md-9">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="m_mobile_no" pattern="[0-9]{10}" required style="margin-right:5px; width:100%" value="<?php if(isset($_SESSION['a_m_mobile_no'])) { echo $_SESSION['a_m_mobile_no']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Mother's Email Id <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                          <input type="email" placeholder="" class="span6 m-wrap" name="m_email_id" style="width:100%;" required value="<?php if(isset($_SESSION['a_m_email_id'])) { echo $_SESSION['a_m_email_id']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              </div>
                              </div>
                                <div class="col-md-6">
                              <div class=" ms-panel">
                                  <div class="ms-panel-header">
                                       <h5>Residential Address</h5>
                                  </div>
                                    
                              
                             <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">District <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_district" id="res_district" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_res_district'])) { echo $_SESSION['a_res_district']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">City <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_city" id="res_city" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_city']) && !empty($_SESSION['a_res_city'])) { echo $_SESSION['a_res_city']; } else { echo ''; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">State <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_state" id="res_state" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_state']) && !empty($_SESSION['a_res_state'])) { echo $_SESSION['a_res_state']; } else { echo ''; } ?>">
                                           

                                       </div> 
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Pincode <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_pincode" id="res_pincode" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_pincode']) && !empty($_SESSION['a_res_pincode'])) { echo $_SESSION['a_res_pincode']; } else { echo ''; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Residential Address<span class="required">*</span></label>
                                       <div class="controls">
                                         <textarea class="span6" name="res_address" id="res_address" style="width: 100%; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_res_address'])) { echo $_SESSION['a_res_address']; } ?></textarea>
                                       </div>
                                   </div>
                             </div>
                              </div>
                              </div>
                                <div class="col-md-6">
                              <div class=" ms-panel">
                                  <div class="ms-panel-header">
                                       <h5>Permanent Address <span1 style= "float:right; color:blue"><input type="checkbox" name="same_as" id="same_as" value="eql" style="margin-left:0px; margin-bottom:0px; color:blue" />&nbsp;Same as Residential</span1></h5>
                                  </div>
                              
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">District <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="district" id="district" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_district'])) { echo $_SESSION['a_district']; } ?>">
                                       </div>
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">City <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="city" id="city" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_city']) && !empty($_SESSION['a_city'])) { echo $_SESSION['a_city']; } else { echo ''; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">State <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="state" id="state" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_state']) && !empty($_SESSION['a_state'])) { echo $_SESSION['a_state']; } else { echo ''; } ?>">
                                       </div> 
                                   </div>
                                   <div class="row">
                                       <label class="control-label col-md-3" style="padding-top:5px;">Pincode <span class="required">*</span></label>
                                       <div class="controls col-md-9">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="pincode" id="pincode" style="width:100%; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_pincode']) && !empty($_SESSION['a_pincode'])) { echo $_SESSION['a_pincode']; } else { echo ''; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                  
                                   
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:5px; width:100%">Permanent Address<span class="required">* </span> 
                                       
                                       
                                       </label>
                                       <div class="controls">
                                         <textarea class="span6" name="address" id="address" style="width: 100%; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_address'])) { echo $_SESSION['a_address']; } ?></textarea>
                                       </div>
                                   </div>
                              </div>
                              
                              </div>
                              </div>
                              
                              <div class="col-md-12">
                                  <div class=" ms-panel">
                                      
                                      <div class="row">
                                           <div class="controls-row col-md-12">
                                               <div class="row">
                                                   <label class="control-label col-md-3" style="padding-top:5px;">Candidate stays with a local Guardian?</label>
                                                   <div class="controls col-md-3">
                                                     <input style="margin:20px 0 8px" type="radio" placeholder="" class="m-wrap rd_local_grd" name="rd_local_grd" style="" value="Y" <?php if(isset($_SESSION['a_rd_local_grd']) && $_SESSION['a_rd_local_grd'] == 'Y') { echo 'checked'; } ?>><span style=" display: inline-block; font-size: 20px; margin-left: 10px; margin-right: 25px; "> Yes</span>&nbsp;
                                                     <input style="margin:20px 0 8px" type="radio" placeholder="" class="m-wrap rd_local_grd" name="rd_local_grd" style="" value="N" <?php if(isset($_SESSION['a_rd_local_grd']) && $_SESSION['a_rd_local_grd'] == 'N') { echo 'checked'; } ?>><span style=" display: inline-block; font-size: 20px; margin-left: 10px; margin-right: 25px; ">No</span>
                                                   </div>
                                               </div>
                                           </div>
                                       </div>
                                       
                                <div class="row" id="dv_guardian" style="<?php if(isset($_SESSION['a_rd_local_grd']) && $_SESSION['a_rd_local_grd'] == 'N') { echo 'display:none'; } ?>">           
                                
                                    <div class="row">       
                                        <div class="controls-row col-md-4" >
                                           <div class="row">
                                               <label class="control-label col-md-12" style="padding-top:5px;">Guardian's Name <span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="g_f_name" placeholder="FIRST NAME" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_g_f_name'])) { echo $_SESSION['a_g_f_name']; } ?>" >
                                               </div>
                                           </div>
                                           
                                        </div>
                                      
                                        <div class="controls-row col-md-4" >
                                           <div class="row">
                                               <label class="control-label col-md-5" style="padding-top:5px;">&nbsp; </label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="g_m_name" placeholder="MIDDLE NAME" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_g_m_name'])) { echo $_SESSION['a_g_m_name']; } ?>" />
                                               </div>
                                           </div>
                                           
                                        </div>
                                      
                                        <div class="controls-row col-md-4" >
                                           <div class="row">
                                               <label class="control-label col-md-5" style="padding-top:5px;">&nbsp;</label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="g_l_name" placeholder="TITLE" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_g_l_name'])) { echo $_SESSION['a_g_l_name']; } ?>" >
                                               </div>
                                           </div>
                                           
                                        </div>
                                    </div>
                                    
                                    <div class="row">       
                                        <div class="controls-row col-md-4" >
                                           <div class="row">
                                               <label class="control-label col-md-12" style="padding-top:5px;">Relationship with the candidate <span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="g_relation_w_cand" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_g_relation_w_cand'])) { echo $_SESSION['a_g_relation_w_cand']; } ?>">
                                               </div>
                                           </div>
                                           
                                        </div>
                                      
                                        <div class="controls-row col-md-4" >
                                           <div class="row">
                                               <label class="control-label col-md-5" style="padding-top:5px;">Occupation&nbsp; <span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="g_occupation" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_g_occupation'])) { echo $_SESSION['a_g_occupation']; } ?>" />
                                               </div>
                                           </div>
                                           
                                        </div>
                                      
                                        <div class="controls-row col-md-4" >
                                           <div class="row">
                                               <label class="control-label col-md-5" style="padding-top:5px;">Designation&nbsp;</label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="g_designation" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_g_designation'])) { echo $_SESSION['a_g_designation']; } ?>">
                                               </div>
                                           </div>
                                           
                                        </div>
                                    </div>
                                    
                                    <div class="row">       
                                        <div class="controls-row col-md-4">
                                           <div class="row">
                                               <label class="control-label col-md-12" style="padding-top:5px;">Annual Income </label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="g_annual_income" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_g_annual_income'])) { echo $_SESSION['a_g_annual_income']; } ?>">
                                               </div>
                                           </div>
                                           
                                        </div>
                                      
                                        <div class="controls-row col-md-4">
                                           <div class="row">
                                               <label class="control-label col-md-5" style="padding-top:5px;">Mobile No.&nbsp; <span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="g_mobile_no" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_g_mobile_no'])) { echo $_SESSION['a_g_mobile_no']; } ?>" />
                                               </div>
                                           </div>
                                           
                                        </div>
                                      
                                        <div class="controls-row col-md-4">
                                           <div class="row">
                                               <label class="control-label col-md-5" style="padding-top:5px;">Email ID&nbsp;<span class="required">*</span></label>
                                               <div class="controls col-md-12">
                                                <input type="text" class="span6 m-wrap nospace" name="g_email_id" placeholder="" style="width:100%; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_g_email_id'])) { echo $_SESSION['a_g_email_id']; } ?>">
                                               </div>
                                           </div>
                                           
                                        </div>
                                    </div>
                                      
                                    </div>
                                  
                                  </div>
                              </div>
                              
                              
                                <div class="col-md-12" style="display:none">
                                  <div class=" ms-panel">
                                    <div class="row">
                                    <div class="controls-row col-md-4">
                                       <div class="row">
                                           <label class="control-label col-md-12" style="padding-top:5px;">Phone : Res (P&T)</label>
                                           <div class="controls col-md-12">
                                             <input type="text" placeholder="" class="span6 m-wrap" name="res_phone" style="width:100%;" value="<?php if(isset($_SESSION['a_res_phone'])) { echo $_SESSION['a_res_phone']; } ?>">
                                           </div>
                                       </div>
                                       </div>
                                    <div class="controls-row col-md-4" style="display:none">
                                       <div class="row">
                                           <label class="control-label col-md-12" style="padding-top:5px;">Tisco</label>
                                           <div class="controls col-md-12">
                                              <input type="text" placeholder="" class="span6 m-wrap" name="res_tisco" style="width:100%;" value="<?php if(isset($_SESSION['a_res_tisco'])) { echo $_SESSION['a_res_tisco']; } ?>">
                                           </div>     
                                       </div>
                                       </div>
                                    <div class="controls-row col-md-4">
                                       <div class="row">
                                           <label class="control-label col-md-12" style="padding-top:5px;">Office (P&T)</label>
                                           <div class="controls col-md-12">
                                              <input type="text" placeholder="" class="span6 m-wrap" name="office_phone" style="width:100%;" value="<?php if(isset($_SESSION['a_office_phone'])) { echo $_SESSION['a_office_phone']; } ?>">
                                           </div>     
                                       </div>
                                       </div>
                                    <div class="controls-row col-md-4" style="display:none">
                                       <div class="row">
                                           
                                       </div>
                                       </div>
                                    <div class="controls-row col-md-4"style="display:none">
                                       <div class="row">
                                           <label class="control-label col-md-12" style="padding-top:5px;">Tisco</label>
                                           <div class="controls col-md-12">
                                              <input type="text" placeholder="" class="span6 m-wrap" name="office_tisco" style="width:100%;" value="<?php if(isset($_SESSION['a_office_tisco'])) { echo $_SESSION['a_office_tisco']; } ?>">
                                           </div>     
                                       </div>
                                  </div>
                                    <div class="controls-row col-md-4">
                                       <div class="row">
                                           <label class="control-label col-md-12" style="padding-top:5px;">Father's UID No. </label>
                                           <div class="controls col-md-12">
                                             <input type="text" placeholder="" class="span6 m-wrap numbersOnly" style="width:100%;" name="father_uid" maxlength="12" pattern="[0-9]{12}" style="margin-right:5px;" value="<?php if(isset($_SESSION['a_father_uid'])) { echo $_SESSION['a_father_uid']; } ?>">
                                           </div>
                                       </div>
                                       
                                  </div>
                                  </div>
                                  </div>
                              </div>
                              
                                <div class="col-md-12">
                              <div class="controls-row">
                                  <div class="form-actions">
                                    
                                    <a style="padding:1rem; margin-right: 10px; min-width:150px; margin-bottom:20px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning col-md-4">Back</a>
                                    
                                    <input type="submit" value="Next" class="btn btn-blue col-md-4" style="background:green; min-width:150px; margin-bottom:20px; color:#fff;">
                                    
                                  </div>
                              </div> 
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
         
         <?php if($action_type == 'step4') { ?>
        
        <div class="page-middle">
            
            <div class="container">
		
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
                  <li class="active-green"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">02</span> <span class="tex">Student Details</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">03</span> <span class="tex">Parent Details</span></a></li>
                  <li class="actives"><a href="#"><span class="num">04</span> <span class="tex">File Upload</span></a></li>
                  <li class=""><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class=""><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
               </ul>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
               
                            <?php
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
							
                          <p style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; margin: 0px auto; text-align: center; color: #f00; font-weight: bold; margin-bottom: 10px;" >The photo uploaded should be clear (not hazy) and formal.</p>
                   
                          <p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff7d03; font-weight: bold; margin-bottom: 10px;" >The Image Size should be less than 120 KB and the extension of image should be .jpeg/.jpg</p>
                   
                          
                            <div class="col-md-6">
                                <div class="form-panel  ms-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form" onsubmit="return validateform();">
                            <input type="hidden" name="action" value="Add_Application_File">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Candidate's Photo <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                         <input type="file" class="span6" name="photo" id="photo" onchange="preview_student_image();" <?php if(!isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) { echo 'required'; } ?>  />
                                         <div id="student_image_preview">
                                           <?php
										     if(isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStr']; ?>" alt="">
                                                  <input type="hidden" name="val_photo" id="val_photo" value="<?php echo $_SESSION['a_ImageStr']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Photo With Parents </label>
                                       <div class="controls col-md-7">
                                         <input type="file" class="span6" name="photoparent" id="photoparent" onchange="preview_parent_image();" <?php if(!isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStrParent'])) { echo ''; } ?> />
                                         <div id="parent_image_preview">
                                            <?php
										     if(isset($_SESSION['a_ImageStrParent']) && !empty($_SESSION['a_ImageStrParent'])) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStrParent']; ?>" alt="">
                                               <input type="hidden" name="val_photoparent" id="val_photoparent" value="<?php echo $_SESSION['a_ImageStrParent']; ?>" />
                                                 <?php
											 }
										    ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Birth Certificate <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                         <input type="file" class="span6" name="documents" id="documentfile" onchange="preview_birth_image();" <?php if(!isset($_SESSION['a_documentStr']) && !empty($_SESSION['a_documentStr'])) { echo 'required'; } ?>  />
                                         <div id="birth_image_preview">
                                           <?php
										     if(isset($_SESSION['a_documentStr']) && !empty($_SESSION['a_documentStr'])) {
												 ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_documentStr']; ?>" alt="">
                                             <input type="hidden" name="val_documentfile" id="val_documentfile" value="<?php echo $_SESSION['a_documentStr']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                       
                                       
                                   </div>
                              </div>
                              
                              
                              
                              
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Aadhar card of student </label>
                                       <div class="controls col-md-7">
                                         <input type="file" class="span6" name="aadharimage" id="aadharimage" onchange="preview_aadhar_image();" <?php if(!isset($_SESSION['a_ImageAadhar']) && !empty($_SESSION['a_ImageAadhar'])) { echo 'required'; } ?>  />
                                         <div id="aadhar_image_preview">
                                           <?php
										     if(isset($_SESSION['a_aadharImageStr']) && !empty($_SESSION['a_aadharImageStr'])) {
												 ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_aadharImageStr']; ?>" alt="">
                                             <input type="hidden" name="val_aadharimage" id="val_aadharimage" value="<?php echo $_SESSION['a_aadharImageStr']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                         <p style="color:#f00;">Aadhar Card details to be uploaded within the next two months in the same link to avoid inconveniences.</p>
                                       </div>
                                   </div>
                              </div>
                              
                              <?php if($link_std_id > 30) { ?>
                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Transfer Certificate <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                         <input type="file" class="span6" name="tcimage" id="tcimage" onchange="preview_tc_image();" <?php if(!isset($_SESSION['a_ImageTC']) && !empty($_SESSION['a_ImageTC'])) { echo 'required'; } ?>  />
                                         <div id="tc_image_preview">
                                           <?php
										     if(isset($_SESSION['a_ImageTC']) && !empty($_SESSION['a_ImageTC'])) {
												 ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageTC']; ?>" alt="">
                                             <input type="hidden" name="val_tcimage" id="val_tcimage" value="<?php echo $_SESSION['a_ImageTC']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>

                              <div class="controls-row">
                                   <div class="row">
                                       <label class="control-label col-md-5" style="padding-top:5px;">Last Year's Report Card <span class="required">*</span></label>
                                       <div class="controls col-md-7">
                                         <input type="file" class="span6" name="rcimage" id="rcimage" onchange="preview_rc_image();" <?php if(!isset($_SESSION['a_ImageRC']) && !empty($_SESSION['a_ImageRC'])) { echo 'required'; } ?>  />
                                         <div id="rc_image_preview">
                                           <?php
										     if(isset($_SESSION['a_ImageRC']) && !empty($_SESSION['a_ImageRC'])) {
												 ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageRC']; ?>" alt="">
                                             <input type="hidden" name="val_rcimage" id="val_rcimage" value="<?php echo $_SESSION['a_ImageRC']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              <?php
                              }
                              ?>
                              
                              <!--<div class="controls controls-row" id="mult_cert" style="margin-left: 0px; float: right; width: 355px;">
                                      
                              </div>-->
                              
                             
                              <div class="controls-row" <?php if($_SESSION['a_religion'] != 2) { echo 'style="display:none"'; } ?>>
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;">Baptism Certificate
                                       
                                       <?php if($_SESSION['a_religion'] == 2) { ?>
                                       <span class="required">*</span>
                                       <?php } ?>
                                       
                                       </label>
                                       <input type="hidden" name="ReligionID" id="ReligionID" value="<?php echo $_SESSION['a_religion']; ?>" />
                                       
                                       <div class="controls">
                                       <span style="color:#ff7d03">Document for Christian/Roman Catholic</span>
                                         <input type="file" class="span6" name="religionimage" id="religionimage" onchange="preview_religion_image();" />
                                         <div id="religion_image_preview">
                                            <?php
										     if(isset($_SESSION['a_religionImageStr']) && !empty($_SESSION['a_religionImageStr'])) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_religionImageStr']; ?>" alt="">
                                                 <input type="hidden" name="val_religionimage" id="val_religionimage" value="<?php echo $_SESSION['a_religionImageStr']; ?>" />
                                                 <?php
											 }
										    ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                            
                              
                             
                              <div class="controls-row" <?php if($_SESSION['a_caste'] == 2) { echo 'style="display:none"'; } ?>>
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;">Caste Certificate
                                       <?php if($_SESSION['a_caste'] != 2) { ?>
                                       <span class="required">*</span>
                                       <?php } ?>
                                       </label>
                                        <input type="hidden" name="CasteID" id="CasteID" value="<?php echo $_SESSION['a_caste']; ?>" />
                                       <div class="controls">
                                       <span style="color:#ff7d03">Document for Caste (Not required for General) <br/>
                                       Note : Caste Certificate of candidate either parent is accepted</span>
                                         <input type="file" class="span6" name="casteimage" id="casteimage" onchange="preview_caste_image();" />
                                         <div id="caste_image_preview">
                                            <?php
										     if(isset($_SESSION['a_casteImageStr']) && !empty($_SESSION['a_casteImageStr'])) {
												 ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_casteImageStr']; ?>" alt="">
                                             <input type="hidden" name="val_casteimage" id="val_casteimage" value="<?php echo $_SESSION['a_casteImageStr']; ?>" />
                                                 <?php
											 }
										    ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="controls-row" <?php if($_SESSION['a_category'] == 6 || $_SESSION['a_category'] == 7) { echo 'style="display:none"'; } ?>>
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;">Category Certificate
                                       <?php if($_SESSION['a_category'] != 6 && $_SESSION['a_category'] != 7) { ?>
                                       <span class="required">*</span>
                                       <?php } ?>
                                       </label>
                                       <input type="hidden" name="CategoryID" id="CategoryID" value="<?php echo $_SESSION['a_category']; ?>" />
                                       <div class="controls">
                                        <span style="color:#ff7d03">Document for Category  (<b><?php get_category_details($_SESSION['a_category']); if($_SESSION['a_category'] == '3') { echo 'Medical Book First Page'; } else { echo $category_name; } ?></b>)</span>
                                         <input type="file" class="span6" name="categoryimage" id="categoryimage" onchange="preview_category_image();" />
                                         <div id="category_image_preview">
                                            <?php
										     if(isset($_SESSION['a_categoryImageStr']) && !empty($_SESSION['a_categoryImageStr'])) {
												 ?>
                                       <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_categoryImageStr']; ?>" alt="">
                                       <input type="hidden" name="val_categoryimage" id="val_categoryimage" value="<?php echo $_SESSION['a_categoryImageStr']; ?>" />
                                                 <?php
											 }
										    ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              
                              
                              <div class="controls-row" <?php if($_SESSION['a_sibling_studying'] == 'N') { echo 'style="display:none"'; } ?>>
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;">Scanned 1st pg of siblings school diary (Particulars of student)
                                       <span class="required">*</span>
                                       </label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="siblingimage" id="siblingimage" onchange="preview_sibling_image();" />
                                         <div id="category_image_preview">
                                            <?php
										     if(isset($_SESSION['a_siblingImageStr']) && !empty($_SESSION['a_siblingImageStr'])) {
												 ?>
                                       <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_siblingImageStr']; ?>" alt="">
                                       <input type="hidden" name="val_siblingimage" id="val_siblingimage" value="<?php echo $_SESSION['a_siblingImageStr']; ?>" />
                                                 <?php
											 }
										    ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              
                              <div class="controls-row" <?php if($_SESSION['a_category'] != 7) { echo 'style="display:none"'; } ?>>
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;">Alumni Certificate
                                       <?php if($_SESSION['a_category'] == 7) { ?>
                                       <span class="required">*</span>
                                       <?php } ?>
                                       </label>
                                      
                                       <div class="controls">
                                        <span style="color:#ff7d03">Document for Alumni Certificate</span>
                                         <input type="file" class="span6" name="alumniimage" id="alumniimage" onchange="preview_alumni_image();" />
                                         <div id="alumni_image_preview">
										<?php
                                         if(isset($_SESSION['a_alumniImageStr']) && !empty($_SESSION['a_alumniImageStr'])) {
                                        ?>
                                       <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_alumniImageStr']; ?>" alt="">
                                       <input type="hidden" name="val_alumniimage" id="val_alumniimage" value="<?php echo $_SESSION['a_alumniImageStr']; ?>" />
                                       <?php
                                         }
                                        ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
              
                              
                              <div class="col-mds">
                              <div class="controls-row">
                                  <div class="form-actions">
                                      <div class="col-md-6">
                                    <a style="padding: 1rem; min-width:150px; margin-right:10px; margin-top:20px; width:100%; margin-bottom:20px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a>
                                  </div>
                                  
                                      <div class="col-md-6">
                                    <input type="submit" value="Next" class="btn btn-blue" style="background:green; min-width:150px; width:100% !important; margin-top:20px !important; margin-right:0px !important; margin-left:0px !important; margin-bottom:20px; color:#fff;">
                                    </div>
                                    
                                  </div>
                              </div> 
                              </div> 
                            </form>
                         
                </div>
                            </div>
                            
                            <div class="col-md-6">
						        <img src="<?php echo WB_STYLE_URL; ?>assets/img/upload.png" class="img-responsive m-none">
						    </div>
              
         
          
						</div>
                    </div>
                </div>
            </div>
        </div>
        

<script type="text/javascript">
function validateform() {

   var photo = document.getElementById('photo'); 
   var photoparent = document.getElementById('photoparent'); 
   var documentfile = document.getElementById('documentfile'); 
   
   var ReligionID = document.getElementById('ReligionID'); 
   var religionimage = document.getElementById('religionimage'); 
   
   var CasteID = document.getElementById('CasteID'); 
   var casteimage = document.getElementById('casteimage');
   
   var CategoryID = document.getElementById('CategoryID'); 
   var categoryimage = document.getElementById('categoryimage');
   var alumniimage = document.getElementById('alumniimage');
   
   
   if (!photo) {
        alert("couldn't find the fileinput");
        return false;
    }  
   if (!photoparent) {
        alert("couldn't find the fileinput");
        return false;
    }  
   if (!documentfile) {
        alert("couldn't find the fileinput");
        return false;
    } 
	 	
   if (!religionimage) {
        alert("couldn't find the fileinput");
        return false;
    } 
   if (!casteimage) {
        alert("couldn't find the fileinput");
        return false;
    } 
   if (!categoryimage) {
        alert("couldn't find the fileinput");
        return false;
    }
   if (!alumniimage) {
        alert("couldn't find the fileinput");
        return false;
    }
	
	var val_photo = '';
	if(document.getElementById('val_photo'))
	{
		val_photo = document.getElementById('val_photo').value;
	}
	var val_photoparent = '';
	if(document.getElementById('val_photoparent'))
	{
	    val_photoparent = document.getElementById('val_photoparent').value;
	}
	var val_documentfile = '';
	if(document.getElementById('val_documentfile'))
	{
    	val_documentfile = document.getElementById('val_documentfile').value;
	}
	var val_religionimage = '';
	if(document.getElementById('val_religionimage'))
	{
		val_religionimage = document.getElementById('val_religionimage').value;
	}
	var val_casteimage = '';
	if(document.getElementById('val_casteimage'))
	{
		val_casteimage = document.getElementById('val_casteimage').value;
	}
	var val_categoryimage = '';
	if(document.getElementById('val_categoryimage'))
	{
		val_categoryimage = document.getElementById('val_categoryimage').value;
	}
	var val_alumniimage = '';
	if(document.getElementById('val_alumniimage'))
	{
		val_alumniimage = document.getElementById('val_alumniimage').value;
	}
	
if(val_photo == '')
{	
   if(photo.value == '')
	   {
		   alert("Please upload Photo");
           return false;
	   }
}

/*
if(val_photoparent == '')
{
   if(photoparent.value == '')
	   {
		   alert("Please upload Photo with Parent");
           return false;
	   }
}*/

if(val_documentfile == '')
{
   if(documentfile.value == '')
	   {
		   alert("Please upload Birth Certificate");
           return false;
	   }
}
	
   if(ReligionID.value == 2)	
   {
	  if(val_religionimage == '')
	  {
	   if(religionimage.value == '')
	   {
		   alert("Please upload Baptism Certificate");
           return false;
	   }
	  }
   }
   
   if(CasteID.value != 2)	
   {
	  if(val_casteimage == '')
	  {
	   if(casteimage.value == '')
	   {
		   alert("Please upload Caste Certificate");
           return false;
	   }
	  }
   }
	
   if(CategoryID.value != 6 && CategoryID.value != 7)	
   {
	  if(val_categoryimage == '')
	  {  
	   if(categoryimage.value == '')
	   {
		   alert("Please upload Category Certificate");
           return false;
	   }
	  }
   }
   
   if(CategoryID.value == 7)	
   {
	  if(val_alumniimage == '')
	  {  
	   if(alumniimage.value == '')
	   {
		   alert("Please upload Alumni Certificate");
           return false;
	   }
	  }
   }
	
	var photo_file = photo.files[0];
	if(parseFloat(photo_file.size) > 120000)
	{
		alert("Student Image Size should be less than 120 KB.");
        return false;
	}
	
	var photoparent_file = photoparent.files[0];
	if(parseFloat(photoparent_file.size) > 120000)
	{
		alert("Parent Image Size should be less than 120 KB.");
        return false;
	}
	
	var documentfile_file = documentfile.files[0];
	if(parseFloat(documentfile_file.size) > 120000)
	{
		alert("Birth Certificate Size should be less than 120 KB.");
        return false;
	}
	
	var religionimage_file = religionimage.files[0];
	if(parseFloat(religionimage_file.size) > 120000)
	{
		alert("Baptism Image Size should be less than 120 KB.");
        return false;
	}
	
	var casteimage_file = casteimage.files[0];
	if(parseFloat(casteimage_file.size) > 120000)
	{
		alert("Caste Image Size should be less than 120 KB.");
        return false;
	}
	
	var categoryimage_file = categoryimage.files[0];
	if(parseFloat(categoryimage_file.size) > 120000)
	{
		alert("Category Image Size should be less than 120 KB.");
        return false;
	}
	
	var alumniimage_file = alumniimage.files[0];
	if(parseFloat(alumniimage_file.size) > 120000)
	{
		alert("Alumni Image Size should be less than 120 KB.");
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
		
        
            <div class="middle" style="border-bottom:0;">
                
                <ul class="nav-switcher">
                  <li class="active-green"><a href="#"><span class="num">01</span> <span class="tex">Terms and Conditions</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">02</span> <span class="tex">Student Details</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">03</span> <span class="tex">Parent Details</span></a></li>
                  <li class="active-green"><a href="#"><span class="num">04</span> <span class="tex">File Upload</span></a></li>
                  <li class="actives"><a href="#"><span class="num">05</span> <span class="tex">Preview</span></a></li>
                  <li class=""><a href="#"><span class="num">06</span> <span class="tex">Payment</span></a></li>
                  
               </ul>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <div class="page-middle">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-panel  ms-panel">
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
                                          Student Photo : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
                                          Birth Certificate : &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
                                       <td>
                                           <?php
										     if(isset($_SESSION['a_aadharImageStr']) && !empty($_SESSION['a_aadharImageStr'])) {
												 ?>
                                                 Aadhar Card : 
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_aadharImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                       <td>
                                         
                                           <?php
										     if(isset($_SESSION['a_ImageTC']) && !empty($_SESSION['a_ImageTC'])) {
												 ?>
                                                 Transfer Certificate : 
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageTC']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                     </tr>
                                     
                                     <tr>
                                       <td>
                                            <?php
										     if(isset($_SESSION['a_ImageRC']) && !empty($_SESSION['a_ImageRC'])) {
												 ?>
                                                 Report Card : 
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageRC']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                       <td>
                                         &nbsp;
                                          
                                       </td>
                                     </tr>
                                     
                                     <tr>
                                       
                                       <td colspan="2">
                                           <?php
										     if(isset($_SESSION['a_religionImageStr']) && !empty($_SESSION['a_religionImageStr'])) {
												 ?>
                                                 Baptism Certificate : &nbsp;
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_religionImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                     </tr>
                                     
                                     <tr>
                                       <td>
                                          
                                           <?php
										     if(isset($_SESSION['a_categoryImageStr']) && !empty($_SESSION['a_categoryImageStr'])) {
												 ?>
                                                 Category Certificate : 
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_categoryImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                       <td>
                                           <?php
										     if(isset($_SESSION['a_alumniImageStr']) && !empty($_SESSION['a_alumniImageStr'])) {
												 ?>
                                                 Alumni Certificate : 
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_alumniImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                     </tr>
                                     
                                     <tr>
                                       <td>
                                          
                                           <?php
										     if(isset($_SESSION['a_tatasteelImageStr']) && !empty($_SESSION['a_tatasteelImageStr'])) {
												 ?>
                                                 Medical Book : 
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_tatasteelImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                       <td>
                                           <?php
										     if(isset($_SESSION['a_siblingImageStr']) && !empty($_SESSION['a_siblingImageStr'])) {
												 ?>
                                                 School Diary : 
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_siblingImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Candidate's Name : </span> <?php echo $_SESSION['a_name']; ?></td>
                                         <td><span>Gender : </span> <?php echo $_SESSION['a_sex']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>D.O.B : </span> <?php 
										  $p_dob =  $_SESSION['a_dob_year'].'-'.$_SESSION['a_dob_month'].'-'.$_SESSION['a_dob_day'];
										  echo date('d M Y', strtotime($p_dob)); ?></td>
                                         <td class="alt"><span>Place of Birth : </span> <?php echo $_SESSION['a_birth_place']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Birth District : </span> <?php echo $_SESSION['a_birth_dist']; ?></td>
                                         <td><span>Birth State : </span> <?php echo $_SESSION['a_birth_state']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>Religion : </span> 
										 <?php  get_religion_details($_SESSION['a_religion']); echo $religion_name; 
										     if($_SESSION['a_religion'] == 8)
											 {
												 echo '('.$_SESSION['a_other_religion'].')';
											 }
										 ?>
                                         </td>
                                      <!--   <td class="alt"><span>Caste : </span> <?php get_caste_details($_SESSION['a_caste']); echo $caste_name; ?></td> -->
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Category : </span> <?php  get_category_details($_SESSION['a_category']); echo $category_name; ?></td>
                                         <td><span>Candidate's UID : </span> <?php echo $_SESSION['a_student_aadhar']; ?></td>
                                     </tr>
                                     
                                     <!--
                                     <tr> 
                                         <td><span>Previous school studied in : </span> <?php  echo $_SESSION['a_student_prev_school']; ?></td>
                                         <td><span>Previous class studied in : </span> <?php  get_std_details($_SESSION['a_student_prev_std']); echo $std_name; ?></td>
                                     </tr>
                                     -->
                                     
                                     <?php if($_SESSION['a_category'] == 10) { ?>
                                     <tr> 
                                         <td><span>Name of Sibling : </span> <?php  echo $_SESSION['a_sibling_name']; ?></td>
                                         <td><span>Sibling's Class : </span> <?php 
										 get_std_details($_SESSION['a_sibling_std']);
										 echo $std_name; 
										 get_section_details($_SESSION['a_sibling_section']);
										 echo ' '.$section_name; 
										 ?></td>
                                     </tr>
                                     <?php } ?>
                                     
                                     <?php if($_SESSION['a_category'] == 7) { ?>
                                     <tr> 
                                         <td><span>Name of Alumni : </span>  <?php  echo $_SESSION['a_staff_name']; ?></td>
                                         <td><span>LAA Membership No. : </span> <?php echo $_SESSION['a_uan_no']; ?></td>
                                     </tr>
                                     <?php } ?>
                                     
                                     <?php if($_SESSION['a_category'] == 12) { ?>
                                     <tr> 
                                         <td><span>Name of Staff : </span>  <?php  echo $_SESSION['a_staff_name']; ?></td>
                                         <td><span>UAN No. : </span> <?php echo $_SESSION['a_uan_no']; ?></td>
                                     </tr>
                                     <?php } ?>
                                     
                                     <tr> 
                                         <td class="alt"><span>Father's Name : </span> <?php echo $_SESSION['a_father_name']; ?></td>
                                         <td class="alt"><span><span>Father's Qualification : </span><?php echo $_SESSION['a_father_qualification']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Father's Occupation : </span> <?php echo $_SESSION['a_father_occupation']; ?></td>
                                         <td><span><span>Father's Firm : </span><?php echo $_SESSION['a_father_firm_name']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Father's Mobile : </span> <?php echo $_SESSION['a_mobile_no']; ?></td>
                                         <td><span><span>Father's Email : </span><?php echo $_SESSION['a_email_id']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Father's Designation : </span> <?php echo $_SESSION['a_father_designation']; ?></td>
                                         <td><span><span>Father's Annual Income : </span><?php echo $_SESSION['a_father_annual_income']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>Mother's Name : </span> <?php echo $_SESSION['a_mother_name']; ?></td>
                                         <td class="alt"><span><span>Mother's Qualification : </span><?php echo $_SESSION['a_mother_qualification']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Mother's Occupation : </span> <?php echo $_SESSION['a_mother_occupation']; ?></td>
                                         <td><span><span>Mother's Firm : </span><?php echo $_SESSION['a_mother_firm_name']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Mother's Designation : </span> <?php echo $_SESSION['a_mother_designation']; ?></td>
                                         <td><span><span>Mother's Annual Income : </span><?php echo $_SESSION['a_mother_annual_income']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Mother's Mobile : </span> <?php echo $_SESSION['a_m_mobile_no']; ?></td>
                                         <td><span><span>Mother's Email : </span><?php echo $_SESSION['a_m_email_id']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt" colspan="2"><span>Residential Address : </span> <?php echo $_SESSION['a_res_address']; ?></td>
                                         
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>District : </span> <?php echo $_SESSION['a_res_district']; ?></td>
                                         <td class="alt"><span>City : </span> <?php echo $_SESSION['a_res_city']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>State : </span> <?php echo $_SESSION['a_res_state']; ?></td>
                                         <td><span>Pincode : </span> <?php echo $_SESSION['a_res_pincode']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Permanent Address : </span> <?php echo $_SESSION['a_address']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>District : </span> <?php echo $_SESSION['a_district']; ?></td>
                                         <td><span>City : </span> <?php echo $_SESSION['a_city']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td class="alt"><span>State : </span> <?php echo $_SESSION['a_state']; ?></td>
                                         <td class="alt"><span>Pincode : </span> <?php echo $_SESSION['a_pincode']; ?></td>
                                     </tr>
                                     
                                     <!--
                                     <tr> 
                                         <td class="alt"><span>Phone : Res (P&T) : </span> <?php echo $_SESSION['a_res_phone']; ?></td>
                                         <td class="alt"><span>Office (P&T) : </span> <?php echo $_SESSION['a_office_phone']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Father's UID : </span> <?php echo $_SESSION['a_father_uid']; ?></td>
                                         <td>&nbsp;</td>
                                     </tr>
                                     -->
                                   
                                   
                                     <?php /*?><tr> 
                                         <td class="alt"><span>Phone : Res (P&T) : </span> <?php echo $_SESSION['a_res_phone']; ?></td>
                                         <td class="alt"><span><span>Tisco : </span><?php echo $_SESSION['a_res_tisco']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Office (P&T) : </span> <?php echo $_SESSION['a_office_phone']; ?></td>
                                         <td><span>Tisco : </span> <?php echo $_SESSION['a_office_tisco']; ?></td>
                                     </tr><?php */?>
                                     
                                </table>
                                
                           <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    
                                    <?php if(isset($_SESSION['update_appl_id']) && !empty($_SESSION['update_appl_id'])) { 
									
										 if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') { ?>
										      <input type="submit" value="Print" name="acceptval" class="btn btn-blue" style="width:110px; margin-right:25px;">
										 <?php } else {  ?>
                              <p style="font-family:arial; color:#847f7f; font-size: 14px;">
                              <input type="checkbox" name="accept_terms" required />&nbsp;&nbsp;&nbsp;&nbsp;I have checked the final preview of my application. The details provided by me are true and authentic.
                              <br />
                              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;I shall not ask for any change to the details provided at a later date.
                              </p>
                                               <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-blue" style="background:green; max-width:175px; width:100% !important; margin-top:20px !important; margin-right:0px !important; margin-left:0px !important; margin-bottom:20px; color:#fff;">
                                               <a style="padding: 0.5rem 1rem; max-width:150px; margin-top:20px; width:100%; margin-bottom:20px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
                                         <?php } ?>   
                                         
                                   <?php } else { ?>         
                                   
                              
                             
                              
                              <p style="font-family:arial; color:#d20808; font-size: 14px;">
                             <span style="float:left; height:150px; width:25px;">  <input type="checkbox" name="accept_terms" required /> </span>I have checked the final preview of my application. The details provided by me are true and authentic.
                              <br />
                             I shall not ask for any change to the details provided at a later date.
                              </p>
                              
                             
                                      <div class="col-mds">
                              <div class="controls-row">
                                  <div class="form-actions col-md-12">
                                      <div class="row">
                                      <div class="col-md-4">
                                    <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-blue" style="background:green; max-width:175px; width:100% !important; margin-top:20px !important; margin-right:0px !important; margin-left:0px !important; margin-bottom:20px; color:#fff;">
                                    </div>
                                    <div class="col-md-4">
                                    <a style="padding: 0.5rem 1rem; max-width:150px; margin-top:20px; width:100%; margin-bottom:20px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
                                  </div>
                                  </div>
                                  </div> 
                              </div> 
                              </div> 
                                   <?php } ?>
                                    
                                
                                    
                                  </div>
                              </div> 
                            </form>
						</div>
                              </div> 
                    
                </div>
            </div>
        </div>
        </div>
        </div>
         <?php } ?>
         
    </section>

<?php 
get_view_footer();
?>