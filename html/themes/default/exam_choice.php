<?php
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='fl'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}
$student_id = $_SESSION['ec_student_id'];
get_student_details($student_id);

get_view_header();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>

$(document).ready(function() {
	$(".opt_radio").change(function() {
		
     

		
		var option_val = $('input[name="option"]:checked').val();
		var student_name = $('#st_name').val();
	
		
		if(option_val == "Y")
		{
			<!--$("#s_name_y").attr("readonly", false); -->
			$("#index_no_y").attr("readonly", false); 
			$("#uid_no_y").attr("readonly", false); 
			
			<!--$("#s_name_n").attr("readonly", true); -->
			$("#index_no_n").attr("readonly", true); 
			$("#uid_no_n").attr("readonly", true); 
			
			$("#s_name_y").val(student_name);
			
			$("#s_name_n").val('');
			$("#index_no_n").val('');
			$("#uid_no_n").val('');
			
			
		}
		else
	    {
			<!--$("#s_name_y").attr("readonly", true); -->
			$("#index_no_y").attr("readonly", true); 
			$("#uid_no_y").attr("readonly", true); 
			
			<!--$("#s_name_n").attr("readonly", false); -->
			$("#index_no_n").attr("readonly", false); 
			$("#uid_no_n").attr("readonly", false); 
			
			$("#s_name_n").val(student_name);
			
			
			$("#s_name_y").val('');
			$("#index_no_y").val('');
			$("#uid_no_y").val('');
		}
		
     });
	 
		
});



function validateform() {
   
 
   var option_s = $('input[name="option"]:checked').val();
   if(option_s == '' || option_s == undefined)
   {
	   alert("Please choose Option");
	   return false;
   }
   
   if(option_s == 'Y')
   {
	    var s_name = document.getElementById('s_name_y'); 
		var index_no = document.getElementById('index_no_y'); 
		var uid_no = document.getElementById('uid_no_y'); 
   }
   else
   {
	    var s_name = document.getElementById('s_name_n'); 
		var index_no = document.getElementById('index_no_n'); 
		var uid_no = document.getElementById('uid_no_n'); 
   }
   
  
   if(s_name.value == '')
   {
	   alert("Please enter Student Name");
	   return false;
   }
   if(index_no.value == '')
   {
	   alert("Please enter Index No.");
	   return false;
   }
   if(uid_no.value == '')
   {
	   alert("Please enter UID No.");
	   return false;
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
});
</script>



<style>

input[readonly] {
    background-color: #CCC;
}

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
        <!--<h5>hhhh</h5>-->
        </div>
        
       
        
        <?php if($action_type == 'fl') { 
		get_exam_choice_details($_SESSION['ec_student_id']);
		?>
        
        <div class="page-middle" >
            
            <div class="container">
		
        
            
            </div>
        </div>
                    
            <div class="container" style="background:#fff;">
                <div class="middle">
                    <div class="col-md-12">
                        <div class="row">
          
               <div class="col-md-12">
                          
                          <?php
						   if($ec_s_option == "Y")
						   {
							   echo '<p style="text-align: center;
    padding-top: 10px;
    font-size: 23px;
    font-family: calibri;
    color: #409017;
    font-weight: bold;">You have selected option 1</p>';
						   }
						   else if($ec_s_option == "N")
						   {
							  echo '<p style="text-align: center;
    padding-top: 10px;
    font-size: 23px;
    font-family: calibri;
    color: #409017;
    font-weight: bold;">You have selected option 2</p>';
						   }
						  ?>
                          
                          <div class="form-panel">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageExamChoice/' ?>" name="basic_form" onsubmit='return validateform()'>
                            <input type="hidden" name="action" value="Add_Details">
                            <input type="hidden" id="st_name" name="st_name" value="<?php echo $student_name; ?>" />
                            
                             
                              
                              <div class="controls-row" style=" font-size:14px; color:#333; line-height:1.8;">
                              

<b>Dear Principal,</b><br/><br/>
<b>I have read the circular issued by the Council regarding the conduct of the remianing ICSE/ISC Examinations.<br/><br/>
<b>Choose any one option :<br/><br/>
<b style="color:#00F">Option 1:</b><br/>

<span id="option_1">
<input type="radio" name="option" class="opt_radio" value="Y" required />
I wish my child  <input type="text" placeholder="" class="span6 m-wrap" name="s_name_y" id="s_name_y" value="" readonly="readonly"> Index No <?php echo $_SESSION['prefix_index']; ?>/<input type="text" placeholder="" maxlength="3" class="span6 m-wrap numbersOnly" name="index_no_y" id="index_no_y" value="" readonly="readonly">, UID NO&nbsp;<input type="text" placeholder="" class="span6 m-wrap numbersOnly" name="uid_no_y" id="uid_no_y" value="" readonly="readonly">&nbsp;to appear for the remaining exams as per the revised schedule provided by the Council.
</span>
<br/>
<br/>

<b style="color:#00F">Option 2:</b><br/>
<span id="option_2">
<input type="radio" name="option" class="opt_radio" value="N" required />
I DO NOT wish my child  <input type="text" placeholder="" class="span6 m-wrap" name="s_name_n" id="s_name_n" value="" readonly="readonly"> Index No <?php echo $_SESSION['prefix_index']; ?>/<input type="text" maxlength="3" placeholder="" class="span6 m-wrap numbersOnly" name="index_no_n" id="index_no_n" value="" readonly="readonly">, UID NO&nbsp;<input type="text" placeholder="" class="span6 m-wrap numbersOnly" name="uid_no_n" id="uid_no_n" value="" readonly="readonly">&nbsp;to appear for the remaining exams as per the revised schedule provided by the Council. I will be satisfied if the Council calculates the marks in the remaining exams based on my child's performance in the internal assessments (Pre ICSE/ISC exams) / performance in the other papers which he/she has already appeared for.
</span>

                              
                              <div class="controls-row">
                                  <div class="form-actions" style="margin-left:0px;">
                                    <input type="submit" value="Submit" class="btn btn-blue" name="acceptval">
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
        
    </section>

<?php 
get_view_footer_1();
?>