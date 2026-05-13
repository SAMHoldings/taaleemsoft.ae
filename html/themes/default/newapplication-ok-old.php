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
     });
	 
	 $("#religion_c").change(function() {
		var religion_c = $('#religion_c').val();
		if(religion_c != 'RC')
		{
			 $('#religion_c_other').show();
		}
		else
		{
			$('#religion_c_other').hide();
		}
     });
	 
	  $("#category_t").change(function() {
		var category_t = $('#category_t').val();
		if(category_t != 'RC')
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
		div_category_tata
		if(category == '10')
		{
			 $('#sibling_div').show();
			 $('#staff_div').hide();
			 $('#div_category_tata').hide();
		}
		else if(category == '3')
		{
			 $('#sibling_div').hide();
			 $('#staff_div').hide();
			 $('#div_category_tata').show();
		}
		else if(category == '7')
		{
			 $('#sibling_div').hide();
			 $('#staff_div').show();
			 $('#staff_label').html('Name of the Alumni <span class="required">*</span>');
			 $('#laa_label').html('LAA Membership No. (Alumni) <span class="required">*</span>');
			  $('#div_category_tata').hide();
		}
		else if(category == '12')
		{
			$('#sibling_div').hide();
			 $('#staff_div').show();
			 $('#staff_label').html('Name of the Staff <span class="required">*</span>');
			 $('#laa_label').html('UAN No. (STAFF) <span class="required">*</span>');
			  $('#div_category_tata').hide();
		}
		else
		{
			$('#sibling_div').hide();
			$('#staff_div').hide();
			 $('#div_category_tata').hide();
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
h5 {
    color: #ff7d03;
    font-size: 30px !important;
    font-family: Verdana, Geneva, sans-serif;
    text-align: center;
	background: url(../assets/img/line.jpg) no-repeat bottom center;
    font-weight: 600;
	margin-bottom:30px;
    text-shadow: 0px 3px 0px #ccc;
}
.form-module input {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: -1px 0 20px 0px;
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
.page-container {
    background: #fff;
	padding:20px;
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
    width: 95% !important;
    margin-bottom: 10px;
    margin-top: 20px !important;
    float: left;
    margin-right: 0px !important;
    margin-left: 15px !important;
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
    padding:12px 15px;
    margin-bottom: 10px;
    background-color: #f1f1f1;
    box-shadow: 0 2px 4px 0 rgba(0,0,0,0.16),0 2px 10px 0 rgba(0,0,0,0.12)!important;
}
@media (max-width: 991px) {

	.form-module{max-width:100% !important;}
	h5 {color: #ff7d03;font-size: 22px;font-family: Verdana, Geneva, sans-serif;text-align: center;font-weight: 600;text-shadow: 0px 3px 0px #ccc;}
.form-module input {margin: -1px 0 20px 0px;}
	}
	
/*
Max width before this PARTICULAR table gets nasty
This query will take effect for any screen smaller than 760px
and also iPads specifically.
*/
@media
only screen and (max-width: 760px),
(min-device-width: 768px) and (max-device-width: 1024px)  {

/* Force table to not be like tables anymore */
table, thead, tbody, th, td, tr {
display: block;
}

/* Hide table headers (but not display: none;, for accessibility) */
thead tr {
position: absolute;
top: -9999px;
left: -9999px;
}

tr { border: 1px solid #ccc; margin-bottom:20px; }

td {
/* Behave  like a "row" */
border: none;
border-bottom: 1px solid #eee;
position: relative;
padding-left: 50% !important;
}

td:before {
/* Now like a table header */
position: absolute;
/* Top/left values mimic padding */
top: 6px;
left: 6px;
width: 45% !important;
padding-right: 10px;
white-space: nowrap;
font-weight:bold;
}
.dataTables_wrapper .table-bordered
{
float:left;
width:100%;
}

/*
Label the data
*/
td:nth-of-type(1):before { content: "Sl No."; }
td:nth-of-type(2):before { content: "Category"; }
td:nth-of-type(3):before { content: "Supporting Document Required"; }
}

/* Smartphones (portrait and landscape) ----------- */
@media only screen
and (min-device-width : 320px)
and (max-device-width : 480px) {
body {
padding: 0;
margin: 0;
width: 320px; }
}

/* iPads (portrait and landscape) ----------- */
@media only screen and (min-device-width: 768px) and (max-device-width: 1024px) {
body {
width: 495px;
}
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
            
            <div class="container" style="background:#fff;">
                <div class="middle">
                    <div class="col-md-12">
                        <div class="row">
          
               <div class="col-md-12">
               
                            <?php
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							   get_std_details($link_std_id);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Application_Terms">
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                             
                              
                              <div class="controls-row" style=" font-size:14px; color:#333; line-height:1.8;">
                              

<b>INFORMATION REGARDING ADMISSION TO <?php echo $std_name; ?> FOR THE YEAR <?php echo $n_fin_from_to; ?></b><br/><br/>
<b>1.</b>	The application must be submitted online only. The last date for filling up the online form is 30th November 2019. All supporting documents must be uploaded as required.<br/><br/>
<b>2.</b>	AGE REQUIREMENT: <?php echo $link_age_req; ?><br/><br/>
<b>3.	THE FOLLOWING DOCUMENTS WILL BE ACCEPTED AS PROOF OF DATE OF BIRTH</b><br/>

<!--&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ONE attested photocopy of any one of the following acceptable Birth Certificates :<br/>-->
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(a)        Baptismal certificate (in the case of a Catholic/Christian.)<br/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(b)        Birth Certificate from the :<br/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;1.	Municipality / Corporation           <br/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2.	Notified Area Committee<br/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3.	Office of Births and Deaths<br/>

<br/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Note: </b><br/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;i) The date of registration of the birth certificate must be within one year of the date of birth.<br/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ii) Supplementary documents such as Hospital Discharge Slip and Immunization Card etc. may be attached for further verification.<br/>

<br/>
<b>4.</b>Caste - If SC/ST or OBC -Please provide caste certificate of Mother OR Father OR Child<br/><br/>
<!--<b>5.</b>	APPLICATIONS WILL BE ACCEPTED UNDER THE FOLLOWING CATEGORIES 
(Please note that you can apply under ONE Category Only)
<br/><br/>-->
<b>5.	APPLICATIONS WILL BE ACCEPTED UNDER THE FOLLOWING CATEGORIES </b><br/>
(Please note that you can apply under ONE Category Only)<br/><br/>

<style>
.catgtbl td
{
	 border:1px solid #333;
	 padding:5px;
}
</style>

<table border="1" cellpadding="0" cellspacing="0" style="width:90.0%; border:1px solid #ddd;" width="90%" class="catgtbl">
	<tbody>
    <thead>
		<tr>
			<th style="width:1.0%;">
				<p>
					<strong>SL NO.</strong></p>
			</th>
			<th style="width:45.0%;">
				<p>
					<strong>CATEGORY</strong></p>
			</th>
			<th style="width:52.0%; margin-left:5px;">
				<p>
					<strong>SUPPORTING DOCUMENT REQUIRED</strong></p>
			</th>
		</tr>
        </thead>
        
		<tr>
			<td>
				<p>
					<b>1.</b></p>
			</td>
			<td>
				<p>
					Christians / Catholic</p>
			</td>
			<td>
				<p>
					Baptismal Certificate</p>
			</td>
		</tr>
		<tr>
			<td>
				<p>
					<b>2.</b></p>
			</td>
			<td>
				<p>
					Employee of Tata Group of Companies</p>
			</td>
			<td>
				<p>
					Certifying statement from Employer</p>
			</td>
		</tr>
		<tr>
			<td>
				<p>
					<b>3.</b></p>
			</td>
			<td>
				<p>
					Wards of Alumni/ae, Teachers and Staff</p>
			</td>
			<td>
				<p>
					Certifying Statement from Loyola Alumni Association (for Alumni/ae)</p>
			</td>
		</tr>
		<tr>
			<td>
				<p>
					<b>4.</b></p>
			</td>
			<td>
				<p>
					Government Employees  (Income Tax/	Certifying statement from Employer Sales Tax , Defense Services, Police, Railways)</p>
			</td>
			<td>
				<p>
					Certifying statement from Employer</p>
			</td>
		</tr>
		<tr>
			<td>
				<p>
					<b>5.</b></p>
			</td>
			<td>
				<p>
					Children with Special Needs</p>
			</td>
			<td>
				<p>
					Medical Proof</p>
			</td>
		</tr>
		<tr>
			<td>
				<p>
					<b>6.</b></p>
			</td>
			<td>
				<p>
					BPL /SC/ST/OBC&nbsp;</p>
			</td>
			<td>
				<p>
					BPL card (Red Card)/Caste Certificate</p>
			</td>
		</tr>
		<tr>
			<td>
				<p>
					<b>7.</b></p>
			</td>
			<td>
				<p>
					Candidates having their own	brother/sister in Loyola School of the sibling (same parent)</p>
			</td>
			<td>
				<p>
					The first page of the diary brother/sister in Loyola School of the sibling
               </p>
			</td>
		</tr>
		<tr>
			<td>
				<p>
					<b>8.</b></p>
			</td>
			<td>
				<p>
					General</p>
			</td>
			<td>
				<p>
					Not Applicable</p>
			</td>
		</tr>
	</tbody>
</table> <br/> <br/>
<b>YOU ARE REQUESTED TO CHOOSE THE CATEGORY UNDER WHICH YOU WISH TO APPLY AND ATTACH THE SUPPORTING DOCUMENTS.<br />

</b><br/>

<b>6.	NO DONATIONS/PRESSURES:</b><br/>

Loyola School DOES NOT accept any donation for admission, either directly or indirectly. Therefore, If anyone requests/demands donations from you in the name of the school, OR takes money from you with the guarantee of procuring your ward's admission into UKG, please report the matter to the school authorities IMMEDIATELY. Also, any pressure on the management, through recommendations, etc., will disqualify your child.<br/><br/>
<b>7.	REJECTION AFTER ADMISSION :</b>
<br/>
ANY DISCREPANCY DISCOVERED IN THE BIRTH CERTIFICATE or in the ABOVE PROCEDURE will lead to AUTOMATIC CANCELLATION of the seat and there will be no refund of fees.
<br/><br/><br/>
<b>Wishing you all the best,<br/><br/>
<img src="<?php echo WB_STYLE_URL.'images/'; ?>fr_signature.jpg" style="width: 15%; margin-left: 0px;">
 <br/><br/>
Fr. Pius Fernandes, S.J.<br/>
Principal</b>
                              </div>
                              
                              <div class="controls-row" style="background: #fff; padding: 10px;">
                              
                              <p style="font-family:arial; color:#d20808; font-size: 14px;">
                             <span style="float:left; height:150px; width:25px;">  <input type="checkbox" name="accept_terms" required /> </span>I confirm that i have read and understood the above information.
                              <br />
                              
                              I agree to abide by the rules for admission.
                              <br/>
                             Once my application has been submitted i shall not able for any change to the details provided.
                              </p>
                              
                              </div>
                              
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    <input type="submit" value="Accept" class="btn btn-blue" name="acceptval">
                                    <!--<input type="submit" value="Cancel" class="btn btn-red" name="cancelval" style="margin-left:10px;">-->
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
	  alert("DOB should be lies between "+min_age_txt+" & "+max_age_txt+".");
      return false;
  }
  
  
  

  
}
</script>


            
            <div class="container">
                <div class="middle">
                    <div class="col-md-12 borderbox">
                        <div class="row">
          
               <div class="col-md-12">
               
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form" onsubmit="return validateform();">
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
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Candidate's Name <span class="required">*</span></label>
                                       <div class="controls">
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name" style="width:260px; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_name'])) { echo $_SESSION['a_name']; } ?>" required>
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
                                               <?php for($i=$link_min_age_year;$i<=$link_max_age_year;$i++) { ?>
                                                   <option value="<?php echo $i; ?>" <?php if(isset($_SESSION['a_dob_year'])) { if($_SESSION['a_dob_year'] == $i) { echo 'selected="selected"'; } } ?>><?php echo $i; ?></option>
                                               <?php } ?>
                                           </select>
                                           <!--dd-mm-yyyy-->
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
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">District (Birth) <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="birth_district" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_birth_dist'])) { echo $_SESSION['a_birth_dist']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">State (Birth) <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="birth_state" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_birth_state']) && !empty($_SESSION['a_birth_state'])) { echo $_SESSION['a_birth_state']; } else { echo 'Jharkhand'; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Religion <span class="required">*</span></label>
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
                              
                              <!--chritian religion -->
                              <div class="controls-row" id="div_religion_c" style="display:none;">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">&nbsp;</label>
                                       <div class="controls">
                                        
                                        <span>
                                        
                                       <select name="religion_c" id="religion_c" required style=" width:260px; text-transform:uppercase">
                                            <option value="RC">CATHOLIC</option>
                                            <option value="O">Others</option>
                                        </select>
                                        
                                          <input name="religion_c_other" id="religion_c_other" style="width:260px; display:none; text-transform:uppercase" placeholder="Please specify Religion" value="" />
                                        
                                        </span> 
                                       </div>
                                   </div>
                                   <div class="half-row">
                                      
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
							
                              
                              <div class="controls-row" id="other_religion_div">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Religion Name</label>
                                       <div class="controls">
                                        
                                        <span>
                                        
                                        <input name="other_religion" id="other_religion" style="width:260px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_other_religion'])) { echo $_SESSION['a_other_religion'];  } ?>" />
                                        
                                        </span> 
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Category <span class="required">*</span></label>
                                       <div class="controls">
                                        <select name="category" id="category" required style="width:260px; text-transform:uppercase">
                                         <option value="">Select Category</option>
                                            <?php
                                              get_category();
                                              while($row_category = mysqli_fetch_array($getcategory)) {
                                            ?>
                                             <option value="<?php echo $row_category['id'] ?>" <?php if(isset($_SESSION['a_category'])) { if($_SESSION['a_category'] == $row_category['id']) { echo 'selected="selected"'; }  } ?>><?php echo $row_category['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Candidate's UID No.</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap numbersOnly" maxlength="12" pattern="[0-9]{12}" name="student_aadhar" style="width:260px; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_student_aadhar'])) { echo $_SESSION['a_student_aadhar']; } ?>">
                                       </div>     
                                   </div>
                                   
                              </div>
                              
                              <!--chritian religion -->
                              <div class="controls-row" id="div_category_tata" style="display:none;">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">&nbsp;</label>
                                       <div class="controls">
                                        
                                        <span>
                                        
                                       <select name="category_t" id="category_t" required style=" width:260px; text-transform:uppercase">
                                            <option value="TS">TATA STEEL</option>
                                            <option value="T">TELCO</option>
                                            <option value="J">JUSCO</option>
                                            <option value="T">TIMKEN</option>
                                            <option value="O">OTHERS</option>
                                        </select>
                                        
                                          <input name="category_t_other" id="category_t_other" style="width:260px; display:none; text-transform:uppercase" placeholder="Please specify" value="" />
                                        
                                        </span> 
                                       </div>
                                   </div>
                                   <div class="half-row">
                                      
                                   </div>
                              </div>
                              
                              
                             <?php if(isset($_SESSION['a_category']) && $_SESSION['a_category'] == 10) { ?>
                             
                             <?php } else { ?>		
                             
                              <style>
								#sibling_div
								{
									display:none;
								}
						     </style>
                             
                             <?php } ?>
                              
                              <div class="controls-row" id="sibling_div">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Name of the Sibling <span class="required">*</span></label>
                                       <div class="controls">                   
                                               <input type="text" placeholder="" class="span6 m-wrap" name="sibling_name" style="width:260px; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_sibling_name'])) { echo $_SESSION['a_sibling_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Sibling's Class <span class="required">*</span></label>
                                       <div class="controls">                   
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
                                               <input type="text" placeholder="" class="span6 m-wrap" name="uan_no" style="width:260px; text-transform:uppercase"  value="<?php if(isset($_SESSION['a_uan_no'])) { echo $_SESSION['a_uan_no']; } ?>">
                                       </div>
                                   </div>
                              </div>
                              
                              
                              
                              <div class="controls-row">
                                  <div class="form-actions">
                                    <input type="submit" value="Next" class="btn btn-blue" style="width:110px; margin-right:25px;">
                                    <?php /*?><a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step1&applnk='.$applink_id; ?>" class="btn btn-warning">Back</a><?php */?>
                                    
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
							  get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Application_Parent">
                            
                            <input type="hidden" name="token" value="<?php echo $reqtoken; ?>" />
                            <input type="hidden" name="applnk" value="<?php echo $applink_id; ?>">
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father's Name <span class="required">*</span></label>
                                       <div class="controls">
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_name" required style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_name'])) { echo $_SESSION['a_father_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Qualification</label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="father_qualification" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_qualification'])) { echo $_SESSION['a_father_qualification']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father's Occupation</label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="father_occupation" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_occupation'])) { echo $_SESSION['a_father_occupation']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Firm Name</label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="father_firm_name" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_father_firm_name'])) { echo $_SESSION['a_father_firm_name']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father's Mobile No. <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no" pattern="[0-9]{10}" style="margin-right:5px;" required value="<?php if(isset($_SESSION['a_mobile_no'])) { echo $_SESSION['a_mobile_no']; } ?>"><span class="help-inline">Mobile no. must be 10 digit</span>
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Father's Email Id <span class="required">*</span></label>
                                       <div class="controls">
                                          <input type="email" placeholder="" class="span6 m-wrap" name="email_id" required style="width:340px;" value="<?php if(isset($_SESSION['a_email_id'])) { echo $_SESSION['a_email_id']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother's Name <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="mother_name" required style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_name'])) { echo $_SESSION['a_mother_name']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Qualification</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="mother_qualification" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_qualification'])) { echo $_SESSION['a_mother_qualification']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother's Occupation</label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="mother_occupation" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_occupation'])) { echo $_SESSION['a_mother_occupation']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Firm Name</label>
                                       <div class="controls">
                                          <input type="text" placeholder="" class="span6 m-wrap" name="mother_firm_name" style="width:340px; text-transform:uppercase" value="<?php if(isset($_SESSION['a_mother_firm_name'])) { echo $_SESSION['a_mother_firm_name']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother's Mobile No.</label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap" name="m_mobile_no" pattern="[0-9]{10}" style="margin-right:5px;" value="<?php if(isset($_SESSION['a_m_mobile_no'])) { echo $_SESSION['a_m_mobile_no']; } ?>"><span class="help-inline">Mobile no. must be 10 digit</span>
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother's Email Id</label>
                                       <div class="controls">
                                          <input type="email" placeholder="" class="span6 m-wrap" name="m_email_id" style="width:340px;" value="<?php if(isset($_SESSION['a_m_email_id'])) { echo $_SESSION['a_m_email_id']; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Residential Address<span class="required">*</span></label>
                                       <div class="controls">
                                         <textarea class="span6" name="res_address" id="res_address" style="width: 813px; height:70px; text-transform:uppercase"><?php if(isset($_SESSION['a_res_address'])) { echo $_SESSION['a_res_address']; } ?></textarea>
                                       </div>
                                   </div>
                             </div>      
                              
                             <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">District <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_district" id="res_district" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_res_district'])) { echo $_SESSION['a_res_district']; } ?>">
                                       </div>
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">City <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_city" id="res_city" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_city']) && !empty($_SESSION['a_res_city'])) { echo $_SESSION['a_res_city']; } else { echo ''; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">State <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_state" id="res_state" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_state']) && !empty($_SESSION['a_res_state'])) { echo $_SESSION['a_res_state']; } else { echo 'Jharkhand'; } ?>">
                                       </div> 
                                   </div>
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;">Pincode <span class="required">*</span></label>
                                       <div class="controls">
                                           <input type="text" placeholder="" class="span6 m-wrap" name="res_pincode" id="res_pincode" style="width:260px; text-transform:uppercase" required value="<?php if(isset($_SESSION['a_pincode']) && !empty($_SESSION['a_res_pincode'])) { echo $_SESSION['a_res_pincode']; } else { echo ''; } ?>">
                                       </div>     
                                   </div>
                              </div>
                              
                              <div class="controls-row">
                                  
                                   <div class="full-row" style="font-weight:bold; font-size:13px;">
                                   <input type="checkbox" name="same_as" id="same_as" value="eql" style="margin-left:100px;" />&nbsp;Same as Residential Address
                                   </div>
                                   
                              </div>
                              
                              <div class="controls-row">
                                   
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Permanent Address<span class="required">*</span>
                                       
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
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father's UID No. </label>
                                       <div class="controls">
                                         <input type="text" placeholder="" class="span6 m-wrap numbersOnly" name="father_uid" maxlength="12" pattern="[0-9]{12}" style="margin-right:5px;" value="<?php if(isset($_SESSION['a_father_uid'])) { echo $_SESSION['a_father_uid']; } ?>">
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
							   get_application_link_details($applink_id);
							   get_fin_year_details($link_finyear);
							?>
                          <p style="font-family: Arial, Helvetica, sans-serif; font-size: 13px; margin: 0px auto; text-align: center; color: #ff7d03; font-weight: bold; margin-bottom: 10px;" >The Image Size should be less than 120 KB and the extension of image should be .jpeg/.jpg</p>
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageApplication/' ?>" name="basic_form" onsubmit="return validateform();">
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
                                                 <img width="100" height="100" src="<?php echo WB_UPLOAD_PICS_URL.'temp/'.$_SESSION['a_ImageStr']; ?>" alt="">
                                                  <input type="hidden" name="val_photo" id="val_photo" value="<?php echo $_SESSION['a_ImageStr']; ?>" />
                                                 <?php
											 }
										   ?>
                                         </div>
                                       </div>
                                   </div>
                                   
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Photo With Parents <span class="required">*</span></label>
                                       <div class="controls">
                                         <input type="file" class="span6" name="photoparent" id="photoparent" onchange="preview_parent_image();" <?php if(!isset($_SESSION['a_ImageStr']) && !empty($_SESSION['a_ImageStrParent'])) { echo 'required'; } ?> />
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
                                   <div class="half-row">
                                       <label class="control-label" style="padding-top:5px; margin-right:10px;"">Birth Certificate <span class="required">*</span></label>
                                       <div class="controls">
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
                              
                              <!--<div class="controls controls-row" id="mult_cert" style="margin-left: 0px; float: right; width: 355px;">
                                      
                              </div>-->
                              
                             
                              <div class="controls-row" <?php if($_SESSION['a_religion'] != 2) { echo 'style="display:none"'; } ?>>
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;"">Baptism Certificate
                                       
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
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;"">Caste Certificate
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
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;"">Category Certificate
                                       <?php if($_SESSION['a_category'] != 6 && $_SESSION['a_category'] != 7) { ?>
                                       <span class="required">*</span>
                                       <?php } ?>
                                       </label>
                                       <input type="hidden" name="CategoryID" id="CategoryID" value="<?php echo $_SESSION['a_category']; ?>" />
                                       <div class="controls">
                                        <span style="color:#ff7d03">Document for Category  (<b><?php get_category_details($_SESSION['a_category']); echo $category_name; ?></b>)</span>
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
                              
                              
                              <div class="controls-row" <?php if($_SESSION['a_category'] != 7) { echo 'style="display:none"'; } ?>>
                                   <div class="full-row">
                                       <label class="control-label" style="padding-top:23px; margin-right:10px;"">Alumni Certificate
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

if(val_photoparent == '')
{
   if(photoparent.value == '')
	   {
		   alert("Please upload Photo with Parent");
           return false;
	   }
}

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
                                         <td><span>Category : </span> <?php  get_category_details($_SESSION['a_category']); echo $category_name; ?></td>
                                         <td><span>Candidate's UID : </span> <?php echo $_SESSION['a_student_aadhar']; ?></td>
                                     </tr>
                                     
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
                                         <td><span>Father's UID : </span> <?php echo $_SESSION['a_father_uid']; ?></td>
                                     </tr>
                                     
                                   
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
                                               <input type="submit" value="Submit & Continue" name="acceptval" class="btn btn-blue" style="width:153px; margin-right:25px;">
                                               <a style="padding-top: 4px; padding-bottom: 4px; width:90px;" href="<?php echo WB_URL.'newapplication?token='.$reqtoken.'&q=step2&applnk='.$applink_id; ?>" class="btn btn-warning">Edit</a>
                                         <?php } ?>   
                                         
                                   <?php } else { ?>         
                                   
                              
                             
                              
                              <p style="font-family:arial; color:#d20808; font-size: 14px;">
                             <span style="float:left; height:150px; width:25px;">  <input type="checkbox" name="accept_terms" required /> </span>I have checked the final preview of my application. The details provided by me are true and authentic.
                              <br />
                             I shall not ask for any change to the details provided at a later date.
                              </p>
                              
                             
                                      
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
         
    </section>

<?php 
get_view_footer_1();
?>