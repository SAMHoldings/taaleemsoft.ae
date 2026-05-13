<?php
get_teacher_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}

//get_teacher_class_details($_SESSION['teacher_id']);
//if(empty($std)) {
//	exit();
//}
//get_std_details($std);
//get_section_details($section);
?>

<style>
.header_row .sign:after{
  content:"+";
  display:inline-block;      
}
.header_row.expand .sign:after{
  content:"-";
}
</style>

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

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	 $("#stdsearch").change(function() {
		
        var std_id = $(this).val();
		
		var divResult = $('#div_sectionsearch'); 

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
});
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Attendance</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Attendance</h5>
                                <?php
									$search = ''; $std_id = ''; $section_id = ''; $subjectitem_id='';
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
										if(isset($_GET['subjectitem']))
										{
											$subjectitem_id = $_GET['subjectitem'];
										}
									}
							  ?>
                                          
                               
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
										  
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'t_attendance_s' ?>">
                                            <input type="hidden" name="q" value="view" />
                                     
                                            
                                            <div class="frm-lefts">
                                            
                                               <span> Class : </span>
                                                <select name="stdsearch" id="stdsearch" required style="width:220px;">
                                                   <option value="All" selected>--- Select One ---</option>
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
                                                  <option value="All">--- Select One ---</option>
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
                                                   <span> Subject : </span>
                                                    <select name="subjectitem" id="subjectitem" style="width:220px;" required>
                                                     <option value="" <?php if($subjectitem_id == '') { echo 'selected="selected"'; } ?>>--- Select One ---</option>
                                                        <?php
                                                           get_subject_item_filter('1');
                                                          while($row_sub = mysqli_fetch_array($getsubjectitem)) {
                                                        ?>
                                                    <option value="<?php echo $row_sub['id']; ?>" <?php if($subjectitem_id == $row_sub['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sub['name']; ?></option>
                                                     <?php } ?>
                                                    </select>
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                 
                 <?php if(isset($_GET['search']) && $std_id != '' && $std_id != 'All' && $section_id != '' && $section_id != 'All' && $section_id != 'None') { ?>
                 <div class="widget-content nopadding">           
                  <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageAttendanceS/' ?>" name="basic_form">
                            
                            <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                        <label class="control-label" style="padding-top:5px; margin-right:10px; font-weight:bold;">Attendance Date :</label>
                                        <input type="text" readonly="readonly" placeholder="" class="span6 m-wrap" name="att_date" required value="<?php echo date('d-m-Y'); ?>">                                       
                                        <input type="hidden" name="std_id" value="<?php echo $std_id; ?>" />
                                        <input type="hidden" name="section_id" value="<?php echo $section_id; ?>" />
                                        <input type="hidden" name="subject_id" value="<?php echo $subjectitem_id; ?>" />
                                        
                                        <?php 
										get_fin_year(); 
										?>
                                        <input type="hidden" name="teacher_id" value="<?php echo $_SESSION['teacher_id']; ?>" />
                                        <input type="hidden" name="action" value="Add_Attendance">
                                        <?php
										  $submit_class = '';
										?>
                                    <input style=" margin-left:10px;" type="submit" <?php echo $submit_class; ?> value="Submit" class="btn btn-success">
                                   </div>   
                             </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered">
                                  <thead>
                                    <tr>
                                      <!--<th width="70px;">Sl. No.</th>-->
                                      <th>Present<!-- <input type="checkbox" checked="checked" id="title-checkbox" name="title-checkbox" />--></th>
                                     <!-- <th>Adm No.</th>-->
                                      <th>Roll No.</th>
                                      
                                      <th>Name</th>
                                      <th>Gender</th>
                                      
                                      <th>Mobile No.</th>

                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 get_fin_year();
									 get_student_std_section($fin_year, $std_id, $section_id); 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                    <tr class="gradeX">
                                     <?php /*?> <td width="70px;"><center><?php echo $cnt ?></td><?php */?>
                                      <input name="student[<?php echo $row['id']; ?>]" type="hidden" value="<?php echo $row['id']; ?>" />
                                      
                                      <?php 
									  $checked_css = "";
									  check_subject_student_attendance(date('Y-m-d'), $row['id'], $subjectitem_id); 
									  if($Student_Present=="Y")
									  {
										  $checked_css = 'checked="checked"';
									  }
									  ?>
                                      
                                      <td><center><input name="status_<?php echo $row['id']; ?>" <?php echo $checked_css; ?> type="checkbox" /></td>

                                      
                                      <?php /*?><td><?php echo $row['admission_no']; ?></td><?php */?>
                                      <td><?php echo $row['roll_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><center><?php echo $row['sex']; ?></td>
                                      <td><center><?php echo $row['mobile_no']; ?></td>
                                      
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  </tbody>
                                </table>
                                
                                <div class="form-actions">
                                  
                                </div>
                                     
                              </div>
                              
                              </form>
                         </div>
                         <?php } ?>
                            </div>
                      </div>
                    </div>
  				</div>
                    
                    
                <?php } ?>
                
               
                 
</div>

<?php 
get_teacher_footer();
?>