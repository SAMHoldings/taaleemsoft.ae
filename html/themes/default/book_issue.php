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
?>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script type="text/javascript">
$(document).ready(function(){
	  
	  $("#admission_no").keyup(function() {
        var admission_no = $(this).val();
		var fin_year = $('#fin_year').val();
		if(admission_no.length>=5)
		{
		    var divResult = $('#div_issue_dtls'); 
		
			var UrlToPass = 'action=get_issue_student_details&admission_no='+admission_no;
			$.ajax({ 
			type : 'POST',
			data : UrlToPass,
			url  : '<?php echo WB_URL.'users/find_library/' ?>',
			success: function(responseText){ 
					divResult.html(responseText);
			}
			});
		}
     });
	  
	  $(document).on('keyup', '.input_fields_wrap input', function() {
			var inp_id = $(this).attr('id');
			var res = inp_id.split("_");
			var inp_type = res[0];
			var inp_row = res[1];
			var book_id = $('#bookid_'+inp_row).val();

			if(book_id.length>=5)
			{  
				var UrlToPass = 'action=get_book_details&book_id='+book_id;
				$.ajax({ 
				type : 'POST',
				data : UrlToPass,
				cache: false,
				url  : '<?php echo WB_URL.'users/find_library/' ?>',
				success: function(data){  
					var data = $.parseJSON(data);	
					$.each(data, function(k,v) 
					{
						  if(k=='success')  
						  {	
							 var arr = v.split("|");
				
							$('#title_'+inp_row).val(arr[0]);
							$('#author_'+inp_row).val(arr[1]);
							$('#price_'+inp_row).val(arr[2]);
						  }
						  else
						  {
							  alert('Book not available.');
						  }
					});
				}
				});
			}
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
            $(wrapper).append('<div class="control-group"><div class="span2">'+
                          '<input type="text" required class="form-control span11" name="bookid['+inpid+']" id="bookid_'+inpid+'" >'+
                      '</div>'+
                      '<div class="span4">'+
                          '<input type="text" required readonly class="form-control span11" name="title_'+inpid+'" id="title_'+inpid+'">'+
                      '</div>'+
                      '<div class="span2">'+
                          '<input type="text" readonly class="form-control span11" name="author_'+inpid+'" id="author_'+inpid+'">'+
                      '</div>'+
                      '<div class="span2">'+
                          '<input type="text" readonly class="form-control span11 rowamount" name="price_'+inpid+'" id="price_'+inpid+'">'+
                      '</div>'+
					  '<a style="color:#f00;" href="#" class="remove_field">Remove</a></div></div>'); //add input box
        }
    });
    
    $(wrapper).on("click",".remove_field", function(e){ //user click on remove text
        e.preventDefault(); $(this).parent('div').remove(); x--;
    });  
	
});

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
    <h1>Issue Book</h1>
  </div>
             
              <?php if($action_type == 'view') { ?>
               
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                           <div class="widget-box">
                              <div class="widget-title"> <span class="icon"><i class="icon-th"></i></span>
                                <h5>View Issue Books</h5>
                                <a style="margin: 3px 5px 2px; float: right;" href="<?php echo WB_URL.'book_issue?q=add' ?>" class="btn btn-warning">Add New</a>
                              </div>
                              <div class="widget-content nopadding">
                                <table class="table table-bordered data-table">
                                  <thead>
                                    <tr>
                                      <th width="70px;">Sl. No.</th>
                                      <th>Issue No.</th>
                                      <th>Student</th>
                                      <th>Issue Date</th>
                                      <th>Return Date</th>
                                      <th>Status</th>
                                      
                                      <th width="100px;">Action</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
								     $cnt = 1;
								     get_book_issue();
									 while($row = mysqli_fetch_array($getbookissue)) {
								  ?>
                                  
                                    <tr class="gradeX">
                                      <td width="70px;"><center><?php echo $cnt ?></td>
                                      <td><?php echo $row['issue_no']; ?></td>
                                      <td><?php echo $row['student_name']; ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['issue_date'])); ?></td>
                                      <td><?php echo date('d-m-Y', strtotime($row['return_date'])); ?></td>
                                      <td>
									  <?php
									  if($row['status'] == "I") {
										  echo 'Issued';
									  }
									  else if($row['status'] == "I") {
										  echo 'Returned';
									  }
									  ?>
                                      </td>
                                      
                                      <td width="100px;"><a href="<?php echo WB_URL.'book_issue?q=edit&edit='.$row['id']; ?>" class="btn btn-primary btn-mini">Edit</a>  <a onclick="return confirm('Are you sure you want to delete?')" href="<?php echo WB_URL.'users/manageBookMaster/Delete_BookMaster/'.$row['id']; ?>" class="btn btn-danger btn-mini">Delete</a></td>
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
                            <h5>Book Issue</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageBookIssue/' ?>" name="basic_form">
                            <input type="hidden" name="action" value="Add_Issue">
                             
                              <!--<div class="control-group">
                                <label class="control-label">Issue No.</label>
                                <div class="controls">
                                  <input type="text" name="issue_no" id="issue_no" required value="" />
                                </div>
                              </div>-->
                              
                              <div class="control-group">
                                <label class="control-label">Issue Date</label>
                                <div class="controls">
                                  <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker" name="issue_date" required>
                                  
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Return Date</label>
                                <div class="controls">
                                  <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker" name="return_date" required>
                                  
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Admission No.</label>
                                <div class="controls">
                                  <input type="text" name="admission_no" id="admission_no" required value="" />
                                </div>
                              </div>
                              
                              <span id="div_issue_dtls">   
                                
                                <div class="control-group">
                                  <label class="control-label">Student :</label>
                                  <div class="controls" id="div_student">
                                    <input type="hidden" name="student_id" value="" class="span5" readonly="readonly"  required   />
                                    <input type="text" name="student_name" value="" class="span8" readonly="readonly"  required   />
                                  </div>
                                </div>
                                  
                                <div class="control-group">
                                  <label class="control-label">Std :</label>
                                  <div class="controls"> 
                                    <input type="text" name="std_name" value="" class="span4" readonly="readonly"   />
                                    
                                    Section :
                                    <input type="text" name="section_name" value="" class="span2" readonly="readonly" />
                                  </div>
                                  
                                </div>
                                
                               
                                
                              </span>  
                              
                              
                                <div class="control-group">
                                     <div class="col-sm-2">
                                           <button style="margin-bottom:5px;" class="btn btn-success add_field_button"><i class="fa fa-plus">+</i></button>
                                     </div>
                                </div>
                                
                                <div class="control-group">
                                      <div class="span2">
                                          Book ID
                                      </div>
                                      <div class="span4">
                                          Title
                                      </div>
                                      <div class="span2">
                                          Author
                                      </div>
                                      <div class="span2">
                                          Price
                                      </div>
                                </div>
                                <div class="input_fields_wrap">
                                <div class="control-group">
                                      <div class="span2">
                                          <input type="text" required class="form-control span11" name="bookid[1]" id="bookid_1" > 
                                      </div>
                                      <div class="span4">
                                          <input readonly="readonly" required type="text" class="form-control span11" name="title_1" id="title_1"> 
                                      </div>
                                      <div class="span2">
                                          <input readonly="readonly" type="text" class="form-control span11" name="author_1" id="author_1"> 
                                      </div>
                                      <div class="span2">
                                          <input readonly="readonly" type="text" class="form-control span11 rowamount" name="price_1" id="price_1"> 
                                      </div>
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
              
          <?php } ?>
          
          <?php if($action_type == 'edit') {
			  $tid = $_REQUEST['edit'];
			  get_book_issue_details($tid);
	      ?>
          
               <div class="container-fluid"><hr>
                    <div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>Edit Book</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageBookMaster/' ?>" name="basic_form">
                              <input type="hidden" name="action" value="Edit_BookMaster">
                              <input type="hidden" name="tid" value="<?php echo $tid; ?>">
                              <input type="hidden" name="old_name" value="<?php echo $bookcategory_name; ?>">
                            
                              <div class="control-group">
                                <label class="control-label">Name</label>
                                <div class="controls">
                                  <input type="text" name="name" id="name" required value="<?php echo $bookcategory_name; ?>">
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