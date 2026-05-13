<?php
if(!isset($_SESSION)){
    session_start();
}
?>
<?php
			     global $photo;
				 global $student_name;
				 global $std_id;
				 global $section_id;
				 global $student_finyear;
			     get_student_details($_SESSION['student_id']);

            global $S_Std_ID;
           get_student_details_by_admno('2022', $_SESSION['admission_no']);
			  ?>
   <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
             <?php if($photo != "") { ?>    
                <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" style="width:45px; height:45px" class="img-circle user-image" alt="Student Image">
             <?php } else { ?>
                <img src="<?php echo WB_STYLE_URL; ?>assets/img/student.png" alt="Student Image" class="img-circle user-image">
             <?php } ?>
    
        </div>
        <div class="pull-left info">
          <p><?php echo $student_name; ?></p>
          <p><a href="#"><i class="fa fa-circle text-success"></i> Online</a></p>
        </div>
      </div>
      
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu pr_side" data-widget="tree">
        <li class="header">MAIN NAVIGATION</li>
         <li>
          <a href="<?php echo WB_URL; ?>parent_dashboard?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">
            <i class="fa fa-laptop"></i>
            <span>Dashboard</span>
          </a>
        </li>
        
        <li><a href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Pay Fee</span></a></li>
        
         <li><a href="<?php echo WB_URL; ?>parent_feepayment_h?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Pay Hostel Fee</span></a></li>
         
         <li><a href="<?php echo WB_URL; ?>parent_misc_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-yellow"></i> <span>Pay Misc. Fee</span></a></li>
         
         <li><a href="<?php echo WB_URL; ?>parent_pmthistory?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-green"></i> <span>Payment History</span></a></li>
       <li><?php if ($_SERVER['HTTP_X_REQUESTED_WITH'] == "com.siteclues.loyolabpd")  { ?><a href="<?php echo WB_URL; ?>student_profile_app?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-blue"></i> <span>My Profile</span></a><?php } ?></li>
       
        <li><a href="<?php echo WB_URL; ?>s_profile?q=add&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Update Profile</span><span class="pull-right-container">
              <small class="label pull-right bg-green">NEW</small>
            </span></a></li>
            
        <li><?php if ($_SERVER['HTTP_X_REQUESTED_WITH'] == "com.siteclues.loyolaaaaaaaa")  { ?><a href="<?php echo WB_URL; ?>s_achievements?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-green"></i> <span>My Achievements</span></a><?php } ?></li>
          
          <?php if($std_id == "2800" || $std_id == "3000") {  ?>
           <li><a target="_blank" href="<?php echo WB_STYLE_URL.'v_pdf/council_exam_fee_notice_2023.pdf'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Council Exam Fee Notice 2023</span></a></li>
          <?php } ?>
          
          <?php if($std_id == "27") {  ?>
             <li><a target="_blank" href="<?php echo WB_STYLE_URL.'v_pdf/Notice regarding ICSE Registration fee for Std 9.pdf'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Notice regarding ICSE <br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Registration fee</span></a></li>
          <?php } ?>
          <?php if($std_id == "28" || $std_id == "30") {  ?>
          
          <li><a target="_blank" href="<?php echo WB_STYLE_URL.'v_pdf/Notice regarding ICSE and ISC Exam fee 2024.pdf'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Notice regarding ICSE & ISC<br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Exam fee 2024</span></a></li>
          <!--
           <li><a target="_blank" href="<?php echo WB_STYLE_URL.'v_pdf/Letter from The Principal for Std X and XII.pdf'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Important notice from<br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; the Principal</span></a></li>
           <li><a target="_blank" href="<?php echo WB_STYLE_URL.'v_pdf/Time Table for Pre ICSE and ISC.pdf'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Time Table for <br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Pre ICSE and ISC</span></a></li>
           <li><a target="_blank" href="<?php echo WB_STYLE_URL.'v_pdf/Time Table for Online Revision Test for Std X and XII.pdf'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Time Table for Online  <br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Revision Test for Std X and XII</span></a></li>
           -->
          <?php } ?>
          
          <?php if($std_id == "27" || $std_id == "29") {  ?>
          <!--
           <li><a target="_blank" href="<?php echo WB_STYLE_URL.'v_pdf/Letter from The Prinipal Std IX and XI .pdf'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Important notice from<br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; the Principal</span></a></li>
           -->
          <?php } ?>
          <!-- sixth optional subject for VIII -->
          
           <?php if($std_id == "2611") {  ?>
                    <li><a href="<?php echo WB_URL; ?>s_opt_subject?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Choice of the<br/> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; sixth Subject</span></a></li>
          <?php
		   }
		   ?>  
         
         <?php if($std_id == "28" || $std_id == "30") { ?>
         <?php //if($S_Std_ID == "28" || $S_Std_ID == "30") { ?>
         
         
         <li><a href="<?php echo WB_URL; ?>parent_bankdetails?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Caution Deposit</span><span class="pull-right-container">
              <small class="label pull-right bg-green">NEW</small>
            </span></a></li>
            -->
         <?php } ?>
         
         <!-- ICSE Registration -->
         <?php if($std_id == "27-11") { 
		     
			 global $r_icse_reg_id;
			 get_icse_reg_details_student($_SESSION['student_id']);
		     if($r_icse_reg_id != '')
			 {
				 ?>
                  <li><a target="_blank" href="<?php echo WB_URL; ?>icse_reg_print?q=view&req=<?php echo urlencode(base64_encode($r_icse_reg_id)); ?>"><i class="fa fa-circle-o text-red"></i> <span>ICSE Registration  <small class="label pull-right bg-green">NEW</small></span></a></li>
                 <?php
			 }
			 else
			 {
		 ?>
                  <li><a href="<?php echo WB_URL; ?>s_icse_registration?q=add&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>ICSE Registration  <small class="label pull-right bg-green">NEW</small></span></a></li>
			 <?php 
             }
             } ?>
             
          <?php if($std_id == "26closed") { 
		     
		
		 ?>
                  <li><a href="<?php echo WB_URL; ?>s_icse_registration_sbj?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Economics/Comp Choice  <small class="label pull-right bg-green">NEW</small></span></a></li>
			 <?php 
             
             } ?>
           <!-- End ICSE Registration --> 
           
            <!-- Verification of REGISTRATION for IX -->
          <?php /*?> <?php if($std_id == "27") {  ?>
                    <li><a href="<?php echo WB_URL; ?>s_icse_registration_v?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Verification of Registration <br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; for ICSE 2022</span></a></li>
                 <?php
		   }
		   ?>  <?php */?>
           
           <!-- Verification of REGISTRATION for XI -->
          <?php /*?>
           <?php if($std_id == "29") {  ?>
                    <li><a href="<?php echo WB_URL; ?>s_isc_registration_v?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Verification of Registration <br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; for ISC 2022</span></a></li>
                 <?php
		   }
		   ?>  <?php */?>
           
          <?php /*?> <?php if($std_id == "27" || $std_id == "28" || $std_id == "29" || $std_id == "30") {  ?>
                    <li><a href="<?php echo WB_URL; ?>f_cls_res?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Response Regarding <br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Face to Face Session</span></a></li>
                 <?php
		   }
		   ?>  <?php */?>
          <!-- End Verification of REGISTRATION for IX --> 
           
           <!-- Verification of details for X -->
           <?php /*?><?php if($std_id == "28") { 
		     
			 //global $r_icse_reg_id;
//			 get_icse_reg_details_student($_SESSION['student_id']);
//		     if($r_icse_reg_id != '')
//			 {
				 ?>
                    <li><a href="<?php echo WB_URL; ?>s_cicse?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Verification of details <br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; for ICSE 2021</span></a></li>
                 <?php
			 //}
			 
		   }
		 ?> <?php */?>
         <!-- End Verification of details for X --> 
         
         <!-- Verification of details for XII -->
         <?php /*?><?php if($std_id == "30") { 
				 ?>
                    <li><a href="<?php echo WB_URL; ?>s_cicse_isc?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Verification for Subjects  <br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Opted For ISC 2021</span></a></li>
                 <?php
		   }
		 ?>  <?php */?>
         <!-- End Verification of details for XII --> 
         
         <!-- ISC Registration -->
        <?php /*?> <?php if($std_id == "29") { 
		     
			 global $r_isc_reg_id;
			 get_isc_reg_details_student($_SESSION['student_id']);
		     if($r_isc_reg_id == '')
			 {
		      
				 ?>
                    <li><a href="<?php echo WB_URL; ?>s_isc_registration?q=add&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Confirmation for Registration <br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; for ISC 2022</span></a></li>
                 <?php
			 }
		   }
		 ?>  <?php */?>
        
         <!-- jr. report card -->
          <?php 
          
           
          if($std_id >= 17 && $std_id <= 23) { 
		  // global $student_due_fee_amount;
          // global $student_one_month_amount;
		  // get_student_due_fee_amt($student_finyear, $_SESSION['student_id'], '2020-09-15');
           
		   //if($student_due_fee_amount <= 0) {
		 ?>
         <!--<li><a href="<?php echo WB_URL; ?>student_view_report_card?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>View Report Card </span><span class="pull-right-container">-->
             
         <!--   </span></a></li>-->
         <?php
		   //}
		  } ?>
          
          <!-- sr. report card -->
         <?php //if(($S_Std_ID >= 24 && $S_Std_ID <= 26) || $S_Std_ID == 28  || $S_Std_ID == 30) { 
		 if($std_id >= 24 && $std_id <= 30 && date('Y-m-d H:i') >= date('2024-10-30 12:30') && date('Y-m-d H:i') <= date('2024-11-30 18:00')) {  
		 ?>
         <li><a href="<?php echo WB_URL; ?>student_view_marks?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>View Report Card </span><span class="pull-right-container">
              <small class="label pull-right bg-green">NEW</small>
            </span></a></li>
         <?php
		   }
		  //} ?>
          

          <li><a href="<?php echo WB_URL; ?>student_message?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>View Message</span></a></li>
          <li><a href="<?php echo WB_URL; ?>student_assignment?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-blue"></i> <span>View Assignments</span></a></li>
          
          <li><a href="<?php echo WB_URL; ?>student_worksheets?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>View Worksheets</span></a></li>
          
          <li><a href="<?php echo WB_URL; ?>student_syllabus?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-blue"></i> <span>View Syllabus</span></a></li>
       
         <li><a href="<?php echo WB_URL; ?>student_attendance?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-green"></i> <span>Attendance</span></a></li>

         <li><a href="<?php echo WB_URL; ?>student_message?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>View Message</span></a></li>
         
          <?php if($std_id == 28 || $std_id == 30) {  ?>
          
          <!--
           <li><a href="<?php echo WB_URL; ?>s_sop?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-blue"></i> <span>Important instructions regarding<br/> your children coming to school</span><span class="pull-right-container">
              
            </span></a></li>
          
          
          <li><a href="<?php echo WB_URL; ?>f_cls_res?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-blue"></i> <span>Face to Face Classes</span><span class="pull-right-container">
              
            </span></a></li>
         -->   
            
            
            
          <!--<li><a href="<?php echo WB_URL; ?>s_profile?q=add&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-blue"></i> <span>Profile</span><span class="pull-right-container">-->
              
          <!--  </span></a></li>-->
          
<!--
          <li><a href="<?php echo WB_URL; ?>s_road_safety?q=accept&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-blue"></i> <span>Regarding Road Safety</span><span class="pull-right-container">
             
            </span></a></li>
-->
          
       
        <?php } ?>  
         
         <?php /*?><li><a href="<?php echo WB_URL; ?>student_homework?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Home Work</span></a></li><?php */?>
         
          <!--<li><a href="<?php echo WB_URL; ?>s_profile?q=add&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-blue"></i> <span>Update Profile</span><span class="pull-right-container">-->
              
            </span></a></li>
            
        <li><?php if ($_SERVER['HTTP_X_REQUESTED_WITH'] == "com.siteclues.loyolaaaaaaaa")  { ?><a href="<?php echo WB_URL; ?>s_complaint?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-blue"></i> <span>Complaints</span></a><?php } ?></li>
            
        <li>
            <?php if ($_SERVER['HTTP_X_REQUESTED_WITH'] == "com.siteclues.loyolabpd")  { ?>
            <style>.pr_side{margin-bottom:60px;}</style>
                <a href="<?php echo WB_URL.'plogout_mobile'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Sign out</span></a>
            <?php } else { ?>
                <a href="<?php echo WB_URL.'plogout'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Sign out</span></a>
            <?php } ?>
        </li>
      
         
      </ul>
    </section>

  </aside>