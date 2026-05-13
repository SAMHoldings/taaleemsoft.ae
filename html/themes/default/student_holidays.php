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

$student_id = $_SESSION['student_id'];
get_student_details($student_id);
?>


<?php if($action_type == 'view') { ?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Holidays
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="javascript:void(0)"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Holidays</a></li>
      </ol>
    </section> 
    
    <section class="content"> 
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Holidays
              </h3>
            </div>
            
           
          
            <!-- /.box-header -->
            
            <div class="box-body">
            
                <?php
                  getCalendarDates_display();
                    $TodayDate = date('Y-m-d');
                ?>
    
                <div id="calendar"></div>
            
         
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

<style>td{text-align:center;}.fc-ltr .fc-basic-view .fc-day-top .fc-day-number {float: none !important;}.fc-event-container:hover .fc-event{position:absolute}

</style>


<?php
get_p_footer();
?>
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/fullcalendar/dist/fullcalendar.min.css">
  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>sc/assets/fullcalendar/dist/fullcalendar.print.min.css" media="print">
  <script src='<?php echo WB_STYLE_URL; ?>sc/assets/moment/moment.min.js'></script>
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/fullcalendar/dist/fullcalendar.min.js"></script>
<script src='https://unpkg.com/popper.js/dist/umd/popper.min.js'></script>
<script src='https://unpkg.com/tooltip.js/dist/umd/tooltip.min.js'></script>
<!-- Page specific script -->
<script>

  $(document).ready(function() {
   
    $('#calendar').fullCalendar({
      defaultDate: '<?php echo $TodayDate; ?>',
      editable: true,
      eventLimit: true, // allow "more" link when too many events

      events: [
        <?php echo $get_calendar_dates_display; ?>
      ]
      
      
    });
	
calendar.render();

  });

</script>