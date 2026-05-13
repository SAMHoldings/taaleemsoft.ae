<?php
include_once WB_ADMIN_INC_BASE. 'adminFunc.php';
if(isset($_POST['action']) && $_POST['action'] == 'get_details'){ 
$lp_id = $_POST['lp_id'];
get_lessonplan_details($lp_id);
?>
<style>
@import url('https://fonts.googleapis.com/css?family=Open+Sans:400,400i,600,600i,700,700i');

.logo-titles h1{
	text-align:center;
	font-size:28px;
	color:#000;
	text-transform:uppercase;
	font-weight:700;
	margin:0px;
	}

.lp-content{
	display:inline-block;
	margin-top:10px;
	}
.lp-content p{
	margin-bottom:10px;
	float:left;
	font-size:14px;
	width:100%;
	}
.lp-content p span1{
	padding-bottom: 6px;
    background: #fff;
	float:left;
	}
.lp-content p span{
    padding-left: 10px;
    text-transform: uppercase;
    border-bottom: 1.5px dotted;
    width: 100%;
    float: left;
    font-weight: 600;
}

.lp-content p span2{
	padding-bottom: 6px;
    background: #fff;
	float:left;
	}
.lp-content p span3{
    padding-left: 10px;
    text-transform: uppercase;
    border-bottom: 1.5px dotted;
    width: 500px;
    float: left;
    font-weight: 600;
}

.lp-content p span4{
    padding-left: 10px;
    text-transform: uppercase;
    border-bottom: 1.5px dotted;
    width: 500px;
    float: left;
    font-weight: 600;
}

</style>

<div class="container-fluid">
<div class="row-fluid">
<div class="span12">
  <div class="lp-content" style="text-align:center; width:100%">
      <h4 class="modal-title-filter" style="color:#0072ff;"><?php echo $lp_std_name; ?> '<?php echo $lp_section_name; ?>'</h4>
      <h4 class="modal-title-filter" style="color:#0072ff;"><?php echo date('d-m-Y', strtotime($lp_start_date)); ?> to <?php echo date('d-m-Y', strtotime($lp_end_date)); ?></h4>
      
      <p style="margin-top:20px;"><span>Subject - <?php echo $lp_subject_name; ?> (No. of periods -  <?php echo $lp_no_periods; ?> )</span></p>
  </div>    
  
  <div class="lp-content">
      <p><span1>Name of the Lesson  </span1><span><?php echo $lp_topic; ?></span></p>
      <p><span1>Sub Topic </span1><span><?php echo $lp_subtopic; ?></span></p>
      
      <p><span1>Expected Learning Outcomes </span1><span><?php echo $lp_learning_outcome_txt; ?>
          <?php if(!empty($lp_learning_outcome)) { ?>
                <br/><a target="_blank" style="color:#0644d0" href="<?php echo WB_IMAGE_PATH.'lessonplan/'.$lp_learning_outcome; ?>">View File</a>
            <?php } ?>
      </span></p>
      
      <p><span1>Why learn this lesson </span1><span><?php echo $lp_why_learn; ?></span></p>
      <p><span1>Key Concepts (GIST) </span1><span><?php echo $lp_gist; ?></span></p>
      <p><span1>Teaching Methodology </span1><span><?php echo $lp_teaching_method; ?></span></p>
      <p><span1>Critical Thinking and Problem Solving </span1><span><?php echo $lp_critical_thinking; ?></span></p>
      
      
      <p><span1>Teaching Aids </span1><span><?php echo $lp_teaching_aids_txt; ?>
          <?php if(!empty($lp_teaching_aids)) { ?>
                <br/><a target="_blank" style="color:#0644d0" href="<?php echo WB_IMAGE_PATH.'lessonplan/'.$lp_teaching_aids; ?>">View File</a>
            <?php } ?>
      </span></p>
      
      
      <p><span1>Value </span1><span><?php echo $lp_value; ?></span></p>
      <p><span1>Life Skills </span1><span><?php echo $lp_life_skills; ?></span></p>
      <p><span1>Subject Integration </span1><span><?php echo $lp_subject_integration; ?></span></p>
      
      <p><span1>Multiple intelligence / Activities </span1><span><?php echo $lp_mi_activity_txt; ?>
          <?php if(!empty($lp_mi_activity)) { ?>
                <br/><a target="_blank" style="color:#0644d0" href="<?php echo WB_IMAGE_PATH.'lessonplan/'.$lp_mi_activity; ?>">View File</a>
            <?php } ?>
      </span></p>
      
      
      <p><span1>Beyond the text </span1><span><?php echo $lp_beyond_text; ?></span></p>
      
      
      <p><span1>Class Work </span1><span><?php echo $lp_class_work_txt; ?>
          <?php if(!empty($lp_class_work)) { ?>
                <br/><a target="_blank" style="color:#0644d0" href="<?php echo WB_IMAGE_PATH.'lessonplan/'.$lp_class_work; ?>">View File</a>
            <?php } ?>
      </span></p>
      <p><span1>Home Work </span1><span><?php echo $lp_home_work_txt; ?>
          <?php if(!empty($lp_home_work)) { ?>
                <br/><a target="_blank" style="color:#0644d0" href="<?php echo WB_IMAGE_PATH.'lessonplan/'.$lp_home_work; ?>">View File</a>
            <?php } ?>
      </span></p>
      <p><span1>Assignment 1  </span1><span><?php echo $lp_assignment_1_txt; ?>
          <?php if(!empty($lp_assignment_1)) { ?>
                <br/><a target="_blank" style="color:#0644d0" href="<?php echo WB_IMAGE_PATH.'lessonplan/'.$lp_assignment_1; ?>">View File</a>
            <?php } ?>
      </span></p>
      <p><span1>Assignment 2 </span1><span><?php echo $lp_assignment_2_txt; ?>
          <?php if(!empty($lp_assignment_2)) { ?>
                <br/><a target="_blank" style="color:#0644d0" href="<?php echo WB_IMAGE_PATH.'lessonplan/'.$lp_assignment_2; ?>">View File</a>
            <?php } ?>
      </span></p>
      
      <p><span1>Remarks </span1><span><?php echo $lp_remarks; ?></span></p>
  </div>  
  
    <div class="lp-content">
    <p><span2 style="color:#0072ff;">Status  :</span2><span3><?php echo $lp_status; ?></span3></p>
    </div>
    
    <?php if($lp_approved == "Y") { ?>
    <div class="lp-content">
    <p><span2 style="color:#0072ff;">Approved by  :</span2><span3><?php echo $lp_approved_by_name; ?></span3></p>
    </div>
    <?php } ?>
</div>
</div>
<?php
}
?>