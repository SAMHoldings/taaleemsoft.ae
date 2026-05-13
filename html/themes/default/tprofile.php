<?php base_header($site_title,$ACTION[0]);?>

<link rel="shortcut icon" type="image/x-icon" href="<?php echo WB_STYLE_URL; ?>images/favicon.png">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/login.css">

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.core.css">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.default.css">

        
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/bootstrap.min.css" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/bootstrap-responsive.min.css" />
 <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/matrix-login.css" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/colorpicker.css" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/datepicker.css" />

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/uniform.css" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/select2.css" />

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/fullcalendar.css" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/matrix-style.css" />
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/matrix-media.css" />
        
        <link href="<?php echo WB_STYLE_URL; ?>font-awesome/css/font-awesome.css" rel="stylesheet" />
		<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,700,800' rel='stylesheet' type='text/css'>
        
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>

<script>
$(document).ready(function() {
	
	 
	 $(".g_type").change(function() {
        var g_type = $(this).val();
		if(g_type == "F")
		{	
			$('#g_name').attr("placeholder", "Father's Name");
		}
		else
		{
			$('#g_name').attr("placeholder", "Husband's Name");
		}
     });
	 
		
     $('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});
		
});




</script>

</head>
<body>

<style>
.error-inline
{
	color: #f00;
    margin-left: 5px;
    font-size: 14px;
	margin-top:3px;
}

#loginbox .control-group {
    padding: 5px 0;
    margin-bottom: 0px;
}

#loginbox .main_input_box select {
    height: 30px;
    vertical-align: top;
    border: 0px;
    display: inline-block;
    width: 75%;
    line-height: 22px;
    margin-bottom: 3px;
}
</style>

     


     <div id="loginbox">            
            <form id="loginform" name="loginform" class="form-vertical" method="post" action="<?php echo WB_URL.'users/teacherSelf/' ?>" onSubmit="return validateform()" >
                 <input type="hidden" name="action" value="update_profile" />
				 <div class="control-group normal_text"> <?php /*?><h3><!--<img src="img/logo.png" alt="Logo" />--><?php echo $site_title; ?></h3><?php */?>
                    <h3>Update Profile</h3>
                 </div>
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                        
                            <span class="add-on bg_lg"><i class="icon-lock"> </i></span><input type="text" name="name" placeholder="Name" />
                            <span for="new_password" generated="true" class="error-inline" id="error_newpwd" style="display:none;"></span>
                        </div>
                    </div>
                </div>
                <div class="control-group">
                    <div class="controls">
                      
                          <div class="main_input_box" style="text-align:left; margin-left:22px">   
                            <label style="display:inline">
                              <input type="radio" class="gender" name="gender" value="M"  checked="checked" />
                              Male
                            </label>
                            <label  style="display:inline">
                            <input type="radio" class="gender" name="gender" value="F" />
                              Female
                            </label>
                         </div>   
                      
                    </div>  
                </div>
                
                <div class="control-group">
                    <div class="controls">
                            <div class="main_input_box" style="text-align:left; margin-left:22px">   
                            <label  style="display:inline">
                              <input type="radio" class="g_type" name="g_type" value="F"  checked="checked" />
                              Father's Name
                            </label>
                            <label style="display:inline">
                            <input type="radio" class="g_type" name="g_type" value="H" />
                              Husband's Name
                            </label>
                         </div> 

                    </div>
                </div>
                
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_lg"><i class="icon-lock"> </i></span><input type="text" name="g_name" id="g_name" placeholder="Father's Name" />
                        </div>
                    </div>
                </div>
                
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_lg"><i class="icon-lock"> </i></span>
                            <input type="text"  data-date="01-01-<?php echo date('Y', strtotime('-20 years')); ?>" data-date-format="dd-mm-yyyy" value="01-01-<?php echo date('Y', strtotime('-4 years')); ?>" class="datepicker span5" name="dob">
                            <input type="file" name="file_aadhar" placeholder="Aadhar Card" />
                        </div>
                    </div>
                </div>
                
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_lg"><i class="icon-lock"> </i></span>
                            <input type="text"  data-date="<?php echo date('d-m-Y'); ?>" data-date-format="dd-mm-yyyy" value="<?php echo date('d-m-Y'); ?>" class="datepicker span5" name="doj">
                            <input type="file" name="file_appointment" placeholder="Appointment Letter" />
                        </div>
                    </div>
                </div>
                
                
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                        
                            <span class="add-on bg_lg"><i class="icon-lock"> </i></span><input type="text" name="h_qualification" placeholder="Highest Qualification" />
                            <input type="file" name="file_qualification" placeholder="Qualification Certificate" />
                        </div>
                    </div>
                </div>
                
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                        
                            <span class="add-on bg_lg"><i class="icon-lock"> </i></span><input type="text" name="other_qualification" placeholder="Other Qualification" />
                            <input type="file" name="file_other_qualification" placeholder="Other Qualification Certificate" />
                        </div>
                    </div>
                </div>
                
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_lg"><i class="icon-lock"> </i></span><input class="numbersOnly" type="exp_year" name="name" placeholder="Year of Experience" />
                        </div>
                    </div>
                </div>
                
                <div class="control-group">
                    <div class="controls">
                        <div class="main_input_box">
                            <span class="add-on bg_lg"><i class="icon-lock"> </i></span><input type="text" name="class_teaching" placeholder="Classes Teaching" />
                        </div>
                    </div>
                </div>
                
                
                <div class="control-group">
                    <div class="controls">
                            <div class="main_input_box" style="text-align:left; margin-left:22px">   
                            <label  style="display:inline">
                              <input type="radio" class="trained_type" name="trained_type" value="TRAINED"  checked="checked" />
                              TRAINED
                            </label>
                            <label style="display:inline">
                            <input type="radio" class="trained_type" name="trained_type" value="UNTRAINED" />
                              UNTRAINED
                            </label>
                         </div> 

                    </div>
                </div>
                
                
                <div class="form-actions">
                    <span class="pull-right"><button type="submit" class="btn btn-success">Save</button></span>
                </div>
            </form>
        </div>
        
  
  <script src="<?php echo WB_STYLE_URL; ?>js/jquery.min.js"></script> 
    <script src="<?php echo WB_STYLE_URL; ?>js/matrix.login.js"></script> 
    
<script src="<?php echo WB_STYLE_URL; ?>js/jquery.ui.custom.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/bootstrap.min.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/jquery.uniform.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/bootstrap-datepicker.js"></script>
<script src="<?php echo WB_STYLE_URL; ?>js/select2.min.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/jquery.dataTables.min.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/matrix.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/matrix.tables.js"></script>
        

  
  
  <script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/alertify.min.js"></script>
   <?php globalAlerts();?> 
   
   <script src="<?php echo WB_STYLE_URL; ?>js/bootstrap-colorpicker.js"></script> 
 
<script src="<?php echo WB_STYLE_URL; ?>js/matrix.form_common.js"></script     
  
></body>
</html>
