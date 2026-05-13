<?php
get_p_header();
get_p_sidebar();
$action_type = '';
if(isset($_REQUEST['q']))
{
	$action_type = $_REQUEST['q'];
}
if ($action_type !=='view' && $action_type !=='add'){
	$_SESSION['err'] = "UNKNOWN REQUEST";
    header ('location:'.WB_URL.'index'.'');
	exit();	
}

$student_id = $_SESSION['student_id'];
get_student_details($student_id);

get_std_details($std_id);
?>

<!--<script src="<?php echo WB_STYLE_URL; ?>js/croppie.js"></script>-->
<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script src="<?php echo WB_STYLE_URL; ?>js/croppie.min.js"></script>
<script src="<?php echo WB_STYLE_URL; ?>js/croppie.js"></script>
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/croppie.css" />

<div id="uploadimageModal" class="modal" role="dialog">
 <div class="modal-dialog">
  <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Upload & Crop Image</h4>
        </div>
        <div class="modal-body">
          
       <div class="row">
       <div class="col-md-12 text-center">
        <div id="image_demo" style="width:650px; margin-top:10px"></div>
       </div>
       
    </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-success crop_image" style="margin-right:10px;">Crop & Upload Image</button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
     </div>
    </div>
</div>


<script>  
$(document).ready(function(){

   
	

 $image_crop = $('#image_demo').croppie({
    enableExif: true,
    viewport: {
      width:198,
      height:270,
      type:'square' //circle
    },
    boundary:{
      width:225,
      height:310
    }
  });
  
   

  $('#upload_image').on('change', function(){
   
    var reader = new FileReader();
    reader.onload = function (event) {
      $image_crop.croppie('bind', {
        url: event.target.result
      }).then(function(){
        console.log('jQuery bind complete');
      });
    }
    reader.readAsDataURL(this.files[0]);
    $('#uploadimageModal').modal('show');
  });

  $('.crop_image').click(function(event){
      $(this).html('Processing...');
    $image_crop.croppie('result', {
      type: 'canvas',
      size: 'viewport'
    }).then(function(response){
      $.ajax({
        url:"<?php echo WB_URL.'users/uploadImageSProfile/' ?>",
        type: "POST",
        data:{"image": response},
        success:function(data)
        {
          $('#uploadimageModal').modal('hide');
          $('#uploaded_image').html(data);
        }
      });
    })
  });
  
  	$('.numbersOnly').keyup(function () { 
		this.value = this.value.replace(/[^0-9\.]/g,'');
	});

});  

function preview_student_image() 
{
	 var total_file=document.getElementById("photo").files.length;
	 for(var i=0;i<total_file;i++)
	 {
	  $('#student_image_preview').html("<img width='120' height='120' src='"+URL.createObjectURL(event.target.files[i])+"'><br>");
	 }
}
</script>

<?php if($action_type == 'add') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
         Student's Profile
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Student's Profile</a></li>
      </ol>
    </section>
    
     <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Update Profile</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <?php
            if(isset($_SESSION['succ']))
            {
                ?>
                <div class="alert alert-success alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading">Success!</h4></div>
                <?php
            }
            if(isset($_SESSION['err']))
            {
                ?>
                <div class="alert alert-danger alert-block"> <a class="close" data-dismiss="alert" href="#">×</a><h4 class="alert-heading"><?php echo $_SESSION['err']; ?></h4></div>
                <?php
            }
            ?>
            <form class="form-horizontal" method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'users/manageSProfile/' ?>" onsubmit='return validateForm()'>
             <input type="hidden" name="action" value="Update_Profile">
             
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Aadhar Number</label>
                  <div class="col-sm-10 col-md-3">
                    <input type="text" class="form-control numbersOnly" required name="aadhar_no" maxlength="12" value="<?php echo $aadhar_no; ?>">
                  </div>
                </div>
                
                 <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Religion</label>
                  <div class="col-sm-10 col-md-6">
                    <select name="religion" class="form-control" required style="width:220px;">
                        <?php
                          get_religion();
                          while($row_religion = mysqli_fetch_array($getreligion)) {
                        ?>
                         <option value="<?php echo $row_religion['id'] ?>" <?php if($religion == $row_religion['id']) { echo 'selected="selected"'; } ?>><?php echo $row_religion['name'] ?></option>
                         <?php } ?>
                    </select>
                  </div>
                </div>
               
                
                
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Caste</label>
                  <div class="col-sm-10 col-md-6">
                    <select name="caste" class="form-control" required style="width:220px;">
                        <?php
                          get_caste();
                          while($row_caste = mysqli_fetch_array($getcaste)) {
                        ?>
                         <option value="<?php echo $row_caste['id'] ?>" <?php if($caste == $row_caste['id']) { echo 'selected="selected"'; } ?>><?php echo $row_caste['name'] ?></option>
                         <?php } ?>
                    </select>
                  </div>
                </div>
                
                
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Photo </label>
                  <div class="col-sm-10 col-md-6">
                    <input type="file" class="span6" name="photo" id="photo" onchange="preview_student_image();" />
                    <span style="color:#f00">(Max. Size - 120 KB)</span>
                    <div id="student_image_preview">
                        <?php
                          if(!empty($photo)) {
                        ?>
                          <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" style="width:140px;" \>
                        <?php } ?>
                    </div>
                  </div>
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
    <!-- /.content -->
    
</div>	

<script type="text/javascript">
function validateForm() {

   var photo = document.getElementById('photo'); 

   if (!photo) {
        alert("couldn't find the fileinput");
        return false;
    }  

	var photo_file = photo.files[0];
	if(parseFloat(photo_file.size) > 0) {
    	if(parseFloat(photo_file.size) > 123000)
    	{
    		alert("Photo size should be equal to or less than 120 KB");
            return false;
    	}
	}
	
}
</script>
<?php } ?>

<?php
get_p_footer();
?>