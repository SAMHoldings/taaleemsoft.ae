<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='item_breakup' && $action_type !=='edit' && $action_type !=='std_rpt'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
get_fin_year();
?>

<style>
.header_row .sign:after{
  content:"+";
  display:inline-block;      
}
.header_row.expand .sign:after{
  content:"-";
}

.frm-lefts {
    width: 230px;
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
	$("#std").change(function() {
		
		
        var std_id = $(this).val();
		
		var divResult = $('#div_section'); 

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
		
		
		$(".print_btn").click(function() {
		 
		  var req = $(this).attr('id');
		  var ref = $('#ref').val();
		  
          var url  = '<?php echo WB_URL.'print_fee_certificate' ?>';

		 var UrlToPass = url+'?q=view&req='+req+'&ref='+ref+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
		
	
});

</script>
 
 
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Fee Certificate</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Fee Certificate</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                                        <div style="border-left:0px;" class="widget-box">
                                          <div class="widget-title"> <span class="icon"> <i class="icon-list"></i> </span>
                                            <h5>Search</h5>
                                          </div>
                                          <div class="widget-content" style="float: left;">
                                          
                               <?php
							         $search = '';
									 $admission_no = '';
									$std_id = ''; $section_id = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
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
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_fee' ?>">
                                           
                                            <input type="hidden" name="q" value="view" />
                                               <div class="frm-lefts">
                                                 Class : 
                                                <select name="std" id="std" required style="width:220px;">
                                                   <option value="None">--- Select One ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                               </div>
                                                <div class="frm-lefts"> 
                                                Section :
                                                <span id="div_section">
                                                <select name="section" style="width:220px;">
                                                  <option value="None">--- Select One ---</option>
                                                  <?php
												  if(!empty($std_id)) { 
                                                      get_std_section($std_id);
                                                      while($row_sec = mysqli_fetch_array($getstdsection)) {
                                                    ?>
                                                     <option value="<?php echo $row_sec['id'] ?>" <?php if($row_sec['id'] == $section_id) { echo 'selected="selected"'; } ?> ><?php echo $row_sec['name'] ?></option>
                                                     <?php } } ?>
                                                </select>
                                                </span>
                                               </div> 
                                                
                                                <div class="frm-lefts">
                                                 <span>  Admission No. :</span>
                                                <input type="text" name="admission_no"  class="span9" style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                                </div>
                                                
                                                <div class="frm-lefts">
                                                 <select name="ref" id="ref">
                                                    <option value="F">Father</option>
                                                    <option value="M">Mother</option>
                                                 </select>
                                                </div>
                                                
                                                <div class="frm-lefts" style="margin-top:20px">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                <button id="csv" style="margin-left:10px;" class="btn btn-info">Export</button>
                                                </div>
                                                <div class="frm-lefts">
                                                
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
                                      <th>Admission No.</th>
                                      <th>Student Name</th>
                                      <th>Total Fee</th>
                                      <th>Paid Fee</th>
                                      <th>Balance</th>
                                      
                                      <th width="50px;">Certificate</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									  $toal_received_amt = 0;
									if(isset($_GET['search'])) {
									 get_accumulate_fee_report($fin_year, $std_id, $section_id, $admission_no);
									 while($row = mysqli_fetch_array($getaccumulatefeereport)) {
									
									   $toal_received_amt += $row['paid_amt'];
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                     
                                      <td><?php echo $row['std_name']; ?></td>
                                      <td><?php echo $row['section_name']; ?></td>
                                      <td><?php echo $row['admission_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      
                                      <td><?php echo $row['total_amt']; ?></td>
                                      <td><?php echo $row['paid_amt']; ?></td>
                                      <td><?php echo $row['balance_amt']; ?></td>
                                      
                                      <td width="50px;">
                                      <a id="<?php echo $row['s_id']; ?>" href="javascript:void(0)" class="btn btn-warning btn-mini print_btn">Print</a> </td>
                                    </tr>
                                  <?php
								     $cnt++;
									 }
									}
								  ?>  
                                    
                                  </tbody>
                                </table>
                                
                                     <div class="widget-content">
                                        <b>
                                        Total Received Amt : 
                                        <input type="text" class="span2" name="total_rcvd_amt" readonly="readonly" style="margin-bottom: 0px;" value="<?php echo $toal_received_amt; ?>" />
                                        </b>    
                                     </div>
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