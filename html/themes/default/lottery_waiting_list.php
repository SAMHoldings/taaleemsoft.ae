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
		  var list_type = $('#list_type').val();
          var url  = '<?php echo WB_URL.'print_app_result' ?>';

		 var UrlToPass = url+'?q=print_result&finyear='+finyear+'&list_type='+list_type+'&print=print';
		 window.open(UrlToPass, '_blank');
		
       
     });
	 
	 $("#print_letter").click(function() {
		 
		  var finyear = $('#finyear').val();
		  var list_type = $('#list_type').val();
          var url  = '<?php echo WB_URL.'print_app_result' ?>';

		 var UrlToPass = url+'?q=ukg_parent_letter&finyear='+finyear+'&list_type='+list_type+'&app_no=ALL&print=print';
		 window.open(UrlToPass, '_blank');
		
     });
	 
	 $("#print_class_list").click(function() {
		 
		 var finyear = '2020';

         var url  = '<?php echo WB_URL.'print_class_list' ?>';

		 var UrlToPass = url+'?q=kg_class_list&finyear='+finyear+'&std_id=18&print=print';
		 window.open(UrlToPass, '_blank');
		
     });
});
</script>

<script type="text/javascript">
$(document).ready(function () {
      
    // $(".show_result").click(function(){
    //      $('#myModal').modal('show');
    // });
});
</script>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script type="text/javascript">
$(document).ready(function () {
    
    $("#send").click(function(){

         var password = $('#password').val();
         var finyear = $('#finyear').val();
         var UrlToPass = 'action=l_result_pwd&password='+password;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/verify_Password/' ?>',
			success: function(responseText){ 
			  if(responseText.trim() == "SUCCESS")
			  {
				     var url  = '<?php echo WB_URL.'lottery_waiting_list' ?>';

					 var UrlToPass_1 = url+'?q=preview&finyear='+finyear+'&list_type=&search=search';
					 window.open(UrlToPass_1, '_self');
			  }
			  else
			  {
				  alert("Invalid Password");
			  }
			}
			});
    });
	
	
});
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Waiting List</h1>
  </div>
             
              <?php if($action_type == 'preview') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Waiting List</h5>
                                <?php /*?><a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'lottery_result?q=sendsms' ?>" class="btn btn-warning">Send SMS</a><?php */?>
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
                             <form name="filter_from" method="get" action="<?php echo WB_URL.'lottery_waiting_list' ?>">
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
                                   
                                   &nbsp;&nbsp;&nbsp;
                                     <span style="display:none">
                                      List Type : 
                                      <select name="list_type" id="list_type" required style="width:220px; ">
                                         <option value="LIST1" selected="selected">LIST 1</option>
                                         <option value="LIST2">LIST 2</option>
                                      </select>
                                    </span>  
                                                 
                                        <input type="submit" name="search" value="Show Waiting List" class="btn btn-success show_result">
                                        
                                        
                                        <a class="btn btn-warning" target="_blank" href="<?php echo WB_URL.'app_waitinglist_pdf?q=gen&finyear='.$finyear; ?>">Download</a>
                                        
                                        <a class="btn btn-warning" target="_blank" href="<?php echo WB_URL.'app_waitinglist_pdf_2?q=gen&finyear='.$finyear; ?>">Download Format 2</a>
                                        
                                        <?php /*?>&nbsp;&nbsp;&nbsp;
                                        <input type="button" name="Print" id="print" value="Print Result" class="btn btn-success"><?php */?>
                                        
                                        <!--&nbsp;&nbsp;&nbsp;
                                        <input type="button" name="Print_letter" id="print_letter" value="Print Adm. Letter" class="btn btn-aqua">
                                        
                                        <input type="button" name="Print_class_list" id="print_class_list" value="Print Class List" class="btn btn-aqua">-->
                                               
                                      </form> 
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <!-- Assign House and Section -->
                              
                              <?php /*?><div class="widget">
                        <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageScrutiny/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="UKG_Assign_Section_House">
                              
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
                              </div><?php */?>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Application No.</th>
                                      <th>Candidate's Name</th>
                                      <th>Father's Name</th>
                                      <th>Gender</th>
                                      <!--<th>Category</th>-->
                                      <!--<th>Print</th>-->
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								     $cnt = 1;
									if(isset($_GET['search']))
									{ 
									$application_no = "ALL";
								     get_application_waiting_list($finyear);
									
									 while($row = mysqli_fetch_array($getapplicationwaitinglist)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                          <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                          <td><?php echo $row['app_no']; ?></td>
                                          <td><?php echo $row['candidate_name']; ?></td>
                                          <td><?php echo $row['father_name']; ?></td>
                                          <td><?php echo $row['sex']; ?></td>
                                          <!--<td><?php echo $row['category_id']; ?></td>-->
                                          
                                          
                                          <?php /*?><td width="100px;"><a target="_blank" href="<?php echo WB_URL.'print_app_result?q=ukg_parent_letter&finyear='.$finyear.'&list_type=ALL&app_no='.$row['application_no'].'&print=print'; ?>" class="btn btn-primary btn-mini">Print Adm. Letter</a></td>  <?php */?>
                                         
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if 
									$_SESSION['l_result_pwd'] = '0';
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                      
                              </div>
                              
                              
                              <?php /*?><div class="widget-content nopadding">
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
									
								  
								     $cnt = 1;
									//if(isset($_GET['search']))
									//{ 
								     get_category_application_count($finyear, $list_type);
									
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
                                          
                                          <?php
										    $boy_app_cnt += $row['boy_application_count'];
											$girl_app_cnt += $row['girl_application_count'];
											$app_cnt += $row['application_count'];
											
											$boy_res_cnt += $row['boy_res_count'];
											$girl_res_cnt += $row['girl_res_count'];
											$res_cnt += $row['res_count'];
										  
										  ?>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									//}//if 
								  ?>  
                                      
                                    <tr>
                                      <th width="70px;"></th>
                                     
                                     
                                      <th>Total</th>
                                      <th><?php echo $boy_app_cnt; ?></th>
                                      <th><?php echo $girl_app_cnt; ?></th>
                                      <th><?php echo $app_cnt; ?></th>
                                      <th><?php echo $boy_res_cnt; ?></th>
                                      <th><?php echo $girl_res_cnt; ?></th>
              						  <th><?php echo $res_cnt; ?></th>
                                      
                                    </tr>
                                      
                                      
                                    
                                  </tbody>
                                </table>
                                
                                      
                              </div><?php */?>
                              
                              
                              
                            </div>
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



<!-- Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <input type="hidden" id="t_type" name="t_type" value="" />    
    <div class="modal-dialog">
        <div class="modal-content" id="panel_mobile">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title" id="myModalLabel">Enter Password</h4>
            </div>
            <div class="modal-body">
              <input type="password" id="password" name="password" placeholder="" />    
             
            </div>
            <div class="modal-footer">
                <button type="button" id="send" class="btn btn-primary">Submit</button>
            </div>
        </div>
        
        
    </div>
</div>



<?php 
get_index_footer();
?>