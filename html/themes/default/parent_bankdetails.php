<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='dashboard'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

get_fin_year();

$student_id = $_SESSION['student_id'];
get_student_details($student_id);

get_student_bank_details($student_id);
?>

<script>

function preview_image() 
{
	var fileInput = document.getElementById('image');
    var filePath = fileInput.value;
    var allowedExtensions = /(\.jpg|\.jpeg)$/i;
    if(!allowedExtensions.exec(filePath)){
        alert('Please upload file having extensions .jpeg/.jpg only.');
        fileInput.value = '';
        return false;
    }else{
		
		 var total_file=document.getElementById("image").files.length;
		 for(var i=0;i<total_file;i++)
		 {
		  $('#image_preview').html("<img width='100' height='100' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
		 }
    }
}
</script>

<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Bank Details
              </h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" enctype="multipart/form-data" method="post" action="<?php echo WB_URL.'users/manageParentBankDetails/' ?>" onsubmit='return validateForm()'>
             <input type="hidden" name="action" value="Update_Details">
             
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Account Holder Name</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control" name="account_holder_name" value="<?php echo $s_account_holder_name; ?>" required>
                  </div>
                </div>
              </div>
              
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Account No.</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control" name="account_no" value="<?php echo $s_account_no; ?>" required>
                  </div>
                </div>
              </div>
              
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Bank Name</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control" name="bank_name" value="<?php echo $s_bank_name; ?>" required>
                  </div>
                </div>
              </div>
              
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Branch</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control" name="branch_name" value="<?php echo $s_branch_name; ?>" required>
                  </div>
                </div>
              </div>
              
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">IFSC Code</label>
                  <div class="col-sm-6">
                    <input type="text" class="form-control" name="ifsc_code" value="<?php echo $s_ifsc_code; ?>" required>
                  </div>
                </div>
              </div>
              
              <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Front page of Passbook / Cancelled Cheque</label>
                  <div class="col-sm-6">
                    <input type="file" class="span6" name="image" id="image" onchange="preview_image();" <?php if(!isset($s_bank_image) && !empty($s_bank_image)) { echo 'required'; } ?>  />
                     <div id="image_preview">
                       <?php
                         if(isset($s_bank_image) && !empty($s_bank_image)) {
                             ?>
                             <img width="180" height="180" src="<?php echo WB_UPLOAD_PICS_URL.''.$s_bank_image; ?>" alt="">
                              <input type="hidden" name="val_image" id="val_image" value="<?php echo $s_bank_image; ?>" />
                             <?php
                         }
                       ?>
                  </div>
                </div> 
              </div>
              
                 <div class="form-group">
                    <label for="inputEmail3" class="col-sm-2 control-label">&nbsp;</label>
                  <div class="col-sm-6">
                    <label style="padding-left: 0px;
    text-align: left;" for="inputEmail3" class="col-sm-12 control-label">Please choose YES if you wish to donate your caution deposit to the students of the Loyola Hindi School </label>
                    <input type="radio" name="donate" value="Y" <?php if($s_bank_donate == "Y") { echo 'checked="checked"'; } ?>  required> Yes
                    <input type="radio" name="donate" value="N" <?php if($s_bank_donate == "N") { echo 'checked="checked"'; } ?>  required> No
                  </div>
                </div>
                 
                 
              <!-- /.box-body -->
              <div class="box-footer">
                <button type="submit" class="btn btn-info pull-right">Save</button>
              </div>
              <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
        </div>
        <!--/.col (left) -->
      </div>
      <!-- /.row -->
    </section>
    
</div>					

<?php } ?>

<?php
get_p_footer();
?>