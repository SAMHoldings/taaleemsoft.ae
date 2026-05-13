<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit'  && $action_type !=='view_statistic'){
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
.select2-container--default .select2-selection--single .select2-selection__arrow b{
    right:10px;
    left: auto;
}
.frm-lefts input{
    height:auto !important;
    width: 100% !important;
}
.frm-lefts{
    width:50% !important;
    padding: 10px;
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
	
	$("#export").click(function() {
	  
	    
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();

          var url  = '<?php echo WB_URL.'export_s_strength' ?>';

		 var UrlToPass = url+'?q=export&finyear='+finyear+'&stdsearch='+std_id+'&section='+section+'&export=export';
		 window.open(UrlToPass, '_blank');
     });
     
     $("#export_st").click(function() {
	  
	    
		  var finyear = $('#finyear').val();
		  var std_id = $('#stdsearch').val();
		  var section = $('#section').val();

          var url  = '<?php echo WB_URL.'export_s_strength_st' ?>';

		 var UrlToPass = url+'?q=export&finyear='+finyear+'&stdsearch='+std_id+'&section='+section+'&export=export';
		 window.open(UrlToPass, '_blank');
     });
	
	$(document).on('click', '.close', function() {
			
			$('#myModal').hide();
	   
	});
		
     $('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
		
});


</script>

<style>
.error-inline
{
	color: #f00;
    margin-left: 190px;
    font-size: 14px;
	margin-top:3px;
}
</style>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
</div>
    <h1>Report</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student Strength Report</h5>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = '';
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
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_student' ?>">
                                            
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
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
                                            <input type="hidden" name="q" value="view" />
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:220px;">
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
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:220px;">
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
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="Export" id="export" value="Export" class="btn btn-warning">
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
                                      <th>Class</th>
                                      <th>Section</th>
                                      <th>Students</th>
                                      <th>Boys</th>
                                      <th>Girls</th>
                                      
                                      <th>New Admission</th>
                                      <th>T.C.</th>
                                      <th>HOLD</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    $count_total_student_boy = 0;
									$count_total_student_girl = 0;
									$count_total_student = 0;
									$count_total_student_tc = 0;
									
									$count_total_student_new_adm = 0;
									$count_total_student_hold = 0;
									 get_fin_year();
									 
									 if(isset($_GET['search']) && $std_id != "")
									 {
								     
									 get_student_count_report($s_finyear, $std_id, $section_id);
									 
									 while($row = mysqli_fetch_array($getstudentcountreport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['student_count']; ?></td>
                                       <td><center><?php echo $row['student_count_boy']; ?> </center></td>
                                       <td><center><?php echo $row['student_count_girl']; ?> </center></td>

                                       <td><center><?php echo $row['new_adm_student_count']; ?> </center></td>
                                       <td><center><?php echo $row['tc_student_count'];?></td> 
                                       <td><center><?php echo $row['hold_student_count']; ?> </center></td>
                                      
									  
									  <?php
									  $count_total_student_boy += $row['student_count_boy'];
									  $count_total_student_girl += $row['student_count_girl'];
									  $count_total_student += $row['student_count'];
									  
									  $count_total_student_tc += $row['tc_student_count'];
									  $count_total_student_new_adm += $row['new_adm_student_count'];
									  $count_total_student_hold += $row['hold_student_count'];
									  ?>
                                     
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  
                                  <?php
									 }
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center></td>
                                      <td><center></td>
                                      
                                      <td><center>Total : </td>
                                      <td><center><?php echo $count_total_student; ?></td>
                                      <td><center><?php echo $count_total_student_boy; ?></td>
                                      <td><center><?php echo $count_total_student_girl; ?></td>
                                      <td><center><?php echo $count_total_student_new_adm; ?></td>
                                      <td><center><?php echo $count_total_student_tc; ?></td>
                                      <td><center><?php echo $count_total_student_hold; ?></td>
                                     
                                    </tr>
                                    
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      </div>
                    </div>
               
  				</div>     
               <?php } ?>
               
               
              <?php if($action_type == 'view_statistic') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Strength Statistic Report</h5>
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" >
                                          
                               <?php
							         get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = '';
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
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_student' ?>">
                                            <input type="hidden" name="q" value="view_statistic" />
                                            
                                            <div class="frm-lefts" style="display:none">
                                            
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
                                                <input type="button" name="Export" id="export_st" value="Export" class="btn btn-warning">
                                                </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding" style="overflow:auto">
                                <table class="table table-bordered data-table1" id="data_table">
                                  <thead>
                                    <tr>
                                      <th width="70px;" rowspan="3">Sl. No.</th>
                                      <th rowspan="3">Class</th>
                                      <?php
                                        get_religion();
									    while($row_r = mysqli_fetch_array($getreligion)) {
								      ?>
								        <th colspan="8"><?php echo $row_r['name']; ?></th>
								      <?php } ?>
                                     
                                    </tr>
                                    
                                    <tr>
                                     
                                      <?php
                                        get_religion();
									    while($row_r = mysqli_fetch_array($getreligion)) {
								      ?>
								        <th colspan="4">Boys</th>
								        <th colspan="4">Girls</th>
								      <?php } ?>
								    </tr>
								    
								    <tr>  
								    <?php
                                        get_religion();
									    while($row_r = mysqli_fetch_array($getreligion)) {
								      ?>
								      <?php
                                        get_caste();
									    while($row_c = mysqli_fetch_array($getcaste)) {
								      ?>
								        <th><?php echo $row_c['name']; ?></th>
								      <?php } ?>
								      
								      <?php
                                        get_caste();
									    while($row_c = mysqli_fetch_array($getcaste)) {
								      ?>
								        <th><?php echo $row_c['name']; ?></th>
								      <?php } ?>
                                     <?php } ?>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
                                   $student_b = array();
                                   $student_g = array();
                                   
								     $cnt = 1;
								    $count_total_student_boy = 0;
								
									 get_std();
									 
									 while($row_std = mysqli_fetch_array($getstd)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><center><?php echo $row_std['name']; ?></td>
                                      
                                      <?php
                                        get_religion();
									    while($row_r = mysqli_fetch_array($getreligion)) {
								      ?>
								      <?php
                                        get_caste();
									    while($row_c = mysqli_fetch_array($getcaste)) {
									        
									      get_student_count_religion_caste_gender($s_finyear, $row_std['id'], 'All', $row_r['id'], $row_c['id'], 'Boy', '', '', '', '', ''); 
								      ?>
								        <td><?php if($Student_Count_Rpt != 0) {  echo $Student_Count_Rpt;}  $student_b[$row_r['id']][$row_c['id']] += $Student_Count_Rpt; ?></td>
								      <?php } ?>
								      
								      <?php
                                        get_caste();
									    while($row_c = mysqli_fetch_array($getcaste)) {
									        
									      get_student_count_religion_caste_gender($s_finyear, $row_std['id'], 'All', $row_r['id'], $row_c['id'], 'Girl', '', '', '', '', ''); 
								      ?>
								        <td><?php if($Student_Count_Rpt != 0) {  echo $Student_Count_Rpt;} $student_g[$row_r['id']][$row_c['id']] += $Student_Count_Rpt; ?></td>
								      <?php } ?>
								      
                                     <?php } ?>
                                      </tr>
									  
                                     
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
								  
								  
								  <tr class="gradeX">
                                      <td width="70px;"><center></td>
                                      <td><center><b>Total:</b></td>
                                      
                                      <?php
                                      //print_r($student_b);
                                        $total_students = 0;
                                     
                                        get_religion();
									    while($row_r = mysqli_fetch_array($getreligion)) {
								      ?>
								      <?php
                                        get_caste();
									    while($row_c = mysqli_fetch_array($getcaste)) {
									        
									      
								      ?>
								        <td><b><?php echo $student_b[$row_r['id']][$row_c['id']]; $total_students += $student_b[$row_r['id']][$row_c['id']]; ?></b></td>
								      <?php } ?>
								      
								      <?php
                                        get_caste();
									    while($row_c = mysqli_fetch_array($getcaste)) {
									        
									       
								      ?>
								        <td><b><?php echo $student_g[$row_r['id']][$row_c['id']]; $total_students += $student_b[$row_r['id']][$row_c['id']]; ?></b></td>
								      <?php } ?>
								      
                                     <?php } ?>
                                      </tr>
                              
                                  
                                  
                                  </tbody>
                                </table>
                                
                                <table id="example_export" class="table table-striped" style="display:none;">
                                </table>
                              </div>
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

<?php 
get_index_footer();
?>