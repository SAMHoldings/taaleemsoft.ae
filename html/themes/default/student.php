<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='viewonly' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='profile_edit' && $action_type !=='copy_image' && $action_type !=='concession'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>
<style>
/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
	margin-left:0px !important;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}
/* Modal Content */
.modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
	margin-bottom:80px;
}

/* The Close Button */
.close {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}


</style>

<style>
@media
	only screen and (max-width: 760px),
	(min-device-width: 768px) and (max-device-width: 1024px)  {

		/* Force table to not be like tables anymore */
		/*table, thead, tbody, th, td, tr {*/
		/*	display: block;*/
		/*	text-align:justify;*/
		/*}*/

		/* Hide table headers (but not display: none;, for accessibility) */
		/*thead tr {*/
		/*	position: absolute;*/
		/*	top: -9999px;*/
		/*	left: -9999px;*/
		/*}*/

		/*tr { border: 1px solid #ccc; }*/

		/*td {*/
			/* Behave  like a "row" */
		/*	border: none;*/
		/*	border-bottom: 1px solid #eee;*/
		/*	border-top:0px !important;*/
		/*	position: relative;*/
		/*	padding:8.5px;*/
		/*	padding-left: 50% !important;*/
		/*}*/
		/*td center {*/
		/*	text-align:left;*/
		/*	font-weight:bold;*/
		/*	}*/

		/*td:before {*/
			/* Now like a table header */
		/*	position: absolute;*/
			/* Top/left values mimic padding */
		/*	top: 0px;*/
		/*	left: 6px;*/
		/*	padding:8.7px;*/
		/*	width: 45%;*/
		/*	font-weight:bold;*/
		/*	padding-right: 10px;*/
		/*	white-space: nowrap;*/
		/*	border-right: 0px solid #ddd;*/
		/*}*/
		/*.dataTables_wrapper .table-bordered*/
		/*{*/
		/*	float:left;*/
		/*	width:100%;*/
		/*	}*/
		/*.dataTables_paginate .ui-button, .pagination.alternate li a{*/
		/*	padding:6px 15px !important;*/
		/*	margin-top:15px;*/
		/*	}*/
		/*	.dataTables_paginate{*/
		/*		float:left;*/
		/*		margin-right:0px;*/
		/*		margin-top:0px;*/
		/*		}*/

		/*
		Label the data
		*/
		/*td:nth-of-type(1):before { content: "Sl. No."; }*/
		/*td:nth-of-type(2):before { content: "Adm No."; }*/
		/*td:nth-of-type(3):before { content: "Apl No."; }*/
		/*td:nth-of-type(4):before { content: "Name"; }*/
  /*              td:nth-of-type(5):before { content: "Sex"; }*/
		/*td:nth-of-type(6):before { content: "DOB"; }*/
		/*td:nth-of-type(7):before { content: "DOA"; }*/
		/*td:nth-of-type(8):before { content: "Email Id"; }*/
  /*              td:nth-of-type(9):before { content: "Mobile No."; }*/
		/*td:nth-of-type(10):before { content: "Action"; }*/

		label{
			float:left;
			}
		.dataTables_filter{
			float:left;
			margin-left: 0px;
    		margin-top: 16px;
			border-radius:0px;
			}
		.dataTables_length{
			float:none;
			display:inline-block;
			text-align:center;
			width:100%;
			margin:0px;
			margin-top:10px;
			margin-bottom:40px;
			}
		.dataTables_length label{
			float:none !important;
			padding-right:0px;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter{
			position:absolute;
			top:30px !important;
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter label{
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
	}
@media
	only screen and (max-width:767px){
			#header h1{
				float:left;
				padding-left:10px;
				margin:0;
				width:200px;
				left:5px;
				}
			#user-nav{
				position:absolute;
				right:1%;
				top:8px;
				width:100px;
				left:auto;
				background:none;
				}
			#user-nav > ul >{
				margin:0;
				}
			#user-nav > ul > li{
				border:1px solid #2e363f;
				border-left:1px solid #2e363f;
				border-right:1px solid #2e363f;
				float:right;
				}
			#user-nav > ul > li > a {
				padding: 2px 0px;
				display: block;
				font-size: 11px;
				width: 40px;
				text-align: center;
}
			.dataTables_filter input{
				width:150px;
				}
			#sidebar{
				top:38.8px;
				}
					
		label{
			float:left;
			}
		.dataTables_filter{
			float:left;
			margin-left: 0px;
    		margin-top: 16px;
			border-radius:0px;
			}
		.dataTables_length{
			float:none;
			display:inline-block;
			text-align:center;
			width:100%;
			margin:0px;
			margin-top:10px;
			margin-bottom:40px;
			}
		.dataTables_length label{
			float:none !important;
			padding-right:0px;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter{
			position:absolute;
			top:24px !important;
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter label{
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
                .frm-lefts{
                        float:left;
                        width:100%;
margin-bottom:15px;
                        }

.widget-content form span{
width:55px;
float:left;
}

.frm-lefts{
    float:left;
    width:50%;
    padding:10px;
    margin-bottom:15px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow b{
    right:10px;
    left: auto;
}
.frm-lefts input{
    height:auto !important;
    width: 100% !important;
}
.gradeX a {
    width: 115px !important;
    padding: 5px !important;
    border-radius: 4px;
}
table tr td:nth-child(2){
    min-width:85px;
}
table tr td:nth-child(4){
    min-width:150px;
}
table tr td:nth-child(5){
    min-width:150px;
}
table tr td:nth-child(6){
    min-width:150px;
}
table tr td:nth-child(8){
    min-width:85px;
}
table tr td:nth-child(9){
    min-width:85px;
}
table tr td:nth-child(12){
    min-width:150px;
}
			
	}
@media (max-width: 480px){
#sidebar {
    top: -30px;
}

	

	</style>
   <style>
.gradeX a{
	padding:0px 0px;
	width:40px;
	}
.frm-lefts{
float:left;
margin-right:20px;
}
.widget-box{
float:left;
width:100%;
}
.widget-content{
float:left;
padding:0px;
width:100%;
}
.widget-content form{
float:left;
width:100%;
padding:15px;
}
</style>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	$("#std").change(function() {
		
		
        var std_id = $(this).val();
		
		if(std_id >= 190)
		{
			$('#div_tccertificate').show();
			$("#tc_certificate").addClass("required");
			
			$('#div_rccertificate').show();
			$("#rc_certificate").addClass("required");
		}
		else
		{
			$('#div_tccertificate').hide();
			$("#tc_certificate").removeClass("required");
			
			$('#div_rccertificate').hide();
			$("#rc_certificate").removeClass("required");
		}
		
		if(std_id >= 290)
		{
			$('#div_boardcertificate').show();
			$("#board_certificate").addClass("required");
		}
		else
		{
			$('#div_boardcertificate').hide();
			$("#board_certificate").removeClass("required");
		}
		
		var divResult = $('#div_section'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
					$("#error_section").css("margin-left", "190px");
			}
			});
     });
	 
	 $("#stdsearch").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#section'); 

		divResult.html('Loading..');
		divResult.html('<option value="All">--- All ---</option>');
			var UrlToPass = 'action=get_section_only_option&std_id='+std_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.append(responseText);
			}
			});
     });
	 
	 $("#caste").change(function() {
        var caste_id = $(this).val();
		if(caste_id > 20)
		{
			$('#div_castecertificate').show();
			$("#caste_certificate").addClass("required");
		}
		else
		{
			$('#div_castecertificate').hide();
			$("#caste_certificate").removeClass("required");
		}
     });
	 
	 $("#category").change(function() {
        var category_id = $(this).val();
		if(category_id > 12)
		{
			$('#div_employmentcertificate').show();
			$("#employment_certificate").addClass("required");
		}
		else
		{
			$('#div_employmentcertificate').hide();
			$("#employment_certificate").removeClass("required");
		}
     });
	 
	 
	 $("#print_avg_marks").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();

          var url  = '<?php echo WB_URL.'print_student_subject_marks' ?>';

		 var UrlToPass = url+'?q=printmarks&finyear=2020&std='+std_id+'&section='+section;
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#print").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=student&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
     
      $("#printBPL").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=printBPL&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#print_adm_reg").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';
          
		 var UrlToPass = url+'?q=print_details&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
     
      var modal_filter = document.getElementById("myModalFilter");
        var close_filter = document.getElementsByClassName("close-filter")[0];
      
        	  // When the user clicks on <span> (x), close the modal
        close_filter.onclick = function() {
          modal_filter.style.display = "none";         ;
        }
       
        window.onclick = function(event) {
          if (event.target == modal) {
            modal_filter.style.display = "none";
          }
        }
	 
// 	 $("#printclasslist").click(function() {
// 		  var finyear = $('#finyear').val();
// 		  var std_id = $('#stdsearch').val();
// 		  var section = $('#section').val();
//           var url  = '<?php echo WB_URL.'print' ?>';

// 		 var UrlToPass = url+'?q=classlist&finyear='+finyear+'&stdsearch='+std_id+'&section='+section+'&print=print';
// 		 window.open(UrlToPass, '_blank');
//      });
     
     $("#printclasslist").click(function() {
	     modal_filter.style.display = "block";
     });
     
     $("#export").click(function() {
	     modal_filter.style.display = "block";
     });
	 
	 $("#printdisplay").click(function() {
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=classlist_display&finyear='+finyear+'&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
     
     
	 
	 $("#printdisplayj").click(function() {
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=classlist_display_j&finyear='+finyear+'&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#print_house").click(function() {
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print' ?>';

		 var UrlToPass = url+'?q=classlist_hw&finyear='+finyear+'&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#PrintId").click(function() {
		 
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
          var url  = '<?php echo WB_URL.'print_id' ?>';

		 var UrlToPass = url+'?q=idcard&stdsearch='+std_id+'&section='+section+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
		
	 
	 $(document).on('click', '.view_details', function() {

		var student_id = $(this).attr('id');
		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_student_details&student_id='+student_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_student_details/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
			$('#myModal').show();
	   
	});
	
	$(document).on('click', '.close', function() {
			
			$('#myModal').hide();
	   
	});
		
     $('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
	
	
     $("#printclasslist_f").click(function() {
	  
	    
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
		  var admission_no = $('#admission_no').val();
		  var status = $('#status').val();
		  
		  var sort_by = $('#sort_by').val();
		 
		    var val = [];
            $(':checkbox:checked').each(function(i){
              val[i] = $(this).val();
            });
		  
		  
          var url  = '<?php echo WB_URL.'print_s' ?>';

		 var UrlToPass = url+'?q=classlist&finyear='+finyear+'&stdsearch='+std_id+'&section='+section+'&admissionno='+admission_no+'&status='+status+'&cols='+val+'&sort='+sort_by+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
     
     $("#exportclasslist_f").click(function() {
	  
	    
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();
		  var admission_no = $('#admission_no').val();
		  var status = $('#status').val();
		  
		  var sort_by = $('#sort_by').val();
		 
		    var val = [];
            $(':checkbox:checked').each(function(i){
              val[i] = $(this).val();
            });
		  
		  
          var url  = '<?php echo WB_URL.'export_s' ?>';

		 var UrlToPass = url+'?q=classlist&finyear='+finyear+'&stdsearch='+std_id+'&section='+section+'&admissionno='+admission_no+'&status='+status+'&cols='+val+'&sort='+sort_by+'&print=print';
		 window.open(UrlToPass, '_blank');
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


</script>

<script type="text/javascript">
	
</script>

<style>
#mult_cert input
{
	width:0px;
}

input[type="file"] {
  display: block;
}
.imageThumb {
  max-height: 75px;
  border: 2px solid;
  padding: 1px;
  cursor: pointer;
}
.pip {
  display: inline-block;
  margin: 10px 10px 0 0;
}
.remove {
  display: block;
  background: #444;
  border: 1px solid black;
  color: white;
  text-align: center;
  cursor: pointer;
}
.remove:hover {
  background: white;
  color: black;
}
#breadcrumb a:last-child {
    background-image: none;
    margin-top: -38px;
    background: #27a9e3;
    padding: 8px 35px;
    color: #fff;
}
</style>

<style>
.error-inline
{
	color: #f00;
    margin-left: 190px;
    font-size: 14px;
	margin-top:3px;
}
</style>


<style>
.modal-header-filter .close-filter {
    margin-top: -27px !important;
}

/* The Modal (background) */
.modalFilter {
  display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content/Box */
.modal-content-filter {
  background-color: #fefefe;
  margin: 15% auto; /* 15% from the top and centered */
  padding: 20px;
  border: 1px solid #888;
  width: 40%; /* Could be more or less, depending on screen size */
}

/* The Close Button */
.close-filter {
  color: #aaa;
  float: right;
  font-size: 28px;
  font-weight: bold;
}

.close-filter:hover,
.close-filter:focus {
  color: black;
  text-decoration: none;
  cursor: pointer;
}
</style>
<style>
/* Full-screen overlay */
#popupOverlay {
  position: fixed;
  top: 0; left: 0;
  width: 100vw; height: 100vh;
  background: rgba(0, 0, 0, 0.5);
  z-index: 9998;
  display: none;
}

/* Centered popup ICSE */
#datePopup {
  position: fixed;
  top: 50%; left: 50%;
  transform: translate(-50%, -50%);
  background: #fff;
  width: 360px;
  padding: 25px 20px;
  border-radius: 12px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.3);
  z-index: 9999;
  display: none;
  animation: fadeIn 0.3s ease-in-out;
}

/* Fade animation */
@keyframes fadeIn {
  from { opacity: 0; transform: translate(-50%, -60%); }
  to   { opacity: 1; transform: translate(-50%, -50%); }
}

/* Inputs and buttons */
#datePopup label {
  font-size: 16px;
  font-weight: 600;
  margin-bottom: 10px;
  display: block;
}
#datePopup input[type="date"] {
  width: 100%;
  padding: 10px;
  font-size: 15px;
  border-radius: 6px;
  border: 1px solid #ccc;
  margin-bottom: 20px;
}
#datePopup .btn-primary {
  background: #0e5cbd;
  color: #fff;
  font-weight: bold;
  padding: 10px 0;
  width: 100%;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
#datePopup .btn-primary:hover {
  background: #084b99;
}

/* Close button */
#datePopup .close-btn {
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 20px;
  font-weight: bold;
  color: #999;
  cursor: pointer;
}
#datePopup .close-btn:hover {
  color: #000;
}

</style>

<!-- Overlay and Popup -->
<div id="popupOverlay"></div>
<div id="datePopup">
  <span class="close-btn" onclick="closeDatePopup()">&times;</span>
  <label for="submissionDate">Enter ICSE Form Submission Date:</label>
  <input type="date" id="submissionDate">
  <input type="button" value="Submit & Continue" class="btn btn-primary" onclick="submitDateAndPrint()">
</div>

<!-- The Modal -->
<!-- The Modal -->
<div class="modalFilter" id="myModalFilter">
  <div class="modal-dialog-filter">
    <div class="modal-content-filter">

      <!-- Modal Header -->
      <div class="modal-header-filter">
        <h4 class="modal-title-filter" style="color:#0072ff;">Sort by</h4>
        <select name="sort_by" id="sort_by">
            <option value="roll_no">Roll No.</option>
            <option value="name">Student Name</option>
            <option value="admission_no">Admission No.</option>
            <option value="doa">DOA</option>
            <option value="dob">DOB</option>
        </select>
        <button type="button" class="close-filter" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body-filter" id="model_content_filter">
          <h4 class="modal-title-filter" style="color:#0072ff;">Select Columns</h4>
          <input type="checkbox" name="fcols[]" checked value = "sl_no">Sl No.<br/>
          <input type="checkbox" name="fcols[]" checked value = "roll_no">Roll No.<br/>
          <input type="checkbox" name="fcols[]" checked value = "admission_no">Admission No.<br/>
          <input type="checkbox" name="fcols[]" checked value = "name">Student's Name
          <input type="checkbox" name="fcols[]" value = "sex">Gender
          <input type="checkbox" name="fcols[]" value = "house">House
          <input type="checkbox" name="fcols[]" value = "dob">DOB
          <input type="checkbox" name="fcols[]" value = "doa">DOA
          <input type="checkbox" name="fcols[]" value = "mobile_no">Mobile No.<br/>
          <input type="checkbox" name="fcols[]" value = "father_name">Father's Name&nbsp;&nbsp;
          <input type="checkbox" name="fcols[]" value = "mother_name">Mother's Name
          <input type="checkbox" name="fcols[]" value = "aadhar_no">Aadhar No.
          <input type="checkbox" name="fcols[]" value = "address">Address<br/>
          <input type="checkbox" name="fcols[]" value = "religion">Religion
          <input type="checkbox" name="fcols[]" value = "caste">Caste
          <input type="checkbox" name="fcols[]" value = "pen">PEN Number
          <input type="checkbox" name="fcols[]" value = "apaar">APAAR ID
          
      </div>

      <!-- Modal footer -->
      <div class="modal-footer-filter" style="padding-top:15px;">
        <button type="button" class="btn btn-success printclasslist_f" id="printclasslist_f" data-dismiss="modal">Print</button>
        <button type="button" class="btn btn-warning exportclasslist_f" id="exportclasslist_f" data-dismiss="modal">Export to Excel</button>
      </div>

    </div>
  </div>
</div>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    <a style="float: right;" href="<?php echo WB_URL.'student?q=view' ?>"><i class="fa fa-backward"></i>Back</a>
</div>
    <h1>Student</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student
                                
                                </h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'student?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search Student</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = ''; $s_status = 'A';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
										if(isset($_GET['status']))
										{
											$s_status = $_GET['status'];
										}
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'student' ?>">
                                            <input type="hidden" name="q" value="view" />
                                            <div class="frm-lefts">
                                            
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                            
                                            <div class="frm-lefts">
                                            
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:140px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:140px;">
                                                  <option value="All">--- All ---</option>
													<?php
													 if(!empty($std_id)) {
													  get_std_section($std_id);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                               </div>
                                               
                                               <div class="frm-lefts">
                                                
                                               <span> Status : </span>
                                                <select name="status" id="status" required style="width:180px;">
                                                        <option value="All" <?php if($s_status == "All") { echo 'selected="selected"'; } ?>>--- All ---</option>
                                                        <option value="A" <?php if($s_status == "A") { echo 'selected="selected"'; } ?>>ACTIVE</option>
                                                        <option value="H" <?php if($s_status == "H") { echo 'selected="selected"'; } ?>>HOLD</option>
                                                        <option value="TC" <?php if($s_status == "TC") { echo 'selected="selected"'; } ?>>TC</option>
                                                        <option value="D" <?php if($s_status == "D") { echo 'selected="selected"'; } ?>>DELETED</option>
                                                </select>
                                              </div>
                                                
                                                <div class="frm-lefts">
                                                Admission No. : 
                                                <input type="text" name="admission_no" id="admission_no" class="span6 m-wrap" style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                </div>
                                                
                                                <?php if($_SESSION['authority'] != '6') { ?>
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                                <?php if($_SESSION['authority'] == '1') { ?>
                                                <div class="frm-lefts">
                                                <input type="button" name="Print" id="print" value="Show Details" class="btn btn-success">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintAdmReg" id="print_adm_reg" value="Print Details" class="btn btn-success">
                                                </div>
                                                 <?php } ?>
                                                <!--<div class="frm-lefts">-->
                                                <!--<input type="button" name="PrintAvgMarks" id="print_avg_marks" value="Print Avg. Marks" class="btn btn-success">-->
                                                <!--</div>-->
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintClassList" id="printclasslist" value="Print Class List" class="btn btn-warning">
                                                </div>
                                                
                                                 <div class="frm-lefts">
                                                <input type="button" name="Export" id="export" value="Export" class="btn btn-success">
                                                </div>
                                                
                                               
                                                
                                                <!--<div class="frm-lefts">-->
                                                <!--<input type="button" name="PrintClassList" id="printclasslist" value="Print Class List" class="btn btn-success">-->
                                                <!--</div>-->
                                                
                                                <!--<div class="frm-lefts">-->
                                                <!--<input type="button" name="PrintDisplay" id="printdisplay" value="Print For Display" class="btn btn-success">-->
                                                <!--</div>-->
                                                
                                                 <div class="frm-lefts">
                                                <input type="button" name="PrintBPL" id="printBPL" value="Print BPL List" class="btn btn-success">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="button" value="Print - ICSE Reg." class="btn btn-danger" onclick="openDatePopup()">
                                                </div>
                                                
                                                <!--<div class="frm-lefts">-->
                                                <!--<input type="button" name="PrintDisplayJ" id="printdisplayj" value="Print For Display Jr." class="btn btn-warning">-->
                                                <!--</div>-->
                                                
                                                <!--<div class="frm-lefts">-->
                                                <!--<input type="button" name="print_house" id="print_house" value="Print House Wise" class="btn btn-warning">-->
                                                <!--</div>-->
                                                <?php } ?>
                                                
                                                <?php if($_SESSION['authority'] == '1' || $_SESSION['authority'] == '6') { ?>
                                                <div class="frm-lefts">
                                                <input type="button" name="PrintId" id="PrintId" value="Print I D" class="btn btn-warning">
                                                </div>
                                                <?php } ?>
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Adm No.</th>
                                      <th>Roll No.</th>
                                      <th>Name</th>
                                      <th>Class</th>
                                      <th>Father Name</th>
                                      <th>Mother Name</th>
                                      <th>Gender</th>
                                      <th width="70px;">DOB</th>
                                      <th width="70px;">DOA</th>
                                     
                                      <th>Mobile No.</th>
                                      <th width="60px;">View</th>
                                      <th width="100px;">Action</th>
                                      <th width="60px;">Edit</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    
									 
									 if(isset($_GET['search']) && $std_id != "")
									 {
								     $adm_yr = $s_finyear-1;
								     
									 get_search_all_student($s_finyear, $std_id, $section_id, $admission_no, $s_status, '', '', '', '', '');
									 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['admission_no']; ?><br/> 
                                      <?php
                                       if($row['adm_year'] == $adm_yr)
                                       {
                                           echo '<span class="label label-warning">NEW</span>';
                                       }
                                      ?>
                                      </td>
                                      <td><?php echo $row['roll_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['mother_name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo date('d-m-Y',strtotime($row['dob'])); ?></td>
                                      <td><?php echo date('d-m-Y',strtotime($row['doa'])); ?></td>
                                     
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      
                                      <td width="60px;"><a style="width:95%" id="<?php echo $row['id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini view_details">View</a></td>
                                   
                                      <td width="100px;">
                                           <!--<a href="<?php echo WB_URL.'student?q=concession&req='.$row['id']; ?>" class="btn btn-warning btn-mini" style="width:70px;">Req. for Concession</a>-->
                                           <a href="<?php echo WB_URL.'print_bonafide?q=view&req='.$row['id']; ?>" class="btn btn-warning btn-mini" style="width:100%">Print Bonafide</a>
                                        </td>
                                    
                                      <td style="width:60px" width="60px;">
                                      
                                      <?php if($_SESSION['authority'] != '6') { 
									  
									        if($_SESSION['authority'] == '1') {
									  ?>
                                           <a href="<?php echo WB_URL.'student?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>
                                           
                                          <?php } else { ?>
                                            <!--<a href="<?php echo WB_URL.'student?q=profile_edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>-->
                                            <a href="<?php echo WB_URL.'student?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>
                                            
                                          <?php } ?>
                                          
                                          
                                          
                                      <?php } ?>
                                      
                                      <?php if($row['status'] == "A") { ?>
                                      
                                        
                                      
                                      <?php /*?><a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageStudent/Delete_Student/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a><?php */?>
                                       <?php } elseif($row['status'] == "TC") { ?>
                                       TC
                                       <?php } elseif($row['status'] == "H") { ?>
                                      Hold
                                      <?php } elseif($row['status'] == "P") { ?>
                                      PENDING
                                      <?php } elseif($row['status'] == "D") { ?>
                                      DELETED
                                      <?php } ?>
                                      </td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  <?php
									 }
								  ?>
                                    
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      </div>
                    </div>
               
  				</div>     
               <?php } ?>
               
               <?php if($action_type == 'viewonly') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student
                                
                                </h5>
                                
                                
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search Student</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = ''; $s_status = 'A';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
										if(isset($_GET['status']))
										{
											$s_status = $_GET['status'];
										}
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'student' ?>">
                                            <input type="hidden" name="q" value="viewonly" />
                                            <div class="frm-lefts">
                                            
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                            
                                            <div class="frm-lefts">
                                            
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:140px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:140px;">
                                                  <option value="All">--- All ---</option>
													<?php
													 if(!empty($std_id)) {
													  get_std_section($std_id);
													  while($row_sec = mysqli_fetch_array($getstdsection)) {
													?>
													 <option value="<?php echo $row_sec['id'] ?>" <?php if($section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
													 <?php } } ?>
                                                </select>
                                                </span>
                                               </div>
                                               
                                               <div class="frm-lefts">
                                                
                                               <span> Status : </span>
                                                <select name="status" id="status" required style="width:180px;">
                                                        <option value="All" <?php if($s_status == "All") { echo 'selected="selected"'; } ?>>--- All ---</option>
                                                        <option value="A" <?php if($s_status == "A") { echo 'selected="selected"'; } ?>>ACTIVE</option>
                                                        <option value="H" <?php if($s_status == "H") { echo 'selected="selected"'; } ?>>HOLD</option>
                                                        <option value="TC" <?php if($s_status == "TC") { echo 'selected="selected"'; } ?>>TC</option>
                                                        <option value="D" <?php if($s_status == "D") { echo 'selected="selected"'; } ?>>DELETED</option>
                                                </select>
                                              </div>
                                                
                                                <div class="frm-lefts">
                                                Admission No. : 
                                                <input type="text" name="admission_no" id="admission_no" class="span6 m-wrap" style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                </div>
                                                
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                               <div class="frm-lefts">
                                                <input type="button" name="PrintClassList" id="printclasslist" value="Print Class List" class="btn btn-warning">
                                                </div>
                                                
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Adm No.</th>
                                      <th>Roll No.</th>
                                      <th>Name</th>
                                      <th>Class</th>
                                      <th>Father Name</th>
                                      <th>Mother Name</th>
                                      <th>Gender</th>
                                      <th width="70px;">DOB</th>
                                      <th width="70px;">DOA</th>
                                     
                                      <th>Mobile No.</th>
                                      <th width="60px;">View</th>
                                      <th>Status</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    
									 
									 if(isset($_GET['search']) && $std_id != "")
									 {
								     $adm_yr = $s_finyear-1;
								     
									 get_search_all_student($s_finyear, $std_id, $section_id, $admission_no, $s_status, '', '', '', '', '');
									 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['admission_no']; ?><br/> 
                                      <?php
                                       if($row['adm_year'] == $adm_yr)
                                       {
                                           echo '<span class="label label-warning">NEW</span>';
                                       }
                                      ?>
                                      </td>
                                      <td><?php echo $row['roll_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                      <td><?php echo $row['father_name']; ?></td>
                                      <td><?php echo $row['mother_name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo date('d-m-Y',strtotime($row['dob'])); ?></td>
                                      <td><?php echo date('d-m-Y',strtotime($row['doa'])); ?></td>
                                     
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      
                                      <td width="60px;"><a style="width:95%" id="<?php echo $row['id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini view_details">View</a></td>
                                      
                                      <td>
                                      <?php if($row['status'] == "A") { ?>
                                       Active
                                      
                                       <?php } elseif($row['status'] == "TC") { ?>
                                       TC
                                       <?php } elseif($row['status'] == "H") { ?>
                                      Hold
                                      <?php } elseif($row['status'] == "P") { ?>
                                      PENDING
                                      <?php } elseif($row['status'] == "D") { ?>
                                      DELETED
                                      <?php } ?>
                                      </td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  <?php
									 }
								  ?>
                                    
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      </div>
                    </div>
               
  				</div>     
               <?php } ?>
             
            <?php if($action_type == 'add') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Add Student</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageStudent/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Student">
                            
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Admission No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="admission_no">
                                        <span for="admission_no" generated="true" class="error-inline" id="error_admission_no" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Application No. </label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="application_no">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Roll No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="roll_no">
                                        <span for="admission_no" generated="true" class="error-inline" id="error_roll_no" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">House <span class="red">*</span></label>
                                           <select name="house" required style="width:220px;">
                                            <?php
											get_group();
											while($row_g = mysqli_fetch_array($getgroup)) {
											?>
                                             <option value="<?php echo $row_g['group_code']; ?>"><?php echo $row_g['name']; ?></option>
                                            <?php } ?> 
                                           </select>
                                        <span for="house" generated="true" class="error-inline" id="error_house" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              
                               <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name">
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Gender <span class="red">*</span></label>
                                        <select name="sex" style="width:220px;">
                                           <option value="Boy">Boy</option>
                                           <option value="Girl">Girl</option>
                                        </select>
                                        <span for="sex" generated="true" class="error-inline" id="error_sex" style="display:none;"></span>
                                      
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">DOB <span class="red">*</span></label>
                                        <input type="text"  data-date="01-01-<?php echo date('Y', strtotime('-4 years')); ?>" data-date-format="dd-mm-yyyy" value="01-01-<?php echo date('Y', strtotime('-4 years')); ?>" class="datepicker span5" name="dob" required>
                                       <span for="dob" generated="true" class="error-inline" id="error_dob" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">DOA <span class="red">*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5" name="doa" required>
                                        <span for="doa" generated="true" class="error-inline" id="error_doa" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_name">
                                        <span for="father_name" generated="true" class="error-inline" id="error_father_name" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Qualification </label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_qualification">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father Occupation</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_occupation">
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Firm Name</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_firm_name">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mother_name">
                                        <span for="mother_name" generated="true" class="error-inline" id="error_mother_name" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Qualification</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mother_qualification">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother Occupation</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mother_occupation">
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Firm Name</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mother_firm_name">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Address</label>
                                        <textarea class="span6" name="address" ></textarea>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap numbersOnly" maxlength="10" name="mobile_no">
                                        <span for="mobile_no" generated="true" class="error-inline"  id="error_mobile_no" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Alternate Mobile No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap numbersOnly" maxlength="10" name="mobile_no_2">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Email Id</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="email_id">
                                        <span for="email_id" generated="true" class="error-inline" id="error_email_id" style="display:none;"></span>
                                     </div>   
                                    <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Aadhar No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap numbersOnly"  maxlength="12" name="aadhar_no">
                                        <span for="aadhar_no" generated="true" class="error-inline" id="error_aadhar_no" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Prev. School</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="prev_school" value="">
                                     </div>  
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">UID </label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="uid_no" value="">
                                     </div>      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">PEN Number</label>
                                         <input type="text" placeholder="" class="span6 m-wrap" name="pen_number" value="">
                                     </div>  
                                     
                                     <div class="span6" style="margin-left:0px;">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;"">APAAR ID</label>
                                          <input type="text" placeholder="" class="span6 m-wrap" name="apaar_id" value="">
                                     </div>     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Blood Group</label>
                                         <select name="blood_group" style="width:220px;">
                                            <option value="A+">A+</option>
                                            <option value="A-">A-</option>
                                            <option value="B+">B+</option>
                                            <option value="B-">B-</option>
                                            <option value="AB+">AB+</option>
                                            <option value="AB-">AB-</option>
                                            <option value="O+">O+</option>
                                            <option value="O-">O-</option>
                                            <option value="" selected="selected">Unknown</option>
                                        </select>
                                        <span for="blood_group" generated="true" class="error-inline" id="error_blood_group" style="display:none;"></span>
                                     </div>
                                     
                                     <div class="span6" style="margin-left:0px;">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Allergic to</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="allergic">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Class <span class="red">*</span></label>
                                        <select name="std" id="std" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="margin-left:0px; display:none;"></span>
                                        
                                        <br/><br/>
                                        
                                        <span id="div_tccertificate" style="display:none; margin-left: 87px;">
                                         T.C. of prev. school : 
                                        <input type="file" class="span6" name="tc_certificate" id="tc_certificate" style="" />
                                        <span for="tc_certificate" generated="true" class="error-inline" id="error_tc_certificate" style="display:none;"></span>
                                        </span>
                                        
                                        <br/><br/>
                                        <span id="div_rccertificate" style="display:none; margin-left: 87px;">
                                         Report Card of prev. class : 
                                        <input type="file" class="span6" name="rc_certificate" id="rc_certificate" style="" />
                                        <span for="rc_certificate" generated="true" class="error-inline" id="error_rc_certificate" style="display:none;"></span>
                                        </span>
                                        
                                        <br/><br/>
                                        <span id="div_boardcertificate" style="display:none; margin-left: 87px;">
                                         10th board certificate : 
                                        <input type="file" class="span6" name="board_certificate" id="board_certificate" style="" />
                                        <span for="board_certificate" generated="true" class="error-inline" id="error_board_certificate" style="display:none;"></span>
                                        </span>
                                        
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Section <span class="red">*</span></label>
                                        <span id="div_section">
                                        <select name="section" id="section" style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>"><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        </span>
                                        <span for="section" generated="true" class="error-inline" id="error_section" style=" margin-left:0px; display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Religion <span class="red">*</span></label>
                                        
                                        <select name="religion" style="width:220px;">
                                            <?php
                                              get_religion();
                                              while($row_religion = mysqli_fetch_array($getreligion)) {
                                            ?>
                                             <option value="<?php echo $row_religion['id'] ?>"><?php echo $row_religion['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="religion" generated="true" class="error-inline" id="error_religion" style="display:none;"></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Caste <span class="red">*</span></label>
                                        <select name="caste" id="caste" style="width:220px;">
                                             <?php
                                              get_caste();
                                              while($row_caste = mysqli_fetch_array($getcaste)) {
                                             ?>
                                             <option value="<?php echo $row_caste['id'] ?>"><?php echo $row_caste['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="caste" generated="true" class="error-inline" id="error_caste" style="display:none;"></span>
                                        
                                        <br/><br/>
                                        <span id="div_castecertificate" style="display:none; margin-left: 87px;">
                                        Caste Certificate : 
                                        <input type="file" class="span6" name="caste_certificate" id="caste_certificate" style="" />
                                        <span for="caste_certificate" generated="true" class="error-inline" id="error_caste_certificate" style="display:none;"></span>
                                        </span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Category <span class="red">*</span></label>
                                        <select name="category" id="category" style="width:220px;">
                                            <option value="">--- Select One ---</option>
                                            <?php
                                              get_category();
                                              while($row_category = mysqli_fetch_array($getcategory)) {
                                            ?>
                                             <option value="<?php echo $row_category['id'] ?>"><?php echo $row_category['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                       <span for="category" generated="true" class="error-inline" id="error_category" style="display:none;"></span>
                                       
                                        <br/><br/>
                                        <span id="div_employmentcertificate" style="display:none; margin-left: 87px;">
                                        Employment Certificate : 
                                        <input type="file" class="span6" name="employment_certificate" id="employment_certificate" style="" />
                                        <span for="employment_certificate" generated="true" class="error-inline" id="error_employment_certificate" style="display:none;"></span>
                                        </span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                     </div>   
                              </div>
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Remarks</label>
                                        <textarea class="span6" name="remarks" ></textarea>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Academic Year <span class="red">*</span></label>
                                        <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($fin_year == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_finyear" style="margin-left:0px; display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Status <span class="red">*</span></label>
                                        <select name="status" required style="width:220px;">
                                            <option value="A">ACTIVE</option>
                                            <option value="TC">TC</option>
                                            <option value="H">HOLD</option>
                                            <option value="D">DELETE</option>
                                        </select>
                                        <span for="section" generated="true" class="error-inline" id="error_status" style="margin-left:0px; display:none;" ></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Student Photo</label>
                                        <input type="file" class="span6" name="photo" id="photo" onchange="preview_student_image();" />
                                        <div id="student_image_preview"></div>
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Photo With Parent</label>
                                        <input type="file" class="span6" name="photoparent" id="photoparent" onchange="preview_parent_image();" />
                                        <div id="parent_image_preview"></div>
                                     </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;"">Birth Certificate</label>
                                        <input type="file" class="span6" name="birth_photo" id="birth_photo" onchange="preview_student_image1();" />
                                        
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
                                        
                                     </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        
                                      </div>   
                                      <div class="span6" style="margin-left:0px;">
                                       
                                      </div>   
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                                
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
              
          <?php } ?>
          
          <?php if($action_type == 'edit') {
			  $tid = $_REQUEST['edit'];
			  get_student_details($tid);

$mi = 0;	 
$images = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";
if(!empty($photo))
{
	$MyImages = explode("|", $photo);
	while(list(,$vi) = each($MyImages))
	{
		$images .= "<td align=center style=\"padding-bottom:15\"><img src=\"".WB_UPLOAD_PICS_URL."$vi\" width=100 height=100><br><a class=RedLink href=\"".WB_URL."users/deletephotoStudent/$tid/$vi/"."\" >delete</a></td>";
		$mi++;
	}
}
$images .= "</tr>\n";
for($im2 = '1'; $im2 <= (1 - $mi); $im2++)
{
	$images .= "<tr>\n\t<td colspan=3><input type=file name=\"photo\"></td>\n</tr>\n";
}
$images .= "</table>";
///-----------------------------------------------------------------------------------------------

$mi = 0;	 
$parentimages = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";
if(!empty($photo_with_parent))
{
	$MyImages = explode("|", $photo_with_parent);
	while(list(,$vi) = each($MyImages))
	{
		$parentimages .= "<td align=center style=\"padding-bottom:15\"><img src=\"".WB_UPLOAD_PICS_URL."$vi\" width=100 height=100><br><a class=RedLink href=\"".WB_URL."users/deletephotoparentStudent/$tid/$vi/"."\" >delete</a></td>";
		$mi++;
	}
}
$parentimages .= "</tr>\n";
for($im2 = '1'; $im2 <= (1 - $mi); $im2++)
{
	$parentimages .= "<tr>\n\t<td colspan=3><input type=file name=\"photoparent\"></td>\n</tr>\n";
}
$parentimages .= "</table>";

//-----------------------------Document-----------------------------------------------------------
$mi = 0;	 
$doc_files = "<table width=270 cellspacing=0 cellpadding=0 align=left><tr>";
if(!empty($document_file))
{
	$MyImages = explode("|", $document_file);
	while(list(,$vi) = each($MyImages))
	{
		$doc_files .= "<td align=center style=\"padding-bottom:15\">$vi<a style='margin-left:10px; color:#f00;' class=RedLink href=\"".WB_URL."users/deletedocumentStudent/$tid/$vi/"."\" >delete</a></td>";
		$mi++;
	}
}
$doc_files .= "</tr>\n";
for($im2 = '1'; $im2 <= (1 - $mi); $im2++)
{
	$doc_files .= "<tr>\n\t<td colspan=3><input type=file name=\"otherimg\"></td>\n</tr>\n";
}
$doc_files .= "</table>";
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Student</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform1()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageStudent/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Student">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Admission No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="admission_no" value="<?php echo $admission_no; ?>">
                                        <span for="admission_no" generated="true" class="error-inline" id="error_admission_no" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Application No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="application_no" value="<?php echo $application_no; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Roll No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="roll_no" value="<?php echo $roll_no; ?>">
                                        <span for="roll_no" generated="true" class="error-inline" id="error_roll_no" style="display:none;" ></span>
                                     </div> 
                                     <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">House <span class="red">*</span></label>
                                          <select name="house" required style="width:220px;">
                                            <?php
											get_group();
											while($row_g = mysqli_fetch_array($getgroup)) {
											?>
                                             <option value="<?php echo $row_g['group_code']; ?>" <?php if($student_house == $row_g['group_code']) { echo 'selected="selected"'; } ?>><?php echo $row_g['name']; ?></option>
                                            <?php } ?> 
                                             
                                        </select>
                                        <span for="house" generated="true" class="error-inline" id="error_house" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name" required value="<?php echo $student_name; ?>">
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Gender <span class="red">*</span></label>
                                      
                                        <select name="sex" style="width:220px;">
                                           <option value="Boy" <?php if($sex == 'Boy') { echo 'selected="selected"'; } ?>>Boy</option>
                                           <option value="Girl" <?php if($sex == 'Girl') { echo 'selected="selected"'; } ?>>Girl</option>
                                        </select>
                                      
                                      <span for="sex" generated="true" class="error-inline" id="error_sex" style="display:none;" ></span>
                                     </div>  
                                      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">DOB <span class="red">*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($dob)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($dob)); ?>" class="datepicker span5" name="dob">
                                        <span for="dob" generated="true" class="error-inline" id="error_dob" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">DOA <span class="red">*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($doa)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($doa)); ?>" class="datepicker span5" name="doa">
                                        <span for="doa" generated="true" class="error-inline" id="error_doa" style="display:none;" ></span>
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_name" required value="<?php echo $father_name; ?>">
                                        <span for="father_name" generated="true" class="error-inline" id="error_father_name" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Qualification</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_qualification" value="<?php echo $father_qualification; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father Occupation</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_occupation" value="<?php echo $father_occupation; ?>">
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Father Firm Name</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_firm_name" value="<?php echo $father_firm_name; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mother_name" required value="<?php echo $mother_name; ?>">
                                        <span for="mother_name" generated="true" class="error-inline" id="error_mother_name" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Qualification</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mother_qualification" value="<?php echo $mother_qualification; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother Occupation</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mother_occupation" value="<?php echo $mother_occupation; ?>">
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mother Firm Name</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mother_firm_name" value="<?php echo $mother_firm_name; ?>">
                                     </div>   
                              </div>
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Address</label>
                                        <textarea class="span6" name="address" ><?php echo $address; ?></textarea>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap numbersOnly" name="mobile_no" maxlength="10" required value="<?php echo $mobile_no; ?>">
                                        <span for="mobile_no" generated="true" class="error-inline" id="error_mobile_no" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Alternate Mobile No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no_2" value="<?php echo $mobile_no_2; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Email Id</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="email_id" value="<?php echo $email_id; ?>">
                                     </div>   
                                    <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Aadhar No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="aadhar_no" value="<?php echo $aadhar_no; ?>">
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Blood Group </label>
                                         <select name="blood_group" style="width:220px;">
                                            <option value="A+" <?php if($blood_group == "A+") { echo 'selected="selected"'; } ?>>A+</option>
                                            <option value="A-" <?php if($blood_group == "A-") { echo 'selected="selected"'; } ?>>A-</option>
                                            <option value="B+" <?php if($blood_group == "B+") { echo 'selected="selected"'; } ?>>B+</option>
                                            <option value="B-" <?php if($blood_group == "B-") { echo 'selected="selected"'; } ?>>B-</option>
                                            <option value="AB+" <?php if($blood_group == "AB+") { echo 'selected="selected"'; } ?>>AB+</option>
                                            <option value="AB-" <?php if($blood_group == "AB-") { echo 'selected="selected"'; } ?>>AB-</option>
                                            <option value="O+" <?php if($blood_group == "O+") { echo 'selected="selected"'; } ?>>O+</option>
                                            <option value="O-" <?php if($blood_group == "O-") { echo 'selected="selected"'; } ?>>O-</option>
                                            <option value="" <?php if($blood_group == "") { echo 'selected="selected"'; } ?>>Unknown</option>
                                        </select>
                                     </div>
                                     
                                     <div class="span6" style="margin-left:0px;">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Allergic to</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="allergic" value="<?php echo $allergic_to; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Prev. School</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="prev_school" value="<?php echo $student_prev_school; ?>">
                                     </div>  
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">UID </label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="uid_no" value="<?php echo $student_uidno; ?>">
                                     </div>      
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">PEN Number</label>
                                         <input type="text" placeholder="" class="span6 m-wrap" name="pen_number" value="<?php echo $S_PEN_Number; ?>">
                                     </div>  
                                     
                                     <div class="span6" style="margin-left:0px;">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;"">APAAR ID</label>
                                          <input type="text" placeholder="" class="span6 m-wrap" name="apaar_id" value="<?php echo $S_APAAR_ID; ?>">
                                     </div>     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Religion <span class="red">*</span></label>
                                        
                                        <select name="religion" required style="width:220px;">
                                            <?php
                                              get_religion();
                                              while($row_religion = mysqli_fetch_array($getreligion)) {
                                            ?>
                                             <option value="<?php echo $row_religion['id'] ?>" <?php if($religion == $row_religion['id']) { echo 'selected="selected"'; } ?>><?php echo $row_religion['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="religion" generated="true" class="error-inline" id="error_religion" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Caste <span class="red">*</span></label>
                                        <select name="caste" required style="width:220px;">
                                            <?php
                                              get_caste();
                                              while($row_caste = mysqli_fetch_array($getcaste)) {
                                            ?>
                                             <option value="<?php echo $row_caste['id'] ?>" <?php if($caste == $row_caste['id']) { echo 'selected="selected"'; } ?>><?php echo $row_caste['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="caste" generated="true" class="error-inline" id="error_caste" style="display:none;" ></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Category <span class="red">*</span></label>
                                        <select name="category" required style="width:220px;">
                                            <?php
                                              get_category();
                                              while($row_category = mysqli_fetch_array($getcategory)) {
                                            ?>
                                             <option value="<?php echo $row_category['id'] ?>" <?php if($category_id == $row_category['id']) { echo 'selected="selected"'; } ?> ><?php echo $row_category['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="category" generated="true" class="error-inline" id="error_category" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                     
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Class <span class="red">*</span></label>
                                        <select name="std" id="std" required style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std();
                                              while($row_std = mysqli_fetch_array($getstd)) {
                                            ?>
                                             <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_std" style="margin-left:0px; display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Section <span class="red">*</span></label>
                                        <span id="div_section">
                                        <select name="section" id="section" required style="width:220px;">
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <?php
                                              get_std_section($std_id);
                                              while($row_sec = mysqli_fetch_array($getstdsection)) {
                                            ?>
                                             <option value="<?php echo $row_sec['id'] ?>" <?php if($section_id == $row_sec['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sec['name'] ?></option>
                                             <?php } ?>
                                        </select>
                                        <span for="section" generated="true" class="error-inline" id="error_section" style="margin-left:0px; display:none;" ></span>
                                        </span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Remarks</label>
                                        <textarea class="span6" name="remarks" ><?php echo $remarks; ?></textarea>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Academic Year <span class="red">*</span></label>
                                        <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($student_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                        </select>
                                        <span for="std" generated="true" class="error-inline" id="error_finyear" style="margin-left:0px; display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Status <span class="red">*</span></label>
                                        <select name="status" required style="width:220px;">
                                            <option value="A" <?php if($student_status == "A") { echo 'selected="selected"'; } ?>>ACTIVE</option>
                                            <option value="TC" <?php if($student_status == "TC") { echo 'selected="selected"'; } ?>>TC</option>
                                            <option value="H" <?php if($student_status == "H") { echo 'selected="selected"'; } ?>>HOLD</option>
                                            <option value="D" <?php if($student_status == "D") { echo 'selected="selected"'; } ?>>DELETE</option>
                                        </select>
                                        <span for="section" generated="true" class="error-inline" id="error_status" style="margin-left:0px; display:none;" ></span>
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Photo</label>
                                        <?php echo $images; ?>
									    <input type="hidden" name="OldPhoto" value="<?php echo $photo; ?>">
										
                                     </div>   
                                     <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Photo With Parent</label>
                                       
                                        <?php echo $parentimages; ?>
									    <input type="hidden" name="Oldphotoparent" value="<?php echo $photo_with_parent; ?>">
                                      </div>   
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Update" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
          <?php } ?>    
          
          <?php if($action_type == 'profile_edit') {
			  $tid = $_REQUEST['edit'];
			  get_student_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Student</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform2()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageStudent/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Student_Profile">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Admission No. <span class="red">*</span></label>
                                        <input type="text" readonly="readonly" placeholder="" class="span6 m-wrap" name="admission_no" value="<?php echo $admission_no; ?>">
                                        <span for="admission_no" generated="true" class="error-inline" id="error_admission_no" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Application No.</label>
                                        <input type="text" readonly="readonly" placeholder="" class="span6 m-wrap" name="application_no" value="<?php echo $application_no; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Roll No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="roll_no" value="<?php echo $roll_no; ?>">
                                        <span for="roll_no" generated="true" class="error-inline" id="error_roll_no" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">House <span class="red">*</span></label>
                                          <select name="house" required style="width:220px;">
                                             <option value="C" <?php if($student_house == 'C') { echo 'selected="selected"'; } ?>>CHEETAH</option>
                                             <option value="J" <?php if($student_house == 'J') { echo 'selected="selected"'; } ?>>JAGUAR</option>
                                             <option value="L" <?php if($student_house == 'L') { echo 'selected="selected"'; } ?>>LEOPARD</option>
                                             <option value="P" <?php if($student_house == 'P') { echo 'selected="selected"'; } ?>>PANTHER</option>
                                        </select>
                                        <span for="house" generated="true" class="error-inline" id="error_house" style="display:none;"></span>
                                     </div>   
                              </div>
                              
                              
                               <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="name" required value="<?php echo $student_name; ?>">
                                        <span for="name" generated="true" class="error-inline" id="error_name" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Gender <span class="red">*</span></label>
                                       <select name="sex" style="width:220px;">
                                           <option value="Boy" <?php if($sex == 'Boy') { echo 'selected="selected"'; } ?>>Boy</option>
                                           <option value="Girl" <?php if($sex == 'Girl') { echo 'selected="selected"'; } ?>>Girl</option>
                                        </select>
                                     </div>  
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">DOB <span class="red">*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($dob)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($dob)); ?>" class="datepicker span5" name="dob">
                                        <span for="dob" generated="true" class="error-inline" id="error_dob" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">DOA <span class="red">*</span></label>
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($doa)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($doa)); ?>" class="datepicker span5" name="doa">
                                        <span for="doa" generated="true" class="error-inline" id="error_doa" style="display:none;" ></span>
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Father's Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="father_name" required value="<?php echo $father_name; ?>">
                                        <span for="father_name" generated="true" class="error-inline" id="error_father_name" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Mother's Name <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mother_name" required value="<?php echo $mother_name; ?>">
                                        <span for="mother_name" generated="true" class="error-inline" id="error_mother_name" style="display:none;" ></span>
                                     </div>      
                              </div>
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Mobile No. <span class="red">*</span></label>
                                        <input type="text" placeholder="" class="span6 m-wrap numbersOnly" name="mobile_no" maxlength="10" required value="<?php echo $mobile_no; ?>">
                                        <span for="mobile_no" generated="true" class="error-inline" id="error_mobile_no" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Alternate Mobile No.</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="mobile_no_2" value="<?php echo $mobile_no_2; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Email Id </label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="email_id" value="<?php echo $email_id; ?>">
                                     </div>   
                                    <div class="span6" style="margin-left:0px;">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;">Aadhar No. </label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="aadhar_no" value="<?php echo $aadhar_no; ?>">
                                     </div>   
                              </div>
                              
                              
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                         <label class="control-label" style="padding-top:5px; margin-right:10px;"">Prev. School</label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="prev_school" value="<?php echo $student_prev_school; ?>">
                                     </div>  
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">UID </label>
                                        <input type="text" placeholder="" class="span6 m-wrap" name="uid_no" value="<?php echo $student_uidno; ?>">
                                     </div>      
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;"">Address</label>
                                        <textarea class="span6" name="address" ><?php echo $address; ?></textarea>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      
                                     </div>   
                              </div>
                              
                              
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Update" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
          
          <?php } ?>   
          
          
          <?php if($action_type == 'copy_image') {
			 
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Copy Image</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform2()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageStudent/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Copy_Images">
                              
                              
                              
                              
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Copy" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
          
          <?php } ?>  
          
          
           <?php if($action_type == 'concession') {
			  $tid = $_REQUEST['req'];
			  get_student_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Request for Concession</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" onSubmit="return validateform2()" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageStudent/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Add_Concession">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Admission No. <span class="red">*</span></label>
                                        <input type="text" readonly="readonly" placeholder="" class="span6 m-wrap" name="admission_no" readonly value="<?php echo $admission_no; ?>">
                                        <span for="admission_no" generated="true" class="error-inline" id="error_admission_no" style="display:none;" ></span>
                                     </div>   
                                     <div class="span6" style="margin-left:0px;">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Name No.</label>
                                        <input type="text" readonly="readonly" placeholder="" class="span6 m-wrap" name="name" readonly value="<?php echo $student_name; ?>">
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Concession <span class="red">*</span></label>
                                        <select name="c_type" required>
                                           <option value="">--- Select One ---</option>
                                           <option value="50">25%</option>
                                           <option value="50">50%</option>
                                           <option value="100">100%</option>
                                           <!--<option value="F">Fixed</option>-->
                                       </select>
                                     </div>   
                              </div>
                              
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      
                      
                          <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Requested for Concession</h5>
                                
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Admission No.</th>
                                      <th>Student's Name</th>
                                      <th>Concession</th>
                                      <!--<th width="100px;">Action</th>-->
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_fin_year();
								     get_student_concession($fin_year, '', '', '', '');
									 while($row = mysqli_fetch_array($getstudentconcession)) {
								  ?>
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['section_name']; ?></td>
                                      <td><center><?php echo $row['admission_no']; ?></td>
                                      <td><center><?php echo $row['student_name']; ?></td>
                                      <td><center><?php echo $row['c_type']; ?> %</td>
                                      <!--<td width="100px;"><a href="<?php echo WB_URL.'subject_item?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageSubjectItem/Delete_SubjectItem/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>-->
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                    
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      
                    </div>
    
  				</div> 
          
          <?php } ?>   
          
</div>

<!-- The Modal -->
<div id="myModal" class="modal">
  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    <span class="close">&times;</span>
    <p>Working on it...</p>
  </div>
</div>

<script>
function validateform()
{
	
	var admission_no = document.forms["basic_form"]["admission_no"].value;
	var roll_no = document.forms["basic_form"]["roll_no"].value;
	var name = document.forms["basic_form"]["name"].value;
	var gender = document.forms["basic_form"]["sex"].value;
	var dob = document.forms["basic_form"]["dob"].value;
	var doa = document.forms["basic_form"]["doa"].value;
	
	var father_name = document.forms["basic_form"]["father_name"].value;
	var mother_name = document.forms["basic_form"]["mother_name"].value;
	
	var mobile_no = document.forms["basic_form"]["mobile_no"].value;
	var email_id = document.forms["basic_form"]["email_id"].value;
	var aadhar_no = document.forms["basic_form"]["aadhar_no"].value;
	
	var blood_group = document.forms["basic_form"]["blood_group"].value;
	var religion = document.forms["basic_form"]["religion"].value;
	var caste = document.forms["basic_form"]["caste"].value;
	var category = document.forms["basic_form"]["category"].value;
	var std = document.forms["basic_form"]["std"].value;
	var section = document.forms["basic_form"]["section"].value;
	var pen = document.forms["basic_form"]["PEN_Number"].value;
	var apaar = document.forms["basic_form"]["APAAR_ID"].value;
	
	 
	 var empty_flds = 0;
	 $(".required").each(function() {
	 	if(!$.trim($(this).val())) {
	 		var id = $(this).attr('id');
	 		
	 		document.forms["basic_form"][id].style.outline = 'solid 1px red';
	 		document.getElementById('error_'+id).innerHTML  = "This fiels is required";
	 		document.getElementById('error_'+id).style.display = 'inline-block';
			
			empty_flds++;
	 	}    
	 });
	
	if(admission_no == '')
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'solid 1px red';
		document.getElementById('error_admission_no').innerHTML  = "Please enter Admission No.";
		document.getElementById('error_admission_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'none';
		document.getElementById('error_admission_no').innerHTML  = "";
		document.getElementById('error_admission_no').style.display = 'none';
	}
	
	if(roll_no == '')
	{
		document.forms["basic_form"]["roll_no"].style.outline = 'solid 1px red';
		document.getElementById('error_roll_no').innerHTML  = "Please enter Roll No.";
		document.getElementById('error_roll_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["roll_no"].style.outline = 'none';
		document.getElementById('error_roll_no').innerHTML  = "";
		document.getElementById('error_roll_no').style.display = 'none';
	}
	
	if(name == '')
	{
		document.forms["basic_form"]["name"].style.outline = 'solid 1px red';
		document.getElementById('error_name').innerHTML  = "Please enter Name.";
		document.getElementById('error_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["name"].style.outline = 'none';
		document.getElementById('error_name').innerHTML  = "";
		document.getElementById('error_name').style.display = 'none';
	}
	
	if(gender == '')
	{
		document.getElementById('error_sex').innerHTML  = "Please enter Gender.";
		document.getElementById('error_sex').style.display = 'inline-block';
	}
	else
	{
		document.getElementById('error_sex').innerHTML  = "";
		document.getElementById('error_sex').style.display = 'none';
	}
	
	if(dob == '')
	{
		document.forms["basic_form"]["dob"].style.outline = 'solid 1px red';
		document.getElementById('error_dob').innerHTML  = "Please enter DOB.";
		document.getElementById('error_dob').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["dob"].style.outline = 'none';
		document.getElementById('error_dob').innerHTML  = "";
		document.getElementById('error_dob').style.display = 'none';
	}
	
	if(doa == '')
	{
		document.forms["basic_form"]["doa"].style.outline = 'solid 1px red';
		document.getElementById('error_doa').innerHTML  = "Please enter DOA.";
		document.getElementById('error_doa').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["doa"].style.outline = 'none';
		document.getElementById('error_doa').innerHTML  = "";
		document.getElementById('error_doa').style.display = 'none';
	}
	
	if(father_name == '')
	{
		document.forms["basic_form"]["father_name"].style.outline = 'solid 1px red';
		document.getElementById('error_father_name').innerHTML  = "Please enter Father Name";
		document.getElementById('error_father_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["father_name"].style.outline = 'none';
		document.getElementById('error_father_name').innerHTML  = "";
		document.getElementById('error_father_name').style.display = 'none';
	}
	
	if(mother_name == '')
	{
		document.forms["basic_form"]["mother_name"].style.outline = 'solid 1px red';
		document.getElementById('error_mother_name').innerHTML  = "Please enter Mother Name";
		document.getElementById('error_mother_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["mother_name"].style.outline = 'none';
		document.getElementById('error_mother_name').innerHTML  = "";
		document.getElementById('error_mother_name').style.display = 'none';
	}
	
	if(mobile_no == '')
	{
		document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
		document.getElementById('error_mobile_no').innerHTML  = "Please enter Mobile No.";
		document.getElementById('error_mobile_no').style.display = 'inline-block';
	}
	else
	{
		if(mobile_no.length != 10)
		{
			document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
			document.getElementById('error_mobile_no').innerHTML  = "Please enter Valid Mobile No.";
			document.getElementById('error_mobile_no').style.display = 'inline-block';
		}
		else
		{
		
			document.forms["basic_form"]["mobile_no"].style.outline = 'none';
			document.getElementById('error_mobile_no').innerHTML  = "";
			document.getElementById('error_mobile_no').style.display = 'none';
		}
	}
	
	if(religion == '')
	{
		document.forms["basic_form"]["religion"].style.outline = 'solid 1px red';
		document.getElementById('error_religion').innerHTML  = "Please enter Religion.";
		document.getElementById('error_religion').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["religion"].style.outline = 'none';
		document.getElementById('error_religion').innerHTML  = "";
		document.getElementById('error_religion').style.display = 'none';
	}
	
	if(caste == '')
	{
		document.forms["basic_form"]["caste"].style.outline = 'solid 1px red';
		document.getElementById('error_caste').innerHTML  = "Please enter Caste.";
		document.getElementById('error_caste').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["caste"].style.outline = 'none';
		document.getElementById('error_caste').innerHTML  = "";
		document.getElementById('error_caste').style.display = 'none';
	}
	if(pen == '')
	{
		document.forms["basic_form"]["pen"].style.outline = 'solid 1px red';
		document.getElementById('error_pen').innerHTML  = "Please enter Caste.";
		document.getElementById('error_pen').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["pen"].style.outline = 'none';
		document.getElementById('error_pen').innerHTML  = "";
		document.getElementById('error_pen').style.display = 'none';
	}
	if(apaar == '')
	{
		document.forms["basic_form"]["apaar"].style.outline = 'solid 1px red';
		document.getElementById('error_apaar').innerHTML  = "Please enter Caste.";
		document.getElementById('error_apaar').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["apaar"].style.outline = 'none';
		document.getElementById('error_apaar').innerHTML  = "";
		document.getElementById('error_apaar').style.display = 'none';
	}
	
	if(category == '')
	{
		document.forms["basic_form"]["category"].style.outline = 'solid 1px red';
		document.getElementById('error_category').innerHTML  = "Please enter Category.";
		document.getElementById('error_category').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["category"].style.outline = 'none';
		document.getElementById('error_category').innerHTML  = "";
		document.getElementById('error_category').style.display = 'none';
	}
	
	if(std == '')
	{
		document.forms["basic_form"]["std"].style.outline = 'solid 1px red';
		document.getElementById('error_std').innerHTML  = "Please enter Class.";
		document.getElementById('error_std').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["std"].style.outline = 'none';
		document.getElementById('error_std').innerHTML  = "";
		document.getElementById('error_std').style.display = 'none';
	}
	
	if(section == '')
	{
		document.forms["basic_form"]["section"].style.outline = 'solid 1px red';
		document.getElementById('error_section').innerHTML  = "Please enter Section.";
		document.getElementById('error_section').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["section"].style.outline = 'none';
		document.getElementById('error_section').innerHTML  = "";
		document.getElementById('error_section').style.display = 'none';
	}
	
	if(empty_flds > 0 || admission_no == '' || roll_no == '' || name == '' || gender == '' || dob == '' || doa == '' || father_name == '' || mother_name == '' || mobile_no == '' || religion == '' || caste == '' || category == '' || pen == '' || apaar == '' || std == '' || section == '')
	{
		return false;
	}
}
</script>


<script>
function validateform1()
{
	
	var admission_no = document.forms["basic_form"]["admission_no"].value;
	var roll_no = document.forms["basic_form"]["roll_no"].value;
	var name = document.forms["basic_form"]["name"].value;
	var gender = document.forms["basic_form"]["sex"].value;
	var dob = document.forms["basic_form"]["dob"].value;
	var doa = document.forms["basic_form"]["doa"].value;
	
	var father_name = document.forms["basic_form"]["father_name"].value;
	var mother_name = document.forms["basic_form"]["mother_name"].value;
	
	var mobile_no = document.forms["basic_form"]["mobile_no"].value;
	var email_id = document.forms["basic_form"]["email_id"].value;
	var aadhar_no = document.forms["basic_form"]["aadhar_no"].value;
	
	var blood_group = document.forms["basic_form"]["blood_group"].value;
	var religion = document.forms["basic_form"]["religion"].value;
	var caste = document.forms["basic_form"]["caste"].value;
	var category = document.forms["basic_form"]["category"].value;
	var std = document.forms["basic_form"]["std"].value;
	var section = document.forms["basic_form"]["section"].value;
	var PEN_Number = document.forms["basic_form"]["PEN_Number"].value;
	var APAAR_ID = document.forms["basic_form"]["APAAR_ID"].value;
	
	if(admission_no == '')
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'solid 1px red';
		document.getElementById('error_admission_no').innerHTML  = "Please enter Admission No.";
		document.getElementById('error_admission_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'none';
		document.getElementById('error_admission_no').innerHTML  = "";
		document.getElementById('error_admission_no').style.display = 'none';
	}
	
	if(roll_no == '')
	{
		document.forms["basic_form"]["roll_no"].style.outline = 'solid 1px red';
		document.getElementById('error_roll_no').innerHTML  = "Please enter Roll No.";
		document.getElementById('error_roll_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["roll_no"].style.outline = 'none';
		document.getElementById('error_roll_no').innerHTML  = "";
		document.getElementById('error_roll_no').style.display = 'none';
	}
	
	if(name == '')
	{
		document.forms["basic_form"]["name"].style.outline = 'solid 1px red';
		document.getElementById('error_name').innerHTML  = "Please enter Name.";
		document.getElementById('error_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["name"].style.outline = 'none';
		document.getElementById('error_name').innerHTML  = "";
		document.getElementById('error_name').style.display = 'none';
	}
	
	if(gender == '')
	{
		document.getElementById('error_sex').innerHTML  = "Please enter Gender.";
		document.getElementById('error_sex').style.display = 'inline-block';
	}
	else
	{
		document.getElementById('error_sex').innerHTML  = "";
		document.getElementById('error_sex').style.display = 'none';
	}
	
	if(dob == '')
	{
		document.forms["basic_form"]["dob"].style.outline = 'solid 1px red';
		document.getElementById('error_dob').innerHTML  = "Please enter DOB.";
		document.getElementById('error_dob').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["dob"].style.outline = 'none';
		document.getElementById('error_dob').innerHTML  = "";
		document.getElementById('error_dob').style.display = 'none';
	}
	
	if(doa == '')
	{
		document.forms["basic_form"]["doa"].style.outline = 'solid 1px red';
		document.getElementById('error_doa').innerHTML  = "Please enter DOA.";
		document.getElementById('error_doa').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["doa"].style.outline = 'none';
		document.getElementById('error_doa').innerHTML  = "";
		document.getElementById('error_doa').style.display = 'none';
	}
	
	if(father_name == '')
	{
		document.forms["basic_form"]["father_name"].style.outline = 'solid 1px red';
		document.getElementById('error_father_name').innerHTML  = "Please enter Father Name";
		document.getElementById('error_father_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["father_name"].style.outline = 'none';
		document.getElementById('error_father_name').innerHTML  = "";
		document.getElementById('error_father_name').style.display = 'none';
	}
	
	if(mother_name == '')
	{
		document.forms["basic_form"]["mother_name"].style.outline = 'solid 1px red';
		document.getElementById('error_mother_name').innerHTML  = "Please enter Mother Name";
		document.getElementById('error_mother_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["mother_name"].style.outline = 'none';
		document.getElementById('error_mother_name').innerHTML  = "";
		document.getElementById('error_mother_name').style.display = 'none';
	}
	
	if(mobile_no == '')
	{
		document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
		document.getElementById('error_mobile_no').innerHTML  = "Please enter Mobile No.";
		document.getElementById('error_mobile_no').style.display = 'inline-block';
	}
	else
	{
		
		if(mobile_no.length != 10)
		{
			document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
			document.getElementById('error_mobile_no').innerHTML  = "Please enter Valid Mobile No.";
			document.getElementById('error_mobile_no').style.display = 'inline-block';
		}
		else
		{
		
			document.forms["basic_form"]["mobile_no"].style.outline = 'none';
			document.getElementById('error_mobile_no').innerHTML  = "";
			document.getElementById('error_mobile_no').style.display = 'none';
		}
	}
	
	
	
	if(religion == '')
	{
		document.forms["basic_form"]["religion"].style.outline = 'solid 1px red';
		document.getElementById('error_religion').innerHTML  = "Please enter Religion.";
		document.getElementById('error_religion').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["religion"].style.outline = 'none';
		document.getElementById('error_religion').innerHTML  = "";
		document.getElementById('error_religion').style.display = 'none';
	}
	
	if(caste == '')
	{
		document.forms["basic_form"]["caste"].style.outline = 'solid 1px red';
		document.getElementById('error_caste').innerHTML  = "Please enter Caste.";
		document.getElementById('error_caste').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["caste"].style.outline = 'none';
		document.getElementById('error_caste').innerHTML  = "";
		document.getElementById('error_caste').style.display = 'none';
	}
	
	if(category == '')
	{
		document.forms["basic_form"]["category"].style.outline = 'solid 1px red';
		document.getElementById('error_category').innerHTML  = "Please enter Category.";
		document.getElementById('error_category').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["category"].style.outline = 'none';
		document.getElementById('error_category').innerHTML  = "";
		document.getElementById('error_category').style.display = 'none';
	}
	
	if(std == '')
	{
		document.forms["basic_form"]["std"].style.outline = 'solid 1px red';
		document.getElementById('error_std').innerHTML  = "Please enter Class.";
		document.getElementById('error_std').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["std"].style.outline = 'none';
		document.getElementById('error_std').innerHTML  = "";
		document.getElementById('error_std').style.display = 'none';
	}
	
	if(section == '')
	{
		document.forms["basic_form"]["section"].style.outline = 'solid 1px red';
		document.getElementById('error_section').innerHTML  = "Please enter Section.";
		document.getElementById('error_section').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["section"].style.outline = 'none';
		document.getElementById('error_section').innerHTML  = "";
		document.getElementById('error_section').style.display = 'none';
	}
	
	if(admission_no == '' || roll_no == '' || name == '' || gender == '' || dob == '' || doa == '' || father_name == '' || mother_name == '' || mobile_no == '' || religion == '' || caste == '' || category == '' || std == '' || section == '')
	{
		return false;
	}
}
</script>

<script>
function validateform2()
{
	
	var admission_no = document.forms["basic_form"]["admission_no"].value;
	var roll_no = document.forms["basic_form"]["roll_no"].value;
	var name = document.forms["basic_form"]["name"].value;
	var gender = document.forms["basic_form"]["sex"].value;
	var dob = document.forms["basic_form"]["dob"].value;
	var doa = document.forms["basic_form"]["doa"].value;
	
	var father_name = document.forms["basic_form"]["father_name"].value;
	var mother_name = document.forms["basic_form"]["mother_name"].value;
	
	var mobile_no = document.forms["basic_form"]["mobile_no"].value;
	
	
	if(admission_no == '')
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'solid 1px red';
		document.getElementById('error_admission_no').innerHTML  = "Please enter Admission No.";
		document.getElementById('error_admission_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["admission_no"].style.outline = 'none';
		document.getElementById('error_admission_no').innerHTML  = "";
		document.getElementById('error_admission_no').style.display = 'none';
	}
	
	if(roll_no == '')
	{
		document.forms["basic_form"]["roll_no"].style.outline = 'solid 1px red';
		document.getElementById('error_roll_no').innerHTML  = "Please enter Roll No.";
		document.getElementById('error_roll_no').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["roll_no"].style.outline = 'none';
		document.getElementById('error_roll_no').innerHTML  = "";
		document.getElementById('error_roll_no').style.display = 'none';
	}
	
	if(name == '')
	{
		document.forms["basic_form"]["name"].style.outline = 'solid 1px red';
		document.getElementById('error_name').innerHTML  = "Please enter Name.";
		document.getElementById('error_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["name"].style.outline = 'none';
		document.getElementById('error_name').innerHTML  = "";
		document.getElementById('error_name').style.display = 'none';
	}
	
	if(gender == '')
	{
		document.getElementById('error_sex').innerHTML  = "Please enter Gender.";
		document.getElementById('error_sex').style.display = 'inline-block';
	}
	else
	{
		document.getElementById('error_sex').innerHTML  = "";
		document.getElementById('error_sex').style.display = 'none';
	}
	
	if(dob == '')
	{
		document.forms["basic_form"]["dob"].style.outline = 'solid 1px red';
		document.getElementById('error_dob').innerHTML  = "Please enter DOB.";
		document.getElementById('error_dob').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["dob"].style.outline = 'none';
		document.getElementById('error_dob').innerHTML  = "";
		document.getElementById('error_dob').style.display = 'none';
	}
	
	if(doa == '')
	{
		document.forms["basic_form"]["doa"].style.outline = 'solid 1px red';
		document.getElementById('error_doa').innerHTML  = "Please enter DOA.";
		document.getElementById('error_doa').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["doa"].style.outline = 'none';
		document.getElementById('error_doa').innerHTML  = "";
		document.getElementById('error_doa').style.display = 'none';
	}
	
	if(father_name == '')
	{
		document.forms["basic_form"]["father_name"].style.outline = 'solid 1px red';
		document.getElementById('error_father_name').innerHTML  = "Please enter Father Name";
		document.getElementById('error_father_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["father_name"].style.outline = 'none';
		document.getElementById('error_father_name').innerHTML  = "";
		document.getElementById('error_father_name').style.display = 'none';
	}
	
	if(mother_name == '')
	{
		document.forms["basic_form"]["mother_name"].style.outline = 'solid 1px red';
		document.getElementById('error_mother_name').innerHTML  = "Please enter Mother Name";
		document.getElementById('error_mother_name').style.display = 'inline-block';
	}
	else
	{
		document.forms["basic_form"]["mother_name"].style.outline = 'none';
		document.getElementById('error_mother_name').innerHTML  = "";
		document.getElementById('error_mother_name').style.display = 'none';
	}
	
	if(mobile_no == '')
	{
		document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
		document.getElementById('error_mobile_no').innerHTML  = "Please enter Mobile No.";
		document.getElementById('error_mobile_no').style.display = 'inline-block';
	}
	else
	{
		
		if(mobile_no.length != 10)
		{
			document.forms["basic_form"]["mobile_no"].style.outline = 'solid 1px red';
			document.getElementById('error_mobile_no').innerHTML  = "Please enter Valid Mobile No.";
			document.getElementById('error_mobile_no').style.display = 'inline-block';
		}
		else
		{
		
			document.forms["basic_form"]["mobile_no"].style.outline = 'none';
			document.getElementById('error_mobile_no').innerHTML  = "";
			document.getElementById('error_mobile_no').style.display = 'none';
		}
	}
	
	
	if(admission_no == '' || roll_no == '' || name == '' || gender == '' || dob == '' || doa == '' || father_name == '' || mother_name == '' || mobile_no == '')
	{
		return false;
	}
}
</script>
<script>
function openDatePopup() {
  document.getElementById('popupOverlay').style.display = 'block';
  document.getElementById('datePopup').style.display = 'block';
}

function closeDatePopup() {
  document.getElementById('popupOverlay').style.display = 'none';
  document.getElementById('datePopup').style.display = 'none';
}

function submitDateAndPrint() {
  const date = document.getElementById('submissionDate').value;
  if (!date) {
    alert("Please select a submission date.");
    return;
  }

  const finyear = document.getElementById('finyear')?.value || '2025';
  const stdsearch = document.getElementById('stdsearch')?.value || '27';
  const section = document.getElementById('section')?.value || '78';

  const url = "<?php echo WB_URL . 'print_icse_reg_s'; ?>";
  const fullUrl = `${url}?q=preview&finyear=${finyear}&stdsearch=${stdsearch}&section=${section}&submission_date=${date}`;

  closeDatePopup();
  window.open(fullUrl, '_blank');
}
</script>

<?php 
get_index_footer();
?>