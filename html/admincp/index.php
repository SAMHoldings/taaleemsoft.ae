<?php
require_once("header.php");
require_once("sidebar.php");
?>
<style>
.small-box .icon
{
	font-size:55px !important;
}

.small-box h3
{
	margin-bottom:2px !important;
	font-size: 20px !important;
}

.small-box p
{
	margin-bottom:0px  !important;
}

.small-box>.inner {
    padding: 2px !important;
	padding-left:5px !important;
}
</style>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Dashboard 
        <small>Control panel</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>
    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner" style="padding-top: 20px !important; padding-bottom: 20px !important;">
              <h3></h3>
              <p style="font-size:18px; position:relative; color:#000">Activity</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="<?php echo WB_URL.$adminPath.'/activity?q=view'; ?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
      <!-- /.row -->
    </section>
  </div>
  <!-- /.content-wrapper -->
<?php
require_once("footer.php");
?>