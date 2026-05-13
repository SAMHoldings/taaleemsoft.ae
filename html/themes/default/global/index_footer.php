<!--Footer-part-->

<div class="row-fluid">
  <div id="footer" class="span12"> 2026 &copy; </div>
</div>

<!--end-Footer-part-->

<script src="<?php echo WB_STYLE_URL; ?>js/jquery.min.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/jquery.ui.custom.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/bootstrap.min.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/jquery.uniform.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/bootstrap-datepicker.js"></script>
<?php /*?><script src="<?php echo WB_STYLE_URL; ?>js/select2.min.js"></script> <?php */?>
<script src="<?php echo WB_STYLE_URL; ?>js/select2.min.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/jquery.dataTables.min.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/matrix.js"></script> 
<script src="<?php echo WB_STYLE_URL; ?>js/matrix.tables.js"></script>

<script src="<?php echo WB_STYLE_URL; ?>js/tableHTMLExport.js"></script>
<script>
  
  jQuery('#csv').on('click',function(){
    jQuery("#example_export").tableHTMLExport({type:'csv',filename:'data.csv'});
  });
  
  jQuery('#csvexport').on('click',function(){
    jQuery("#datatable_export").tableHTMLExport({type:'csv',filename:'data.csv'});
  });
  
</script>


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/alertify.min.js"></script>
   <?php globalAlerts();?>

<script src="<?php echo WB_STYLE_URL; ?>js/bootstrap-colorpicker.js"></script> 
 
<script src="<?php echo WB_STYLE_URL; ?>js/matrix.form_common.js"></script> 



</body>
</html>