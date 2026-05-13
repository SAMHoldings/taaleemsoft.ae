<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='tobeapproved' && $action_type !=='status'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

get_fin_year();
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	 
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
	 
	 $(document).on('click', '.view_details', function() {

 		var lp_id = $(this).attr('id');
		var divResult = $('#model_content_filter'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_details&lp_id='+lp_id;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_lessonplan_details/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
		modal_filter.style.display = "block";
	   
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
});
</script>	 

<style>
.error-inline
{
	color: #f00;
    font-size: 14px;
	margin-top:3px;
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
width:212px;
}

.frm-lefts1{
float:left;
margin-right:20px;
width:150px;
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
  margin: 7% auto; /* 15% from the top and centered */
  padding: 20px;
  border: 1px solid #888;
  width: 825px; /* Could be more or less, depending on screen size */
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

<!-- The Modal -->
<!-- The Modal -->
<div class="modalFilter" id="myModalFilter">
  <div class="modal-dialog-filter">
    <div class="modal-content-filter">

      <!-- Modal Header -->
      <div class="modal-header-filter">
        <!--<h4 class="modal-title-filter" style="color:#0072ff;">Sort by</h4>-->
        <!--<select name="sort_by" id="sort_by">-->
        <!--    <option value="roll_no">Roll No.</option>-->
        <!--    <option value="name">Student Name</option>-->
        <!--    <option value="admission_no">Admission No.</option>-->
        <!--    <option value="doa">DOA</option>-->
        <!--    <option value="dob">DOB</option>-->
        <!--</select>-->
        
        <button type="button" class="close-filter" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body-filter" id="model_content_filter">
         
      </div>

      <!-- Modal footer -->
      <div class="modal-footer-filter" style="padding-top:15px;">
        <!--<button type="button" class="btn btn-warning close-filter" id="exportclasslist_f" data-dismiss="modal">Close</button>-->
      </div>

    </div>
  </div>
</div>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    
</div>
    <h1>Lesson Plan</h1>
  </div>
             
              <?php if($action_type == 'tobeapproved') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>To be Approved</h5>
                                <!--<a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'assignment?q=add' ?>" class="btn btn-warning">Add New</a>-->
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
							        $s_finyear = $fin_year;
							         $search = ''; $std_id = 'All'; $section_id = 'All';
							         $from_date = date('d-m-Y');
									 $to_date = date('d-m-Y', strtotime('+15 days'));
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
										
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
										}
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'lesson_plan' ?>">
                                            <input type="hidden" name="q" value="tobeapproved" />
                                            
                                              <div class="frm-lefts">
                                          
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span8" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span8" name="to_date" required>
                                               </div>
                                            
                                            <div class="frm-lefts">
                                           
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:160px;">
                                                   <option value="All" <?php if($std_id == 'All') { echo 'selected="selected"'; } ?>>--- All ---</option>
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
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:160px;">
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
                                                
                                                <div class="frm-lefts1">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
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
                                      <th>Sub. Date</th>
                                      <th>Teacher</th>
                                      
                                      <th>Start - End Date</th>
                                      <th>Class</th>
									  <th>Section</th>
                                      <th>Subject</th>
                                      <th>No. of periods</th>
                                      <th>Name of the Lesson</th>
                                      <th>Sub Topic</th>
                                      <th>Why learn this</th>
                                      <th width="100px;">Status</th>
                                      <th width="60px;">View</th>
                                      <th width="140px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     //if(isset($_GET['search']))
									 //{
									 $status = '';
									 getLessonPlan_filter($s_finyear, $from_date, $to_date, $std_id, $section_id, 'All', 'All', 'N');
									
									 //echo $get_lessonplan1;
									 while($row = mysqli_fetch_array($get_lessonplan)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['s_date'])); ?></td>
                                      
                                      <td><center><?php echo $row['teacher_name']; ?></td>
                                      
                                      <td><?php echo date('d-m-Y', strtotime($row['start_date'])); ?> to <?php echo date('d-m-Y', strtotime($row['end_date'])); ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['section_name']; ?></td>
                                      <td><center><?php echo $row['subjectitem_name']; ?></td>
                                      <td><center><?php echo $row['no_periods']; ?></td>
                                      <td><center><?php echo $row['topic']; ?></td>
                                      <td><center><?php echo $row['sub_topic']; ?></td>
                                      <td><center><?php echo $row['why_learn']; ?></td>
                                      
                                     <td>
                                         <?php
                                           if($row['status_code'] == 'P')
                                           {
                                               ?>
                                               <span class="label label-warning"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'A')
                                           {
                                               ?>
                                               <span class="label label-success"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'R')
                                           {
                                               ?>
                                               <span class="label label-danger"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'I')
                                           {
                                               ?>
                                               <span class="label label-info">In Review</span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'U')
                                           {
                                               ?>
                                               <span class="label label-info">To be Changed</span>
                                               <?php
                                           }
                                         ?>
                                     </td> 
                                     <td width="60px;"><a style="width:95%" id="<?php echo $row['id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini view_details">View Details</a></td>
                                 <!--    -->
                                      <td width="80px;"><a href="<?php echo WB_URL.'lesson_plan?q=status&req='.$row['id']; ?>" class="btn btn-danger btn-mini">Update Status</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 //}
								  ?>  
                                  
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
                
                
                 <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>All</h5>
                                <!--<a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'assignment?q=add' ?>" class="btn btn-warning">Add New</a>-->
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
							        $s_finyear = $fin_year;
							         $search = ''; $std_id = 'All'; $section_id = 'All';
							         $from_date = date('d-m-Y');
									 $to_date = date('d-m-Y', strtotime('+15 days'));
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
										
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
										}
										
										if(isset($_GET['stdsearch']))
										{
											$std_id = $_GET['stdsearch'];
										}
										
										if(isset($_GET['section']))
										{
											$section_id = $_GET['section'];
										}
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'lesson_plan' ?>">
                                            <input type="hidden" name="q" value="view" />
                                            
                                              <div class="frm-lefts">
                                          
                                               <span> From Date : </span>
                                                   <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span8" name="from_date" required>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <span> To Date : </span>
                                                   <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span8" name="to_date" required>
                                               </div>
                                            
                                            <div class="frm-lefts">
                                           
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:160px;">
                                                   <option value="All" <?php if($std_id == 'All') { echo 'selected="selected"'; } ?>>--- All ---</option>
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
                                                <select name="section" id="section" required style="margin-bottom: 0px; width:160px;">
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
                                                
                                                <div class="frm-lefts1">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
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
                                      <th>Sub. Date</th>
                                      <th>Teacher</th>
                                      
                                      <th>Start - End Date</th>
                                      <th>Class</th>
									  <th>Section</th>
                                      <th>Subject</th>
                                      <th>No. of periods</th>
                                      <th>Name of the Lesson</th>
                                      <th>Sub Topic</th>
                                      <th>Why learn this</th>
                                      
                                      <th width="100px;">Status</th>
                                      <th width="60px;">View</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     //if(isset($_GET['search']))
									 //{
									 $status = '';
									 getLessonPlan_filter($s_finyear, $from_date, $to_date, $std_id, $section_id, 'All', 'All', 'All');
									
									 //echo $get_lessonplan1;
									 while($row = mysqli_fetch_array($get_lessonplan)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['s_date'])); ?></td>
                                      
                                      <td><center><?php echo $row['teacher_name']; ?></td>
                                      
                                      <td><?php echo date('d-m-Y', strtotime($row['start_date'])); ?> to <?php echo date('d-m-Y', strtotime($row['end_date'])); ?></td>
                                      <td><center><?php echo $row['std_name']; ?></td>
                                      <td><center><?php echo $row['section_name']; ?></td>
                                      <td><center><?php echo $row['subjectitem_name']; ?></td>
                                      <td><center><?php echo $row['no_periods']; ?></td>
                                      <td><center><?php echo $row['topic']; ?></td>
                                      <td><center><?php echo $row['sub_topic']; ?></td>
                                      <td><center><?php echo $row['why_learn']; ?></td>
                                      
                                     <td>
                                         <?php
                                           if($row['status_code'] == 'P')
                                           {
                                               ?>
                                               <span class="label label-warning"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'A')
                                           {
                                               ?>
                                               <span class="label label-success"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'R')
                                           {
                                               ?>
                                               <span class="label label-danger"><?php echo $row['status']; ?></span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'I')
                                           {
                                               ?>
                                               <span class="label label-info">In Review</span>
                                               <?php
                                           }
                                           else if($row['status_code'] == 'U')
                                           {
                                               ?>
                                               <span class="label label-info">To be Changed</span>
                                               <?php
                                           }
                                         ?>
                                     </td> 
                                     <td width="60px;"><a style="width:95%" id="<?php echo $row['id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini view_details">View Details</a></td>
                                 <!--    -->
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 //}
								  ?>  
                                  
                                  </tbody>
                                </table>
                              </div>
                            </div>
                      </div>
                    </div>
    
  				</div>
                    
                    
                <?php } ?>
             
          
          <?php if($action_type == 'status') {
			  $tid = $_REQUEST['req'];
			  get_lessonplan_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Lesson Plan - Status</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageLessonPlan/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Update_Status">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Class </label>
                                        <input type="text" name="class" class="span6 m-wrap" value="<?php echo $lp_std_name; ?>" readonly />
                                     </div>   
                                     <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Section </label>
                                        <input type="text" name="section" class="span6 m-wrap" value="<?php echo $lp_section_name; ?>" readonly />
                                     </div>   
                              </div>
                              
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Date </label>
                                        <input type="text" name="pdate" class="span6 m-wrap" value="<?php echo date('d-m-Y', strtotime($lp_date)); ?>" readonly />
                                     </div>   
                                     <div class="span6">
                                      
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Subject </label>
                                        <input type="text" name="subject" class="span6 m-wrap" value="<?php echo $lp_subject_name; ?>" readonly />
                                     </div>   
                                     <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Name of the Lesson </label>
                                        <input type="text" name="topic" class="span6 m-wrap" value="<?php echo $lp_topic; ?>" readonly />
                                     </div>   
                              </div>
                              
                             
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      <label class="control-label" style="padding-top:5px; margin-right:10px;">Status <span class="red">*</span></label>
                                        <select name="status_code" id="status_code" style="width:220px;" required>
                                            <option value="" selected="selected">--- Select One ---</option>
                                            <option value="U">To be Changed</option>
                                            <option value="A">Approved</option>
                                            <option value="R">Rejected</option>
                                        </select>
                                     </div>   
                                     
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                     <div class="span12">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px;">Remarks</label>
                                        <textarea class="span6" name="remarks"></textarea>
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
  				
  				<div class="widget-content nopadding">
                    <table class="table table-bordered data-table">
                      <thead>
                        <tr>
                          <th width="70px;">Sl. No.</th>
                          <th>Date</th>
                          <th>Status</th>
                          <th>Remarks</th>
                          <th>Entered by</th>
                          
                          <!--<th width="140px;">Action</th>-->
                        </tr>
                      </thead>
                      <tbody>
                      <?php
					     $cnt = 1;
						 getLessonPlan_Status($tid);
						 //echo $get_lessonplan_status1;
						 while($row = mysqli_fetch_array($get_lessonplan_status)) {
					  ?>
                      
                        <tr class="gradeX">
                          <td width="70px;"><center><?php echo $cnt ?></td>
                          <td><?php echo date('d-m-Y', strtotime($row['status_date'])); ?> <?php echo date('h:i A', strtotime($row['status_time'])); ?></td>
                          <td><center><?php echo $row['status']; ?></td>
                          <td><center><?php echo $row['remarks']; ?></td>
                          <td><center><?php if(!empty($row['t_name'])) echo $row['t_name']; ?> <?php if(!empty($row['user_name'])) echo $row['user_name']; ?></td>
                          
                        
                          <!--<td width="100px;"><a href="<?php echo WB_URL.'lesson_plan?q=status&req='.$row['id']; ?>" class="btn btn-primary btn-mini">Update Status</a></td>-->
                        </tr>
                      <?php
					     $cnt++;
						 }
						
					  ?>  
                      
                      </tbody>
                    </table>
                  </div>
          
          <?php } ?>
          
</div>

<?php 
get_index_footer();
?>