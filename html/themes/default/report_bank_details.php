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
    <h1>Bank Details</h1>
  </div>
             
              <?php if($action_type == 'view') { 
			  
			  ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Bank Details</h5>
                                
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
                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'report_bank_details' ?>">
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
                                      
                                      
                                      <th>Admission No.</th>
                                      <th>Student's Name</th>
                                      
                                      <th>A/C Holder Name</th>
                                      <th>A/C No.</th>
                                      <th>Bank Name</th>
                                      <th>Branch Name</th>
                                      <th>IFSC</th>
                                      
                                    
                                      <th width="100px;">Document</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								  $total_due_amt= 0;
								  
								     $cnt = 1;
									//if(isset($_GET['search']))
									//{ 
								     get_student_bank_report($s_finyear,  $admission_no);
									
									 while($row = mysqli_fetch_array($getsbankdetailsreport)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                     
                                          <td><?php echo $row['admission_no']; ?></td>
                                          <td><?php echo $row['student_name']; ?></td>
                                          <td><?php echo $row['account_holder_name']; ?></td>
                                          <td><?php echo $row['account_no']; ?></td>
                                          <td><?php echo $row['bank_name']; ?></td>
                                          <td><?php echo $row['branch_name']; ?></td>
                                          <td><?php echo $row['ifsc_code']; ?></td>
                                          
                                          <td>
                                          <?php if(!empty($row['image'])) { ?>
                                          <img src="<?php echo WB_UPLOAD_PICS_URL.''.$row['image']; ?>" style="width:120px" />
                                          <a target="_blank" class="btn btn-success btn-mini" href="<?php echo WB_UPLOAD_PICS_URL.''.$row['image']; ?>">View</a>
                                          <?php
										  }
										  ?>
                                          </td>
                                          
                                      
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