<?php
get_view_header();
get_fin_year();
?>
<style>
/* The Modal (background) */
.modal {
    display: none; /* Hidden by default */
    position: fixed; /* Stay in place */
    z-index: 1; /* Sit on top */
    padding-top: 100px; /* Location of the box */
    left: 0;
	margin-left:0px !important;
    top: 0;
    width: 100%; /* Full width */
    height: 100%; /* Full height */
    overflow: auto; /* Enable scroll if needed */
    background-color: rgb(0,0,0); /* Fallback color */
    background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}

/* Modal Content */
.modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
}

/* The Close Button */
.close {
    color: #aaaaaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover,
.close:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
}
</style>


<div class="login-dashboard">
<div class="plogin_dashboard">

<div class="col-md-12">
<div class="plogin_right">
<h1>Successful</h1>
<div class="plogin_data">
<p style=" padding:10px; font-family:Verdana, Geneva, sans-serif; color:#02cc00;">
<b>Your transaction is successful.</b><br/>
Order Id : <b><?php echo $_SESSION['AdmInvoiceId']; ?></b><br/>
Transaction Id : <b><?php echo $_SESSION['feeTransId']; ?></b><br/>
Bank Ref No. : <b><?php echo $_SESSION['bank_ref_no']; ?></b><br/>
Transaction Amount : <b><?php echo $_SESSION['feeTransAmt']; ?></b><br/>

<a style="color:#0005ca;" target="_blank" href="<?php echo WB_URL.'print_admfeereceiptxi?q=view&req='.urlencode(base64_encode($_SESSION['AdmFeeRcvID'])); ?>">Print Fee Receipt</a>
<br/>
<br/>

<!--<a style="color:#0005ca;" href="#">Print Application</a>-->
<?php
$_SESSION['feeTransId'] = '';
$_SESSION['AdmInvoiceId'] = '';
?>
</p>
</div>
</div>
</div>
</div>
</div>

<?php
//$_SESSION['appTokens'] = '';
//$_SESSION['AppId'] = '';

?>



<?php 
get_view_footer();
?>
