<?php
get_p_header();
get_p_sidebar();
?>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Payment Failed
        <small></small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo WB_URL.'dashboard' ?>"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="#">Payment Failed</a></li>
      </ol>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <!-- /.box -->
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Payment Failed
              </h3>
            </div>
            <!-- /.box-header -->


<div class="box-body">
<div class="col-md-12">
<div class="plogin_right">
<h1>Declined</h1>
<div class="plogin_data">
<p style=" padding:10px; font-family:Verdana, Geneva, sans-serif; color:#d61010;">
<b>Your transaction has been declined.</b><br/>
Transaction Id : <b><?php echo $_SESSION['feeTransId']; ?></b><br/>
<br/>
<br/>

<p style=" padding:10px; font-family:Verdana, Geneva, sans-serif; color:#d61010; font-size:12px;">
Dear Sir/Madam,
<br/>
<br/>
In case your account has been debited and payment receipt not got generated, We will check the payment status with bank within 72 hours and update the payment status in system along with receipt.
</p>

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