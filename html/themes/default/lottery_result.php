<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='preview' && $action_type !=='sendsms'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	 
	 $("#print").click(function() {
		 
		  var finyear = $('#finyear').val();
		   var std = $('#std').val();
		  var list_type = $('#list_type').val();
          var url  = '<?php echo WB_URL.'print_app_result' ?>';

		 var UrlToPass = url+'?q=print_result&finyear='+finyear+'&std='+std+'&list_type='+list_type+'&print=print';
		 window.open(UrlToPass, '_blank');
		
       
     });
	 
	 
	 $("#download_result").click(function() {
		 
		  var finyear = $('#finyear').val();
		   var std = $('#std').val();
		  var list_type = $('#list_type').val();
          var url  = '<?php echo WB_URL.'app_result_pdf' ?>';

		 var UrlToPass = url+'?q=gen&finyear='+finyear+'&std='+std+'&list_type='+list_type+'&print=print';
		 window.open(UrlToPass, '_self');
		
       
     });
     
     $("#download_result_2").click(function() {
		 
		  var finyear = $('#finyear').val();
		   var std = $('#std').val();
		  var list_type = $('#list_type').val();
          var url  = '<?php echo WB_URL.'app_result_pdf_2' ?>';

		 var UrlToPass = url+'?q=gen&finyear='+finyear+'&std='+std+'&list_type='+list_type+'&print=print';
		 window.open(UrlToPass, '_self');
		
       
     });
	 
	 $("#print_letter").click(function() {
		  
		  var std = $('#std').val();
		  var finyear = $('#finyear').val();
		  var list_type = $('#list_type').val();
          var url  = '<?php echo WB_URL.'print_app_result' ?>';

		 var UrlToPass = url+'?q=parent_letter&finyear='+finyear+'&std='+std+'&list_type='+list_type+'&app_no=ALL&print=print';
		 window.open(UrlToPass, '_blank');
		
     });
	 
	 $("#print_class_list").click(function() {
		 
		  var finyear = $('#finyear').val();
          var std = $('#std').val();
		  
          var url  = '<?php echo WB_URL.'print_class_list' ?>';

		 var UrlToPass = url+'?q=kg_class_list&finyear='+finyear+'&std_id='+std+'&print=print';
		 window.open(UrlToPass, '_blank');
		
       
     });
     
		
});


</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Results</h1>
  </div>
             
              <?php if($action_type == 'preview') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Results</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'lottery_result?q=sendsms' ?>" class="btn btn-warning">Send SMS</a>
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid" style="margin-top:40px;">
                                      <div class="span12">
                              <?php
                                   
							        $search = ''; 
									$finyear = ''; 
									$std = ''; 
									$list_type = '';
									$adm_status = 'N';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$finyear = $_GET['finyear'];
										}
										if(isset($_GET['std']))
										{
											$std = $_GET['std'];
										}
										if(isset($_GET['list_type']))
										{
											$list_type = $_GET['list_type'];
										}
										if(isset($_GET['adm_status']))
										{
											$adm_status = $_GET['adm_status'];
										}
									}
							  ?>
                                  <form name="filter_from" method="get" action="<?php echo WB_URL.'lottery_result' ?>">
                                      <input type="hidden" name="q" value="preview" />
                                   Academic Year : 
                                   <select name="finyear" id="finyear" required style="width:220px;">
                                        <?php
                                        $cnt_f =1;
                                          get_all_fin_year_desc();
                                          while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                              if($cnt_f==1)
                                              {
                                                $s_finyear = $row_finyear['finyear'];
                                              }
                                        ?>
                                         <option value="<?php echo $row_finyear['finyear'] ?>"><?php echo $row_finyear['from_to'] ?></option>
                                         <?php $cnt_f++; } ?>
                                   </select>
                                   &nbsp;&nbsp;&nbsp;
                                    Class :
                                    <select name="std" id="std" style="width:220px;">
                                            <?php
                                              get_application_link_std_list($s_finyear);
                                              while($row_sl = mysqli_fetch_array($getapplicationlinkstdlist)) {
                                                  if($row_sl['id'] < 25) {
                                            ?>
                                             <option value="<?php echo $row_sl['id'] ?>" <?php if($std == $row_sl['id']) { echo 'selected="selected"'; } ?>><?php echo $row_sl['name'] ?></option>
                                             <?php } } ?>
                                     </select>
                                     
                                     
                                     <input name="adm_status" type="checkbox" value="Y" <?php if($adm_status == "Y") { echo 'checked="checked"'; } ?> />Admission
                                   
                                   
                                   &nbsp;&nbsp;&nbsp;
                                     <span style="display:none">
                                      List Type : 
                                      <select name="list_type" id="list_type" required style="width:220px; ">
                                         <option value="LIST1" selected="selected">LIST 1</option>
                                         <option value="LIST2">LIST 2</option>
                                      </select>
                                    </span>  
                                                 
                                        <input type="submit" name="search" value="Show" class="btn btn-success">
                                        
                                        <?php if($_SESSION['authority'] == '1') { ?>
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="button" name="Print" id="print" value="Print Result" class="btn btn-warning">
                                        
                                        <a class="btn btn-success" id="download_result" href="javascript:void(0)">Download Result</a>
                                        
                                        <a class="btn btn-warning" id="download_result_2" href="javascript:void(0)">Download Result Format 2</a>
                                        
                                        &nbsp;&nbsp;&nbsp;
                                        <input type="button" name="Print_letter" id="print_letter" value="Print Adm. Letter" class="btn btn-aqua">
                                        <?php } ?>
                                        
                                        <input type="button" name="Print_class_list" id="print_class_list" value="Print Class List" class="btn btn-aqua">
                                               
                                          </form>   
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <!-- Assign House and Section -->
                              
                              
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="40px;">Sl. No.</th>
                                     
                                     
                                      <th width="100px;">Application No.</th>
                                      <th>Candidate's Name</th>
                                      <th>Father's Name</th>
                                      <th>Mother's Name</th>
                                      <th>Mobile No.</th>
                                      <th>Adm.</th>
                                      <th>Print</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								     $cnt = 1;
									//if(isset($_GET['search']))
									//{ 
									$application_no = "ALL";
								     get_application_result($finyear, $std, $list_type, $application_no, $adm_status);
									
									 while($row = mysqli_fetch_array($getapplicationresult)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                          <td width="40px;"><center><?php echo $cnt ?></td>
                                      
                                          <td><?php echo $row['application_no']; ?></td>
                                          <td><?php echo $row['name']; ?></td>
                                          <td><?php echo $row['father_name']; ?></td>
                                          <td><?php echo $row['mother_name']; ?></td>
                                          <td><?php echo $row['mobile_no']; ?></td>
                                          
                                          <?php if($row['adm_status'] == 'Y') { ?>
                                          <td style="background:#0F0;">Y</td>
                                          <?php } else { ?>
                                          <td style="background:#F00;">N</td>
                                          <?php } ?>
                                          
                                          <td width="100px;"><a target="_blank" href="<?php echo WB_URL.'print_app_result?q=parent_letter&finyear='.$finyear.'&std='.$std.'&list_type=LIST1&app_no='.$row['application_no'].'&print=print'; ?>" class="btn btn-primary btn-mini">Print Adm. Letter</a></td>  
                                         
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									//}//if 
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                      
                              </div>
                              
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table1">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                     
                                     
                                      <th>Category</th>
                                      <th>Boy</th>
                                      <th>Girl</th>
                                      <th>Total No. of Candidate</th>
                                      <th>Boy</th>
                                      <th>Girl</th>
              						  <th>Selected No. of Candidate</th>
                                      
                                      <th>Admitted Boy</th>
                                      <th>Admitted Girl</th>
              						  <th>Total Admitted</th>
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								    $boy_app_cnt= 0;
									$girl_app_cnt= 0;
									$app_cnt= 0;
									
									$boy_res_cnt= 0;
									$girl_res_cnt= 0;
									$res_cnt= 0;
									
									$boy_res_adm_cnt= 0;
									$girl_res_adm_cnt= 0;
									$res_adm_cnt= 0;
								    
								     $cnt = 1;
									//if(isset($_GET['search']))
									//{ 
								     get_category_application_count($finyear, $std, $list_type);
									
									 while($row = mysqli_fetch_array($getcatgappcount)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                          <td width="70px;"><center><?php echo $cnt ?></td>
                                          <td><?php echo $row['catg_name']; ?></td>
                                          <td><?php echo $row['boy_application_count']; ?></td>
                                          <td><?php echo $row['girl_application_count']; ?></td>
                                          <td><?php echo $row['application_count']; ?></td>
                                          
                                          <td><?php echo $row['boy_res_count']; ?></td>
                                          <td><?php echo $row['girl_res_count']; ?></td>
                                          <td><?php echo $row['res_count']; ?></td>
                                          
                                          <td><?php echo $row['boy_res_adm_count']; ?></td>
                                          <td><?php echo $row['girl_res_adm_count']; ?></td>
                                          <td><?php echo $row['res_adm_count']; ?></td>
                                          
                                          <?php
										    $boy_app_cnt += $row['boy_application_count'];
											$girl_app_cnt += $row['girl_application_count'];
											$app_cnt += $row['application_count'];
											
											$boy_res_cnt += $row['boy_res_count'];
											$girl_res_cnt += $row['girl_res_count'];
											$res_cnt += $row['res_count'];
											
											$boy_res_adm_cnt += $row['boy_res_adm_count'];
											$girl_res_adm_cnt += $row['girl_res_adm_count'];
											$res_adm_cnt += $row['res_adm_count'];
										  
										  ?>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									//}//if 
								  ?>  
                                     <style>
									  .tr_footer th
									  {
										  font-size:12px;
										  background:#fff;
									  }
									 </style>
                                    <tr class="tr_footer">
                                      <th width="70px;"></th>
                                     
                                     
                                      <th>Total</th>
                                      <th><?php echo $boy_app_cnt; ?></th>
                                      <th><?php echo $girl_app_cnt; ?></th>
                                      <th><?php echo $app_cnt; ?></th>
                                      
                                      <th><?php echo $boy_res_cnt; ?></th>
                                      <th><?php echo $girl_res_cnt; ?></th>
              						  <th><?php echo $res_cnt; ?></th>
                                      
                                      <th><?php echo $boy_res_adm_cnt; ?></th>
                                      <th><?php echo $girl_res_adm_cnt; ?></th>
              						  <th><?php echo $res_adm_cnt; ?></th>
                                      
                                    </tr>
                                      
                                      
                                    
                                  </tbody>
                                </table>
                                
                                      
                              </div>
                              
                              
                              
                            </div>
                            
                   <?php
				   if($_SESSION['authority'] == '1') {
				   ?>         
                            
                   <div class="widget">
                        <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageScrutiny/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="UKG_Assign_Section_House">
                              
                              <div class="control-group">
                                <label class="control-label">Class</label>
                                <div class="controls">
                                      <select name="std" id="std" style="width:220px;">
                                                        <?php
                                                          get_application_link_std_list($s_finyear);
                                                          while($row_sl = mysqli_fetch_array($getapplicationlinkstdlist)) {
															  if($row_sl['id'] < 25) {
                                                        ?>
                                                         <option value="<?php echo $row_sl['id'] ?>"><?php echo $row_sl['name'] ?></option>
                                                         <?php } } ?>
                                     </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Academic Year</label>
                                <div class="controls">
                                      <select name="finyear" id="finyear" required style="width:220px;">
                                        <?php
                                          get_all_fin_year_desc();
                                          while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                        ?>
                                         <option value="<?php echo $row_finyear['finyear'] ?>"><?php echo $row_finyear['from_to'] ?></option>
                                         <?php } ?>
                                   </select>
                                </div>
                              </div>
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Allot House and Sec" class="btn btn-success">
                              </div>
                            </form>
                              </div>
                        
                        
                        <div class="widget">
                        <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageScrutiny/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Allot_Admission">
                              
                              <div class="control-group">
                                <label class="control-label">Class</label>
                                <div class="controls">
                                      <select name="std" id="std" style="width:220px;">
                                                        <?php
                                                          get_application_link_std_list($s_finyear);
                                                          while($row_sl = mysqli_fetch_array($getapplicationlinkstdlist)) {
															  if($row_sl['id'] < 25) {
                                                        ?>
                                                         <option value="<?php echo $row_sl['id'] ?>"><?php echo $row_sl['name'] ?></option>
                                                         <?php } } ?>
                                     </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Academic Year</label>
                                <div class="controls">
                                      <select name="finyear" id="finyear" required style="width:220px;">
                                        <?php
                                          get_all_fin_year_desc();
                                          while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                        ?>
                                         <option value="<?php echo $row_finyear['finyear'] ?>"><?php echo $row_finyear['from_to'] ?></option>
                                         <?php } ?>
                                   </select>
                                </div>
                              </div>
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Allot Adm." class="btn btn-success">
                              </div>
                            </form>
                   </div>
                   
                   
                   <div class="widget">
                        <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageScrutiny/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Allot_House_Sec">
                              
                              <div class="control-group">
                                <label class="control-label">Class</label>
                                <div class="controls">
                                      <select name="std" id="std" style="width:220px;">
                                                        <?php
                                                          get_application_link_std_list($s_finyear);
                                                          while($row_sl = mysqli_fetch_array($getapplicationlinkstdlist)) {
															  if($row_sl['id'] < 25) {
                                                        ?>
                                                         <option value="<?php echo $row_sl['id'] ?>"><?php echo $row_sl['name'] ?></option>
                                                         <?php } } ?>
                                     </select>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Academic Year</label>
                                <div class="controls">
                                      <select name="finyear" id="finyear" required style="width:220px;">
                                        <?php
                                          get_all_fin_year_desc();
                                          while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                        ?>
                                         <option value="<?php echo $row_finyear['finyear'] ?>"><?php echo $row_finyear['from_to'] ?></option>
                                         <?php } ?>
                                   </select>
                                </div>
                              </div>
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Allot House and sec - LIST 2" class="btn btn-success">
                              </div>
                            </form>
                   </div>
                              
                     <?php
				   }
					 ?>         
                              
                      </div>
                    </div>
    
  				</div>
                
                <?php } ?>
                
           <?php if($action_type == 'sendsms') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Lottery Result</h5>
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
										
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'student' ?>">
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
                                                Admission No. : 
                                                <input type="text" name="admission_no"  style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                <input type="button" name="Print" id="print" value="Print" class="btn btn-success">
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
                              <?php
							        $search = ''; 
									$finyear = ''; 
									$list_type = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$finyear = $_GET['finyear'];
										}
										if(isset($_GET['list_type']))
										{
											$list_type = $_GET['list_type'];
										}
									}
							  ?>
                                  <form name="filter_from" method="get" action="<?php echo WB_URL.'lottery_result' ?>">
                                      <input type="hidden" name="q" value="preview" />
                                                Academic Year : 
                                   <select name="finyear" id="finyear" required style="width:220px;">
                                        <?php
                                          get_all_fin_year_desc();
                                          while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                        ?>
                                         <option value="<?php echo $row_finyear['finyear'] ?>"><?php echo $row_finyear['from_to'] ?></option>
                                         <?php } ?>
                                   </select>
                                                List Type : 
                                      <select name="list_type" id="list_type" required style="width:220px;">
                                         <option value="LIST1">LIST 1</option>
                                         <option value="LIST2">LIST 2</option>
                                      </select>
                                                 
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                          </form>   
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                     
                                     
                                      <th>Application No.</th>
                                      <th>Candidate's Name</th>
                                      <th>Father's Name</th>
                                      <th>Mother's Name</th>
                                      <th>Mobile No.</th>
                                     
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								     $cnt = 1;
									//if(isset($_GET['search']))
									//{ 
								     get_application_result($finyear, $list_type);
									
									 while($row = mysqli_fetch_array($getapplicationresult)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                          <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                          <td><?php echo $row['application_no']; ?></td>
                                          <td><?php echo $row['name']; ?></td>
                                          <td><?php echo $row['father_name']; ?></td>
                                          <td><?php echo $row['mother_name']; ?></td>
                                          <td><?php echo $row['mobile_no']; ?></td>
                                         
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									//}//if 
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                      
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