<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='add' && $action_type !=='accept' && $action_type !=='succ'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

$student_id = $_SESSION['student_id'];
get_student_details($student_id);
?>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
		
});


</script>



<!--<script>
$(document).ready(function() {
	$(document).keydown(function(e){
    if(e.which === 123){
       return false;
    }
});

document.onkeydown = function(e) {
if(event.keyCode == 123) {
return false;
}
if(e.ctrlKey && e.shiftKey && e.keyCode == 'I'.charCodeAt(0)){
return false;
}
if(e.ctrlKey && e.shiftKey && e.keyCode == 'J'.charCodeAt(0)){
return false;
}
if(e.ctrlKey && e.keyCode == 'U'.charCodeAt(0)){
return false;
}
}

$(document).bind("contextmenu",function(e) { 
	e.preventDefault();
 
});
	
});
</script>-->

<script>
$(document).ready(function() {
	$('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
});
</script>

<style>
.red_lbl
{
	color:#F00;
}
label
{
	text-align:left !important;
}
</style>

<?php if($action_type == 'succ') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
     
    </section>
    
    
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              
            </div>
            
            
            <form class="form-horizontal">  
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    <div class="box-body">
                      
                      
                      
                      <div class="col-md-12">
                      <p style="font-size:18px; color:#0b900b; text-align: center;">
                      <?php
					   
					    echo 'Successfully submitted. Thank You';
						
						$_SESSION['f_cls_res_ins'] = '';
					  
					  ?>
                      

</p>
                      
                      </div>
                      
                      
                    </div>  
                 </div>
               </div>
              </div> 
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

<?php if($action_type == 'accept') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
     
    </section>
    
    
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title" style="text-align:center"><center>Instructions to Candidates regarding Face to Face Classes</h3><br/>
              <!--<h4 class="box-title" style="font-size:14px;">Registration Form for Candidates currently in Class IX of the ICSE course taking ICSE 2022 Examination</h4>-->
            </div>
            
            
            <form class="form-horizontal">  
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    <div class="box-body">
                      
                      
                      
                      <div class="col-md-12">
                      <p>
Dear Candidates,<br/><br/>

<!--You are requested to carefully check the details submitted by you during the registration for ICSE 2021
which was done in the year 2019.<br/><br/>-->



</p>
                      
                      </div>
                      
                      
                    </div>  
                 </div>
               </div>
              </div> 
           </form>   
           
           <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageClsRes/' ?>">
             <input type="hidden" name="action" value="Aceept_Details">  
             <input type="hidden" name="reqtoken" value="<?php echo $reqtoken; ?>">
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    
                     <p style="color:#000; font-size: 16px; margin-left:15px">
                           <span style="float:left; height:15px; width:25px;">  <input type="checkbox" name="accept_terms" required /> </span>I have read and understood the above instructions<br/>
                     </p>
                     
                     
                              
                 </div>
               </div>
              </div>   
              
              <!-- /.box-body -->
              <div class="box-footer">
               
                <button type="submit" class="btn btn-info pull-right">Continue</button>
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

<?php if($action_type == 'add') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
      <!--  ICSE Registration-->
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Response Regarding Face to Face Classes</a></li>
      </ol>
    </section>
    
    
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Response Regarding Face to Face Classes</h3><br/>
              <h4 class="box-title" style="font-size:14px;">Please tick YES or NO :</h4>
            </div>
            <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageClsRes/' ?>" onsubmit='return validateform()'>
             <input type="hidden" name="action" value="Submit_Details">
             <input type="hidden" name="reqtoken" value="<?php echo $reqtoken; ?>">
             <input type="hidden" name="std_id" value="<?php echo $std_id; ?>">
            
              
              <div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                    <div class="box-body">
                      
                      
                      
                      <div class="col-md-12">
                      
                      
                      <div class="col-md-12">
                           <div class="form-group">
                              <div class="col-sm-4">
                              I am ready to send my child for face to face classes
                             </div>
                              <div class="col-sm-6">
                                <input type="radio" required name="ready_to_send" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" required name="ready_to_send" value="N" />&nbsp;NO
                              </div>
                            </div>
                      </div>
                      </div>
                      
                      
                      <div class="col-md-12">
                      
                      
                      <div class="col-md-12">
                           <div class="form-group">
                              <div class="col-sm-6">
                              I request face to face classes in the following subjects : 
                             </div>
                              
                            </div>
                      </div>
                      </div>
                <?php if($std_id == "27" || $std_id == "28") {  ?>      
                      <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">1. English Lang.</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="english_lang" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="english_lang" value="N" />&nbsp;NO
                              </div>
                            </div>
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">2. English Lit.</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="english_lit" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="english_lit" value="N" />&nbsp;NO
                              </div>
                            </div>
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">3. Hindi</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="hindi" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="hindi" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">4. History</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="history" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="history" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">5. Geography</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="geography" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="geography" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">6. Maths</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="maths" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="maths" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">7. Physics</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="physics" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="physics" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">8. Chemistry</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="chemistry" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="chemistry" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">9. Biology</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="biology" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="biology" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">10. Computer Application / Economics Application</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="comp_eco" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="comp_eco" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            
                      </div>
                      
                      
                      </div>
                  <?php } ?>    
                       
                  
                  <?php if($std_id == "29" || $std_id == "30") {  ?>     
                    <div class="col-md-12">
                      <div class="col-md-6">
                           <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">1. English I</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="english_lang" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="english_lang" value="N" />&nbsp;NO
                              </div>
                            </div>
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">2. English II</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="english_lit" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="english_lit" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">3. Accounts</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="accounts" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="accounts" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">4. Biology</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="biology" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="biology" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">5. Chemistry</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="chemistry" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="chemistry" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">6. Commerce</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="commerce" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="commerce" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">7. Computer Sci.</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="comp_sci" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="comp_sci" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">8. Economics</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="economics" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="economics" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">9. Hindi</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="hindi" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="hindi" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">10. History</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="history" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="history" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">11. Mathematics</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="maths" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="maths" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">12. Physics</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="physics" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="physics" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">13. Political Science</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="pol_sci" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="pol_sci" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                            <div class="form-group">
                              <label for="inputEmail3" class="col-sm-4 control-label">14. Psychology</label>
                              <div class="col-sm-6" style="padding-top:5px;">
                                
                                <input type="radio" name="psychology" value="Y" />&nbsp;YES&nbsp;&nbsp;&nbsp;
                                <input type="radio" name="psychology" value="N" />&nbsp;NO
                              </div>
                            </div>
                            
                      </div>
                      
                      </div>
                    <?php } ?>  
                      
                    </div>  
                 </div>
               </div>
              </div> 
              
              
              <!--<div class="box-body">
               <div class="col-md-12">
                 <div class="row">
                     <p style="color:#d20808; font-size: 16px; margin-left:15px">
                        NOTE : Name will not be prefixed by honorifics like Mr., Mrs., Shri, Shrimati etc. or any other title.
                        <br />
                       &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; The name should match exactly with your Aadhar Card / PAN Cards / Driving License / any other ID proof.
                     </p>
                   
                              
                 </div>
               </div>
              </div>-->   
              
              <!-- /.box-body -->
              <div class="box-footer">
                <button type="submit" class="btn btn-info pull-right">Submit</button>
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