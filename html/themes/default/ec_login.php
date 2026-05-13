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
}
body{
  background:#e9e9e9;
}
/* Form Module */
.form-module {
  position: relative;
  background: #ffffff;
  max-width: 420px;
  float:none;
  display:inline-block;
  width: 100%;
  border-top: 5px solid #033f9a;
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
  color: #033f9a;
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
  padding: 10px 15px;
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
  background: #033f9a !important;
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
  color: #033f9a;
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

<div class="plogin">
<a target="_blank" style="background:#00388e; color:#fff; padding:10px; margin-top:10px;" href="<?php echo WB_UPLOAD_PICS_URL.'ICSE 2020 Examination - Choice to appear for the Remaining Papers.pdf'; ?>">View Circular for ICSE</a>
          &nbsp;
            
            <a target="_blank" style="background:#00388e; color:#fff; padding:10px; margin-top:10px;" href="<?php echo WB_UPLOAD_PICS_URL.'ISC 2020 Examination - Choice to appear for the Remaining Papers.pdf'; ?>">View Circular for ISC</a>
</div>

<div class="plogin">
<div class="module form-module">
<div class="form">
<h2>Login</h2>
<form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/ecSelf/' ?>" onsubmit="return validateForm();">
<input type="hidden" name="action" value="Parentlogin">
<div class="row">
<p><div class="col-md-12"><span><i class="fa fa-user"></i></span><input required type="text" name="AdmNo" placeholder="Admission No."></div></p>
<p><div class="col-md-12"><span><i class="fa fa-lock"></i></span><input type="text" name="MobileNo" placeholder="Mobile No."></div></p>
<p><div class="col-md-12" style="text-align:center">OR</div></p>
<p><div class="col-md-12">D.O.B.</div></p>
<p><div class="col-md-3">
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
</div></p>

<p><div class="col-md-12" style="margin-top: 10px;">

<input type="submit" value="LOGIN" class="submit">

</div></p>
</div>
</form>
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