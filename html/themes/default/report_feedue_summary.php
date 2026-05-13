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

<style>
.header_row .sign:after{
  content:"+";
  display:inline-block;      
}
.header_row.expand .sign:after{
  content:"-";
}

.section_content {
	display: none;
	padding : 5px;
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
	     
		 
	$(".header_row").click(function () {
		
		$header = $(this);
		//getting the next element
		//$content = $header.next();
		//$header = $('#sectiondata');
		//open up the content needed - toggle the slide- if visible, slide up, if not slidedown.
		$(this).toggleClass('expand').nextUntil('tr.header_row').slideToggle(500, function () {

		});
	
	});	
	
	$(document).on('click', '.close', function() {
			$('#myModal').hide();
	});
	
	
});


function open_std_popup(fin_year, std_id, filter_type)
	{
		
		var divResult = $('#modal-content'); 
		divResult.html('Working on it...');
		
			var UrlToPass = 'action=get_received_fee_std_wise&fin_year='+fin_year+'&std_id='+std_id+'&filter_type='+filter_type;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
			
	   $('#myModal').show();
	}
</script>
 

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Due Summary</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                              <h5>Due Summary</h5>
                                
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
							         get_fin_year();
									 $s_finyear = $fin_year;
									 $std_id = '';
							         $search = ''; 
							          $from_date = date('d-m-Y');
									 $to_date = date('d-m-Y');
									if(isset($_GET['search']))
									{
										$search = 'search';
										if(isset($_GET['from_date']))
										{
											$from_date = $_GET['from_date'];
										}
										if(isset($_GET['to_date']))
										{
											$to_date = $_GET['to_date'];
										}
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
										
										if(isset($_GET['std']))
										{
											$std_id = $_GET['std'];
										}
									}
							  ?>
                                          
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'report_feedue_summary' ?>">
                                            <input type="hidden" name="q" value="view" />
                                               
                                              <!--  <div class="frm-lefts">-->
                                            
                                              <!-- <span> From Date : </span>-->
                                              <!--     <input type="text"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span9" name="from_date" required>-->
                                              <!--</div>-->
                                              
                                              <!--<div class="frm-lefts">-->
                                              <!--  <span> To Date : </span>-->
                                              <!--     <input type="text"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span9" name="to_date" required>-->
                                              <!-- </div>-->
                                                  
                                               <div class="frm-lefts">
                                            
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
                                              Class : 
                                                <select name="std" id="std" required style="width:220px; margin-bottom:0px;">
                                                   <option value="All">--- All ---</option>
													<?php
                                                      get_std();
                                                      while($row_std = mysqli_fetch_array($getstd)) {
                                                    ?>
                                                     <option value="<?php echo $row_std['id'] ?>" <?php if($row_std['id'] == $std_id) { echo 'selected="selected"'; } ?> ><?php echo $row_std['name'] ?></option>
                                                     <?php } ?>
                                                </select>
                                               </div>
                                             
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                                
                                          </form>      
                                            <br/>   
                                               
                                          </div>
                                        </div>
                                      </div>
                                      
                                    </div>
                              </div>
                              
                              <div class="widget-content nopadding">
                                <table class="table table-bordered" style="font-size:15px;">
                                  <thead>
                                    <tr>
                                      <th width="30px;"></th>
                                      <th width="70px;">Sl. No.</th>
                                      
                                      <th>Class</th>
                                      <th>Total Students</th>
                                      
                                      <th>Paid Amount</th>
                                      <th>Due Amount</th>
                                      
                                      <th>Paid</th>
                                     
                                      <th>Due</th>
                                      
                                      
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  if(isset($_GET['search'])) {
								     $cnt = 1;
									 
									  $total_received_amt = 0;
									  $total_student = 0;
									  $total_paid = 0;
									  $total_due = 0;
									  $total_partial = 0;  
									  
									  $total_paid_amt = 0;
									  $total_due_amt = 0;
								     get_fee_received_std_wise($s_finyear, $std_id, $from_date, $to_date);
									
									//echo $getfeereceived_details;
									 while($row = mysqli_fetch_array($getfeereceived_stdwise)) {
								  ?>
                                  
                                    <tr class="gradeX header_row">
                                      <td width="30px;" style="font-size::24px; font-weight:bold;"><a class="sign" href="javascipt:void(0);"></a></td>
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      
                                      <td><?php echo $row['name']; ?></td>
                                      <td><?php echo $row['total_cnt']; ?></td>
                                      <td><?php echo $row['rcv_amt']; ?></td>
                                      <td><?php echo $row['bal_amt']; ?></td>
                                      <td style="background:#21ff21; cursor:pointer" class="openpopup" href="javascript:void(0)" onclick="open_std_popup(<?php echo $s_finyear; ?>, <?php echo $row['id']; ?>, 'paid')"><?php echo $row['paid_cnt']; ?> </td>

                                      <td style="background:#ff0c0c; color: #fff; cursor:pointer" class="openpopup" href="javascript:void(0)" onclick="open_std_popup(<?php echo $s_finyear; ?>, <?php echo $row['id']; ?>, 'unpaid')"><?php echo $row['due_cnt']; ?></td>
                                      
                                    </tr>
                                    
                                    <tr class="section_content">
                                        <td></td>
                                        
                                        <td colspan="6">
                                            <table width="100%" class="table table-bordered" style="font-size:16px;">
                                                <tr>
                                                     <th width="60px;">Sl. No.</th>
                                                     <th>Section</th>
                                                     <th>Total Students</th>
                                                     
                                                     <th>Paid Amount</th>
                                                     <th>Due Amount</th>
                                                     
                                                     <th>Paid</th>
                                                     <th>Due</th>
                                                    
                                                </tr>
                                                
                                                <?php
												$s_cntr = 1;
												get_fee_received_section_wise($fin_year, $row['id']);
												//echo $getfeereceived_details_section_wise;
												 while($row_sec = mysqli_fetch_array($getfeereceived_details_section_wise)) {
											    ?>		 
                                                <tr>
                                                      <td width="60px;"><?php echo $s_cntr; ?>.</td>
                                                      <td><?php echo $row_sec['name']; ?></a></td>
                                                      <td><a href="javascript:void(0)" style="color:#00F"><?php echo $row_sec['total_cnt']; ?></a></td>
                                                      
                                                      <td><?php echo $row_sec['rcv_amt']; ?></td>
                                                      <td><?php echo $row_sec['bal_amt']; ?></td>
                                                      
                                                      <td style="background:#21ff21"><a href="javascript:void(0)" style="color:#00F"><?php echo $row_sec['paid_cnt']; ?></a> </td>
                                               
                                                      <td style="background:#ff0c0c; color: #fff;"><a href="javascript:void(0)" style="color:#00F"><?php echo $row_sec['due_cnt']; ?></a></td>
                                                    
                                                </tr>
                                                <?php $s_cntr++; } ?>
                                            </table>
                                        </td>
                                    </tr>
                                  <?php
								     $total_student += $row['total_cnt'];
									 $total_paid += $row['paid_cnt'];
									 $total_due += $row['due_cnt'];
									 
									 $total_paid_amt += $row['rcv_amt'];
									 $total_due_amt += $row['bal_amt'];
								
								     
								     $cnt++;
									 }
								  
								  ?>  
                                  
                                  <tr class="gradeY">
                                  <td width="30px;"></td>
                                      <td width="70px;"></td>
                                      
                                      <td><b>Total : </b></td>
                                      <td><b><?php echo $total_student; ?></td>
                                      <td><b><?php echo $total_paid_amt; ?></td>
                                      <td><b><?php echo $total_due_amt; ?></td>
                                      <td style="background:#21ff21"><b><?php echo $total_paid; ?></td>
                                      <td style="background:#ff0c0c; color: #fff;"><b><?php echo $total_due; ?></td>
                                     
                                     
                                 <?php } // close if get search ?>     
                                      
                                      
                                    </tr>
                                    
                                     <?php
                                       
                                       $next_finyear = $s_finyear+1;
                                       $qry_fy = mysqli_query($conn, "select * from financial_year where finyear = '$next_finyear' ");
                                       $row_fy = mysqli_fetch_array($qry_fy);
                                       if($row_fy) {
                                           
                                           get_fy_fee_summary($next_finyear, $row_fy['start_date'], $row_fy['end_date'], '', '');
                                           
                                           $fy_bal = $total_due_amt - $All_Std_fy_Paid;
                                          
                                    ?>
                                    
                                   
                                    <tr>
                                        <td width="30px;"></td>
                                      <td width="70px;"></td>
                                        <td><b>Fee Received in <?php echo $row_fy['from_to']; ?> :</b></td>
                                        <td></td>
                                        <td><b><?php echo $All_Std_fy_Paid; ?></b></td>
                                        <td><b><?php echo $fy_bal; ?></b></td>
                                        
                                        <td></td>
                                        <td></td>
                                        
                                    </tr>
                                    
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