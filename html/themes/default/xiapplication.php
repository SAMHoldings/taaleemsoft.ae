<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='application' && $action_type !=='step1' && $action_type !=='step2' && $action_type !=='step3'  && $action_type !=='step4' && $action_type !=='step5' && $action_type !=='step6'  && $action_type !=='step7'){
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
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step3')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step4')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_stream_code']) || empty($_SESSION['a_stream_code']))
	{
		$_SESSION['err'] = "Please fill subject details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step4&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step5')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_father_name']) || empty($_SESSION['a_father_name']))
	{
		$_SESSION['err'] = "Please fill parent details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_stream_code']) || empty($_SESSION['a_stream_code']))
	{
		$_SESSION['err'] = "Please fill subject details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step4&applnk='.$applink_id);
		exit();	
	}
	
}
if($action_type == 'step6')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_father_name']) || empty($_SESSION['a_father_name']))
	{
		$_SESSION['err'] = "Please fill parent details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_stream_code']) || empty($_SESSION['a_stream_code']))
	{
		$_SESSION['err'] = "Please fill subject details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step4&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_ImageStr']) || empty($_SESSION['a_ImageStr']))
	{
		$_SESSION['err'] = "Please upload images and files.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step5&applnk='.$applink_id);
		exit();	
	}
}
if($action_type == 'step7')
{
	if(!isset($_SESSION['application_terms']) || empty($_SESSION['application_terms']))
	{
		$_SESSION['err'] = "Please accept the terms and condtitions.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_name']) || empty($_SESSION['a_name']))
	{
		$_SESSION['err'] = "Please fill student details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_father_name']) || empty($_SESSION['a_father_name']))
	{
		$_SESSION['err'] = "Please fill parent details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_stream_code']) || empty($_SESSION['a_stream_code']))
	{
		$_SESSION['err'] = "Please fill subject details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step4&applnk='.$applink_id);
		exit();	
	}
	if(!isset($_SESSION['a_ImageStr']) || empty($_SESSION['a_ImageStr']))
	{
		$_SESSION['err'] = "Please upload images and files.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step5&applnk='.$applink_id);
		exit();	
	}
	
	if(!isset($_SESSION['new_appl_id']) || empty($_SESSION['new_appl_id']))
	{
		$_SESSION['err'] = "Please fill the details.";
		header('location:'.WB_URL.'xiapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id);
		exit();	
	}
}
check_active_application_link($applink_id);
if (empty($applink_id) || empty($recv_applink_id)){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

get_active_application_link_std_xi('29');
$approws_count = mysqli_num_rows($getactiveapplicationlink);
if($approws_count <= 0)
{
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
				

			var divResult_ix = $('#StreamDetails_IX'); 
			divResult_ix.html('<img style="width:30%" src="<?php echo WB_STYLE_URL.'img/loader.gif'; ?>" alt="">');
				var UrlToPass = 'action=get_stream_details_ix&stream_code='+stream_code;
				$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				url  : '<?php echo WB_URL.'users/findApplFunc/' ?>',
				success: function(responseText){ 
						divResult_ix.html(responseText);
				}
				});	
				
		    var divResult_x = $('#StreamDetails_X'); 
			divResult_x.html('<img style="width:30%" src="<?php echo WB_STYLE_URL.'img/loader.gif'; ?>" alt="">');
				var UrlToPass = 'action=get_stream_details_x&stream_code='+stream_code;
				$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				url  : '<?php echo WB_URL.'users/findApplFunc/' ?>',
				success: function(responseText){ 
						divResult_x.html(responseText);
				}
				});			
		}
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
     
     $("#prev_school").change(function() {
		var prev_school = $('#prev_school').val();
		if(prev_school == 'OTHER')
		{
			 $('#div_other_prev_school').show();
			 $('#div_s_reg_no').hide();
		}
		else if(prev_school == '')
		{
			 $('#div_other_prev_school').hide();
			 $('#div_s_reg_no').hide();
		}
		else
		{
		    $('#div_other_prev_school').hide();
			$('#div_s_reg_no').show();
		}
     });
     
     $("#father_qualification").change(function() {
		var father_qualification = $('#father_qualification').val();
		if(father_qualification == 'Creative profession and others')
		{
			 $('#div_other_f_quali').show();
		}
		else
		{
			 $('#div_other_f_quali').hide();
		}
     });
     
     $("#father_occupation").change(function() {
		var father_occupation = $('#father_occupation').val();
		if(father_occupation == 'OTHER')
		{
			 $('#div_other_f_occup').show();
		}
		else
		{
			 $('#div_other_f_occup').hide();
		}
     });
     
     $("#mother_qualification").change(function() {
		var mother_qualification = $('#mother_qualification').val();
		if(mother_qualification == 'Creative profession and others')
		{
			 $('#div_other_m_quali').show();
		}
		else
		{
			 $('#div_other_m_quali').hide();
		}
     });
     
     $("#mother_occupation").change(function() {
		var mother_occupation = $('#mother_occupation').val();
		if(mother_occupation == 'OTHER')
		{
			 $('#div_other_m_occup').show();
		}
		else
		{
			 $('#div_other_m_occup').hide();
		}
     });
     
     $("#sibling").change(function() {
		
		if ($('#sibling').is(':checked')) {
		    $('#sibling_div').show();
		}
		else
		{
		   $('#sibling_div').hide();
		}
     });
	 
	 
	 $("#religion").change(function() {
		var relgion = $('#religion').val();
		if(relgion == '8')
		{
			 $('#other_religion_div').show();
		}
		else
		{
			$('#other_religion_div').hide();
		}
     });
	 
	 $("#category").change(function() {
		var category = $('#category').val();
		
		if(category == '10')
		{
			 
			 $('#div_category_t').hide();
		}
		else if(category == '3')
		{
		    
			 $('#div_category_t').show();
		}
		else
		{
			
			$('#div_category_t').hide();
		}
     });
	 
		
		$('input').keyup(function()
		{
			var yourInput = $(this).val();
			re = /[`~!#$%^&*()|+\=?;'"<>\{\}\[\]\\]/gi;
			
			var isSplChar = re.test(yourInput);
			if(isSplChar)
			{
				var no_spl_char = yourInput.replace(/[`~!#$%^&*()|+\=?;'"<>\{\}\[\]\\]/gi, '');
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

function preview_aadhar_image() 
{
	var fileInput = document.getElementById('aadhar');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("aadhar").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#aadhar_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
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

function preview_ix_report_card_front() 
{
	var fileInput = document.getElementById('ixReportFront');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("ixReportFront").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#ix_front_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_ix_report_card_back() 
{
	var fileInput = document.getElementById('ixReportBack');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("ixReportBack").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#ix_back_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}

function preview_x_report_card_front() 
{
	var fileInput = document.getElementById('xReportFront');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("xReportFront").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#x_front_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}


function preview_x_report_card_back() 
{
	var fileInput = document.getElementById('xReportBack');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("xReportBack").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#x_back_image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
	}
}
</script>

<script>
/*$(document).ready(function() {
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
	
});*/
</script>

<script>
$(document).ready(function() {
	$('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
	
	$('.decimalOnly').keypress(function(event) {
    var $this = $(this);
    if ((event.which != 46 || $this.val().indexOf('.') != -1) &&
       ((event.which < 48 || event.which > 57) &&
       (event.which != 0 && event.which != 8))) {
           event.preventDefault();
    }

    var text = $(this).val();
    if ((event.which == 46) && (text.indexOf('.') == -1)) {
        setTimeout(function() {
            if ($this.val().substring($this.val().indexOf('.')).length > 3) {
                $this.val($this.val().substring(0, $this.val().indexOf('.') + 3));
            }
        }, 1);
    }

    if ((text.indexOf('.') != -1) &&
        (text.substring(text.indexOf('.')).length > 2) &&
        (event.which != 0 && event.which != 8) &&
        ($(this)[0].selectionStart >= text.length - 2)) {
            event.preventDefault();
    }      
});

$('.decimalOnly').bind("paste", function(e) {
var text = e.originalEvent.clipboardData.getData('Text');
if ($.isNumeric(text)) {
    if ((text.substring(text.indexOf('.')).length > 3) && (text.indexOf('.') > -1)) {
        e.preventDefault();
        $(this).val(text.substring(0, text.indexOf('.') + 3));
   }
}
else {
        e.preventDefault();
     }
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
  /*padding: 40px 40px 10px 40px;*/
  float:left;
  width:100%;
  text-align:left;
}
.form-module .form:nth-child(2) {
  display: block;
}
.form-module h2 {
    margin: 0 0 0px;
    color: #003399;
    font-size: 18px;
    font-weight: 400;
    line-height: 1;
    padding: 20px 20px;
    border-bottom: 1px solid #ccc;
}
.form-module input {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: -1px 0 35px 0px;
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
.form-module .submit {
    cursor: pointer !important;
    background: #003399 !important;
    width: 150px !important;
    border: 0;
    font: 13.3333px Arial !important;
    text-transform: none !important;
    padding: 15px 15px !important;
    color: #ffffff !important;
    -webkit-transition: 0.3s ease !important;
    transition: 0.3s ease !important;
    float: right;
    margin-top: 20px;
    border-radius: 4px;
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
  line-height: 49px;
  text-align: center;
  width: 15%;
  height: 47.5px;
}
.circles {
    margin-bottom: 7px;
    border-bottom: 1px solid #ccc;
    padding: 4px 24px;
}

@media (max-width: 450px) {
.preview span {
    width: 100% !important;
    display: block;
    float: left;
    font-weight: 600;
    color: #000;
}
}
@media (max-width: 992px) {
.col-md-12{
float:left;
width:100%;
}
.full-row{
    width:100%;
    float:left;
}
.preview td{
    float:left;
    width:100%;
    border:1px solid #ccc;
}
.form-horizontal h3{
    margin-top:15px;
    margin-bottom:15px;
}
.preview span {
    width: 203px;
    display: block;
    float: left;
    font-weight: 600;
    color: #000;
}
.preview tr {
    float: left;
    width: 100%;
    border: 0px solid #ccc !important;
    padding: 0px !important;
}
.preview img{
    display:block;
}
.form-actions{
    width:100%;
}
.form-actions .btn{
    margin-top:20px;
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
.controls-row textarea{
    width:80% !important;
}
.row .controls {
    width: 100%;
}
.col-md-5{
float:left;
width:100%;
padding:0px;
}
.page-container {
    background: #fff;
    text-align: left;
    width:100%;
    display: flow-root;
}
.shadows .row{
    margin-left:0px;
    margin-right:0px;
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
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    margin-right:0px !important;
    color: #555;
}
.controls .control-radio input{
    width:auto !important;
}
.controls select {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
    width:100% !important;
    margin-bottom: 10px;
}
.controls input {
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 10px 6px;
    font-size: 14px;
    line-height: 20px;
    margin-right:0px !important;
    width:100% !important;
    color: #555;
}
.row .control-label{
    text-align:justify !important;
    width:100% !important;
}
.row .controls{
    margin-left:0px !important;
}
.controls textarea{
    width:100% !important;
}
.btn {
    display: inline-block;
    padding: 10px 12px !important;
	width:100% !important;
    margin-bottom: 0;
    font-size: 14px;
    margin-left:0px;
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
    margin-bottom: 10px;
    margin-top: 20px !important;
    float: left;
    margin-right: 0px !important;
    margin-left: 0px !important;
}
.bs-wizard > .bs-wizard-step .bs-wizard-info{
    display:none;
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
.row .controls {
    float: left;
    margin-left: 10px;
}
.row .control-label {
    float: left;
    width: 140px;
    font-family: verdana;
    color: #007bcd;
    text-align:right;
    font-size: 12px;
    font-weight:600;
}
.row .btn {
    padding: 10px;
    width: 150px;
}
.shadows {
    display: inline-block;
    background: #fff;
    padding: 10px;
    padding-top: 30px;
    padding-bottom: 30px;
    width: 100%;
    box-shadow: 0px 0px 12px 0px #ccc;
}
.col-xs-3
{
	width:14%;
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

.controls input {
    border: 1px solid #69adda;
}

.controls-row input {
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 8px 6px;
    font-size: 14px;
    line-height: 20px;
    margin-right:0px !important;
    color: #555;
}

.controls select {
    background-color: #fff;
    border: 1px solid #ccc;
    transition: border linear .2s, box-shadow linear .2s;
    padding: 6px 6px;
    font-size: 14px;
    line-height: 20px;
    color: #555;
    margin-bottom: 10px;
}

.controls textarea {
    border: 1px solid #69adda;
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

.bs-wizard {margin-top: 0px;}

/*Form Wizard*/
.bs-wizard {border-bottom: solid 1px #e0e0e0; padding: 0 0 10px 0;}
.bs-wizard > .bs-wizard-step {padding: 0; position: relative;}
.bs-wizard > .bs-wizard-step + .bs-wizard-step {}
.bs-wizard > .bs-wizard-step .bs-wizard-stepnum {color: #595959; font-size: 16px; margin-bottom: 5px;}
.bs-wizard > .bs-wizard-step .bs-wizard-info {color: #999; font-size: 14px;}
.bs-wizard > .bs-wizard-step > .bs-wizard-dot {position: absolute; width: 30px; height: 30px; display: block; background: #059bff; top: 45px; left: 50%; margin-top: -15px; margin-left: -15px; border-radius: 50%;} 
.bs-wizard > .bs-wizard-step > .bs-wizard-dot:after {content: ' '; width: 14px; height: 14px; background: #0167ab; border-radius: 50px; position: absolute; top: 8px; left: 8px; } 
.bs-wizard > .bs-wizard-step > .progress {position: relative; border-radius: 0px; height: 8px; box-shadow: none; margin: 20px 0; background:#c3bcbc;}
.bs-wizard > .bs-wizard-step > .progress > .progress-bar {width:0px; box-shadow: none; background: #059bff;}
.bs-wizard > .bs-wizard-step.complete > .progress > .progress-bar {width:100%;}
.bs-wizard > .bs-wizard-step.active > .progress > .progress-bar {width:50%;}
.bs-wizard > .bs-wizard-step:first-child.active > .progress > .progress-bar {width:0%;}
.bs-wizard > .bs-wizard-step:last-child.active > .progress > .progress-bar {width: 100%;}
.bs-wizard > .bs-wizard-step.disabled > .bs-wizard-dot {background-color: #c3bcbc;}
.bs-wizard > .bs-wizard-step.disabled > .bs-wizard-dot:after {opacity: 0;}
.bs-wizard > .bs-wizard-step:first-child  > .progress {left: 50%; width: 50%;}
.bs-wizard > .bs-wizard-step:last-child  > .progress {width: 50%;}
.bs-wizard > .bs-wizard-step.disabled a.bs-wizard-dot{ pointer-events: none; }


</style>

<style>
@media
	only screen and (max-width: 760px),
	(min-device-width: 768px) and (max-device-width: 1024px)  {

		/* Force table to not be like tables anymore */
		#StreamDetails_IX table, #StreamDetails_IX thead, #StreamDetails_IX tbody, #StreamDetails_IX th, #StreamDetails_IX td, #StreamDetails_IX tr {
			display: block;
			text-align:justify;
		}

		/* Hide table headers (but not display: none;, for accessibility) */
		#StreamDetails_IX thead tr {
			position: absolute;
			top: -9999px;
			left: -9999px;
		}

		#StreamDetails_IX tr { border: 1px solid #ccc; }

		#StreamDetails_IX td {
			/* Behave  like a "row" */
			border: none;
			border-bottom: 1px solid #eee;
			border-top:0px !important;
			position: relative;
			padding:8.5px;
			padding-left: 50% !important;
		}
		#StreamDetails_IX td center {
			text-align:left;
			font-weight:bold;
			}

		#StreamDetails_IX td:before {
			/* Now like a table header */
			position: absolute;
			/* Top/left values mimic padding */
			top: 0px;
			left: 6px;
			padding:8.7px;
			width: 45%;
			font-weight:bold;
			padding-right: 10px;
			white-space: nowrap;
			border-right: 0px solid #ddd;
		}
		.dataTables_wrapper .table-bordered
		{
			float:left;
			width:100%;
			}
		.dataTables_paginate .ui-button, .pagination.alternate li a{
			padding:6px 15px !important;
			margin-top:15px;
			}
			.dataTables_paginate{
				float:left;
				margin-right:0px;
				margin-top:0px;
				}

		/*
		Label the data
		*/
		#StreamDetails_IX td:nth-of-type(1):before { content: "Subject"; }
		#StreamDetails_IX td:nth-of-type(2):before { content: "English I & II(Avg.)"; }
		#StreamDetails_IX td:nth-of-type(3):before { content: "Comp./Eco. App."; }
		#StreamDetails_IX td:nth-of-type(4):before { content: "Maths"; }
        #StreamDetails_IX td:nth-of-type(5):before { content: "Phy/Chem/Bio (Avg.)"; }
        
        
        
        /* Force table to not be like tables anymore */
		#StreamDetails_X table, #StreamDetails_X thead, #StreamDetails_X tbody, #StreamDetails_X th, #StreamDetails_X td, #StreamDetails_X tr {
			display: block;
			text-align:justify;
		}

		/* Hide table headers (but not display: none;, for accessibility) */
		#StreamDetails_X thead tr {
			position: absolute;
			top: -9999px;
			left: -9999px;
		}

		#StreamDetails_X tr { border: 1px solid #ccc; }

		#StreamDetails_X td {
			/* Behave  like a "row" */
			border: none;
			border-bottom: 1px solid #eee;
			border-top:0px !important;
			position: relative;
			padding:8.5px;
			padding-left: 50% !important;
		}
		#StreamDetails_X td center {
			text-align:left;
			font-weight:bold;
			}

		#StreamDetails_X td:before {
			/* Now like a table header */
			position: absolute;
			/* Top/left values mimic padding */
			top: 0px;
			left: 6px;
			padding:8.7px;
			width: 45%;
			font-weight:bold;
			padding-right: 10px;
			white-space: nowrap;
			border-right: 0px solid #ddd;
		}
		.dataTables_wrapper .table-bordered
		{
			float:left;
			width:100%;
			}
		.dataTables_paginate .ui-button, .pagination.alternate li a{
			padding:6px 15px !important;
			margin-top:15px;
			}
			.dataTables_paginate{
				float:left;
				margin-right:0px;
				margin-top:0px;
				}

		/*
		Label the data
		*/
		#StreamDetails_X td:nth-of-type(1):before { content: "Subject"; }
		#StreamDetails_X td:nth-of-type(2):before { content: "English I & II(Avg.)"; }
		#StreamDetails_X td:nth-of-type(3):before { content: "Comp./Eco. App."; }
		#StreamDetails_X td:nth-of-type(4):before { content: "Maths"; }
        #StreamDetails_X td:nth-of-type(5):before { content: "Phy/Chem/Bio (Avg.)"; }
        .full-row{
            width:100%;
        }
        
        
         /* Force table to not be like tables anymore */
		.strm table, .strm thead, .strm tbody, .strm th, .strm td, .strm tr {
			display: block;
			text-align:justify;
		}

		/* Hide table headers (but not display: none;, for accessibility) */
		.strm thead tr {
			position: absolute;
			top: -9999px;
			left: -9999px;
		}

		.strm tr { border: 1px solid #ccc; }

		.strm td {
			/* Behave  like a "row" */
			border: none;
			border-bottom: 1px solid #eee;
			border-top:0px !important;
			position: relative;
			padding:8.5px;
			padding-left: 50% !important;
		}
		.strm td center {
			text-align:left;
			font-weight:bold;
			}

		.strm td:before {
			/* Now like a table header */
			position: absolute;
			/* Top/left values mimic padding */
			top: 0px;
			left: 6px;
			padding:8.7px;
			width: 45%;
			font-weight:bold;
			padding-right: 10px;
			white-space: nowrap;
			border-right: 0px solid #ddd;
		}
		.dataTables_wrapper .table-bordered
		{
			float:left;
			width:100%;
			}
		.dataTables_paginate .ui-button, .pagination.alternate li a{
			padding:6px 15px !important;
			margin-top:15px;
			}
			.dataTables_paginate{
				float:left;
				margin-right:0px;
				margin-top:0px;
				}

		/*
		Label the data
		*/
		.strm td:nth-of-type(1):before { content: "Stream"; }
		.strm td:nth-of-type(2):before { content: "Code"; }
		.strm td:nth-of-type(3):before { content: "Subjects"; }
		.strm td:nth-of-type(4):before { content: "Optional"; }
        .full-row{
            width:100%;
        }
        
        	/* Force table to not be like tables anymore */
		.strms table, .strms thead, .strms tbody, .strms th, .strms td, .strms tr {
			display: block;
			text-align:justify;
		}

		/* Hide table headers (but not display: none;, for accessibility) */
		.strms thead tr {
			position: absolute;
			top: -9999px;
			left: -9999px;
		}

		.strms tr { border: 1px solid #ccc; }

		.strms td {
			/* Behave  like a "row" */
			border: none;
			border-bottom: 1px solid #eee;
			border-top:0px !important;
			position: relative;
			padding:8.5px;
			padding-left: 50% !important;
		}
		.strms td center {
			text-align:left;
			font-weight:bold;
			}

		.strms td:before {
			/* Now like a table header */
			position: absolute;
			/* Top/left values mimic padding */
			top: 0px;
			left: 6px;
			padding:8.7px;
			width: 45%;
			font-weight:bold;
			padding-right: 10px;
			white-space: nowrap;
			border-right: 0px solid #ddd;
		}
		.dataTables_wrapper .table-bordered
		{
			float:left;
			width:100%;
			}
		.dataTables_paginate .ui-button, .pagination.alternate li a{
			padding:6px 15px !important;
			margin-top:15px;
			}
			.dataTables_paginate{
				float:left;
				margin-right:0px;
				margin-top:0px;
				}

		/*
		Label the data
		*/
		.strms td:nth-of-type(1):before { content: "Subject"; }
		.strms td:nth-of-type(2):before { content: "Eng. I & II(Avg.)"; }
		.strms td:nth-of-type(3):before { content: "Comp./Eco. App."; }
		.strms td:nth-of-type(4):before { content: "Maths"; }
        .strms td:nth-of-type(5):before { content: "Phy & Chem(Avg.)"; }
        
        
        
        /* Force table to not be like tables anymore */
		.strmss table, .strmss thead, .strmss tbody, .strmss th, .strmss td, .strmss tr {
			display: block;
			text-align:justify;
		}

		/* Hide table headers (but not display: none;, for accessibility) */
		.strmss thead tr {
			position: absolute;
			top: -9999px;
			left: -9999px;
		}

		.strmss tr { border: 1px solid #ccc; }

		.strmss td {
			/* Behave  like a "row" */
			border: none;
			border-bottom: 1px solid #eee;
			border-top:0px !important;
			position: relative;
			padding:8.5px;
			padding-left: 50% !important;
		}
		.strmss td center {
			text-align:left;
			font-weight:bold;
			}

		.strmss td:before {
			/* Now like a table header */
			position: absolute;
			/* Top/left values mimic padding */
			top: 0px;
			left: 6px;
			padding:8.7px;
			width: 45%;
			font-weight:bold;
			padding-right: 10px;
			white-space: nowrap;
			border-right: 0px solid #ddd;
		}
		.dataTables_wrapper .table-bordered
		{
			float:left;
			width:100%;
			}
		.dataTables_paginate .ui-button, .pagination.alternate li a{
			padding:6px 15px !important;
			margin-top:15px;
			}
			.dataTables_paginate{
				float:left;
				margin-right:0px;
				margin-top:0px;
				}

		/*
		Label the data
		*/
		.strmss td:nth-of-type(1):before { content: "Subject"; }
		.strmss td:nth-of-type(2):before { content: "Eng. I & II(Avg.)"; }
		.strmss td:nth-of-type(3):before { content: "Comp./Eco. App."; }
		.strmss td:nth-of-type(4):before { content: "Maths"; }
        .strmss td:nth-of-type(5):before { content: "Phy & Chem(Avg.)"; }
        .full-row{
            width:100%;
        }
        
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
                                <h2><i class="fa fa-user"></i> &nbsp; New Candidate Registration</h2>
                                <?php /*?><h5><?php echo $link_title; ?></h5><?php */?>
                                <form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'xiapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id; ?>">
                                
                                <div class="rows">
                                <div class="col-md-12 circles" style="margin-bottom:7px;">Step1 : Terms and Conditions</div>
                                <div class="col-md-12 circles" style="margin-bottom:7px;">Step2 : Student's Details</div>
                                <div class="col-md-12 circles" style="margin-bottom:7px;">Step3 : Subject's Details</div>
                                <div class="col-md-12 circles" style="margin-bottom:7px;">Step4 : Parent's Details</div>
                                <div class="col-md-12 circles" style="margin-bottom:7px;">Step5 : Upload Photo</div>
                                <div class="col-md-12 circles" style="margin-bottom:7px;">Step6 : Preview Details</div>
                                <div class="col-md-12 circles" style="margin-bottom:7px;">Step7 : Pay Application Fee</div>
                                <div class="col-md-12 circles" style="margin-bottom:7px;">Step8 : Print Application Form</div>
                                <div class="col-md-12">
                                
                                <input type="submit" value="Apply for <?php echo $link_finyear-1; ?>" class="submit">
                                
                                </div>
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
                                <h2 style="margin-bottom:20px;"><i style="color:green;" class="fa fa-check"></i> &nbsp; Already Applied</h2>
                                <form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/manageXIApplication/' ?>" onsubmit="return validateForm();">
                                <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                                <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                                
                                <input type="hidden" name="action" value="Applicationlogin">
                                <div class="row" style="padding:10px 20px;">
                                <p><div class="col-md-12"><span><i class="fa fa-user"></i></span><input style="margin-top:0px;" required type="text" name="AppNo" placeholder="Form No."></div></p>
                                <p><div class="col-md-12"><span><i class="fa fa-lock"></i></span><input style="margin-top:0px;" required type="text" name="MobileNo" placeholder="Mobile No."></div></p>
                                
                                <p><div class="col-md-12">
                                
                                <input type="submit" style="background:green !important" value="LOGIN" class="submit">
                                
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
		
            <div class="shadows">
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step active">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Terms & Cond." href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms & Cond.</div>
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
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 7</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
            </div>
	</div>
</div>
            
            <div class="container">
                <div class="middle shadows">
                    <div class="col-md-12">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageXIApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Application_Terms">
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                             
                              
                              <div class="controls-row" style=" font-size:14px; color:#333">
                              
                              
<b>INFORMATION REGARDING ADMISSION TO Std. XI FOR THE YEAR <?php echo $n_fin_from_to; ?></b><br/><br/>

<!--<b>1.</b>	This application is only for students of Loyola School, Jamshedpur. In specifying the combination you want to choose, please select only the CODE number.<br/><br/>-->


<table border="1" cellpadding="0" cellspacing="0" style="width:95.0%; border:1px solid #ddd;" width="95%" class="catgtbl">
	<tbody>
		<tr>
			<td style="width:5%;">
				<p>
					<strong>Stream</strong></p>
			</td>
			
			
            <td colspan="5" style="width:65.0%; margin-left:5px;">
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
					<b>Pure Science</b></p>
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
				<p>-</p>
			</td>
            <td>
				<p>a) Computer Science  b) Hindi</p>
			</td>
		</tr>
		<tr>
			<td>
				<p>
					<b>Bio Science</b></p>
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
				<p>a) Maths  b) Hindi</p>
			</td>
		</tr>
		
		<tr>
			<td>
				<p>
					<b>Commerce</b></p>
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
				<p>a) Maths, Hindi*  b) Art  c) Computer Science</p>
			</td>
		</tr>
        
		<tr>
			<td>
				<p>
					<b>Arts</b></p>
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
				<p>Geography</p>
			</td>
            <td>
				<p>-</p>
			</td>
            <td>
				<p>a) Hindi  b) Arts</p>
			</td>
		</tr>
        
        
		
	</tbody>
</table><br/><br/>


<!--For those opting for Computer Science there will be a NON-Refundable FEE FOR TWO YEARS, payable in advance, at the time of admission.<br/><br/>-->

<b>ELIGIBILITY</b><br/><br/>

<b>Pure Science :</b>Pure science(PCM),  Computer - <u> 65% in PCM + 65% in Computer Application</u><br/>Pure science(PCM),  Hindi-<u>65% in PCM +  65% in Hindi</u> </br>
<b>Bio Science :</b> Science (PCB),  Maths / Hindi - <u>60% in PCB +  60% in Maths, 60% in Hindi</u> <br/>
<b>Commerce :</b> Commerce (Acc, Eco., Comm.), Maths + Hindi - <u>55% in Commercial Studies +55% in  Maths, 55% in Hindi</u><br/>
<b>Arts :</b> Arts (Pol Sc. , Geog., Eco), Hindi, Art - <u>55% in History, 55% in Geography, 55% in English</u> <br/>




<!--<b>2.</b>	Only Loyola Students are eligible for the Science Stream.<br/><br/>-->
<br/>
<!--<b>2.</b>-->The Application Form must be complete in all respects. Your name and date of birth should be exactly as they appear in your ICSE Admit Card. Please contact the School Office if there is any discrepancy.<br/><br/>

Admission is based purely on the performance in Std. 9 & 10. Marks scored in ICSE will not be accepted. No request for change of stream will be entertained after the ICSE Results.<br/><br/>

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
<img src="<?php echo WB_STYLE_URL.'images/'; ?>princi_sign.png" style="width: 15%; margin-left: 0px;">
 <br/><br/>
Sharmila Mukherjee.<br/>
Principal</b>

                                   
                                   
                                  
                              </div>
                              
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px; float:right">
                                    <input type="submit" value="Accept" class="btn btn-success" name="acceptval">
                                    <input type="submit" value="Cancel" class="btn btn-danger" name="cancelval" style="margin-left:10px;">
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
		
            <div class="shadows">
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step complete">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Terms & Cond." href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms & Cond.</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Student Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Subject Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Subject Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Parent Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="File Upload" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Preview" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 7</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Payment" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
            </div>

	</div>
</div>

<script type="text/javascript">
function validateform() {
  
   var day = document.getElementById('dob_day').value;
   var month = document.getElementById('dob_month').value;
   var year = document.getElementById('dob_year').value;
   
   var date = new Date(year, month, day);
   var startDate = new Date(1995, 9, 16);
   var endDate = new Date(2010, 9, 15);   
	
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
</script>


            
            <div class="container">
                <div class="middle shadows">
                    <div class="col-md-12">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageXIApplication/' ?>" name="basic_form" onsubmit="return validateform();">
                            <input type="hidden" name="action" value="Add_Application_Student">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                            
                            <?php
                               //if(isset($_SESSION['err'])) echo '<span class="required">'.$_SESSION['err'].'</span>';
                            ?>
                              
                              <div class="row" style="display:none;">
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Application No.</label>
                                       <div class="controls">
                                       <input type="text" placeholder="" class="span6 m-wrap" name="application_no" value="<?php echo $new_application_no; ?>" readonly="readonly">
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Candidate's Name <span class="required">*</span></label>
                                       <div class="controls">
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_name'])) { echo $_SESSION['a_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="col-md-6">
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
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">DOB <span class="required">*</span></label>
                                       <div class="controls">
                                           <select name="dob_day" id="dob_day" required>
                                               <option value="">Day</option>
                                               <?php for($i=1;$i<=31;$i++) { ?>
                                                   <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['a_dob_day'])) { if($_SESSION['a_dob_day'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                               <?php } ?>
                                           </select>
                                           
                                           <select name="dob_month" id="dob_month" required>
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
                                           </select>
                                           
                                           <select name="dob_year" id="dob_year" required>
                                               <option value="">Year</option>
                                               <?php for($i=1995;$i<=2010;$i++) { ?>
                                                   <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['a_dob_year'])) { if($_SESSION['a_dob_year'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                               <?php } ?>
                                           </select>
                                           <!--dd-mm-yyyy-->
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Place of birth <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="birth_place" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_birth_place'])) { echo $_SESSION['a_birth_place']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">District (Birth) <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="birth_district" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_birth_dist'])) { echo $_SESSION['a_birth_dist']; } ?>">
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">State (Birth) <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="birth_state" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_birth_state']) && !empty($_SESSION['a_birth_state'])) { echo $_SESSION['a_birth_state']; } else { echo 'Jharkhand'; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Religion <span class="required">*</span></label>
                                       <div class="controls">
                                         <select name="religion" id="religion" required style="width:260px; text-transform:uppercase">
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
                              
                             <?php if(isset($_SESSION['a_religion']) && $_SESSION['a_religion'] == 8) { ?>
                             
                             <?php } else { ?>		
                             
                              <style>
								#other_religion_div
								{
									display:none;
								}
						     </style>
                             
                             <?php } ?>
							
                              <div class="row" id="other_religion_div">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Religion Name</label>
                                       <div class="controls">
                                        <span>
                                        <input name="other_religion" id="other_religion" style="width:260px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_other_religion'])) { echo $_SESSION['a_other_religion'];  } ?>" />
                                        </span> 
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       
                                   </div>
                              </div>
                              
                              <?php if(isset($_SESSION['a_prev_school']) && $_SESSION['a_prev_school'] == "OTHER") { ?>
                              
                              <style>
								#div_s_reg_no
								{
									display:none;
								}
						     </style>
                             
                             <?php } else { ?>		
                             
                              <style>
								#div_other_prev_school
								{
									display:none;
								}
						     </style>
                             
                             <?php } ?>
                             
                             <?php if(!isset($_SESSION['a_prev_school']) || $_SESSION['a_prev_school'] == "") { ?>
                              <style>
								#div_s_reg_no
								{
									display:none;
								}
								#div_other_prev_school
								{
									display:none;
								}
						     </style>
                             <?php } ?>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">School Last Attended<span class="required">*</span></label>
                                       <div class="controls">
                                           <select name="prev_school" id="prev_school" style="width:260px; text-transform:uppercase">
                                               <option value="">--- Select One ---</option>
                                               <option value="KPS KADMA" <?php if(isset($_SESSION['a_prev_school']) && $_SESSION['a_prev_school'] == "KPS KADMA") { echo 'selected="selected"'; } ?>>KPS KADMA</option>
                                               <option value="KPS MANGO" <?php if(isset($_SESSION['a_prev_school']) && $_SESSION['a_prev_school'] == "KPS MANGO") { echo 'selected="selected"'; } ?>>KPS MANGO</option>
                                               <option value="KPS GAMHARIA" <?php if(isset($_SESSION['a_prev_school']) && $_SESSION['a_prev_school'] == "KPS GAMHARIA") { echo 'selected="selected"'; } ?>>KPS GAMHARIA</option>
                                               <option value="OTHER" <?php if(isset($_SESSION['a_prev_school']) && $_SESSION['a_prev_school'] == "OTHER") { echo 'selected="selected"'; } ?>>OTHER</option>
                                           </select>
                                           
                                     
                                           
                                         <!--  <input type="text" placeholder="" class="span6 m-wrap" name="prev_school" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_prev_school'])) { echo $_SESSION['a_prev_school']; } ?>"> -->
                                       </div>
                                       
                                       <div class="controls" id="div_s_reg_no" style="margin-left:160px">
                                            <input name="s_reg_no" id="s_reg_no" placeholder="Registration Number" style="width:260px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_s_reg_no'])) { echo $_SESSION['a_s_reg_no'];  } ?>" />
                                          </div>
                                          
                                        <div class="controls" id="div_other_prev_school" style="margin-left:160px">
                                            <input name="other_prev_school" placeholder="School Name" id="other_prev_school" style="width:260px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_other_prev_school'])) { echo $_SESSION['a_other_prev_school'];  } ?>" />
                                          </div>  
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Affiliated to ICSE<span class="required">*</span></label>
                                       <div class="controls">
                                           <select name="board" style="width:260px; text-transform:uppercase">
                                               <option value="ICSE" <?php if(isset($_SESSION['a_board']) && $_SESSION['a_board'] == "ICSE") { echo 'selected="selected"'; } ?>>ICSE</option>
                                               <option value="CBSE" <?php if(isset($_SESSION['a_board']) && $_SESSION['a_board'] == "CBSE") { echo 'selected="selected"'; } ?>>CBSE</option>
                                               <option value="OTHER" <?php if(isset($_SESSION['a_board']) && $_SESSION['a_board'] == "OTHER") { echo 'selected="selected"'; } ?>>OTHER</option>
                                           </select>
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Candidate's UID No.</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap numbersOnly" maxlength="12" pattern="[0-9]{12}" name="student_aadhar" style="width:260px; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_student_aadhar'])) { echo $_SESSION['a_student_aadhar']; } ?>">
                                       </div>    
                                   </div>
                                   
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Any Specific Medical Problem</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" maxlength="60" name="medical_prob" style="width:260px; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_medical_prob'])) { echo $_SESSION['a_medical_prob']; } ?>">
                                       </div>  
                                   </div>     
                              </div>
                              
                              <?php if(isset($_SESSION['a_category']) && $_SESSION['a_category'] == 3) { ?>
                             
                             <?php } else { ?>		
                             
                              <style>
								#div_category_t
								{
									display:none;
								}
						     </style>
                             
                             <?php } ?>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Category<span class="required">*</span></label>
                                       <div class="controls">
                                          <select name="category" id="category" required style="width:260px; text-transform:uppercase">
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
                                   
                                   <div class="col-md-6" id="div_category_t">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Employment Number<span class="required">*</span></label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="emp_no" style="width:260px; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_emp_no'])) { echo $_SESSION['a_emp_no']; } ?>">
                                       </div>   
                                   </div>     
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">&nbsp;</label>
                                       <div class="controls">
                                          
                                        <input type="checkbox" name="sibling" id="sibling" value="Y" <?php if(isset($_SESSION['a_sibling']) && $_SESSION['a_sibling'] == "Y") { echo 'checked'; } ?>/> Candidates Having their own brother /sister in KPS(SAME PARENT)
                                       </div>    
                                   </div>
                                   
                                   <div class="col-md-6" id="div_category_t">
                                       &nbsp;
                                   </div>     
                              </div>
                              
                              
                             <?php if(isset($_SESSION['a_sibling']) && $_SESSION['a_sibling'] == 'Y') { ?>
                             
                             <?php } else { ?>		
                             
                              <style>
								#sibling_div
								{
									display:none;
								}
						     </style>
                             
                             <?php } ?>
                              
                              <div class="row" id="sibling_div">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Name of the Sibling<span class="required">*</span></label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="sibling_name" style="width:260px; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_sibling_name'])) { echo $_SESSION['a_sibling_name']; } ?>">
                                       </div>    
                                   </div>
                                   
                                   <div class="col-md-12 float-right controls" >
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Sibling's Class<span class="required">*</span></label>
                                        <select name="std" id="std" style="width:140px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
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
                              
                              <div class="row col-md-12">
                                  <div class="form-actions" style="float:right; width:100%">
                                    <input type="submit" value="Next" class="btn btn-success" style="width:150px; float:right;">
                                    
                                    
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
		
            <div class="shadows">
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step complete">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Terms & Cond." href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms and Conditions</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Student Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Subject Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Subject Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Parent Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="File Upload" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Preview" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 7</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Payment" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
            </div>
        
	</div>
</div>
            
            <div class="container">
                <div class="middle shadows">
                    <div class="col-md-12">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							  get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageXIApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_Stream">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                            
                            <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Stream Code<span class="required">*</span></label>
                                       <div class="controls">
                                        
                                        
                            <select class="span6 m-wrap" name="stream_code" id="stream_code" required style="width:160px;">
                                 <option value="">--- Select One ---</option>
                                 <option value="005" <?php if(isset($_SESSION['a_stream_code']) && $_SESSION['a_stream_code'] == '005') { echo 'selected="selected"'; } ?> >Pure Science</option>
                                 <?php //if($_SESSION['a_sex'] == 'Girl') { ?>
                                 <option value="004" <?php if(isset($_SESSION['a_stream_code']) && $_SESSION['a_stream_code'] == '004') { echo 'selected="selected"'; } ?> >Bio Science</option>
                                 <option value="003" <?php if(isset($_SESSION['a_stream_code']) && $_SESSION['a_stream_code'] == '003') { echo 'selected="selected"'; } ?> >Commerce</option>
                                 <option value="001" <?php if(isset($_SESSION['a_stream_code']) && $_SESSION['a_stream_code'] == '001') { echo 'selected="selected"'; } ?> >Arts</option>
                                 
                                 <?php //} ?>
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
			        .stream th
					{
						padding:5px;
						border:1px solid #ddd;
						text-align:center;
						font-size:14px;
						font-weight:bold;
						color:#fff;
					}
			        .stream td
					{
						padding:5px;
						border:1px solid #ddd;
						text-align:center;
						font-size:14px;
						font-weight:bold;
						color:#fff;
					}
			   </style>
               <table class="stream" border="1px" width="100%" style="color:#fff; margin-left:0px; width:100%; background:#256f00; margin-bottom:40px;">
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
               <label class="control-label" style="padding-top:5px; margin-right:10px;">Optional Subject</label>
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
               <label class="control-label" style="padding-top:5px; margin-right:10px;">Optional Subject 1</label>
               <div class="controls">
                <select name="optional_1">
                    <option value="">--- None ---</option>
                    <?php
					   $qry_sub = mysqli_query($conn, "select * from subject_item where (id = '$row[optional1_id]' OR id = '$row[optional2_id]'  OR id = '$row[optional3_id]') ");
					   while($row_sub = mysqli_fetch_array($qry_sub)) {
					?>
                      <option value="<?php echo $row_sub['id']; ?>" <?php if(isset($_SESSION['a_optional_1']) && $_SESSION['a_optional_1'] == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?></option>
                    <?php } ?>  
                </select>
               </div>
           </div>
           <div class="half-row">
                 <label class="control-label" style="padding-top:5px; margin-right:10px;">Optional Subject 2</label>
               <div class="controls">
                <select name="optional_2">
                    <option value="">--- None ---</option>
                    <?php
					   $qry_sub = mysqli_query($conn, "select * from subject_item where (id = '$row[optional1_id]' OR id = '$row[optional2_id]' OR id = '$row[optional3_id]') ");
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
                            <style>
                            .subjectmarks input{
                                margin-top:15px;
                                width: 100% !important;
                            }
							  
							  .subjectmarks th
							  {
								  border:1px solid #ddd;
								  padding:5px;
								  color:#fff;
								  font-family:calibri;
								  font-size:14px;
								  background:#256f00;
							  }
							  .subjectmarks td
							  {
								  border:1px solid #ddd;
								  padding:5px;
								  color:#000;
								  font-family:calibri;
								  font-size:14px;
							  }
							  .full-row{
							      float:left;
							      width:100%;
							  }
							</style>
                            
                            <div class="controls-row">
                                   <div class="full-row">
                                       <!--<h5 style="font-family:calibri; width:100%; float:left; margin-bottom:30px;">Note for CBSE Students : Please enter the lower limit of the range of marks for the respective grades. (For Ex : if you served A1, put 91)</h5>-->
                                   </div>
                            </div>       
                            
                            <div class="row col-md-12" id="StreamDetails_IX">
                            <?php  if(isset($_SESSION['a_stream_code']) && !empty($_SESSION['a_stream_code'])) { ?>
                                   <div class="col-md-12">
                                       <h2 style="font-family:calibri; float:left; width:100%">AVERAGES FOR STD. IX</h2>
                                   </div>
                                   <div class="col-md-12">
                                       <table class="subjectmarks" style="border:1px solid #ddd; margin-bottom:40px;float:left; width:100%">
                                           <thead>
                                              <tr>
                                               <th></th>
                                               <th>English I & II(Avg.)</th>
                                               <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                               <th>Comp./Eco. App.</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "001") { ?>
                                               <th>Hist & Geo (Avg.)</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                               <th>Maths</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "004") { ?>
                                               <th>Phy/Chem/Bio (Avg.)</th>
                                               <?php } ?>
                                               <?php if($stream_code == "005") { ?>
                                               <th>Phy/Chem/Bio (Avg.)</th>
                                               <?php } ?>
                                              </tr>
                                           </thead>
                                           
                                           <tbody>
                                              <tr>
                                                  <td>YEARS'S AVERAGE</td>
                                                  <td><input required style="width:140px;" placeholder="English I & II(Avg.)" class="span4 m-wrap decimalOnly" type="text" name="ix_english_marks" value="<?php if(isset($_SESSION['a_ix_english_marks'])) { echo $_SESSION['a_ix_english_marks']; } ?>" /></td>
                                                  
                                                  <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                  <td><input required style="width:140px;" placeholder="Comp./Eco. App." class="span6 m-wrap decimalOnly" type="text" name="ix_eco_marks" value="<?php if(isset($_SESSION['a_ix_eco_marks'])) { echo $_SESSION['a_ix_eco_marks']; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "001") { ?>
                                                  <td><input required style="width:140px;" placeholder="Hist & Geo (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="ix_history_marks" value="<?php if(isset($_SESSION['a_ix_history_marks'])) { echo $_SESSION['a_ix_history_marks']; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                  <td><input required style="width:140px;" placeholder="Maths" class="span6 m-wrap decimalOnly" type="text" name="ix_math_marks" value="<?php if(isset($_SESSION['a_ix_math_marks'])) { echo $_SESSION['a_ix_math_marks']; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "004") { ?>
                                                  <td><input required style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="ix_pcb_marks" value="<?php if(isset($_SESSION['a_ix_pcb_marks'])) { echo $_SESSION['a_ix_pcb_marks']; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "005") { ?>
                                                  <td><input required style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="ix_pc_marks" value="<?php if(isset($_SESSION['a_ix_pc_marks'])) { echo $_SESSION['a_ix_pc_marks']; } ?>" /></td>
                                                  <?php } ?>
                                              </tr>
                                           </tbody>
                                       </table>
                                   </div>
                                   <div class="col-md-12">
                                       <h6>YEAR'S AVERAGE = Average of marks scored in Std 9 (First & Final Term) and Pre ICSE</h6>
                                   </div>
                            <?php } ?>       
                            </div>
                            
                            <div class="row col-md-12" id="StreamDetails_X">
                            <?php  if(isset($_SESSION['a_stream_code']) && !empty($_SESSION['a_stream_code'])) { ?>
                            <br/>
                                   <div class="col-md-12">
                                       <h2 style="font-family:calibri;">Averages For Pre ICSE</h2>
                                   </div>
                        <!--           <div class="col-md-12">-->
                        <!--           <p style="color:#f00">If Pres marks is not available, leave it blank <br/>-->
                        
                        <!--Pres marks details will be submitted by 15th March’21  <br/><br/>-->
                        
                        <!--<span>*Note : Students who do not submit the Pres marks by 15th March’21 -their application for admission in -->
                        <!--Std XI would not be considered.</p></span>-->
                        <!--       </div>-->
                                   <div class="col-md-12">
                                       <table class="subjectmarks" style="border:1px solid #ddd; margin-bottom:40px;float:left; width:100%">
                                           <thead>
                                              <tr>
                                               <th></th>
                                               <th>English I & II(Avg.)</th>
                                               <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                               <th>Comp./Eco. App.</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "001") { ?>
                                               <th>Hist & Geo (Avg.)</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                               <th>Maths</th>
                                               <?php } ?>
                   							   <?php if($stream_code == "004") { ?>
                                               <th>Avg. of Phy/Chem/Bio</th>
                                               <?php } ?>
                                               <?php if($stream_code == "005") { ?>
                                               <th>Phy/Chem/Bio (Avg.)</th>
                                               <?php } ?>
                                              </tr>
                                           </thead>
                                           
                                           <tbody>
                                              <tr>
                                                  <td>YEARS'S AVERAGE</td>
                                                  <td><input style="width:140px;" placeholder="English I & II(Avg.)" class="span4 m-wrap decimalOnly" type="text" name="x_english_marks" value="<?php if(isset($_SESSION['a_x_english_marks'])) { echo $_SESSION['a_x_english_marks']; } ?>" /></td>
                                                  
                                                  <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                  <td><input style="width:140px;" placeholder="Comp./Eco. App." class="span6 m-wrap decimalOnly" type="text" name="x_eco_marks" value="<?php if(isset($_SESSION['a_x_eco_marks'])) { echo $_SESSION['a_x_eco_marks']; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "001") { ?>
                                                  <td><input style="width:140px;" placeholder="Hist & Geo (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="x_history_marks" value="<?php if(isset($_SESSION['a_x_history_marks'])) { echo $_SESSION['a_x_history_marks']; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                  <td><input style="width:140px;" placeholder="Maths" class="span6 m-wrap decimalOnly" type="text" name="x_math_marks" value="<?php if(isset($_SESSION['a_x_math_marks'])) { echo $_SESSION['a_x_math_marks']; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "004") { ?>
                                                  <td><input style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="x_pcb_marks" value="<?php if(isset($_SESSION['a_x_pcb_marks'])) { echo $_SESSION['a_x_pcb_marks']; } ?>" /></td>
                                                  <?php } ?>
                                                  
                                                  <?php if($stream_code == "005") { ?>
                                                  <td><input style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="x_pc_marks" value="<?php if(isset($_SESSION['a_x_pc_marks'])) { echo $_SESSION['a_x_pc_marks']; } ?>" /></td>
                                                  <?php } ?>
                                              </tr>
                                           </tbody>
                                       </table>
                                   </div>
                                   <div class="col-md-12">
                                       <!--<h6>YEAR'S AVERAGE = Average of marks scored in the first and second term and Pre ICSE where applicable and in the mid term and pre ICSE in schools which have only two terms.</h6>-->
                                   </div>
                              <?php } ?>     
                            </div>
                            
                              
                              
                              <div class="controls-row col-md-12 mt-5">
                                  <div class="form-actions">
                                    <input type="submit" value="Next" class="btn btn-success" style="width:150px; margin-right:25px;">
                                    
                                    <a style=" width:150px; padding:8px;" href="<?php echo WB_URL.'xiapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a>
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
		
            <div class="shadows">
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step complete">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Terms and Conditions" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms and Conditions</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Student Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Subject Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Subject Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Parent Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="File Upload" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Preview" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 7</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Payment" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
            </div>
        
        
        
        
	</div>
</div>
            
            <div class="container">
                <div class="middle shadows">
                    <div class="col-md-12 ">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							  get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageXIApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_Parent">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                              
                              
                              <?php
                                if(!isset($_SESSION['a_father_qualification']) || $_SESSION['a_father_qualification']!="Creative profession and others")
                                {
                                   ?>
                                   <style>
                                       #div_other_f_quali
                                       {
                                           display:none;
                                       }
                                   </style>
                                   <?php
                                }
                              ?>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Name <span class="required">*</span></label>
                                       <div class="controls">
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_name" required style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_name'])) { echo $_SESSION['a_father_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Qualification <span class="required">*</span></label>
                                       <div class="controls">
                                           <select name="father_qualification" id="father_qualification" required class="span6 m-wrap" style="width:260px;">
                                             <option value="">--- Select One ---</option>
                                             <option value="MBBS" <?php if(isset($_SESSION['a_father_qualification']) && $_SESSION['a_father_qualification']=="MBBS") { echo 'selected'; } ?>>MBBS</option>
                                             <option value="BE /B.Tech" <?php if(isset($_SESSION['a_father_qualification']) && $_SESSION['a_father_qualification']=="BE /B.Tech") { echo 'selected'; } ?>>BE /B.Tech</option>
                                             <option value="Post Graduate" <?php if(isset($_SESSION['a_father_qualification']) && $_SESSION['a_father_qualification']=="Post Graduate") { echo 'selected'; } ?>>Post Graduate</option>
                                             <option value="Graduate" <?php if(isset($_SESSION['a_father_qualification']) && $_SESSION['a_father_qualification']=="Graduate") { echo 'selected'; } ?>>Graduate</option>
                                             <option value="Undergraduate" <?php if(isset($_SESSION['a_father_qualification']) && $_SESSION['a_father_qualification']=="Undergraduate") { echo 'selected'; } ?>>Undergraduate</option>
                                             <option value="Creative profession and others" <?php if(isset($_SESSION['a_father_qualification']) && $_SESSION['a_father_qualification']=="Creative profession and others") { echo 'selected'; } ?>>Creative profession and others</option>
                                          </select>
                                           
                                       </div>  
                                       
                                       <div class="controls" id="div_other_f_quali">
                                           <input type="text" placeholder="Please specify" class="span6 m-wrap" name="father_qualification_other" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_qualification_other'])) { echo $_SESSION['a_father_qualification_other']; } ?>">
                                       </div>
                                   </div>
                              </div>
                              
                              <?php
                                if(!isset($_SESSION['a_father_occupation']) || $_SESSION['a_father_occupation']!="OTHER")
                                {
                                   ?>
                                   <style>
                                       #div_other_f_occup
                                       {
                                           display:none;
                                       }
                                   </style>
                                   <?php
                                }
                              ?>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Occupation <span class="required">*</span></label>
                                       <div class="controls">
                                         <!--<input type="text" placeholder="" class="span6 m-wrap" name="father_occupation" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_occupation'])) { echo $_SESSION['a_father_occupation']; } ?>">-->
                                         <select name="father_occupation" id="father_occupation" required class="span6 m-wrap" style="width:260px; text-transform:uppercase">
                                             <option value="">--- Select One ---</option>
                                             <option value="SERVICE" <?php if(isset($_SESSION['a_father_occupation']) && $_SESSION['a_father_occupation']=="SERVICE") { echo 'selected'; } ?>>Service</option>
                                             <option value="BUSINESS" <?php if(isset($_SESSION['a_father_occupation']) && $_SESSION['a_father_occupation']=="BUSINESS") { echo 'selected'; } ?>>Business</option>
                                             <option value="OTHER" <?php if(isset($_SESSION['a_father_occupation']) && $_SESSION['a_father_occupation']=="OTHER") { echo 'selected'; } ?>>Other</option>
                                         </select>
                                       </div>
                                       
                                       <div class="controls" id="div_other_f_occup">
                                           <input type="text" placeholder="Please specify" class="span6 m-wrap" name="father_occupation_other" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_occupation_other'])) { echo $_SESSION['a_father_occupation_other']; } ?>">
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Organization <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" required name="father_firm_name" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_firm_name'])) { echo $_SESSION['a_father_firm_name']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Mobile No. <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no" pattern="[0-9]{10}" style="margin-right:5px;" required value="<?php if(isset($_SESSION['a_mobile_no'])) { echo $_SESSION['a_mobile_no']; } ?>"><span class="help-inline">must be 10 digit</span>
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Email Id <span class="required">*</span></label>
                                       <div class="controls">
                                          <input type="email" placeholder="" class="span6 m-wrap" name="email_id" required style="width:340px;" value="<?php if(isset($_SESSION['a_email_id'])) { echo $_SESSION['a_email_id']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <?php
                                if(!isset($_SESSION['a_mother_qualification']) || $_SESSION['a_mother_qualification']!="Creative profession and others")
                                {
                                   ?>
                                   <style>
                                       #div_other_m_quali
                                       {
                                           display:none;
                                       }
                                   </style>
                                   <?php
                                }
                              ?>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Name <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="mother_name" required style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_name'])) { echo $_SESSION['a_mother_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Qualification <span class="required">*</span></label>
                                       
                                       <div class="controls">
                                           <select name="mother_qualification" id="mother_qualification" required class="span6 m-wrap" style="width:260px;">
                                             <option value="">--- Select One ---</option>
                                             <option value="MBBS" <?php if(isset($_SESSION['a_mother_qualification']) && $_SESSION['a_mother_qualification']=="MBBS") { echo 'selected'; } ?>>MBBS</option>
                                             <option value="BE /B.Tech" <?php if(isset($_SESSION['a_mother_qualification']) && $_SESSION['a_mother_qualification']=="BE /B.Tech") { echo 'selected'; } ?>>BE /B.Tech</option>
                                             <option value="Post Graduate" <?php if(isset($_SESSION['a_mother_qualification']) && $_SESSION['a_mother_qualification']=="Post Graduate") { echo 'selected'; } ?>>Post Graduate</option>
                                             <option value="Graduate" <?php if(isset($_SESSION['a_mother_qualification']) && $_SESSION['a_mother_qualification']=="Graduate") { echo 'selected'; } ?>>Graduate</option>
                                             <option value="Undergraduate" <?php if(isset($_SESSION['a_mother_qualification']) && $_SESSION['a_mother_qualification']=="Undergraduate") { echo 'selected'; } ?>>Undergraduate</option>
                                             <option value="Creative profession and others" <?php if(isset($_SESSION['a_mother_qualification']) && $_SESSION['a_mother_qualification']=="Creative profession and others") { echo 'selected'; } ?>>Creative profession and others</option>
                                          </select>
                                           
                                       </div>  
                                       
                                       <div class="controls" id="div_other_m_quali">
                                           <input type="text" placeholder="Please specify" class="span6 m-wrap" name="mother_qualification_other" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_qualification_other'])) { echo $_SESSION['a_mother_qualification_other']; } ?>">
                                       </div>
                                   </div>
                              </div>
                              
                              <?php
                                if(!isset($_SESSION['a_mother_occupation']) || $_SESSION['a_mother_occupation']!="OTHER")
                                {
                                   ?>
                                   <style>
                                       #div_other_m_occup
                                       {
                                           display:none;
                                       }
                                   </style>
                                   <?php
                                }
                              ?>
                              
                              <div class="row">
                                    <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Occupation <span class="required">*</span></label>
                                       <div class="controls">
                                         <select name="mother_occupation"  id="mother_occupation" required class="span6 m-wrap" style="width:260px; text-transform:uppercase">
                                             <option value="">--- Select One ---</option>
                                             <option value="SERVICE" <?php if(isset($_SESSION['a_mother_occupation']) && $_SESSION['a_mother_occupation']=="SERVICE") { echo 'selected'; } ?>>Service</option>
                                             <option value="BUSINESS" <?php if(isset($_SESSION['a_mother_occupation']) && $_SESSION['a_mother_occupation']=="BUSINESS") { echo 'selected'; } ?>>Business</option>
                                             <option value="HOUSEWIFE" <?php if(isset($_SESSION['a_mother_occupation']) && $_SESSION['a_mother_occupation']=="HOUSEWIFE") { echo 'selected'; } ?>>Housewife</option>
                                             <option value="OTHER" <?php if(isset($_SESSION['a_mother_occupation']) && $_SESSION['a_mother_occupation']=="OTHER") { echo 'selected'; } ?>>Other</option>
                                         </select>
                                       </div>
                                       
                                       <div class="controls" id="div_other_m_occup">
                                           <input type="text" placeholder="Please specify" class="span6 m-wrap" name="mother_occupation_other" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_occupation_other'])) { echo $_SESSION['a_mother_occupation_other']; } ?>">
                                       </div>
                                   </div>
                                   
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Organization </label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="mother_firm_name" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_firm_name'])) { echo $_SESSION['a_mother_firm_name']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Mobile No.</label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="m_mobile_no" pattern="[0-9]{10}" style="margin-right:5px;" value="<?php if(isset($_SESSION['a_m_mobile_no'])) { echo $_SESSION['a_m_mobile_no']; } ?>"><span class="help-inline">must be 10 digit</span>
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Email Id</label>
                                       <div class="controls">
                                          <input type="email" placeholder="" class="span6 m-wrap" name="m_email_id" style="width:340px;" value="<?php if(isset($_SESSION['a_m_email_id'])) { echo $_SESSION['a_m_email_id']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-12">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Residential Address<span class="required">*</span></label>
                                       <div class="controls">
                                         <textarea class="span6" name="res_address" id="res_address" style="width: 813px; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_res_address'])) { echo $_SESSION['a_res_address']; } ?></textarea>
                                       </div>
                                   </div>
                             </div>      
                              
                             <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">District <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_district" id="res_district" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_res_district'])) { echo $_SESSION['a_res_district']; } ?>">
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">City <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_city" id="res_city" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_city']) && !empty($_SESSION['a_res_city'])) { echo $_SESSION['a_res_city']; } else { echo ''; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">State <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_state" id="res_state" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_state']) && !empty($_SESSION['a_res_state'])) { echo $_SESSION['a_res_state']; } else { echo 'Jharkhand'; } ?>">
                                       </div> 
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Pincode <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_pincode" id="res_pincode" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_pincode']) && !empty($_SESSION['a_res_pincode'])) { echo $_SESSION['a_res_pincode']; } else { echo ''; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row">
                                  
                                   <div class="col-md-12" style="font-weight:bold; font-size:13px;">
                                   <input type="checkbox" name="same_as" id="same_as" value="eql" style="margin-left:100px;" />&nbsp;Same as Residential Address
                                   </div>
                                   
                              </div>
                              
                              <div class="row">
                                   
                                   <div class="col-md-12">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Permanent Address<span class="required">*</span>
                                       
                                       </label>
                                       <div class="controls">
                                         <textarea class="span6" name="address" id="address" style="width: 813px; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_address'])) { echo $_SESSION['a_address']; } ?></textarea>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">District <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="district" id="district" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_district'])) { echo $_SESSION['a_district']; } ?>">
                                       </div>
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">City <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="city" id="city" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_city']) && !empty($_SESSION['a_city'])) { echo $_SESSION['a_city']; } else { echo ''; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">State <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="state" id="state" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_state']) && !empty($_SESSION['a_state'])) { echo $_SESSION['a_state']; } else { echo 'Jharkhand'; } ?>">
                                       </div> 
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Pincode <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="pincode" id="pincode" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_pincode']) && !empty($_SESSION['a_pincode'])) { echo $_SESSION['a_pincode']; } else { echo ''; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Phone : Res (P&T)</label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="res_phone" value="<?php if(isset($_SESSION['a_res_phone'])) { echo $_SESSION['a_res_phone']; } ?>">
                                       </div>
                                   </div>
                                   <div class="col-md-6" style="display:none">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Tisco</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="res_tisco" style="width:300px;" value="<?php if(isset($_SESSION['a_res_tisco'])) { echo $_SESSION['a_res_tisco']; } ?>">
                                       </div>     
                                   </div>
                                   
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Office (P&T)</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="office_phone" value="<?php if(isset($_SESSION['a_office_phone'])) { echo $_SESSION['a_office_phone']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="row" style="display:none">
                                   <div class="col-md-6">
                                       
                                   </div>
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Tisco</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="office_tisco" style="width:300px;" value="<?php if(isset($_SESSION['a_office_tisco'])) { echo $_SESSION['a_office_tisco']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                  <div class="form-actions">
                                    <input type="submit" value="Next" class="btn btn-success" style="width:150px; margin-right:25px;">
                                    
                                    <a style="width:150px;" href="<?php echo WB_URL.'xiapplication?token='.$reqtoken.'&q=step3&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a>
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
         
        <?php if($action_type == 'step5') { ?>
        <div class="page-middle">
            
            <div class="container">
		
            <div class="shadows">
            <div class="row bs-wizard" style="border-bottom:0;">
                
                <div class="col-xs-3 bs-wizard-step complete">
                  <div class="text-center bs-wizard-stepnum">Step 1</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Terms and Conditions" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Terms and Conditions</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 2</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Student Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Student Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 3</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Subject Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Subject Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 4</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Parent Details" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="File Upload" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Preview" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 7</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a title="Payment" href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
            </div>
	</div>
</div>
            
            <div class="container">
                <div class="middle shadows">
                    <div class="col-md-12">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          <p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff7d03; font-weight: bold; margin-bottom: 30px;" >The Image Size should be less than 120 KB and the extension of image should be .jpeg/.jpg</p>
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageXIApplication/' ?>" name="basic_form" onsubmit="return validateform();">
                            <input type="hidden" name="action" value="Add_Application_File">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                              
                              <div class="row mb-5">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Candidate's Photo <span class="required">*</span></label>
                                       <div class="controls">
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
                                   
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Candidate's Aadhar <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="aadhar" id="aadhar" onchange="preview_aadhar_image();" <?php if(!isset($_SESSION['a_aadharImageStr']) && !empty($_SESSION['a_aadharImageStr'])) { echo 'required'; } ?>  />
                                         <div id="aadhar_image_preview">
                                           <?php
										     if(isset($_SESSION['a_aadharImageStr']) && !empty($_SESSION['a_aadharImageStr'])) {
												 ?>
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_aadharImageStr']; ?>" alt="">
                                                  <input type="hidden" name="val_aadhar" id="val_aadhar" value="<?php echo $_SESSION['a_aadharImageStr']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              
                              
                              
                              <div class="row mb-5">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Report Card of IX (Front Side)  <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="ixReportFront" id="ixReportFront" onchange="preview_ix_report_card_front();" <?php if(!isset($_SESSION['a_ixReportFrontStr']) && !empty($_SESSION['a_ixReportFrontStr'])) { echo 'required'; } ?>  />
                                         <div id="ix_front_image_preview">
                                           <?php
										     if(isset($_SESSION['a_ixReportFrontStr']) && !empty($_SESSION['a_ixReportFrontStr'])) {
												 ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ixReportFrontStr']; ?>" alt="">
                                             <input type="hidden" name="val_ixReportFront" id="val_ixReportFront" value="<?php echo $_SESSION['a_ixReportFrontStr']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Report Card of IX (Back Side)  <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="ixReportBack" id="ixReportBack" onchange="preview_ix_report_card_back();" <?php if(!isset($_SESSION['a_ixReportBackStr']) && !empty($_SESSION['a_ixReportBackStr'])) { echo 'required'; } ?>  />
                                         <div id="ix_back_image_preview">
                                           <?php
										     if(isset($_SESSION['a_ixReportBackStr']) && !empty($_SESSION['a_ixReportBackStr'])) {
										   ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ixReportBackStr']; ?>" alt="">
                                             <input type="hidden" name="val_ixReportBack" id="val_ixReportBack" value="<?php echo $_SESSION['a_ixReportBackStr']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="row mb-5">
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Report Card of Pre ICSE (Front Side) </label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="xReportFront" id="xReportFront" onchange="preview_x_report_card_front();" <?php if(!isset($_SESSION['a_xReportFrontStr']) && !empty($_SESSION['a_xReportFrontStr'])) { echo 'required'; } ?>  />
                                         <div id="x_front_image_preview">
                                           <?php
										     if(isset($_SESSION['a_xReportFrontStr']) && !empty($_SESSION['a_xReportFrontStr'])) {
												 ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_xReportFrontStr']; ?>" alt="">
                                             <input type="hidden" name="val_xReportFront" id="val_xReportFront" value="<?php echo $_SESSION['a_xReportFrontStr']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="col-md-6">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Report Card of Pre ICSE (Back Side) </label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="xReportBack" id="xReportBack" onchange="preview_x_report_card_back();" <?php if(!isset($_SESSION['a_xReportBackStr']) && !empty($_SESSION['a_xReportBackStr'])) { echo 'required'; } ?>  />
                                         <div id="x_back_image_preview">
                                           <?php
										     if(isset($_SESSION['a_xReportBackStr']) && !empty($_SESSION['a_xReportBackStr'])) {
										   ?>
                                             <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_xReportBackStr']; ?>" alt="">
                                             <input type="hidden" name="val_xReportBack" id="val_xReportBack" value="<?php echo $_SESSION['a_xReportBackStr']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                              </div>
                              
                              <div class="row mb-5" <?php if($_SESSION['a_caste'] == 2) { echo 'style="display:none"'; } ?>>
                                   <div class="col-md-12">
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
                              
                              <div class="row ">
                                  <div class="form-actions">
                                   
                                    <input type="submit" value="Next" class="btn btn-success" style="width:150px; margin-right:25px;">
                                    
                                    <a style="padding-top: 11px; padding-bottom: 11px; width:150px;" href="<?php echo WB_URL.'xiapplication?token='.$reqtoken.'&q=step4&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a>
                                    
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
   
    var CasteID = document.getElementById('CasteID'); 
   var casteimage = document.getElementById('casteimage');
   
   var ixReportFront = document.getElementById('ixReportFront'); 
   var ixReportBack = document.getElementById('ixReportBack'); 
   
   var xReportFront = document.getElementById('xReportFront'); 
   var xReportBack = document.getElementById('xReportBack'); 
   
   if (!photo) {
        alert("couldn't find the fileinput");
        return false;
    }  
if (!casteimage) {
        alert("couldn't find the fileinput");
        return false;
    } 
   if (!ixReportFront) {
        alert("couldn't find the fileinput");
        return false;
    }  
   if (!ixReportBack) {
        alert("couldn't find the fileinput");
        return false;
    } 
	 	
/*   if (!xReportFront) {
        alert("couldn't find the fileinput");
        return false;
    } 
   if (!xReportBack) {
        alert("couldn't find the fileinput");
        return false;
    }  */
	
	var val_photo = '';
	if(document.getElementById('val_photo'))
	{
		val_photo = document.getElementById('val_photo').value;
	}
	var val_casteimage = '';
	if(document.getElementById('val_casteimage'))
	{
		val_casteimage = document.getElementById('val_casteimage').value;
	}
	var val_ixReportFront = '';
	if(document.getElementById('val_ixReportFront'))
	{
	    val_ixReportFront = document.getElementById('val_ixReportFront').value;
	}
	var val_ixReportBack = '';
	if(document.getElementById('val_ixReportBack'))
	{
	    val_ixReportBack = document.getElementById('val_ixReportBack').value;
	}
	
	/*
	var val_xReportFront = '';
	if(document.getElementById('val_xReportFront'))
	{
	    val_xReportFront = document.getElementById('val_xReportFront').value;
	}
	var val_xReportBack = '';
	if(document.getElementById('val_xReportBack'))
	{
	    val_xReportBack = document.getElementById('val_xReportBack').value;
	}*/
	 
if(val_photo == '')
{	
   if(photo.value == '')
	   {
		   alert("Please upload Photo");
           return false;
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

if(val_ixReportFront == '')
{
   if(ixReportFront.value == '')
	   {
		   alert("Please upload Report Card of IX (Front Side)");
           return false;
	   }
}

if(val_ixReportBack == '')
{
   if(ixReportBack.value == '')
	   {
		   alert("Please upload Report Card of IX (Back Side)");
           return false;
	   }
}

/*
if(val_xReportFront == '')
{
   if(xReportFront.value == '')
	   {
		   alert("Please upload Report Card of Pre ICSE (Front Side)");
           return false;
	   }
}

if(val_xReportBack == '')
{
   if(xReportBack.value == '')
	   {
		   alert("Please upload Report Card of Pre ICSE (Back Side)");
           return false;
	   }
}*/

	
	var photo_file = photo.files[0];
	if(parseFloat(photo_file.size) > 120000)
	{
		alert("Student Image Size should be less than 120 KB.");
        return false;
	}
	
	var casteimage_file = casteimage.files[0];
	if(parseFloat(casteimage_file.size) > 120000)
	{
		alert("Caste Image Size should be less than 120 KB.");
        return false;
	}
	
	var ixReportFront_file = ixReportFront.files[0];
	if(parseFloat(ixReportFront_file.size) > 120000)
	{
		alert("Image Size should be less than 120 KB.");
        return false;
	}
	
	var ixReportBack_file = ixReportBack.files[0];
	if(parseFloat(ixReportBack_file.size) > 120000)
	{
		alert("Image Size should be less than 120 KB.");
        return false;
	}
	
	/*
	var xReportFront_file = xReportFront.files[0];
	if(parseFloat(xReportFront_file.size) > 120000)
	{
		alert("Image Size should be less than 120 KB.");
        return false;
	}
	
	var xReportBack_file = xReportBack.files[0];
	if(parseFloat(xReportBack_file.size) > 120000)
	{
		alert("Image Size should be less than 120 KB.");
        return false;
	}*/
	
}
</script>
        
         <?php } ?>
         
         
         <?php if($action_type == 'step6') { 
		 
		 //get_application_details($_SESSION['new_appl_id']);
		 ?>
        
        <div class="page-middle">
            
            <div class="container">
		
            <div class="shadows">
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
                  <div class="bs-wizard-info text-center">Parent Details</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step complete"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 5</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">File Upload</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step active"><!-- complete -->
                  <div class="text-center bs-wizard-stepnum">Step 6</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Preview</div>
                </div>
                
                <div class="col-xs-3 bs-wizard-step disabled"><!-- active -->
                  <div class="text-center bs-wizard-stepnum">Step 7</div>
                  <div class="progress"><div class="progress-bar"></div></div>
                  <a href="#" class="bs-wizard-dot"></a>
                  <div class="bs-wizard-info text-center">Payment</div>
                </div>
            </div>
            </div>
        
        
        
        
        
	</div>
</div>
            
            <style>
        .preview tr{
            border:1px solid #ccc;
            padding:10px;
        }
        .preview td{
            padding:10px;
        }
        </style>
            <div class="container">
                <div class="middle shadows">
                    <div class="col-md-12">
                       <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageXIApplication/' ?>" name="basic_form">
                           
                          <?php if(isset($_SESSION['update_appl_id']) && !empty($_SESSION['update_appl_id'])) { 
                                     if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') { ?>
                                         <!--<input type="hidden" name="action" value="Application_Preview">-->
                                         <input type="hidden" name="action" value="Edit_Application">
                                         
                                     <?php } else {  ?>
                                       <input type="hidden" name="action" value="Edit_Application">
                                     <?php } ?>
                          <?php } else { ?>  
                             <input type="hidden" name="action" value="Add_Application">
                          <?php } ?>
                            
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                       
                                <table class="preview" style="width:100%">
                                     <tr>
                                      <th colspan="2" style="padding-left:10px;">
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
                                          Candidate's Photo : 
                                           <?php
										     if(isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStr'])) {
												 ?>
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                       <td>
                                          <?php
										     if(isset($_SESSION['a_aadharImageStr']) && !empty($_SESSION['a_aadharImageStr'])) {
												 ?>
                                                 Candidate's Aadhar : 
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_aadharImageStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                     </tr>
                                     
                                    <?php
								     if(isset($_SESSION['a_casteImageStr']) && !empty($_SESSION['a_casteImageStr'])) {
									?>
                                     <tr>
                                       <td>
                                         Caste Certificate : 
                                         <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_casteImageStr']; ?>" alt="">
                                       </td>
                                       <td>&nbsp;</td>
                                     </tr>
                                     <?php
    									 }
    								   ?>
                                     
                                     <tr>
                                       <td>
                                          Report Card of IX (Front Side) : 
                                           <?php
										     if(isset($_SESSION['a_ixReportFrontStr']) && !empty($_SESSION['a_ixReportFrontStr'])) {
												 ?>
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ixReportFrontStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                       <td>
                                         
                                           <?php
										     if(isset($_SESSION['a_ixReportBackStr']) && !empty($_SESSION['a_ixReportBackStr'])) {
												 ?>
                                               Report Card of IX (Back Side) :
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ixReportBackStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                     </tr>
                                     
                                     <tr>
                                       <td>
                                         Report Card of Pre ICSE (Front Side) :
                                           <?php
										     if(isset($_SESSION['a_xReportFrontStr']) && !empty($_SESSION['a_xReportFrontStr'])) {
												 ?>
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_xReportFrontStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                       <td>
                                         
                                           <?php
										     if(isset($_SESSION['a_xReportBackStr']) && !empty($_SESSION['a_xReportBackStr'])) {
												 ?>
                                                 Report Card of Pre ICSE (Back Side) :
                                                 <img width="150" height="150" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_xReportBackStr']; ?>" alt="">
                                                 <?php
											 }
										   ?>
                                       </td>
                                     </tr>
                                     </table>
                                     
                                     
                                     <table class="preview" style="width:100%">
                                     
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
                                         <td class="alt"><span>Caste : </span> <?php get_caste_details($_SESSION['a_caste']); echo $caste_name; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>School : </span> <?php echo $_SESSION['a_prev_school']; ?></td>
                                         <td><span>Board : </span> <?php echo $_SESSION['a_board']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td colspan="2"><span>Candidate's UID : </span> <?php echo $_SESSION['a_student_aadhar']; ?></td>
                                     </tr>
                                     
                                     
                                     <tr> 
                                         <td class="alt"><span>Father's Name : </span> <?php echo $_SESSION['a_father_name']; ?></td>
                                         <td class="alt"><span>Father's Qualification : </span><?php echo $_SESSION['a_father_qualification']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Father's Occupation : </span> <?php echo $_SESSION['a_father_occupation']; ?></td>
                                         <td><span>Father's Firm : </span><?php echo $_SESSION['a_father_firm_name']; ?></td>
                                     </tr>
                                     
                                     <tr> 
                                         <td><span>Father's Mobile : </span> <?php echo $_SESSION['a_mobile_no']; ?></td>
                                         <td><span>Father's Email : </span><?php echo $_SESSION['a_email_id']; ?></td>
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
                                     
                                     <tr> 
                                         <td class="alt"><span>Phone : Res (P&T) : </span> <?php echo $_SESSION['a_res_phone']; ?></td>
                                         <td class="alt"><span>Office (P&T) : </span> <?php echo $_SESSION['a_office_phone']; ?></td>
                                     </tr>
                                     
                                     <tr>
                                       <td colspan="2">
                                             <?php
											    $stream_code = $_SESSION['a_stream_code'];
											    $qry = mysqli_query($conn, "select * from stream where stream_code = '$_SESSION[a_stream_code]'");
												$row = mysqli_fetch_array($qry);
												if($row) {
											 ?>
                                                  <table class="strm" border="1px" width="100%" style="color:#235fd6; margin-left:0px;">
                                                       <thead>
                                                          <tr>
                                                              <th>Stream</th>
                                                            
                                                              <th><center>Compulsory Subjects</th>
                                                              <th>Optional</th>
                                                          </tr>
                                                       </thead>
                                                       <tbody>
                                                            <tr>
                                                              <td><?php echo $row['stream_name']; ?></td>
                                                             
                                                              <td><?php echo $row['subject_1']; ?>, <?php echo $row['subject_2']; ?> ,<?php echo $row['subject_3']; ?> ,<?php echo $row['subject_4']; ?>, <?php echo $row['subject_5']; ?></td>

                                                               
                                                               <td>&nbsp;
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
                                     
                                     
                                     <tr>
                                         <td colspan="2">
                                            <h3>AVERAGES FOR STD. IX</h3>
                                         </td>
                                     </tr>
                                     
                                     
                                     <tr>
                                       <td colspan="2">
                                             <table class="subjectmarks strms"  style="border:1px solid #ddd; width:100%">
                                                <thead>
                                                  <tr>
                                                   <th></th>
                                                   <th>English I & II(Avg.)</th>
                                                   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                   <th>Comp./Eco. App.</th>
                                                   <?php } ?>
                                                   <?php if($stream_code == "001") { ?>
                                                   <th>Hist & Geo (Avg.)</th>
                                                   <?php } ?>
                                                   <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                   <th>Maths</th>
                                                   <?php } ?>
                                                   <?php if($stream_code == "004") { ?>
                                                   <th>Phy/Chem/Bio (Avg.)</th>
                                                   <?php } ?>
                                                   <?php if($stream_code == "005") { ?>
                                                   <th>Phy/Chem/Bio (Avg.)</th>
                                                   <?php } ?>
                                                  </tr>
                                                </thead>
                                                
                                                <tbody>
                                                  <tr>
                                                      <td style="font-size: 12px;">YEARS'S AVERAGE</td>
                                                      <td><input readonly="readonly" style="width:140px;" class="span4 m-wrap decimalOnly" type="text" name="ix_english_marks" value="<?php if(isset($_SESSION['a_ix_english_marks'])) { echo $_SESSION['a_ix_english_marks']; } ?>" /></td>
                                                      
                                                      <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                      <td><input readonly="readonly" style="width:140px;" placeholder="Comp./Eco. App." class="span6 m-wrap decimalOnly" type="text" name="ix_eco_marks" value="<?php if(isset($_SESSION['a_ix_eco_marks'])) { echo $_SESSION['a_ix_eco_marks']; } ?>" /></td>
                                                      <?php } ?>
                                                      
                                                      <?php if($stream_code == "001") { ?>
                                                      <td><input readonly="readonly" style="width:140px;" placeholder="Hist & Geo (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="ix_history_marks" value="<?php if(isset($_SESSION['a_ix_history_marks'])) { echo $_SESSION['a_ix_history_marks']; } ?>" /></td>
                                                      <?php } ?>
                                                      
                                                      <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                      <td><input readonly="readonly" style="width:140px;" placeholder="Maths" class="span6 m-wrap decimalOnly" type="text" name="ix_math_marks" value="<?php if(isset($_SESSION['a_ix_math_marks'])) { echo $_SESSION['a_ix_math_marks']; } ?>" /></td>
                                                      <?php } ?>
                                                      
                                                      <?php if($stream_code == "004") { ?>
                                                      <td><input readonly="readonly" style="width:140px;" placeholder="Avg. of Phy/Chem/Bio" class="span6 m-wrap decimalOnly" type="text" name="ix_pcb_marks" value="<?php if(isset($_SESSION['a_ix_pcb_marks'])) { echo $_SESSION['a_ix_pcb_marks']; } ?>" /></td>
                                                      <?php } ?>
                                                      
                                                      <?php if($stream_code == "005") { ?>
                                                      <td><input readonly="readonly" style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="ix_pc_marks" value="<?php if(isset($_SESSION['a_ix_pc_marks'])) { echo $_SESSION['a_ix_pc_marks']; } ?>" /></td>
                                                      <?php } ?>
                                                  </tr>
                                                </tbody>
                                            </table>
                                       </td>
                                     </tr>
                                     
                                     <tr>
                                         <td colspan="2">
                                            <h3>Averages For Pre ICSE</h3>
                                         </td>
                                     </tr>
                                     
                                     <tr>
                                       <td colspan="2">
                                             <table class="subjectmarks strmss" style="border:1px solid #ddd; width:100%">
                                                   <thead>
                                                      <tr>
                                                       <th></th>
                                                       <th>English I & II(Avg.)</th>
                                                       <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                       <th>Comp./Eco. App.</th>
                                                       <?php } ?>
                                                       <?php if($stream_code == "001") { ?>
                                                       <th>Hist & Geo (Avg.)</th>
                                                       <?php } ?>
                                                       <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                       <th>Maths</th>
                                                       <?php } ?>
                                                       <?php if($stream_code == "004") { ?>
                                                       <th>Avg. of Phy/Chem/Bio</th>
                                                       <?php } ?>
                                                       <?php if($stream_code == "005") { ?>
                                                       <th>Phy/Chem/Bio (Avg.)</th>
                                                       <?php } ?>
                                                      </tr>
                                                   </thead>
                                                   
                                                   <tbody>
                                                      <tr>
                                                          <td style="font-size: 12px;">YEARS'S AVERAGE</td>
                                                          <td><input readonly="readonly" style="width:140px;" class="span4 m-wrap decimalOnly" type="text" name="x_english_marks" value="<?php if(isset($_SESSION['a_x_english_marks'])) { echo $_SESSION['a_x_english_marks']; } ?>" /></td>
                                                          
                                                          <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "005") { ?>
                                                          <td><input readonly="readonly" style="width:140px;" placeholder="Comp./Eco. App." class="span6 m-wrap decimalOnly" type="text" name="x_eco_marks" value="<?php if(isset($_SESSION['a_x_eco_marks'])) { echo $_SESSION['a_x_eco_marks']; } ?>" /></td>
                                                          <?php } ?>
                                                          
                                                          <?php if($stream_code == "001") { ?>
                                                          <td><input readonly="readonly" style="width:140px;" placeholder="Hist & Geo (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="x_history_marks" value="<?php if(isset($_SESSION['a_x_history_marks'])) { echo $_SESSION['a_x_history_marks']; } ?>" /></td>
                                                          <?php } ?>
                                                          
                                                          <?php if($stream_code == "002" || $stream_code == "003" || $stream_code == "004" || $stream_code == "005") { ?>
                                                          <td><input readonly="readonly" style="width:140px;" placeholder="Maths" class="span6 m-wrap decimalOnly" type="text" name="x_math_marks" value="<?php if(isset($_SESSION['a_x_math_marks'])) { echo $_SESSION['a_x_math_marks']; } ?>" /></td>
                                                          <?php } ?>
                                                          
                                                          <?php if($stream_code == "004") { ?> 
                                                          <td><input readonly="readonly" style="width:140px;" placeholder="Avg. of Phy/Chem/Bio" class="span6 m-wrap decimalOnly" type="text" name="x_pcb_marks" value="<?php if(isset($_SESSION['a_x_pcb_marks'])) { echo $_SESSION['a_x_pcb_marks']; } ?>" /></td>
                                                          <?php } ?>
                                                          
                                                          <?php if($stream_code == "005") { ?> 
                                                          <td><input readonly="readonly" style="width:140px;" placeholder="Phy/Chem/Bio (Avg.)" class="span6 m-wrap decimalOnly" type="text" name="x_pc_marks" value="<?php if(isset($_SESSION['a_x_pc_marks'])) { echo $_SESSION['a_x_pc_marks']; } ?>" /></td>
                                                          <?php } ?>
                                                      </tr>
                                                   </tbody>
                                            </table>
                                       </td>
                                     </tr>
                                     
                                     
                                </table>
                           
                           <div class="controls-row mt-5 mb-5">
                              <b>	We declare that the above information is correct and agree to be disqualified if false information has
been given and if any pressure is put on the School through recommendations.
We also understand that Students have to clear Std. XI in the first attempt as there is absolutely no
provision for repeating Std. XI.</b>
                          </div>  
                                
                           <div class="controls-row mb-5">
                                  <div class="form-actions" style="margin-left:0px;">
                                    
                                    <?php if(isset($_SESSION['update_appl_id']) && !empty($_SESSION['update_appl_id'])) { 
									
										 if(isset($_SESSION['a_paid']) && $_SESSION['a_paid'] == 'Y') { ?>
										      <input type="submit" value="Update & Print" name="update" class="btn btn-warning" style="width:150px; margin-right:25px;">
										      
										      <input type="submit" value="Print" name="print" class="btn btn-success" style="width:150px; margin-right:25px;">
										      
										      <a style="padding-top: 6px; padding-bottom: 6px; width:150px;" href="<?php echo WB_URL.'xiapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
										 <?php } else {  ?>
                                               <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-success" style="width:150px; margin-right:25px;">
                                               <a style="padding-top: 6px; padding-bottom: 6px; width:150px;" href="<?php echo WB_URL.'xiapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
                                         <?php } ?>   
                                         
                                   <?php } else { ?>         
                                      <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-success" style="width:150px; margin-right:25px;">
                                      <a style="padding-top: 6px; padding-bottom: 6px; width:150px;" href="<?php echo WB_URL.'xiapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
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
get_view_footer();
?>