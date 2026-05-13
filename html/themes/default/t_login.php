<?php
get_view_header();
?>
<!-- ----------------------------------------------------------- */
    START ADMIN LOGIN SECTION
/* ----------------------------------------------------------- -->

<style>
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
  border-top: 5px solid #33b5e5;
  -webkit-box-shadow: 0 1px 6px 0 rgba(0, 0, 0, 0.12), 0 1px 6px 0 rgba(0, 0, 0, 0.12);
    box-shadow: 0 1px 6px 0 rgba(0, 0, 0, 0.12), 0 1px 6px 0 rgba(0, 0, 0, 0.12);
  margin: 0 auto;
}
.form-module .form {
  padding: 40px 40px 10px 40px;
  float:left;
  width:100%;
  text-align:left;
}
.form-module .form:nth-child(2) {
  display: block;
}
.form-module h2 {
  margin: 0 0 20px;
  color: #33b5e5;
  font-size: 18px;
  font-weight: 400;
  line-height: 1;

}
.form-module input {
  outline: none;
  display: block;
  width: 85%;
  border: 1px solid #d9d9d9;
  margin: 8px 0 20px 0px;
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
  background: #33b5e5 !important;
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
.row{
display:block;
}
.form-module span {
  background-color: #e9e9e9;
  border-radius: 3px 0px 0px 3px;
  border-right: 3px solid #d5d5d5;
  color: #36b5e4;;
  display: block;
  float: left;
  line-height: 40px;
  text-align: center;
  width: 15%;
  height: 40.5px;
}
@media (max-width: 992px) {
.col-md-12{
float:left;
width:100%;
padding:0px;
}
.col-md-3{
float:left;
width:100%;
padding:0px;
}
.col-md-4{
float:left;
width:100%;
padding:0px;
}
.col-md-5{
float:left;
width:100%;
padding:0px;
}
}
</style>

<div class="login-area">
<div class="container">
<div class="plogin">
<div class="module form-module">
<div class="form">
<h2>Teacher Login</h2>
<form role="form" method="post" name="plogin-form" class="plogin-form" action="<?php echo WB_URL.'users/teacherSelf/' ?>" onsubmit="return validateForm();">
<input type="hidden" name="action" value="Teacherlogin">
<div class="row">
<p><div class="col-md-12"><span><i class="fa fa-user"></i></span><input required type="text" name="userName" placeholder="Username"></div></p>
<p><div class="col-md-12"><span><i class="fa fa-lock"></i></span><input required type="password" name="passWord" placeholder="Password"></div></p>

<p><div class="col-md-12">
<input type="submit" value="LOGIN" class="submit">
</div></p>
</div>
</form>
</div>

</div>
</div>
</div>
</div>


<!-- ----------------------------------------------------------- */
    END ADMIN LOGIN SECTION
/* ----------------------------------------------------------- -->
<?php 
get_view_footer();
?>