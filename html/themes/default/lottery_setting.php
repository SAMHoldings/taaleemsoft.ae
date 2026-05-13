<?php
get_index_header();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add' && $action_type !=='edit' && $action_type !=='link'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.$adminPath.'/index'.'');
	exit();	
}
?>
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	
	 $(document).on('change', '.order_row input', function() {
			var inp_id = $(this).attr('id');
			var res = inp_id.split("_");
			var inp_type = res[0];
			var inp_row = res[1];
			var total_expense = 0;
			var s_charge = 0;
			 /*if($('#totalexpense_'+inp_row).val() != '')
			 {
				 total_expense = parseFloat($('#totalexpense_'+inp_row).val());
			 }*/
			 if($('#scharge_'+inp_row).val() != '')
			 {
				 s_charge = parseFloat($('#scharge_'+inp_row).val());
			 }
			 var total_amt = total_expense + s_charge;
			 $('#rowtotalamount_'+inp_row).val(total_amt);
			 
			 /*cal_total();*/
      });
	  
	  $(document).on('change', '.input_fields_wrap input', function() {
			var inp_id = $(this).attr('id');
			var res = inp_id.split("_");
			var inp_type = res[0];
			var inp_row = res[1];
			 var qty = 0;
			 var rate = 0;
			 if($('#qty_'+inp_row).val() != '')
			 {
				 qty = parseFloat($('#qty_'+inp_row).val());
			 }
			 if($('#rate_'+inp_row).val() != '')
			 {
				 rate = parseFloat($('#rate_'+inp_row).val());
			 }
			 var total_amt = qty * rate;
			 $('#amount_'+inp_row).val(total_amt);
			 
			 cal_total_amt();
      });
	
	var max_fields      = 50; //maximum input boxes allowed
    var wrapper         = $(".input_fields_wrap"); //Fields wrapper
    var add_button      = $(".add_field_button"); //Add button ID
    
    var x = 1; //initlal text box count
	var inpid=1;
    $(add_button).click(function(e){ //on add input button click
        e.preventDefault();
        if(x < max_fields){ //max input box allowed
            x++; //text box increment
			inpid++;
            $(wrapper).append('<div class="form-group"><div class="col-sm-3">'+
                          '<input type="text" class="form-control" name="description['+inpid+']" id="description'+inpid+'" >'+
                      '</div>'+
                      '<div class="col-sm-2">'+
                          '<input type="text" class="form-control" name="qty_'+inpid+'" id="qty_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-sm-2">'+
                          '<input type="text" class="form-control" name="rate_'+inpid+'" id="rate_'+inpid+'">'+
                      '</div>'+
                      '<div class="col-sm-2">'+
                          '<input type="text" class="form-control rowamount" name="amount_'+inpid+'" id="amount_'+inpid+'">'+
                      '</div>'+
					  '<a style="color:#f00;" href="#" class="remove_field">Remove</a></div></div>'); //add input box
        }
    });
    
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('div').remove(); x--;
    });  
	
});

function cal_seats()
{
	var row_total=0;
	  $('.order_row').find('.rowtotal').each(function () {
		var combat = $(this).val();
		if (!isNaN(combat) && combat.length !== 0) {
			row_total += parseFloat(combat);
		}
	 });
	
	var total_seats =  parseFloat($('#total_seats').val());
	
	var ts_seats_p =  parseFloat($('#ts_seats_p').val());
	var bpl_seats_p =  parseFloat($('#bpl_seats_p').val());
	var st_seats_p =  parseFloat($('#st_seats_p').val());
	var sibling_seats_p =  parseFloat($('#sibling_seats_p').val());
	var management_seats_p =  parseFloat($('#management_seats_p').val());
	var general_b_seats_p =  parseFloat($('#general_b_seats_p').val());
	var general_g_seats_p =  parseFloat($('#general_g_seats_p').val());
   
   var ts_seats = total_seats * ts_seats_p / 100;
   ts_seats = Math.round(ts_seats);
   
   var bpl_seats = total_seats * bpl_seats_p / 100;
   bpl_seats = Math.round(bpl_seats);
   
   var st_seats = total_seats * st_seats_p / 100;
   st_seats = Math.round(st_seats);
   
   var sibling_seats = total_seats * sibling_seats_p / 100;
   sibling_seats = Math.round(sibling_seats);
   
   var management_seats = total_seats * management_seats_p / 100;
   management_seats = Math.round(management_seats);
   
   $('#ts_seats').val(ts_seats);
   $('#bpl_seats').val(bpl_seats);
   $('#st_seats').val(st_seats);
   $('#sibling_seats').val(sibling_seats);
   $('#management_seats').val(management_seats);
   
   var booked_seats = ts_seats + bpl_seats + st_seats + sibling_seats + management_seats;
   
   var left_seats = total_seats - booked_seats;
   
   var general_b_seats = left_seats * general_b_seats_p / 100;
   general_b_seats = Math.round(general_b_seats);
   
   var general_g_seats = left_seats - general_b_seats;
   
   var general_g_seats_p = 100 - general_b_seats_p;
   
   $('#general_b_seats').val(general_b_seats);
   
   $('#general_g_seats_p').val(general_g_seats_p);
   $('#general_g_seats').val(general_g_seats);
}


</script>
<style>
.gradeX a{
	padding:0px 0px;
	width:40px;
	}
</style>
<style>
@media
	only screen and (max-width: 760px),
	(min-device-width: 768px) and (max-device-width: 1024px)  {

		
		label{
			float:left;
			}
		.dataTables_filter{
			float:left;
			margin-left: 0px;
    		margin-top: 16px;
			border-radius:0px;
			}
		.dataTables_length{
			float:none;
			display:inline-block;
			text-align:center;
			width:100%;
			margin:0px;
			margin-top:10px;
			margin-bottom:40px;
			}
		.dataTables_length label{
			float:none !important;
			padding-right:0px;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter{
			position:absolute;
			top:66px !important;
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
		.dataTables_filter label{
			width:100%;
			float:none;
			display:inline-block;
			text-align:center;
			}
	}
@media
	only screen and (max-width:767px){
			#header h1{
				float:left;
				padding-left:10px;
				margin:0;
				width:200px;
				left:5px;
				}
			#user-nav{
				position:absolute;
				right:1%;
				top:8px;
				width:100px;
				left:auto;
				background:none;
				}
			#user-nav > ul{
				margin:0;
				margin-left:0 !important;
				background:none;
				float:right !important;
				}
			#user-nav > ul > li{
				border:1px solid #2e363f;
				border-left:1px solid #2e363f;
				border-right:1px solid #2e363f;
				float:right;
				}
			#user-nav > ul > li > a {
				padding: 2px 0px;
				display: block;
				font-size: 11px;
				width: 40px;
				text-align: center;
}
			.dataTables_filter input{
				width:150px;
				}
			#sidebar{
				top:38.8px;
				}
			
	}
@media (max-width: 480px){
#sidebar {
    top: -30px;
}
.dataTables_length label{
	float:left;
	}

#user-nav > ul >{
	margin:0;
	margin-left:0 !important;
	background:none !important;
	float:right;
	}
.dataTables_filter{
	position:absolute;
	top:0;
	}
}
</style>
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Lottery Settings</h1>
  </div>
               <?php if($action_type == 'view') { ?>            
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>Class</h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'std?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Name</th>
                                      
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_std();
									 while($row = mysqli_fetch_array($getstd)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['name']; ?></td>
                                      
                                      <td width="100px;"><a href="<?php echo WB_URL.'std?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageStd/Delete_Std/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
                                    </tr>
                                  <?php
								     $cnt++;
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
            
            <?php if($action_type == 'add') { 
                
			get_lottery_setting_details('16');
			?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Lottery Settings</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageLotterySetting/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Update_Setting">
                              
                              <div class="control-group">
                                <label class="control-label">Academic Year</label>
                                <div class="controls">
                                      <select name="finyear" id="finyear" required style="width:220px;">
                                        <?php
                                        $cnt_f=1;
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
                                </div>
                              </div>
                              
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
                                <label class="control-label">Total No. of Seats</label>
                                <div class="controls">
                                  <input type="text" name="total_seats" id="total_seats" value="<?php echo $l_total_seats; ?>" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">BPL</label>
                                <div class="controls">
                                  <input type="text" style="width:40px;" onkeyup="cal_seats()" value="<?php echo $l_bpl_seats_p; ?>" name="bpl_seats_p" id="bpl_seats_p" required>% &nbsp; <input type="text" name="bpl_seats" value="<?php echo $l_bpl_seats; ?>" id="bpl_seats" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">ST/SC</label>
                                <div class="controls">
                                  <input type="text" style="width:40px;" onkeyup="cal_seats()" value="<?php echo $l_st_seats_p; ?>" name="st_seats_p" id="st_seats_p" required>% &nbsp; <input type="text" name="st_seats" value="<?php echo $l_st_seats; ?>" id="st_seats" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">TATA STEEL</label>
                                <div class="controls">
                                  <input type="text" style="width:40px;" onkeyup="cal_seats()" value="<?php echo $l_tatasteel_seats_p; ?>" name="ts_seats_p" id="ts_seats_p" required>% &nbsp; <input type="text" name="ts_seats" value="<?php echo $l_tatasteel_seats; ?>" id="ts_seats" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Transfer case</label>
                                <div class="controls">
                                  <input type="text" style="width:40px;" value="<?php echo $l_sibling_seats_p; ?>" onkeyup="cal_seats()" name="sibling_seats_p" id="sibling_seats_p" required>% &nbsp; <input type="text" name="sibling_seats" value="<?php echo $l_sibling_seats; ?>" id="sibling_seats" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Army/Police services</label>
                                <div class="controls">
                                   <input type="text" style="width:40px;" value="<?php echo $l_management_seats_p; ?>" onkeyup="cal_seats()" name="management_seats_p" id="management_seats_p" required>% &nbsp; <input type="text" name="management_seats" value="<?php echo $l_management_seats; ?>" id="management_seats" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">GENERAL (BOY)</label>
                                <div class="controls">
                                  <input type="text" style="width:40px;" value="<?php echo $l_general_b_seats_p; ?>" onkeyup="cal_seats()" name="general_b_seats_p" id="general_b_seats_p" required>% &nbsp; <input type="text" name="general_b_seats" value="<?php echo $l_general_b_seats; ?>" id="general_b_seats" required>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">GENERAL (GIRL)</label>
                                <div class="controls">
                                  <input type="text" style="width:40px;" onkeyup="cal_seats()" value="<?php echo $l_general_g_seats_p; ?>" name="general_g_seats_p" id="general_g_seats_p" required>% &nbsp; <input type="text" name="general_g_seats" value="<?php echo $l_general_g_seats; ?>" id="general_g_seats" required>
                                </div>
                              </div>
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Save" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
                
                
                <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Reset Lottery Results</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageLotterySetting/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Reset_Lottery">
                              
                              <div class="control-group">
                                <label class="control-label">Academic Year</label>
                                <div class="controls">
                                      <select name="finyear" id="finyear" required style="width:220px;">
                                        <?php
                                        $cnt_f=1;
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
                                </div>
                              </div>
                              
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
                              
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Reset" class="btn btn-success">
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
    
  				</div> 
              
          <?php } ?>
          
          <?php if($action_type == 'edit') {
			  $tid = $_REQUEST['edit'];
			  get_std_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Class</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageStd/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Std">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="old_name" value="<?php echo $std_name; ?>">
                            
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" required value="<?php echo $std_name; ?>">
                                </div>
                              </div>
                              
                              
                              <div class="form-actions">
                                <input type="submit" value="Update" class="btn btn-success">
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