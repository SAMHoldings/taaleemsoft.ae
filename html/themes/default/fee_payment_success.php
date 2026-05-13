<?php
get_p_header();
get_p_sidebar();
?>
<div class="content-wrapper">
       
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Payment Success
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo WB_URL.'dashboard' ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Payment Success</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Payment Success
              </h3>
            </div>
            <!-- /.box-header -->


<div class="box-body">
<div class="col-md-12">
<div class="plogin_right">
<h1>Sucessful</h1>
<div class="plogin_data">
<p style=" padding:10px; font-family:Verdana, Geneva, sans-serif; color:#02cc00;">
<b>Your transaction is successful.</b><br/>
Order Id : <b><?php echo $_SESSION['feeOrderId']; ?></b><br/>
Transaction Id : <b><?php echo $_SESSION['feeTransId']; ?></b><br/>
<!--Bank Ref No. : <b><?php echo $_SESSION['fee_bank_ref_no']; ?></b><br/>-->
Transaction Amount : <b><?php echo $_SESSION['feeTransAmt']; ?></b><br/>
<br/>
<br/>
<?php if($_SESSION['student_id'] != 1430) { ?>
<a style="color:#0005ca;" target="_blank" href="<?php echo WB_URL.'print_feereceipt?q=view&token='.$_SESSION['parentTokens'].'&req='.urlencode(base64_encode($_SESSION['FeeRcvID'])); ?>">Print Fee Receipt</a>
<?php  } ?>
<!--<a style="color:#0005ca;" href="#">Print Application</a>-->
<?php
$_SESSION['feeOrderId'] = '';
$_SESSION['InvoiceId'] = '';
$_SESSION['feeTransId'] = '';
$_SESSION['feeTransAmt'] = '';
$_SESSION['feeTransStatus'] = '';
$_SESSION['FeeRcvID'] = '';
?>
</div>
   
</form>            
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

<?php 
get_p_footer();
?>
