<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='profile_edit' && $action_type !=='copy_image'){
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


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	 
	 $("#print_adm_reg").click(function() {
		 
		  var finyear = $('#finyear').val();

          var url  = '<?php echo WB_URL.'print_adm_reg' ?>';
          
		 var UrlToPass = url+'?q=view&finyear='+finyear+'&print=print';
		 window.open(UrlToPass, '_blank');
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
	
	$(document).on('click', '.close', function() {
			
			$('#myModal').hide();
	   
	});
		
     $('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
		
});


</script>


<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
    <a style="float: right;" href="<?php echo WB_URL.'student?q=view' ?>"><i class="fa fa-backward"></i>Back</a>
</div>
    <h1>Admission Register</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Admission Register</h5>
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
							         $search = ''; $finyear = $fin_year;
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										if(isset($_GET['finyear']))
										{
											$finyear = $_GET['finyear'];
										}	
									}
							  ?>
                                          
                                          <form name="filter_from" method="get" action="<?php echo WB_URL.'admission_register' ?>">
                                            <div class="frm-lefts">
                                            <input type="hidden" name="q" value="view" />
                                               <span> Session : </span>
                                                <select name="finyear" id="finyear" required style="width:220px;">
													<?php
                                                      get_all_fin_year_desc();
                                                      while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                    ?>
                                                     <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                     <?php } ?>
                                               </select>
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                              </div>
                                              
                                              <div class="frm-lefts">
                                                <input type="button" name="PrintAdmReg" id="print_adm_reg" value="Print Adm Reg." class="btn btn-success">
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
                                      <th style="width:70px; height:90px; ">Adm. No.</th>
                                      <th style="width:80px;">DOA</th>
                                      
                                      <th style="width:180px;">Student's Name</th>
                                      <th style="width:80px;">DOB</th>
                                      <th style="width:210px;">Father's Name / Guardian's Name <br/> Mother's Name</th>
                                      <th style="width:180px;">Address</th>
                                      <th style="width:100px;">School Last Attend</th>
                                      <th style="width:70px;">Admitted To</th>
                                      <th style="width:120px;">TC</th>
                                      <th width="60px;">View</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
									 if(isset($_GET['search']))
									 {
								     
									 get_admission_register($finyear);
									 while($row = mysqli_fetch_array($getadmission_register)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td style="height:80px; vertical-align:text-top;"><?php echo $row['admission_no']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo date('d/m/Y', strtotime($row['doa'])); ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo date('d/m/Y', strtotime($row['dob'])); ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['father_name']; ?><br/><br/><?php echo $row['mother_name']; ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['address']; ?></td>
                                      <td style="vertical-align:text-top;"><?php 
									  if($row['prev_school'] != '')
									  {
										  echo $row['prev_school'];
									  } else {
									     echo '--------------';
									  }
									  ?></td>
                                      <td style="vertical-align:text-top;"><?php echo $row['std_name']; ?></td>
                                      
                                      <?php
									     $tc_no = '';
									    $qry_tc = mysqli_query($conn, "select * from student_tc where student_id = '$row[id]'");
										$row_tc = mysqli_fetch_array($qry_tc);
										if($row_tc)
										{
											 $tc_no = $row_tc['sl_no'];
										}
									  ?>
                                      <td style="vertical-align:text-top;"><?php echo $tc_no; ?></td>
                                      
                                      <td width="60px;"><a style="width:95%" id="<?php echo $row['id']; ?>" href="javascript:void(0);" class="btn btn-primary btn-mini view_details">View</a></td>
                                      
                                      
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