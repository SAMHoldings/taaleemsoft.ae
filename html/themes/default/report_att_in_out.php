<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit'){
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
		
		var divResult = $('#div_teachersearch'); 

		divResult.html('Loading..');
			var UrlToPass = 'action=get_section_rpt&teacher_id='+teacher_id;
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
    })
     
     copy_table();
});

function copy_table()
{
	$('#csvexport').prop('disabled', true);
	var d_table = $('#datatable').html();
    $('#datatable_export').html(d_table);
	$('#csvexport').prop('disabled', false);
}
</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'tdashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Teacher/Staff In/Out Attendance Report</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>In/Out Attendance Details</h5>
                                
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
                               
                                    $f_date = date('d-m-Y'); $t_date = date('d-m-Y'); 
									$from_date = ''; $to_date = '';
							        $search = ''; $teacher_id = ''; $status= ''; $Pstatus= ''; $type= '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
											$f_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
											$t_date = $_GET['to_date'];
										}
										if(isset($_GET['teachersearch']))
										{
											$teacher_id = $_GET['teachersearch'];
										}
										if(isset($_GET['status']))
										{
											$status = $_GET['status'];
										}
										if(isset($_GET['Pstatus']))
										{
											$Pstatus = $_GET['Pstatus'];
										}
										if(isset($_GET['type']))
										{
											$type = $_GET['type'];
										}
									}
							  ?>

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_att_in_out' ?>">
                                        <input type="hidden" name="q" value="view" />
                                            
                                           <div class="frm-lefts">
                                             From : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $f_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $f_date; ?>" class="datepicker span5" name="from_date" required>
                                                To : 
                                                <input type="text" style="width:120px;"  data-date="<?php echo $t_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $t_date; ?>" class="datepicker span5" name="to_date" required>
                                             &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                               <span style="vertical-align:-webkit-baseline-middle;"> Emp : </span>
                                                <select  name="teachersearch" id="teachersearch" required style="width:220px;">
                                                   <option value="All" selected>--- All ---</option>
													<?php
                                                      getTeacher();
                                                      while($row_teacher = mysqli_fetch_array($getteacher)) {
                                                    ?>
                                                     <option value="<?php echo $row_teacher['id'] ?>" <?php if($teacher_id == $row_teacher['id']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                              
                                                    <span style="vertical-align:-webkit-baseline-middle;"> status : </span>
                                                    <select name="status" style="width:220px;">
                                                        <option value="A" <?php if($status == "A") { echo 'selected="selected"'; } ?>>- ACTIVE -</option>
                                                        <option value="L" <?php if($status == "L") { echo 'selected="selected"'; } ?>>- LEFT -</option>
                                                       
                                                    </select>
                                                  
                                                 
                                                     
                                                     <span style="vertical-align:-webkit-baseline-middle;"> Emp. Type : </span>
                                                     <select name="type" id="type" style="width:220px;" required>
                                                           <option value="All" selected>--- All ---</option>
        													<?php
                                                              get_teacher_type("D002");
                                                              while($row_teacher_type = mysqli_fetch_array($getteachertype)) {
                                                            ?>
                                                             <option value="<?php echo $row_teacher_type['cd_subcodes'] ?>"<?php if($type == $row_teacher_type['cd_subcodes']) { echo 'selected="selected"'; } ?>><?php echo $row_teacher_type['cd_desc'] ?></option>
                                                             <?php } ?>
                                                     </select>
                                                  
                                                    <span style="vertical-align:-webkit-baseline-middle;">Attendance Status : </span>
                                                    <select name="Pstatus" style="width:220px;">
                                                        <option value="All" <?php if($Pstatus == "All") { echo 'selected="selected"'; } ?>>--- All ---</option>
                                                        <option value="A" <?php if($Pstatus == "A") { echo 'selected="selected"'; } ?>>- Absent -</option>
                                                        <option value="P" <?php if($Pstatus == "P") { echo 'selected="selected"'; } ?>>- Present -</option>
                                                       
                                                    </select>
                                                  
                                                
                                                </div>  
                                           
                                           
                                            <input type="submit" name="search" value="Search" class="btn btn-success">
                                            <button id="csvexport" style="margin-left:0px; padding-left:5px; padding-right:5px;" class="btn btn-info">Export to Excel</button>
                                      </form>      
                                            <br/>   
                                            
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <input type="hidden" name="fin_year" value="<?php echo $fin_year; ?>" id="fin_year">
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table" id="datatable">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Emp. Name</th>
                                      <th>Date</th>
                                      <th>In Punch</th>
                                      <th>Out Punch</th>
                                      <th>status</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  
								    $cnt = 1;
									if(isset($_GET['search']))
									{ 
								
								     get_biometric_inout_data($fin_year, $from_date, $to_date, $teacher_id, $type , $status ,$Pstatus);
								     //echo $getbiometricinoutdata;
									 while($row = mysqli_fetch_array($getbiometricinoutdata)) {
								  ?>
                                    <tr class="gradeX">
                                      	  <td width="70px;"><center><?php echo $cnt ?></td>
                                          <td><center><?php echo $row['name']; ?></td>
                                          <td><center><?php echo date('d M Y', strtotime($row['att_date'])); ?></td>
                                          <td><center><?php if(strtotime($row['in_time']) > 0) { echo date('d M Y H:i:s', strtotime($row['in_time'])); } ?></td>
                                          <td><center><?php if(strtotime($row['out_time']) > 0) { echo date('d M Y H:i:s', strtotime($row['out_time'])); } ?></td>
                                          <?php
                                          if($row['att_status'] == 'P')
                                          {
                                              echo '<td style="background:#13b413; color:#fff;">';
                                          }
                                          else
                                          {
                                              echo '<td style="background:#f00; color:#fff;">';
                                          }
                                          ?>
                                          <center><?php echo $row['att_status']; ?></td>
                                          
                                          <!--background:#36e60a;-->
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									 
									}//if 
								    ?>
                                    
                                  </tbody>
                                </table>
                                
                                <!-- Hidden Table -->
                                 <table class="table table-bordered data-table1" id="datatable_export" style="display:none;">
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