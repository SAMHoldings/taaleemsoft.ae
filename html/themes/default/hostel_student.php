<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='attendance'  && $action_type !=='left'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>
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
     
     jQuery('#csvexport').on('click',function(e){
       e.preventDefault();
    });
	 
	 
});


</script>


<style>
.gradeX a{
	padding:0px 0px;
	width:40px;
	}
.frm-lefts{
float:left;
width:160px;
margin-right:10px;
}
.frm-lefts1{
float:left;
width:160px;
margin-right:10px;
}
.frm-lefts2{
float:left;
width:230px;
margin-right:10px;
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

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    <a style="float: right;" href="<?php echo WB_URL.'student?q=view' ?>"><i class="fa fa-backward"></i>Back</a>
</div>
    <h1>Hostel</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>View Hostel Admissions
                                
                                </h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'hostel_student?q=add' ?>" class="btn btn-warning">Add New</a>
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
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = ''; $s_status = '';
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
								// 		if(isset($_GET['status']))
								// 		{
								// 			$s_status = $_GET['status'];
								// 		}
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_student' ?>">
                                            <input type="hidden" name="q" value="view" />
                                            <div class="frm-lefts1">
                                            
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:140px;">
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
                                                <select name="stdsearch" id="stdsearch" style="width:140px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>
                                              
                                              <div class="frm-lefts2">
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
                                                Admission No. : 
                                                <input type="text" name="admission_no" id="admission_no" class="span9 m-wrap" style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                </div>
                                                
                                              
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                
                                                <button id="csvexport" style="margin-left:0px; padding-left:5px; padding-right:5px;" class="btn btn-info">Export to Excel</button>
                                                </div>
                                                
                                                <!-- <div class="frm-lefts">-->
                                                <!--<input type="button" name="Export" id="export" value="Export" class="btn btn-success">-->
                                                <!--</div>-->
                                                
                                               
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
                                      <th>Date of Admission</th>
                                      <th>Adm No.</th>
                                      
                                      <th>Name</th>
                                      <th>Class</th>
                                      
                                      <th>Gender</th>
                                      
                                      <th>Mobile No.</th>
                                      
                                      <th>Status</th>
                                  
                                      <th width="100px;">Action</th>
                                  
                                      <!--<th width="100px;">Action</th>-->
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    
									 
									 if(isset($_GET['search']))
									 {
								     $adm_yr = $s_finyear-1;
								     
								     get_search_hostel_student($s_finyear, $std_id, $section_id, $admission_no, $s_status, '', '', '');
									 
									 while($row = mysqli_fetch_array($getsearchhostelstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><?php echo date('d-m-Y',strtotime($row['adm_date'])); ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                     
                                      <td><?php echo $row['sex']; ?></td>
                                      
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      
                                      <td>
                                        <?php if($row['status'] == "A") { ?>
                                        ACTIVE
                                       <?php } elseif($row['status'] == "L") { ?>
                                       LEFT <?php echo '('.date('d-m-Y', strtotime($row['left_on'])).')'; ?>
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
                                      
                                      <td width="100px;">
                                          <?php if($row['status'] != 'L') { ?>
                                          <a href="<?php echo WB_URL.'hostel_student?q=left&req='.$row['id']; ?>" class="btn btn-danger btn-mini">Left</a>
                                          <!--<a onclick="return confirm('Are you sure?')" href="<?php echo WB_URL.'users/manageHostel/Left_Student/'.$row['id']; ?>" class="btn btn-danger btn-mini">Left</a>-->
                                          <?php } ?>
                                      </td>
                                      
                                   
                                      
                                      <!--
                                      <td width="100px;">
                                          <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageHostel/Delete_Student/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a>
                                      </td>
                                      -->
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
                                
                                 <!-- Hidden Table -->
                                 <table class="table table-bordered data-table1" id="datatable_export" style="display:none;">
                                     <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Date of Admission</th>
                                      <th>Adm No.</th>
                                      
                                      <th>Name</th>
                                      <th>Class</th>
                                      
                                      <th>Gender</th>
                                      
                                      <th>Mobile No.</th>
                                      
                                      <th>Status</th>
                                  
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    
									 
									 if(isset($_GET['search']))
									 {
								     $adm_yr = $s_finyear-1;
								     
								     get_search_hostel_student($s_finyear, $std_id, $section_id, $admission_no, $s_status, '', '', '');
									 
									 while($row = mysqli_fetch_array($getsearchhostelstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><?php echo date('d-m-Y',strtotime($row['adm_date'])); ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                     
                                      <td><?php echo $row['sex']; ?></td>
                                      
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      
                                      <td>
                                        <?php if($row['status'] == "A") { ?>
                                        ACTIVE
                                       <?php } elseif($row['status'] == "L") { ?>
                                       LEFT <?php echo '('.date('d-m-Y', strtotime($row['left_on'])).')'; ?>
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
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Hostel Admission</h5>
                                <!--<a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'hostel_student?q=add' ?>" class="btn btn-warning">Add New</a>-->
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
                                   $date = date('d-m-Y');
                               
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_student' ?>">
                                            <input type="hidden" name="q" value="add" />
                                            <div class="frm-lefts1">
                                            
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:130px;">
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
                                              
                                              <div class="frm-lefts2">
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
                                                
                                               <span> Status : </span>
                                                <select name="status" id="status" required style="width:150px;">
                                                        <option value="All" <?php if($s_status == "All") { echo 'selected="selected"'; } ?>>--- All ---</option>
                                                        <option value="A" <?php if($s_status == "A") { echo 'selected="selected"'; } ?>>ACTIVE</option>
                                                        <option value="H" <?php if($s_status == "H") { echo 'selected="selected"'; } ?>>HOLD</option>
                                                        <option value="TC" <?php if($s_status == "TC") { echo 'selected="selected"'; } ?>>TC</option>
                                                        <option value="D" <?php if($s_status == "D") { echo 'selected="selected"'; } ?>>DELETED</option>
                                                </select>
                                              </div>
                                                
                                                <div class="frm-lefts">
                                                Admission No. : 
                                                <input type="text" name="admission_no" id="admission_no" class="span9 m-wrap" style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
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
                              
                        <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                        
                                          <div class="widget-content">      
                              
                          <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageHostel/' ?>" name="basic_form">    
                              <input type="hidden" name="action" value="Add_Student">
                              <input type="hidden" name="finyear" value="<?php echo $s_finyear; ?>">
                              <div class="controls controls-row" style="margin-left:0px;">
                                     
                                     <div class="frm-lefts1">
                                            
                                       <span> Adm. Year : </span>
                                        <select name="admyear" id="admyear" required style="width:140px;">
											<?php
                                              get_all_fin_year_desc();
                                              while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                            ?>
                                             <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                             <?php } ?>
                                       </select>
                                      </div>
                                      
                                      <div class="frm-lefts">
                                        <span> Adm. Date : </span>
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($date)); ?>" autocomplete='off' required data-date-format="dd-mm-yyyy" value="<?php //echo date('d-m-Y', strtotime($date)); ?>" class="datepicker span12" name="date">
                                        
                                       
                                     </div>  
                                     
                                     <div class="frm-lefts">
                                          <input style=" margin-left:10px;" type="submit" value="Submit" class="btn btn-success">
                                         </div>  
                             </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table123">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Select</th>
                                      <th>Adm No.</th>
                                      <th>Roll No.</th>
                                      <th>Name</th>
                                      <th>Class</th>
                                      <th>Father's Name</th>
                                      
                                      <th width="70px;">Gender</th>
                                      <th width="120px;">DOB</th>
                                      <th width="120px;">DOA</th>
                                      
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
									     
									     is_student_admit_in_hostel($s_finyear, $row['id']);
									     $checked = '';
									     if($Is_student_admitinhostel == 'Y')
									     {
									         $checked = 'checked';
									     }
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><input <?php echo $checked; ?> name="student[<?php echo $row['id']; ?>]" type="checkbox" value="<?php echo $row['id']; ?>" /></td>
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
                                     
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo date('d-m-Y',strtotime($row['dob'])); ?></td>
                                      <td><?php echo date('d-m-Y',strtotime($row['doa'])); ?></td>
                                     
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
                        </form>    
                            
                            </div>
                            </div>
                            </div>
                            </div>
                            </div>
                              
                              
                            </div>
                      </div>
                    </div>
               
  				</div>   
              
          <?php } ?>
          
          
          <?php if($action_type == 'attendance') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Hostel Attendance</h5>
                                <!--<a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'hostel_student?q=add' ?>" class="btn btn-warning">Add New</a>-->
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
                                   $date = date('d-m-Y');
                               
							         get_fin_year();
									 $s_finyear = $fin_year;
									 
									 $s_year = date('Y');
									 $s_month = date('m');
							         $search = ''; 
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['year']))
										{
											$s_year = $_GET['year'];
										}
										if(isset($_GET['month']))
										{
											$s_month = $_GET['month'];
										}
									
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'hostel_student' ?>">
                                            <input type="hidden" name="q" value="attendance" />
                                  
                                            <div class="frm-lefts">
                                            
                                               <span> Month : </span>
                                                <select name="month" id="month" required style="width:140px;">
                                                  
												   <option value="01" <?php if($s_month == "01") {echo 'selected';} ?>>JANUARY</option>
                                                   <option value="02" <?php if($s_month == "02") {echo 'selected';} ?>>FEBRUARY</option>
                                                   <option value="03" <?php if($s_month == "03") {echo 'selected';} ?>>MARCH</option>
                                                   <option value="04" <?php if($s_month == "04") {echo 'selected';} ?>>APRIL</option>
                                                   <option value="05" <?php if($s_month == "05") {echo 'selected';} ?>>MAY</option>
                                                   <option value="06" <?php if($s_month == "06") {echo 'selected';} ?>>JUNE</option>
                                                   <option value="07" <?php if($s_month == "07") {echo 'selected';} ?>>JULY</option>
                                                   <option value="08" <?php if($s_month == "08") {echo 'selected';} ?>>AUGUST</option>
                                                   <option value="09" <?php if($s_month == "09") {echo 'selected';} ?>>SEPTEMBER</option>
                                                   <option value="10" <?php if($s_month == "10") {echo 'selected';} ?>>OCTOBER</option>
                                                   <option value="11" <?php if($s_month == "11") {echo 'selected';} ?>>NOVEMBER</option>
                                                   <option value="12" <?php if($s_month == "12") {echo 'selected';} ?>>DECEMBER</option>
                                                </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                            
                                               <span> Year : </span>
                                                <select name="year" id="year" required style="width:140px;">
													<?php
                                                      $year = date('Y');
                                                      $p_year = $year;
                                                      for($i=$p_year; $i<=$year+1; $i++)
                                                      {
                                                    ?>
                                                     <option value="<?php echo $i; ?>" <?php if($s_year == $i) { echo 'selected="selected"'; } ?>><?php echo $i; ?></option>
                                                     <?php } ?>
                                                </select>
                                              </div>

                                            <div class="frm-lefts">
                                                <input type="submit" name="search" value="GO" class="btn btn-success">
                                            </div>
                                                
                                               
                                                
                                               
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                      <?php
                       if(isset($_GET['search']))
					   {
					       
					       $att_month = $s_year.'-'.$s_month.'-01';
					       $att_month = date('Y-m-d', strtotime($att_month));
                      ?>
                        <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                        
                                          <div class="widget-content">      
                              
                          <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageHostel/' ?>" name="basic_form">    
                              <input type="hidden" name="action" value="Add_Attendance">
                              <input type="hidden" name="finyear" value="<?php echo $s_finyear; ?>">
                              <input type="hidden" name="att_month" value="<?php echo $att_month; ?>">
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="frm-lefts" style="display:none;">
                                        
                                        <input type="text"  data-date="<?php echo date('d-m-Y', strtotime($date)); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($date)); ?>" class="datepicker span12" name="date">
                                        
                                       
                                     </div>  
                                     
                                     <div class="frm-lefts" style="margin-left:20px;">
                                          <input style=" margin-left:10px;" type="submit" value="Submit" class="btn btn-success">
                                         </div>  
                             </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table123">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Select</th>
                                      <th width="120px;">DOA</th>
                                      <th>Adm No.</th>
                                     
                                      <th>Name</th>
                                      <th>Class</th>
                                      
                                      <th width="70px;">Gender</th>
                                     
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								   $cnt = 1;
								    
								     $adm_yr = $s_finyear-1;
								     
									 get_search_hostel_student($fin_year, 'All', 'All', '', '', '', '', '');
									 while($row = mysqli_fetch_array($getsearchhostelstudent)) {
									
                                  
									   $checked_css = "checked";
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                       <input name="student[<?php echo $row['student_id']; ?>]" type="hidden" value="<?php echo $row['student_id']; ?>" />
                                      <td><input name="status_<?php echo $row['student_id']; ?>" type="checkbox" <?php echo $checked_css; ?> /></td>
                                      
                                       <td><?php echo date('d-m-Y',strtotime($row['adm_date'])); ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo $row['std_name']; ?> [<?php echo $row['section_name']; ?>]</td>
                                     
                                      <td><?php echo $row['sex']; ?></td>
                                      
                                     
                                     
                                    </tr>
                                  <?php
								     $cnt++;
									 }
								  ?>  
                                  </tbody>
                                </table>
                              </div>
                        </form>    
                            
                            </div>
                            </div>
                            </div>
                            </div>
                            </div>
                              <?php
									 }
								  ?>
                              
                            </div>
                      </div>
                    </div>
               
  				</div>   
              
          <?php } ?>
          
          
          <?php if($action_type == 'left') {
			  $tid = $_REQUEST['req'];
			  get_hostel_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Hostel - Left Student</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageHostel/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Left_Student_N">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              
                              <div class="control-group">
                                <label class="control-label">Admission No.</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" readonly required value="<?php echo $HSD_Admission_No; ?>">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Student's Name</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" readonly required value="<?php echo $HSD_Student_Name; ?>">
                                </div>
                              </div>
                          
                              <div class="control-group">
                                <label class="control-label">Left on</label>
                                <div class="controls">
                                  
                                  <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5" name="left_on" required>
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
          
           
          
</div>


<?php 
get_index_footer();
?>