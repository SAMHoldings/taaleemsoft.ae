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
//get_student_finyear();
$student_id = $_SESSION['student_id'];
get_student_details($student_id);

 if($std_id >= "21" && $std_id <= "23" ) { 
 }
 else
 {
	 exit();
 }
 
    global $student_due_fee_amount;
	get_student_due_fee_amt($student_finyear, $student_id, date('Y-m-d'));
	if($student_due_fee_amount <= 0) {
		
	}
	else
	{
		exit();
	}

get_std_details($std_id);
get_section_details($section_id);

get_fin_year_details($student_finyear);
?>


<style>
 
 .header-row
 {
	 float:left;
	 width:100%;
 }
 .header-top
 {
	 float:left;
	 width:100%;
 }
 .header-left
 {
	 float:left;
	 width:25%;
 }
 .header-middle
 {
	 float:left;
	 width:50%;
	 text-align:center;
 }
 .header-right
 {
	 float:left;
	 width:25%;
 }
 
table
{
	border:1px solid #000;
	color:#000;
	 border-spacing: 0;
    border-collapse: collapse;
	font-size:12px;
	text-align:center;
}
th
{
	border:1px solid #000;
	padding-left:2px;
	padding-right:2px;
	text-align:center;
	font-size:12px;
	
}
.hdcls th
{
	padding-bottom: 5px;
	padding-top:5px;
}
.hdcls1 th
{
	padding-bottom: 5px;
	padding-top:5px;
}
td
{
	border:1px solid #000;
	padding-left:2px;
	padding-right:2px;
	text-align:center;
	font-size:14px;
	font-family:Arial, Helvetica, sans-serif;
	font-weight:normal;
}

.padding_space td
{
	padding-top:1px;
	padding-bottom:1px;
}

.padding_space1 td
{
	padding-top:1px;
	padding-bottom:1px;
}

span.sp_red {
		color: #f00 !important;
	}
	
</style>

<style>
	.left{
		float:left;
		width:340px;
		margin-top:20px;
		text-align:left;
		}
	.left span{
		border:1px solid #4e4e4e;
		padding:8px 15px;
		text-align:center;
		font-weight:bold;
		}
	.left .col-md-4 p{
		margin-top:25px;
		font-size:13px;
		}
	.left .left-second p{
		font-size:10px;
		}
	.left span1{
		float:left;
		width:100%;
		margin-top:10px;
		}
	.left span1 p{
		font-size:12px;
		font-style:italic;
		}
	.left-second{
		float:left;
		margin-right:5px;
		}
		
		
		.rights{
		float:right;
		width:352px;
		margin-top:20px;
		text-align:left;
		}
	.rights span{
		border:1px solid #4e4e4e;
		padding:8px 15px;
		text-align:center;
		font-weight:bold;
		}
	.rights .col-md-4 p{
		margin-top:25px;
		font-size:13px;
		}
	.rights .rights-second p{
		font-size:10px;
		}
	.rights span1{
		float:left;
		width:100%;
		margin-top:10px;
		}
	.rights span1 p{
		font-size:12px;
		font-style:italic;
		}
	.rights-second{
		float:left;
		margin-right:5px;
		}
		@media (max-width:768px){
			.left {
			float: left;
			width: 100%;
			}
			.rights {
				float: left;
				width: 100%;
			}
			.col-md-12 {
				float: left;
				padding-left: 0;
				padding-right: 0;
				width: 100%;
			}
			.middle-top{
				float: left;
				width: 100%;
			}
			.middle-row{
				float: left;
				width: 100%;
			}
}
	</style>

<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
   <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Student's Report Card
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo WB_URL.'dashboard' ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Student's Report Card</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Report Card
              </h3>
            </div>
         
           <div class="box-body">
           
             <div class="header-row" style="margin-bottom:10px;">
                  
                  <div class="header-top" style="margin-top:7px;">
                    <div class="header-left"  style="width:38%; margin-left:34px; text-align:left;">
                          <p style="margin-left:10px; font-size:15px; margin-bottom: 0px;   text-align:left; "><strong>Name : </strong><?php echo $student_name; ?></p>
                    </div>
                    <div class="header-right" style="width:34%;">
                        <p style="margin-bottom:0px; font-size:15px; margin-bottom: 0px; padding-bottom:0px; text-align:left; "><strong>Academic Year : </strong><?php echo $n_fin_from_to; ?></p>
                    </div>
                  </div>
                  
                  <div class="header-top" style="margin-top:5px;">
                    <div class="header-left" style="width:38%; margin-left:34px; text-align:left;">
                         <p style="margin-left:10px; font-size:15px; margin-bottom: 0px; text-align:left; "><strong>Std : </strong><?php echo $std_name; ?> <?php echo $section_name; ?></p>
                    </div>
                    <div class="header-right" style="width:34%;">
                        <p style="margin-bottom:0px; font-size:15px; margin-bottom: 0px; padding-bottom:0px; text-align:left; "><strong>Adm. No. : </strong><?php echo $admission_no; ?></p>
                    </div>
                  </div>
                  
                  <div class="header-top" style="margin-top:7px;">
                    <div class="header-left"  style="width:38%; margin-left:34px; text-align:left;">
                          <p style="margin-left:10px; font-size:15px; margin-bottom: 0px;   text-align:left; "><strong>Roll No. : </strong><?php echo $roll_no; ?></p>
                    </div>
                    <div class="header-right" style="width:34%;">
                        <p style="font-size:15px; text-align:left; margin-bottom: 0px; text-align:left; "><strong>DOB : </strong><?php echo date('d-m-Y', strtotime($dob)); ?></p>
                    </div>
                  </div>

                </div>

             <table style="margin-bottom: 2px; width:100%; margin-top:5px;">
                 <thead>
                    <tr class="hdcls">
                        <th style="width:180px; border-top:0px; text-align:left; padding-left:5px; font-size:14px;">Assessment Period</th>
                        <th style="width: 175px; border-top:0px; font-size:14px;">1st Semester</th>
                        <th style="width: 175px; border-top:0px; font-size:14px;">2nd Semester</th>
                    </tr>
                 </thead>
                 
                 <tbody>
                <?php
				 get_std_subject_group_wise_for_RC_1($student_finyear, $std_id);
				 while($row_subject = mysqli_fetch_array($getstdsubjectgroupwise1)) {
					 
				 get_subject_item_details($row_subject['subjectitem_id']);
				     
					 $semester_id = '4';
					 check_subject_optional_for_RC($student_finyear, $std_id, $row_subject['subjectitem_id'], $semester_id, $student_id);
					 if($subject_optional=="N")
					 {
						 continue;
					 }
			    ?> 
                    <tr class="padding_space">
                     <td style=" text-align:left; padding-left:10px;"><?php echo $subject_item_name; ?></td>
                        
						<?php get_student_grades($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $student_id);
                         
                         echo '<td>';
                            if($subject_obt_grades_ms == "Ab" || $subject_obt_grades_ms == "F" || $subject_obt_grades_ms == "G") { 
                                echo '<span class="sp_red">'.$subject_obt_grades_ms.'</span>';
                            } else { 
                                echo $subject_obt_grades_ms;
                            } 
                         echo '</td>'; ?>
                         
                         <?php $semester_id = '5'; ?>
                         <?php get_student_grades($student_finyear, $std_id, $section_id, $row_subject['subjectitem_id'], $semester_id, $student_id);
                         
                         echo '<td>';
                            if($subject_obt_grades_ms == "Ab" || $subject_obt_grades_ms == "F" || $subject_obt_grades_ms == "G") { 
                                echo '<span class="sp_red">'.$subject_obt_grades_ms.'</span>';
                            } else { 
                                echo $subject_obt_grades_ms;
                            } 
                         echo '</td>'; ?>
                        
                       <!-- <td></td>-->
                    </tr>
              <?php } ?>    
                  
                  
                 <?php if($std_id != 18) { ?> 
                    <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px;">Honours</td>
                        <?php $semester_id = '4'; get_semester_honours_auto($student_finyear, $semester_id, $student_id); ?>
                        <td><?php echo $student_sem_honours; ?></td>
                        <?php $semester_id = '5'; get_semester_honours_auto($student_finyear, $semester_id, $student_id); ?>
                        <td><?php echo $student_sem_honours; ?></td>
                        <!-- <td></td>-->
                    </tr>
                 <?php } ?>   
              
                    <tr class="padding_space1">
                        <td style=" text-align:left; padding-left:10px;">Absence</td>
                        <?php $semester_id = '4'; get_semester_present_days($student_finyear, $semester_id, $student_id); ?>
                        <td><?php echo $student_sem_present_days; ?></td>
                        <?php $semester_id = '5'; get_semester_present_days($student_finyear, $semester_id, $student_id); ?>
                        <td><?php echo $student_sem_present_days; ?></td>
                       <!-- <td></td>-->
                    </tr>
                    
                    <tr class="padding_space1">
                        <td style="text-align:left; padding-left:10px;">Session</td>
                        <?php get_working_days($student_finyear, $std_id); ?>
                        <td><?php echo $first_term_wd; ?></td>
                        <td><?php echo $second_term_wd; ?></td>
                       <!-- <td></td>-->
                    </tr>
                    
                </tbody>    
             </table>
             
        <div class="middle-top">
            <?php $semester_id = '4'; get_semester_remarks($student_finyear, $semester_id, $student_id); ?>
         <p style="margin-left:10px; margin-top:10px; margin-bottom:7px; font-weight:400;">1st Semester Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>
         
         <?php $semester_id = '5'; get_semester_remarks($student_finyear, $semester_id, $student_id); ?>
         <p style="margin-left:10px; margin-top:10px; margin-bottom:7px; font-weight:400;">2nd Semester Remarks : <strong><?php echo $student_sem_remarks; ?></strong></p>
         <!--<p style="margin-left:20px; margin-bottom:7px; font-weight:400;">2nd Semester Remarks : </p>-->
        </div>
             
        
        
        <div class="middle-row">
   
       <div class="middle-top">
         
       
       <?php 
	     $rc_cntr = 1;
          get_std_subject_group_wise_for_RC_2($student_finyear, $std_id);
		  while($row_subj2 = mysqli_fetch_array($getstdsubjectgroupwise2)) {
			  
			   get_subject_item_details($row_subj2['subjectitem_id']);
			   
			   
			  if($rc_cntr % 2 != 0){
		?>	   
         
            <div class="col-md-12">
                <div class="left">
                    <div class="col-md-4">
                      <div class="left-second">
                    	<p style="font-size:13px; font-weight:800"><?php echo $subject_item_name; ?> :</p>
                      </div>  
                    </div>
                	<div class="col-md-8">
                    <?php $semester_id = '4'; get_student_grades($student_finyear, $std_id, $section_id, $row_subj2['subjectitem_id'], $semester_id, $student_id); ?>
                        <div class="left-second">
                            <p style="font-weight:800">1st Sem</p>
                            <span><?php echo $subject_obt_grades_ms; ?></span>
                         </div> 
                   <?php $semester_id = '5'; get_student_grades($student_finyear, $std_id, $section_id, $row_subj2['subjectitem_id'], $semester_id, $student_id); ?>                         <div class="left-second">
                            <p style="font-weight:800">2nd Sem</p>
                            <span><?php echo $subject_obt_grades_ms; ?></span>
                         </div> 
                         <!--<div class="left-second">  
                            <p>2nd Sem</p>
                            <span></span>
                        </div>-->
                    </div>
                    <div class="col-md-12"><span1><p style="font-size:13px;"><?php echo $subject_remarks; ?></p></span1></div>
                </div>
            </div>
            
            
      
      <?php      
			  } else {
				?>
                
                
                <div class="col-md-12">
                <div class="rights">
                    <div class="col-md-4">
                       <div class="rights-second">
                    	<p style="font-size:13px; font-weight:800"><?php echo $subject_item_name; ?> :</p>
                       </div> 
                    </div>
                	<div class="col-md-8">
                   <?php $semester_id = '4'; get_student_grades($student_finyear, $std_id, $section_id, $row_subj2['subjectitem_id'], $semester_id, $student_id); ?>
                        <div class="rights-second">
                            <p style="font-weight:800">1st Sem</p>
                            <span><?php echo $subject_obt_grades_ms; ?></span>
                         </div> 
                   <?php $semester_id = '5'; get_student_grades($student_finyear, $std_id, $section_id, $row_subj2['subjectitem_id'], $semester_id, $student_id); ?>
                        <div class="rights-second">
                            <p style="font-weight:800">2nd Sem</p>
                            <span><?php echo $subject_obt_grades_ms; ?></span>
                         </div>       
                         <!--<div class="rights-second">  
                            <p>2nd Sem</p>
                            <span></span>
                        </div>-->
                    </div>
                    <div class="col-md-12"><span1><p style="font-size:13px;"><?php echo $subject_remarks; ?>
                    </p></span1></div>
                   
                </div>
            </div>
                
                <?php  
			  }
			  
			  
			  $rc_cntr++;
        }  //while end get_std_subject_group_wise_for_RC_2      
	   ?>
             
        </div>
       
    </div>
             
             
             
        </div>
        
    </div>
    
      
      
<!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
</div>     					

<?php } ?>

<?php
get_p_footer();
?>