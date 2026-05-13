<?php
get_view_header_mobile();
?>
<!-- ----------------------------------------------------------- */
    START ADMIN LOGIN SECTION
/* ----------------------------------------------------------- -->

<style>

body{
  background:#fff;
}
/* Form Module */
.form-module {
  position: relative;
  background: #ffffff;
  max-width: 420px;
  float:none;
  display:inline-block;
  width: 100%;
  margin: 0 auto;
}
.form-module .form {
  padding: 0px 20px;
  float:left;
  width:100%;
  text-align:left;
}
.form-module .form:nth-child(2) {
  display: block;
}
.form-module h2 {
  margin: 0 0 20px;
  color: ##073803;
  font-size: 18px;
  font-weight: 400;
  line-height: 1;

}
.form-module input {
    outline: none;
    display: block;
    width: 85%;
    border-bottom: 1px solid #d9d9d9 !important;
    margin: 0px 0 20px 0px;
    float: left;
    padding: 5px 0px;
    border-radius: 0px 3px 3px 0px;
    box-sizing: border-box;
    font-weight: 400;
    -webkit-transition: 0.3s ease;
    transition: 0.3s ease;
    border: none;
    font-size: 13px;
}
.form-module select{
  width:100%;
  border: 1px solid #d9d9d9 !important;
  padding: 5px 0px !important;
  box-sizing: border-box;
  font-wieght: 400;
  font-size:11px;
  -webkit-transition: 0.3s ease;
  transition: 0.3s ease;
  background:#fff;
}
.form-module input:focus {
  border: 1px solid #33b5e5;
  color: #333333;
}
.form-module .submit{
  cursor: pointer !important;
  background: #556fef !important;
  width: 100% !important;
  border: 0;
  font: 13.3333px Arial !important;
  text-transform:none !important;
  padding: 12px 15px !important;
  color: #ffffff !important;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
      border-radius: 15px;
}
.form-module button:hover {
  background: #178ab4 !important;
}
.form-module .cta {
  background: #f2f2f2;
  width: 100%;
  padding: 15px 40px;
  box-sizing: border-box;
  color: #666666;
  font-size: 12px;
  text-align: center;
  float:left;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}
.form-module .cta:hover {
  background: #178ab4 ;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
}
.form-module .cta:hover a{
  color:#fff;
}
.form-module .cta a {
  color: #333333;
  text-decoration: none;
}
.form-module span {
  background-color: #e9e9e9;
  border-radius: 3px 0px 0px 3px;
  border-right: 3px solid #d5d5d5;
  color: #073803;
  display: block;
  float: left;
  line-height: 40px;
  text-align: center;
  width: 50px;
  height: 40.5px;
}
.plogin{
    float: none;
    display: inline-block;
    text-align: center;
    width: 100%;
    margin: 40px 0px;
    padding: 0;
}
@media (max-width: 992px){
    .col-md-12{
        float:left;
        width:100%;
    }
    .col-md-3{
        float:left;
        width:100%;
    }
    .col-md-4{
        float:left;
        width:100%;
    }
    .col-md-5{
        float:left;
        width:100%;
    }
    .form-module input{
        width:100%;
    }
    .form-module span{
        display:none;
    }
}
.ctr{
    position:relative;
    width:100%;
}
.ctr:before{
    content: "";
    width: 45%;
    height: 1px;
    position: absolute;
    top: 13px;
    left: 0;
    border: 1px dashed;
}
.ctr:after{
    content: "";
    width: 45%;
    height: 1px;
    position: absolute;
    top: 13px;
    right: 0;
    border: 1px dashed;
}
.green{
    background:#556fef;
    float: none;
    text-align: center;
    padding:50px 0px;
}
.imgss{
    border-radius: 50%;
    width: 100px;
    height: 100px;
    float: none;
    text-align: center;
    padding: 5px;
    display: inline-block;
    background: #fff;
}
.imgss img {
    float: none;
    display: inline-block;
    text-align: center;
    max-width: 100%;
    padding: 12px;
}
label {
    font-size: 14px;
    color: darkblue;
    font-weight: 600;
}
</style>

<div class="login-area">
<div class="container">
    <div class="row">
    <div class="col-md-12 green">
        <div class="imgss">
    <img class="img-responsive" src="<?php echo WB_STYLE_URL; ?>web/assets/images/school.png" alt="">
    </div>
    </div>
<div class="plogin col-md-12 mx-auto">
<div class="module form-module">
<!--<div class="form">
<h2 style="font-size:16px">The Parent Portal is currently undergoing maintenance. We should be back by 11 th July.<br/><br/>
Thank you for your patience.
</h2>
</div>-->


<div class="form">
<form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/parentSelf/' ?>" onsubmit="return validateForm();">
<input type="hidden" name="action" value="Parentlogin">
<div class="row">
<p><div class="col-md-12"><span><i class="fa fa-user"></i></span><label><i class="fa fa-user"></i> &nbsp; Admission No.</label><input required type="text" name="AdmNo" placeholder="ex. 000/00"></div></p>
<p><div class="col-md-12"><span><i class="fa fa-lock"></i></span><label><i class="fa fa-phone"></i> &nbsp; Mobile No.</label><input type="number" name="MobileNo" placeholder="xxxxxxxxxx"></div></p>
<p><div class="col-md-12 ctr" style="text-align:center">OR</div></p>
<p><div class="col-md-12" style="margin-top:20px;"><label><i class="fa fa-calendar-o"></i> &nbsp; D.O.B.</label</div></p>
<p>
    <div class="row">
        <div class="col-md-4 col-sm-4">
       <select name="dob_day">
          <option value="">Day</option>
          <?php for($i=1; $i<=31; $i++) { ?>
             <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
          <?php } ?>
       </select>
       </div>
        
       <div class="col-md-4 col-sm-4">
       <select name="dob_month">
          <option value="">Month</option>
          <option value="1">January</option>
          <option value="2">February</option>
          <option value="3">March</option>
          <option value="4">April</option>
          <option value="5">May</option>
          <option value="6">June</option>
          <option value="7">July</option>
          <option value="8">August</option>
          <option value="9">September</option>
          <option value="10">October</option>
          <option value="11">November</option>
          <option value="12">December</option>
       </select>
       </div>

       <div class="col-md-4 col-sm-4">
       <select name="dob_year">
          <option value="">Year</option>
          <?php for($i=1998; $i<=date('Y')-2; $i++) { ?>
             <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
          <?php } ?>
       </select>
</div>
<div></div></p>

<p><div class="col-md-12" style="margin-top: 30px;">

<input type="submit" value="LOGIN" class="submit">
<p style="font-size: 13px; color: #ef5555;">If you don't have a login credential, please contact your school administrator.</p>

</div></p>
</div>
</form>
</div>

</div>
</div>
</div>
</div>

<script>
function validateForm()
{
  var adm_no =document.forms["plogin-form"]["AdmNo"].value;
  var mobile_no =document.forms["plogin-form"]["MobileNo"].value;
  var dob_day =document.forms["plogin-form"]["dob_day"].value;
  var dob_month =document.forms["plogin-form"]["dob_month"].value;
  var dob_year =document.forms["plogin-form"]["dob_year"].value;

  if (adm_no == '')
  {
  alert("Please enter Admission No.");
  return false;
  }
  
  if (mobile_no == '')
  {
      if (dob_day == '' || dob_month == '' || dob_year == '')
	  {
		  alert("Please enter Mobile No. OR D.O.B.");
		  return false;
	  }
  }
  
  if (dob_day == '' || dob_month == '' || dob_year == '')
  {
	  if (mobile_no == '')
	  {
	  alert("Please enter Mobile No. OR D.O.B.");
	  return false;
	  }
  }
  
}
</script>

<!-- ----------------------------------------------------------- */
    END ADMIN LOGIN SECTION
/* ----------------------------------------------------------- -->
<?php 
get_view_footer_mobile();
?>