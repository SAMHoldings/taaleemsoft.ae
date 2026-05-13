<?php
if(!isset($_SESSION)){
    session_start();
}
?>
<?php
			     global $photo;
				 global $student_name;
				 global $std_id;
			     get_student_details($_SESSION['student_id']);
			  ?>
   <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="<?php echo WB_UPLOAD_PICS_URL.''.$photo; ?>" style="width:45px; height:45px" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p><?php echo $student_name; ?></p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MAIN NAVIGATION</li>
         <li>
          <a href="<?php echo WB_URL; ?>parent_dashboard?q=view&token=<?php echo $_SESSION['parentTokens']; ?>">
            <i class="fa fa-laptop"></i>
            <span>Dashboard</span>
          </a>
        </li>
        
         <li><a href="<?php echo WB_URL; ?>parent_feepayment?q=payment&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Pay Fee</span></a></li>
         
         <li><a href="<?php echo WB_URL; ?>parent_pmthistory?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Payment History</span></a></li>
         
        <?php /*?> <?php if($std_id == "28" || $std_id == "30") { ?>
         <li><a href="<?php echo WB_URL; ?>parent_bankdetails?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Update Bank Details</span></a></li>
         <?php } ?><?php */?>
       
         <li><a href="<?php echo WB_URL; ?>student_attendance?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Attendance</span></a></li>
         
         <li><a href="<?php echo WB_URL; ?>student_view_marks?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>View Results</span></a></li>
         
         <li><a href="<?php echo WB_URL; ?>student_message?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Message</span></a></li>
         
         <li><a href="<?php echo WB_URL; ?>student_homework?q=view&token=<?php echo $_SESSION['parentTokens']; ?>"><i class="fa fa-circle-o text-red"></i> <span>Home Work</span></a></li>
         
      </ul>
    </section>

  </aside>