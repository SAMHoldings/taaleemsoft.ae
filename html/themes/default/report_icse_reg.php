<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view'){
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
    padding-top: 40px; /* Location of the box */
    left: 0;
	margin-left:0px !important;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}
.modal {
    z-index: 99 !important;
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

.modal-content-view {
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

/* The Close Button */
.closeform {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
	cursor:pointer;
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
	
	$("#print_all").click(function() {
		 
		  var finyear = $('#finyear').val();
		 
          var url  = '<?php echo WB_URL.'print_icse_reg' ?>';

		 var UrlToPass = url+'?q=preview&finyear='+finyear+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	 
	 $("#print_cert").click(function() {
		 
		  var finyear = $('#finyear').val();
		 
          var url  = '<?php echo WB_URL.'print_icse_reg_doc' ?>';

		 var UrlToPass = url+'?q=preview&finyear='+finyear+'&print=print';
		 window.open(UrlToPass, '_blank');
     });
	
});
</script>

<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>ICSE Registration Report</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>ICSE Registration Report</h5>
                                
                              </div>
                              
                              <div class="widget-content nopadding">
                                     <div class="row-fluid">
                                      <div class="span12">
                              <?php
							         get_fin_year();
									 $s_finyear = $fin_year;
							         $search = ''; $std_id = ''; $section_id = ''; $admission_no = '';
									if(isset($_GET['search']))
									{
										$search = 'search';
										
										
										
										if(isset($_GET['admission_no']))
										{
											$admission_no = $_GET['admission_no'];
										}
										if(isset($_GET['finyear']))
										{
											$s_finyear = $_GET['finyear'];
										}
									}
							  ?>
                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_icse_reg' ?>">
                                            <input type="hidden" name="q" value="view" />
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
                                                 <span>Admission No. : </span>
                                                <input type="text" name="admission_no"  style="margin-bottom: 0px;" value="<?php echo $admission_no; ?>" />
                                              </div>  
                                              
                                              <div class="frm-lefts">
                                                <input type="submit" name="search" value="Search" class="btn btn-success">
                                              </div>
                                              
                                              
                                              <div class="frm-lefts">
                                                 <button class="btn btn-warning" id="print_all" type="button">Print All</button>
                                              </div>   
                                              
                                              <div class="frm-lefts">
                                                 <button class="btn btn-warning" id="print_cert" type="button">Print Certificate</button>
                                              </div> 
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
                                      
                                      <th>Section</th>
                                      <th>Admission No.</th>
                                      
                                      <th>Candidate's Name</th>
                                      <th>DOB</th>
                                      <th>Mother's Name</th>
                                      <th>Father's Name</th>
                                      
                                    
                                      <th width="100px;">Print</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  $total_due_amt= 0;
								  
								     $cnt = 1;
									//if(isset($_GET['search']))
									//{ 
								     get_icse_reg($s_finyear,  $admission_no);
									
									 while($row = mysqli_fetch_array($geticsereg)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                     
                                          <td><?php echo $row['section_name']; ?></td>
                                          <td><?php echo $row['admission_no']; ?></td>
                                          <td><?php echo $row['candidate_name']; ?></td>
                                          <td><?php echo date('d-m-Y', strtotime($row['dob'])); ?></td>
                                          <td><?php echo $row['mother_name']; ?></td>
                                          <td><?php echo $row['father_name']; ?></td>
                                          
                                          <td><a target="_blank" class="btn btn-success btn-mini" href="<?php echo WB_URL.'print_icse_reg?q=preview&finyear='.$s_finyear.'&req='.urlencode(base64_encode($row['id'])); ?>">Print</a></td>
                                          
                                      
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


<div id="myModal" class="modal">

  <!-- Modal content -->
  <div class="modal-content" id="modal-content">
    <span class="closeform">&times;</span>
    
       <div class="container-fluid" id="TCDetails">
                    
    
  	  </div>
     
  </div>

</div>

<?php 
get_index_footer();
?>