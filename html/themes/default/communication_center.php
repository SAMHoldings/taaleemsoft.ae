<?php
get_super_header_1();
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
?>
<style>
#div_receiver
{
    display:none;
}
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

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {

	 $(".rcv_grp").click(function() {
	     
	    var chkd_val = $('input[name="rcv_grp"]:checked').val();
	    var s_type = $('#send_to').val();
	    var branch = $('#branch').val();
	    if(chkd_val=="I")
	    {
	        $('#div_receiver').show();
	        get_sender_list(s_type, branch);
	    }
    	else
    	{
    	    $('#div_receiver').hide();
	        $('#receiver').html('');
    	}
		
     });
     
     $("#send_to").change(function() {
	     
	    var chkd_val = $('input[name="rcv_grp"]:checked').val();
	    var s_type = $('#send_to').val();
	    var branch = $('#branch').val();
	
		if(chkd_val=="I")
	    {
	        $('#div_receiver').show();
	        get_sender_list(s_type, branch);
	    }
    	else
    	{
    	    $('#div_receiver').hide();
	        $('#receiver').html('');
    	}
     });
	 
     $('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
		
});

function get_sender_list(s_type, branch)
{
    	var UrlToPass = 'action=get_teacher_staff_list&s_type='+s_type+'&branch='+branch;
		$.ajax({ 
		type : 'POST',
		data : UrlToPass,
		url  : '<?php echo WB_URL.'users/find_n/' ?>',
		success: function(responseText){ 
				$('#receiver').html(responseText);
		}
		});
}
</script>
<div id="content">
  <div id="content-header">
    <div id="breadcrumb"> <a href="<?php echo WB_URL.'dashboard'; ?>" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
    <h1>Communication Center
    
    
    </h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
                    
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>View</h5>
                                
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'communication_center?q=add' ?>" class="btn btn-warning">Send New Message</a>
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
							        $search = ''; $from_date = date('d-m-Y'); $to_date = date('d-m-Y'); $branch = 'ALL'; $send_to = 'ALL';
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
										
										if(isset($_GET['branch']))
										{
											$branch = $_GET['branch'];
										}
										
										if(isset($_GET['send_to']))
										{
											$send_to = $_GET['send_to'];
										}
									
									}
							  ?>

                                      <form name="filter_from" method="get" action="<?php echo WB_URL.'communication_center' ?>">
                                        <input type="hidden" name="q" value="view" />
                                            
                                          <div class="frm-lefts">
                                            <span style="vertical-align:super;"> Date : </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $from_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $from_date; ?>" class="datepicker span5" name="from_date" required>
                                            <span style="vertical-align:super;"> To </span>
                                            <input type="text" style="width:120px;"  data-date="<?php echo $to_date; ?>" data-date-format="dd-mm-yyyy" value="<?php echo $to_date; ?>" class="datepicker span5" name="to_date" required>
                                        
                                           
                                            </div>
                                            
                                            <div class="frm-lefts">
                                            
                                               <span> Branch : </span>
                                                <select name="branch" id="branch" required style="width:140px;">
													<option value="ALL" <?php if($branch == "ALL") { echo 'selected'; } ?>>ALL</option>
                                                     <option value="K" <?php if($branch == "K") { echo 'selected'; } ?>>KADMA</option>
                                                     <option value="M" <?php if($branch == "M") { echo 'selected'; } ?>>MANGO</option>
                                                     <option value="G" <?php if($branch == "G") { echo 'selected'; } ?>>GAMHARIA</option>
                                                </select>
                                              </div>
                                              
                                              
                                              <div class="frm-lefts">
                                            
                                               <span> Send To : </span>
                                                <select name="send_to" id="send_to" required style="width:140px;">
													 <option value="ALL" <?php if($send_to == "ALL") { echo 'selected'; } ?>>ALL</option>
                                                     <option value="T" <?php if($send_to == "T") { echo 'selected'; } ?>>TEACHER</option>
                                                     <option value="S" <?php if($send_to == "S") { echo 'selected'; } ?>>STAFF</option>
                                                </select>
                                              </div>
                                              
                                           
                                            <input type="submit" name="search" value="Show" class="btn btn-success">
                                            
                                      </form>      
                                            <br/>   
                                               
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
                                      <th  width="160px;">Date</th>
                                      <th  width="110px;">Branch</th>
                                      <th  width="160px;">Sent To</th>
                                      <th>Message</th>
                                      <th  width="90px;">File</th>
                                     
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_comm_center_view_a($from_date, $to_date, $branch, $send_to);
									 while($row = mysqli_fetch_array($getcommcenterview)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo date('d-m-Y H:i:s', strtotime($row['tr_date'])); ?></td>
                                      <td><?php 
                                      
                                          if($row['branch'] == 'K')
                                          {
                                              echo 'KADMA';
                                          }
                                          else if($row['branch'] == 'M')
                                          {
                                              echo 'MANGO';
                                          }
                                          else if($row['branch'] == 'G')
                                          {
                                              echo 'GAMHARIA';
                                          }
                                          else if($row['branch'] == 'ALL')
                                          {
                                              echo 'ALL';
                                          }
                                      ?></td>
                                      <td><?php
                                      if($row['receiver'] != 'A')
                                      {
                                          if($row['send_to'] == 'T')
                                          {
                                              echo $row['t_name'];
                                          }
                                          else if($row['send_to'] == 'S')
                                          {
                                              echo $row['s_name'];
                                          }
                                      }
                                      else
                                      {
                                         if($row['send_to'] == 'T')
                                          {
                                              echo 'Teacher';
                                          }
                                          else if($row['send_to'] == 'S')
                                          {
                                               echo 'Staff';
                                          }
                                      }
                                      
                                      ?></td>
                                      <td><?php echo $row['message']; ?></td>
                                      <td><center><?php if(!empty($row['section_name'])) { echo '<a target="_blank" hred="'.WB_IMAGE_PATH.'comm/'.$row["images"].'">View File</a>'; } ?></td>
                                      
                                      <td width="100px;"><a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageCommunicationCenter/Delete_D/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
             
            
            <?php if($action_type == 'add') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5></h5>
                            <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'communication_center?q=view' ?>" class="btn btn-warning">View</a>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageCommunicationCenter/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_D">
                            
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span6">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Branch <span class="red">*</span></label>
                                          <select name="branch" id="branch" style="width:220px;">
                                             <option value="ALL">ALL</option>
                                             <option value="K">KADMA</option>
                                             <option value="M">MANGO</option>
                                             <option value="G">GAMHARIA</option>
                                        </select>
                                     </div>
                                     <div class="span6" style="margin-left:0px;">
                                         
                                         &nbsp;
                                     </div>   
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;">Send To <span class="red">*</span></label>
                                          <select name="send_to" id="send_to" style="width:220px;">
                                             <option value="T">TEACHER</option>
                                             <option value="S">STAFF</option>
                                          </select> 
                                     </div>
                              </div>
                              
                               <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;">&nbsp;</label>
                                         
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;"></label>
                                          <div class="controls">
                                            <label>
                                              <input type="radio" class="rcv_grp" name="rcv_grp" value="A" checked="checked" />
                                              All
                                            </label>
                                            <label>
                                              
                                            <input type="radio" class="rcv_grp" name="rcv_grp" value="I"  />
                                              Individual
                                            </label>
                                          </div>    
                                     </div>
                              </div>
                              
                              
                               <div class="controls controls-row" style="margin-left:0px;" id="div_receiver">
                                      <div class="span12">
                                          <label class="control-label" style="padding-top:5px; margin-right:10px;">&nbsp;</label>
                                           <select name="receiver" id="receiver" style="width:220px;">
                                             <option value="">Select One</option>
                                            
                                          </select>  
                                       
                                     </div>
                                  
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Message <span class="red">*</span></label>
                                          <textarea class="span6" name="message"></textarea>
                                     </div>
                              </div>
                              
                              <div class="controls controls-row" style="margin-left:0px;">
                                      <div class="span12">
                                      	<label class="control-label" style="padding-top:5px; margin-right:10px;">Upload File</label>
                                        <input type="file" class="span6" name="images" id="images" />
                                     </div>
                                     
                              </div>
                            
                             
                              <div class="form-actions">
                                <input type="submit" value="Submit" class="btn btn-success">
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
			  get_caste_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Caste</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageCaste/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_Caste">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="old_name" value="<?php echo $caste_name; ?>">
                            
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" required value="<?php echo $caste_name; ?>">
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
get_super_footer();
?>