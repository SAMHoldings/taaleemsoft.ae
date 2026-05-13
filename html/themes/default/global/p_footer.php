<?php
if ($_SERVER['HTTP_X_REQUESTED_WITH'] == "com.siteclues.loyolabpd") {
    echo '
    <div class="footer_bottom">
        <div class="footer_mobile_menu">
            <div class="col-md-12">
                <div class="col-sm-3">
                <a href="'.WB_URL.'parent_dashboard?q=view&token='.$_SESSION["parentTokens"].'" 
                    <i class="fa fa-home"></i>
                    <span>Dashboard</span>
                </a>
                </div>
                <div class="col-sm-3">
                
                <a href="'.WB_URL.'parent_feepayment?q=payment&token='.$_SESSION["parentTokens"].'" 
                    <i class="fa fa-inr"></i>
                    <span>Pay Fee</span>
                </a>
                </div>

                <div class="col-sm-3" style="padding-left:0px; padding-right:0px;">';
                if($_SESSION['parent_no_of_students'] > 1) {
                    echo '<a href="javascript:void(0)" id="sSwtichStudent" onclick="sSwtichStudent();"
                        <i class="fa fa-female"></i> <i class="fa fa-exchange"></i> <i class="fa fa-female"></i>
                        <span>Switch</span>
                    </a>';
                 } else{ 
                    echo '<a href="'.WB_URL.'student_message?q=view&token='.$_SESSION["parentTokens"].'"
                        <i class="fa fa-bell-o"></i>
                        <span>Message</span>
                    </a>';
                 }
                echo '</div>
                
                <div class="col-sm-3">
                <a href="'.WB_URL.'student_attendance?q=view&token='.$_SESSION["parentTokens"].'"
                    <i class="fa fa-male"></i>
                    <span>Attendance</span>
                </a>
                </div>
            </div>
    
            <div class="control-sidebar-bg"></div>
        </div>
    </div>
    <style>.content{margin-bottom:30px;}.main-header{position:fixed;width:100%} .content-wrapper{margin-top:53px;}</style>';
} else {
    echo '<footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 2.0
    </div>
    <strong>Copyright &copy; '.date('Y').' <a target="_blank" href="https://3scs.in">3SCS</a>.</strong> All rights
    reserved.
  </footer>

  <div class="control-sidebar-bg"></div>
</div>

</footer>';
}


?>

<style>
.footer_bottom{
    position:relative;
    margin-top:0px;
    z-index:999999999999;
}
.footer_mobile_menu{
    min-height:70px;
    width:100%;
    display:flex;
    justify-content: center;
     align-items: center;
    background:#2d67b1;
    position:fixed;
    bottom:0;
    text-align:center;
    
}
.footer_mobile_menu a{
    color:#fff;
}
.footer_bottom .fa:before{
    width:100%;
    float:left;
    font-size:20px;
    margin-bottom:5px;
    color:#fff;
}
.footer_bottom .fa.fa-exchange:before{
    width:auto;
    float:none;
    display:inline-block;
    margin-bottom:5px;
    color:#fff;
}
.footer_bottom .fa.fa-female:before{
    width:auto;
    float:none;
    display:inline-block;
    margin-bottom:5px;
    color:#fff;
}
@media (max-width:768px){.col-sm-1,.col-sm-10,.col-sm-11,.col-sm-12,.col-sm-2,.col-sm-3,.col-sm-4,.col-sm-5,.col-sm-6,.col-sm-7,.col-sm-8,.col-sm-9{float:left}.col-sm-12{width:100%}.col-sm-11{width:91.66666667%}.col-sm-10{width:83.33333333%}.col-sm-9{width:75%}.col-sm-8{width:66.66666667%}.col-sm-7{width:58.33333333%}.col-sm-6{width:50%}.col-sm-5{width:41.66666667%}.col-sm-4{width:33.33333333%}.col-sm-3{width:25%}.col-sm-2{width:16.66666667%}.col-sm-1{width:8.33333333%}}
</style>

<!--<script src="<?php echo WB_STYLE_URL; ?>sc/assets/jquery/dist/jquery.min.js"></script>-->
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/jquery-ui/jquery-ui.min.js"></script>
<?php /*?><script>
  $.widget.bridge('uibutton', $.ui.button);
</script><?php */?>

<!-- Bootstrap 3.3.7 -->
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/bootstrap/dist/js/bootstrap.min.js"></script>
					
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/datatables.net/js/jquery.dataTables.min.js"></script>

<script src="<?php echo WB_STYLE_URL; ?>sc/assets/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

<script src="<?php echo WB_STYLE_URL; ?>sc/assets/raphael/raphael.min.js"></script>
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/morris.js/morris.min.js"></script>
<!-- Sparkline -->
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/jquery-sparkline/dist/jquery.sparkline.min.js"></script>
<!-- jvectormap -->
<script src="<?php echo WB_STYLE_URL; ?>sc/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js"></script>

<script src="<?php echo WB_STYLE_URL; ?>sc/plugins/jvectormap/jquery-jvectormap-world-mill-en.js"></script>
<!-- jQuery Knob Chart -->
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/jquery-knob/dist/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/moment/min/moment.min.js"></script>
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/bootstrap-daterangepicker/daterangepicker.js"></script>

<script src="<?php echo WB_STYLE_URL; ?>sc/plugins/timepicker/bootstrap-timepicker.min.js"></script>

<!-- datepicker -->
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="<?php echo WB_STYLE_URL; ?>sc/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<!-- Slimscroll -->
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/jquery-slimscroll/jquery.slimscroll.min.js"></script>

<script src="<?php echo WB_STYLE_URL; ?>sc/assets/chart.js/Chart.js"></script>
<script src="<?php echo WB_STYLE_URL; ?>sc/js/pages/dashboard2.js"></script>

<!-- FastClick -->
<script src="<?php echo WB_STYLE_URL; ?>sc/assets/fastclick/lib/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo WB_STYLE_URL; ?>sc/js/adminlte.min.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<?php /*?><script src="<?php echo WB_STYLE_URL; ?>sc/js/pages/dashboard.js"></script><?php */?>
<!-- AdminLTE for demo purposes -->
<script src="<?php echo WB_STYLE_URL; ?>sc/js/demo.js"></script>

<script src="<?php echo WB_STYLE_URL; ?>js/tableHTMLExport.js"></script>
<script>
  
  jQuery('#csv').on('click',function(){
    jQuery("#example1").tableHTMLExport({type:'csv',filename:'data.csv'});
  })
  
</script>

<script>
  $(function () {
    $('#example1').DataTable()
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
</script>

<script>
  $(function () {
    //Date range picker
    $('#reservation').daterangepicker()
    //Date range picker with time picker
    $('#reservationtime').daterangepicker({ timePicker: true, timePickerIncrement: 30, format: 'MM/DD/YYYY h:mm A' })
    //Date range as a button
    $('#daterange-btn').daterangepicker(
      {
        ranges   : {
          'Today'       : [moment(), moment()],
          'Yesterday'   : [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days' : [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month'  : [moment().startOf('month'), moment().endOf('month')],
          'Last Month'  : [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        },
        startDate: moment().subtract(29, 'days'),
        endDate  : moment()
      },
      function (start, end) {
        $('#daterange-btn span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'))
      }
    )
    
	 $('.timepicker').timepicker({
      showInputs: false
    })
	
    //Date picker
    $('#datepicker').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	 $('#datepicker1').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	 $('#datepicker2').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#tr_date').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#valid_till').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#policy_date').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$(document).on('change', 'input', function() {
  // Does some stuff and logs the event to the console
  
  $('#datep_1').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    });
	
	$('#datep_2').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_3').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_4').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_5').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_6').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_7').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_8').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_9').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_10').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_11').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_12').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_13').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_14').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_15').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_16').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_17').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_18').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_19').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('#datep_20').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('.timepicker').timepicker({
      showInputs: false
    })
	
	$('.nospecial').keyup(function()
	{
		var yourInput = $(this).val();
		
			re = /[`~!@#$%^&*()_|+\-=?;:'"<>\{\}\[\]\\]/gi;
			var isSplChar = re.test(yourInput);
			if(isSplChar)
			{
				var no_spl_char = yourInput.replace(/[`~!@#$%^&*()_|+\-=?;:'"<>\{\}\[\]\\]/gi, '');
				$(this).val(no_spl_char);
			}
	});
	
});
	
	
	
	
	
	$('#datepicker1').datepicker({
		format: 'dd/mm/yyyy',
      autoclose: true
    })
	
	$('.dpicker').datepicker({
	   format: 'dd/mm/yyyy',
      autoclose: true
    })

    //iCheck for checkbox and radio inputs
    $('input[type="checkbox"].minimal, input[type="radio"].minimal').iCheck({
      checkboxClass: 'icheckbox_minimal-blue',
      radioClass   : 'iradio_minimal-blue'
    })
    //Red color scheme for iCheck
    $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
      checkboxClass: 'icheckbox_minimal-red',
      radioClass   : 'iradio_minimal-red'
    })
    //Flat red color scheme for iCheck
    $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
      checkboxClass: 'icheckbox_flat-green',
      radioClass   : 'iradio_flat-green'
    })

    //Colorpicker
    $('.my-colorpicker1').colorpicker()
    //color picker with addon
    $('.my-colorpicker2').colorpicker()

    //Timepicker
    $('.timepicker').timepicker({
      showInputs: false
    })
  })
</script>
        
	<script src="<?php echo WB_STYLE_URL; ?>sc/scripts/jquery-1.9.1.min.js" type="text/javascript"></script>
    <script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/alertify.min.js"></script>
    <?php globalAlerts();?>      
</body>
</html>
