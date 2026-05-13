<?php
get_view_header();
?>
<!-- ----------------------------------------------------------- */
    START ADMIN LOGIN SECTION
/* ----------------------------------------------------------- -->

<style>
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
        width:78%;
    }
    .form-module span {
    width: 36px !important;
    height: 38px !important;
}
.form-module .form {
    padding: 40px 10px !important;
}
.col-md-3 {
    float: left;
    width: 28%;
}
.col-md-5 {
    float: left;
    width: 35%;
}
.col-md-4 {
    float: left;
    width: 35%;
}
.login-area .col-md-6{
    margin-top:0px !important;
}
.login-area img{
    margin-top:0px !important;
}
}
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
  border-top: 5px solid #073803;
  -webkit-box-shadow: 0 1px 6px 0 rgba(0, 0, 0, 0.12), 0 1px 6px 0 rgba(0, 0, 0, 0.12);
    box-shadow: 0 1px 6px 0 rgba(0, 0, 0, 0.12), 0 1px 6px 0 rgba(0, 0, 0, 0.12);
  margin: 0 auto;
}
.form-module .form {
  padding: 40px;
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
  border: 1px solid #d9d9d9;
  margin: 0px 0 20px 0px;
  float:left;
  padding: 5.4px 15px;
  border-radius: 0px 3px 3px 0px;
  box-sizing: border-box;
  font-wieght: 400;
  -webkit-transition: 0.3s ease;
  transition: 0.3s ease;
}
.form-module select{
  width:100%;
  border: 1px solid #d9d9d9 !important;
  padding: 8px 5px !important;
  box-sizing: border-box;
  font-wieght: 400;
  -webkit-transition: 0.3s ease;
  transition: 0.3s ease;
}
.form-module input:focus {
  border: 1px solid #33b5e5;
  color: #333333;
}
.form-module .submit{
  cursor: pointer !important;
  background: #073803 !important;
  width: 100% !important;
  border: 0;
  font: 13.3333px Arial !important;
  text-transform:none !important;
  padding: 10px 15px !important;
  color: #ffffff !important;
  -webkit-transition: 0.3s ease !important;
  transition: 0.3s ease !important;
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
}
</style>

<div class="login-area">
<div class="container">
    <div class="row">
    <div class="col-md-6">
    <img style="text-align:center;margin-top: 50px;" class="img-responsive" src="<?php echo WB_STYLE_URL; ?>web/assets/images/parent.jpg" alt="">
    </div>
<div class="col-md-6" style="margin-top:70px; margin-bottom:50px;">
<div class="module form-module">
<!--<div class="form">
<h2 style="font-size:16px">The Parent Portal is currently undergoing maintenance. We should be back by 11 th July.<br/><br/>
Thank you for your patience.
</h2>
</div>-->


<div class="form">
<h2>Parent Login</h2>
<form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/parentSelf/' ?>" onsubmit="return validateForm();">
<input type="hidden" name="action" value="Parentlogin">
<div class="row">
<div class="col-md-12"><span><i class="fa fa-user"></i></span><input required type="text" name="AdmNo" placeholder="Admission No."></div>
<div class="col-md-12"><span><i class="fa fa-lock"></i></span><input type="text" name="MobileNo" placeholder="Mobile No."></div>
<div class="col-md-12" style="text-align:center">OR</div>
<div class="col-md-12">D.O.B.</div>
<div class="col-md-3">
       <select name="dob_day">
          <option value="">Day</option>
          <?php for($i=1; $i<=31; $i++) { ?>
             <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
          <?php } ?>
       </select>
       </div>

       <div class="col-md-5">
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

       <div class="col-md-4">
       <select name="dob_year">
          <option value="">Year</option>
          <?php for($i=1998; $i<=date('Y')-2; $i++) { ?>
             <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
          <?php } ?>
       </select>
</div>

<p><div class="col-md-12" style="margin-top: 10px;">

<input type="submit" value="LOGIN" class="submit">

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
get_view_footer();
?>