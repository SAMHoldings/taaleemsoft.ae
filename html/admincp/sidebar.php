<?php
if(!isset($_SESSION)){
    session_start();
}
?>
   <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="<?php echo WB_STYLE_URL; ?>sc/img/avatar5.png" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p>User</p>
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>
      
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MAIN NAVIGATION</li>
         <li>
          <a href="<?php echo WB_URL.$adminPath.'/index'; ?>">
            <i class="fa fa-laptop"></i>
            <span>Dashboard</span>
          </a>
        </li>
        
        <li><a href="<?php echo WB_URL.$adminPath.'/banner?q=view'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Banner</span></a></li>
         <li><a href="<?php echo WB_URL.$adminPath.'/activity?q=view'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Activity</span></a></li>
         
         <?php if($_SESSION['admin_auth'] == '1') { ?>
         <li><a href="<?php echo WB_URL.$adminPath.'/page?q=view'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Page</span></a></li>
         
         <li><a href="<?php echo WB_URL.$adminPath.'/calendar?q=view'; ?>"><i class="fa fa-circle-o text-red"></i> <span>Calendar Event</span></a></li>
         <?php } ?>
         
      </ul>
    </section>

  </aside>