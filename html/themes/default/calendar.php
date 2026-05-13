<?php
get_view_header();

getCalendarDates_display();
$TodayDate = date('Y-m-d');
?>
<link href='<?php echo WB_STYLE_URL; ?>sc/calendar/fullcalendar.min.css' rel='stylesheet' />
<link href='<?php echo WB_STYLE_URL; ?>sc/calendar/fullcalendar.print.min.css' rel='stylesheet' media='print' />
<script src='<?php echo WB_STYLE_URL; ?>sc/calendar/moment.min.js'></script>

<script src='<?php echo WB_STYLE_URL; ?>sc/calendar/fullcalendar.min.js'></script>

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
	
	

  });

</script>
<style>
.fc-widget-content{
	padding:0 !important;
	}
.fc-event-container{
	padding:0 !important;
	}
.fc-day-grid-event{
	padding:6px;
	text-align:center;
	}
.fc-head-container{
	padding:0 !important;
	}
.fc-ltr .fc-basic-view .fc-day-top .fc-day-number {
    float: right;
    font-weight: 700;
}
</style>
<!--.............................................
..............Banner Area...............
.............................................-->

<div class="banner-container">
    <img src="<?php echo WB_STYLE_URL; ?>assets/img/about_banner.jpg" alt=" " class="img-responsive">
</div>

<!--.............................................
..............About Area...............
.............................................-->

<div class="about-area-page">
    <div class="container">
        <div class="col-md-12">
        	<div class="about-page">
                    <div class="menu">
                    
                    
                    
                        <div class="col-md-12">
                              <div id='calendar'></div>
                        </div>
                        
                        
                
                </div>

        	</div>
        </div>        
        </div>
    </div>
</div>
<?php 
get_view_footer();
?>
