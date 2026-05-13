<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
if(isset($_POST['action']) && $_POST['action'] == 'get_tc_details'){ 
$tc_id = $_POST['tc_id'];
get_TC_Details($tc_id);
get_student_details($tc_student_id);
get_std_details($std_id);
$mig_remarks = '';
if($std_num_name >= 11) {
	$mig_remarks = 'INDIAN SCHOOL CERTIFICATE EXAMINATION (ISC) '.$student_finyear;
}
else if($std_num_name == 10)
{
	$mig_remarks = 'INDIAN CERTIFICATE OF SECONDARY EXAMINATION (ICSE) '.$student_finyear;
}
?>
<div class="row-fluid">
                      <div class="span12">
                        <div class="widget-box">
                          <div class="widget-title"> <span class="icon"> <i class="icon-info-sign"></i> </span>
                            <h5>T.C. Details</h5>
                          </div>
                          <div class="widget-content nopadding">
                            <form class="form-horizontal" method="post" action="<?php echo WB_URL.'users/manageStudentTC/' ?>" name="tc_form" id="tc_form">
                            <input type="hidden" name="action" value="Edit_StudentTC">
                            <input type="hidden" name="StudentID" id="StudentID" value="">
                            <input type="hidden" name="TcID" id="TcID" value="<?php echo $tc_id; ?>">
                              
                              <div id="response_txt"></div>
                              
                              <div class="control-group">
                                <label class="control-label">Sl. No.</label>
                                <div class="controls">
                                  <input type="text" name="sl_no" id="sl_no" value="<?php echo $tc_slno; ?>" required readonly="readonly">
                                  <span for="sl_no" generated="true" class="error-inline" id="error_sl_no" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Character</label>
                                <div class="controls">
                                  <select name="character" style="width:220px; z-index:9999">
                                      <option value="Good" <?php if($character_txt == "Good") { echo 'selected="selected"'; } ?>>Good</option>
                                      <option value="Satisfactory" <?php if($character_txt == "Satisfactory") { echo 'selected="selected"'; } ?>>Satisfactory</option>
                                  </select>
                                  <span for="character" generated="true" class="error-inline" id="error_character" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Left on</label>
                                <div class="controls">
                                  <input type="text" style="z-index:99999"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($left_on)); ?>" class="datepicker span4" name="left_on" id="left_on">
                                  <span for="left_on" generated="true" class="error-inline" id="error_left_on" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Promotion</label>
                                <div class="controls">
                                  <input type="text" name="promotion" id="promotion" class="span4" value="<?php echo $promotion; ?>">
                                  <span for="promotion" generated="true" class="error-inline" id="error_promotion" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">Print Date</label>
                                <div class="controls">
                                  <input type="text" style="z-index:99999"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y', strtotime($tc_tr_date)); ?>" class="datepicker span4" name="tr_date" id="tr_date">
                                  <span for="tr_date" generated="true" class="error-inline" id="error_tr_date" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label">UID</label>
                                <div class="controls">
                                  <input type="text" name="uid_no" id="uid_no" class="span4" value="<?php echo $student_uidno; ?>">
                                  <span for="uid_no" generated="true" class="error-inline" id="error_uid_no" style="display:none;"></span>
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                  <input type="checkbox" name="migration_cert" style="margin-top:-5px; width:20px" id="migration_cert" class="span2" <?php if($migration_cert == "Y") { echo 'checked="checked"'; } ?> > Migration
                                  <input type="text" style=" <?php if($migration_cert == "N") { echo 'display:none;'; } ?>  " name="migration_remarks" id="migration_remarks" class="span6" placeholder="Remarks" value="<?php if(empty($tc_remarks_migration)) { echo $mig_remarks; } else { echo $tc_remarks_migration; }; ?>">
                                </div>
                              </div>
                              
                              <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                  <input type="checkbox" name="duration_cert" id="duration_cert" style="width:20px" class="span2" <?php if($duration_cert == "Y") { echo 'checked="checked"'; } ?>> Duration Certificate
                                  <input type="checkbox" name="character_cert" id="character_cert" style="width:20px" class="span2" <?php if($character_cert == "Y") { echo 'checked="checked"'; } ?>> Character Certificate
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
<?php
}
?>