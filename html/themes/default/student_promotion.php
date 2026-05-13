<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='promote' && $action_type !=='demote'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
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
	 
		
});

</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Student</h1>
  </div>
             
              <?php if($action_type == 'promote') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student Promotion</h5>
                                
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         $search = ''; $std_id = ''; $section_id = '';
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
										
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'student_promotion' ?>">
                                            <input type="hidden" name="q" value="promote" />
                                               Academic Year :
                                               <input type="hidden" readonly="readonly" name="fin_year" value="<?php echo $fin_year;  ?>" />
                                               <?php get_fin_year_details($fin_year); ?>
                                               <input type="text" readonly="readonly" name="fin_year_s" value="<?php echo $n_fin_from_to;  ?>" />
                                                Class : 
                                                <select name="stdsearch" id="stdsearch" required style="width:220px;">
                                                   <option value="" selected>--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" required style="width:220px;">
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
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageStudentpromotion/' ?>">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid" style="margin-top:0px;">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Promoted To</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                                  <input type="hidden" name="action" value="Promote_Student">
                                                  <!--From Fin. Year :-->
                                                  <input type="hidden" readonly="readonly" name="finyear" value="<?php echo $fin_year; ?>">
                                                  <!--To-->
                                                  <?php 
												    $next_fin_year = $fin_year+1;
												  ?>
                                                  <input type="hidden" readonly="readonly" name="next_finyear" value="<?php echo $next_fin_year; ?>">
                                                  <?php get_fin_year_details($next_fin_year); ?>
                                                  <input type="text" readonly="readonly" name="next_finyear_s" value="<?php echo $n_fin_from_to;  ?>" />
                                                 
                                                  Class : 
                                                  <select name="std" id="std" required style="width:220px;">
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                  </select>
                                                  
                                                Section :
                                                  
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
                                                
                                                </span>
                                                  
                                                  <input type="submit" name="promote" value="Promote" class="btn btn-primary">
                                                  
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table1">
                                  <thead>
                                    <tr>
                                      <th width="50px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="70px;">Roll No.</th>
                                      <th>Adm No.</th>
                                      <!--<th>Roll No.</th>-->
                                      <th>Sec</th>
                                      <th>Name</th>
                                      <th>Gender</th>
                                      <th>DOB</th>
                                      <th>DOA</th>
                                     
                                      <th>Mobile No.</th>
                                      <th>Hostel Status</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    
									 
									 
								 if(isset($_GET['search']) && $std_id != "")
								 {
								     
									 get_search_student_byfinyear($fin_year, $std_id, $section_id);
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><input type="checkbox" name="stid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="70px;"><center><?php echo $row['roll_no'] ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <?php /*?><td><?php echo $row['roll_no']; ?></td><?php */?>
                                      <td><?php echo $row['section_name']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo $row['dob']; ?></td>
                                      <td><?php echo $row['doa']; ?></td>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      <td><?php if($row['hostel_status'] == '') { echo '<span class=" btn btn-warning btn-mini">No</span>'; } else { echo '<span class="btn btn-success btn-mini">Yes</span>'; } ?></td>
                                      
                                      
                                     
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
                    
                    
                <?php } ?>
                
                
              <?php if($action_type == 'demote') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Student Demotion</h5>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                               <?php
							         $search = ''; $std_id = ''; $section_id = '';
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
										
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'student_promotion' ?>">
                                            <input type="hidden" name="q" value="demote" />
                                            Fin. Year :
                                               <input type="text" readonly="readonly" name="fin_year" value="<?php echo $fin_year;  ?>" />
                                                Class : 
                                                <select name="stdsearch" id="stdsearch" required style="width:220px;">
                                                   <option value="" selected>--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                                Section :
                                                <span id="div_sectionsearch">
                                                <select name="section" required style="width:220px;">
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
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                          </form>      
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <form name="filter_from" method="post" action="<?php echo WB_URL.'users/manageStudentpromotion/' ?>">
                              <div class="widget-content nopadding">
                                     <div class="row-fluid" style="margin-top:0px;">
                                      <div class="span12">
                                        <div class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Demote</h5>
                                          </div>
                                          <div class="widget-content">
                                          
                                                  <input type="hidden" name="action" value="Demote_Student">
                                                  From Fin. Year :
                                                  <input type="text" readonly="readonly" name="finyear" value="<?php echo $fin_year; ?>">
                                                  To
                                                  <select name="next_finyear" required style="width:220px;">
                                                   <option value="">--- Select One ---</option>
													<?php
                                                      get_next_fin_year($fin_year);
                                                      while($row_nfy = mysqli_fetch_array($get_nextfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_nfy['finyear'] ?>"><?php echo $row_nfy['finyear'] ?> [<?php echo $row_nfy['from_to'] ?>]</option>
                                                     <?php } ?>
                                                  </select>
                                                  
                                                  Class : 
                                                  <select name="std" id="std" required style="width:220px;">
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($std_id == $row_std['id']) { echo 'selected="selected"'; } ?>><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                  </select>
                                                  
                                                  <input type="submit" name="demote" value="Demote" class="btn btn-primary">
                                                  
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="50px;"><input type="checkbox" id="title-checkbox" name="title-checkbox" /></th>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Adm No.</th>
                                      <th>Apl No.</th>
                                      <th>Name</th>
                                      <th>Sex</th>
                                      <th>DOB</th>
                                      <th>DOA</th>
                                      <th>Email Id</th>
                                      <th>Mobile No.</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								    
									 
									 
									 if(isset($_GET['search']) && $std_id != "")
									 {
								     
									 get_search_student_byfinyear($fin_year, $std_id, $section_id);
									 
									 while($row = mysqli_fetch_array($getsearchstudent)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="50px;"><center><input type="checkbox" name="stid[<?php echo $row['id']; ?>]" value="<?php echo $row['id']; ?>"  /></td>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['application_no']; ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['sex']; ?></td>
                                      <td><?php echo $row['dob']; ?></td>
                                      <td><?php echo $row['doa']; ?></td>
                                      <td><?php echo $row['email_id']; ?></td>
                                      <td><?php echo $row['mobile_no']; ?></td>
                                      
                                      
                                     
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
                    
                    
                <?php } ?>
             
            
          
</div>

<?php 
get_index_footer();
?>