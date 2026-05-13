<?php base_header($site_title,$ACTION[0]);?>

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.core.css">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.default.css">

<link rel="shortcut icon" type="image/x-icon" href="<?php echo WB_STYLE_URL; ?>images/favicon.png">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/matrix-login.css" />
<link href="<?php echo WB_STYLE_URL; ?>newadmin/assets/css/style.css" rel="stylesheet">
  </head>
  


<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.js"></script>
<script>
$(document).ready(function() {
	
	 $("#t_finyear").change(function() {
		
		var finyear = $('#t_finyear').val();
		
		if(finyear == '2019')
		{
			 var url = 'http://siteclues.in/soft/loyo';
			 $(location).prop('href', url);
		}
	
     });		
});


</script>



  <style>
  body, html {
  height:100%;
    background: #f8fafb;
    overflow-x: hidden;
    margin:0 !important;
    font-family: 'Dosis', sans-serif;
}

btn {
    border-radius: 0

  
}
.btn:focus, .btn:active, .btn.active, .btn:active:focus {
    outline: 0;
  border-radius: 0
}



.btn-larger {
    padding: 15px 40px !important;
    border:2px solid #F7CA18 !important;;
    border-radius: 0px !important;;
    text-transform: uppercase;
    font-family: 'Dosis', sans-serif;
    font-size: 18px;
    font-weight: 300;
    color: #F7CA18;
    background-color: transparent;
    -webkit-transition: all .6s;
    -moz-transition: all .6s;
    transition: all .6s;
  

}
.btn-larger:hover, .btn-larger:focus, .btn-larger:active, .btn-larger.active, .open .dropdown-toggle.btn-larger {
    border-color: #F7CA18;
    color: #fff;
    background-color: #F7CA18;
  border-radius: 0
}
.btn-larger:active, .btn-larger.active, .open .dropdown-toggle.btn-larger {
    background-image: none;
}
.btn-larger.disabled, .btn-larger[disabled], fieldset[disabled] .btn-larger, .btn-larger.disabled:hover, .btn-larger[disabled]:hover, fieldset[disabled] .btn-larger:hover, .btn-larger.disabled:focus, .btn-larger[disabled]:focus, fieldset[disabled] .btn-larger:focus, .btn-larger.disabled:active, .btn-larger[disabled]:active, fieldset[disabled] .btn-larger:active, .btn-larger.disabled.active, .btn-larger[disabled].active, fieldset[disabled] .btn-larger.active {
    border-color: #AEA8D3;
    background-color: #AEA8D3;
}
.btn-larger .badge {
    color: #AEA8D3;
    background-color: #fff;
}

div#form {
    color: #fff;
    background-attachment: scroll;
    background:url(inc/style.lib/assets/img/loyola_school_building.jpg) #1c1e21;
    background-position: top center;
    background-repeat: none;
    -webkit-background-size: cover;
    -moz-background-size: cover;
    background-size: cover;
    -o-background-size: cover;
  min-height:100%;

}

#userform p {
    font-size: 14px;
    margin-bottom: 5px;
}
#userform ul {
    list-style-type: none;
    padding: 0;
    margin-bottom: 0px;
}
#userform {
    box-shadow:0px 0px 5px #ccc;
    padding:10px 0px 10px;
}
hr{
    margin-top:10px;
}
 @media (min-width: 768px) {
#userform {
}
}
#userform .nav-tabs.nav-justified > li > a {
    text-transform: uppercase;
    font-size: 20px;
    color: #F7CA18;
    background-color: rgba(90,90,90,0.5);
}
#userform .nav-tabs.nav-justified > .active > a, #userform .nav-tabs.nav-justified > .active > a:hover, #userform .nav-tabs.nav-justified > .active > a:focus {
    border: 0;
    background: #F7CA18;
    color: white;
    border-radius: 0;
}
#userform .nav-justified > li > a {
    margin-bottom: 0;
    -webkit-transition: all .6s;
    -moz-transition: all .6s;
    transition: all .6s;
}
#userform .nav-justified > li > a:hover {
    background: #AEA8D3;
    color: #FFF;
}
#userform .nav-tabs > li > a {
    border: 0px solid transparent;
    border-radius: 0
}
#userform .nav-tabs.nav-justified > li > a:hover {
    background: #F7CA18;
    color: #FFF;
    border-radius: 0;
    border: 0;
    -webkit-transition: all .6s;
    -moz-transition: all .6s;
    transition: all .6s;
}
#userform .nav-tabs > li.active > a, #userform .nav-tabs > li.active > a:hover, #userform .nav-tabs > li.active > a:focus {
    color: #F7CA18;
    cursor: default;
    background-color: transparent;
    border: 0;
    -webkit-transition: all .6s;
    -moz-transition: all .6s;
    transition: all .6s;
}
 @media (min-width: 768px) {
#userform .nav-tabs.nav-justified > li > a {
    border: 0;
    -webkit-transition: all .6s;
    -moz-transition: all .6s;
    transition: all .6s;
}
#userform .nav-tabs.nav-justified > li > a:hover {
    background-color: #F7CA18;
    border-color: transparent;
    border: 0;
    -webkit-transition: all .6s;
    -moz-transition: all .6s;
    transition: all .6s;
}
}
 @media (max-width: 768px) {
.nav-justified > li {
    display: table-cell !important;
    width: 1% !important;
}
.nones{
    display:none;
}
.w-100{
    margin:0 -30px;
}
}
#userform .nav-tabs {
    border-bottom: 0px solid #ddd;
}
#userform .tab-pane h2 {
    margin: 10px 0;
    color: #444089;
    font-family: 'Dosis', sans-serif;
    font-weight: 600;
}
#userform .tab-pane p.lead {
    margin-top: 20px;
}
#userform .tab-content {
    padding: 0px 30px;
}
#userform .form-group {
    margin-bottom: 0px;
    color: #FFF;
}
#userform .form-group input, #userform .form-group textarea {
    padding: 10px;
}
#userform .form-group input.form-control {
    height: 40px;
    background-color: rgb(255 255 255 / 80%);
    color: #6a6666;
    border-radius: 4px;
    border: 1px solid #ccc;
    margin-bottom: 10px;
    margin-top: 10px;
}
#userform .form-group select.form-control {
    height: 40px;
    background-color: rgb(255 255 255 / 80%);
    color: #6a6666;
    border-radius: 4px;
    border: 1px solid #ccc;
    margin-bottom: 30px;
    margin-top: 10px;
}
#userform .form-control {
    border-radius: 0;
    border: 1px solid #fff;
}
#userform .form-control:focus {
    border-color: #F7CA18;
    box-shadow: none;
}
 #userform::-webkit-input-placeholder {
 text-transform: uppercase;
font-family: 'Dosis', sans-serif;
font-weight: 700;
 color: #bbb;
}
#userform #signup .form-group label {
    position: relative;
    left: 0px;
    top: 0px;
    color: #6a6666;
    -webkit-transition: all 0.25s ease;
    transition: all 0.25s ease;
    -webkit-backface-visibility: hidden;
    pointer-events: none;
    font-size: 12px;
    font-weight: 300
}
#userform #signup .form-group label .req {
    margin: 2px;
    color: #F7CA18;
}
#userform #signup .form-group label.active {
    -webkit-transform: translateY(0px);
    -ms-transform: translateY(0px);
    transform: translateY(0px);
    left: 2px;
    font-size: 12px;
}
#userform #signup .form-group label.active .req {
    opacity: 0;
}
#userform label.highlight {
    color: #ffffff;
}
#userform #login .form-group label {
    position: relative;
    left: 0px;
    top: 0px;
    color: #6a6666;
    -webkit-transition: all 0.25s ease;
    transition: all 0.25s ease;
    -webkit-backface-visibility: hidden;
    pointer-events: none;
    font-size: 12px;
    font-weight: 300
}
#userform #login .form-group label .req {
    margin: 2px;
    color: #F7CA18;
}
#userform #login .form-group label.active {
    -webkit-transform: translateY(0px);
    -ms-transform: translateY(0px);
    transform: translateY(0px);
    left: 2px;
    font-size: 12px;
}
#userform #login .form-group label.active .req {
    opacity: 0;
}

.mrgn-30-top {
    margin-top: 30px
}
.fotr{
    float:left;
    width:100%;
    position:absolute;
    bottom:0;
    padding:15px 0px;
    background:#002466;
}
.fotr p {
    color:#fff;
    margin:0;
    text-align:center;
    font-size:14px;
    text-decoration:none;
    
}
.fotr p a{
    color:#fff;
    text-align:center;
    font-size:14px;
    text-decoration:none;
}
.mr-auto, .mx-auto {
    margin-right: auto !important;
    margin:0 auto;
}
.mt-10, .my-10 {
    margin-top: 10rem !important;
}
.align-items-center {
    align-items: center !important;
}
.d-flex {
    display: flex !important;
}
.mb-5, .my-5 {
    margin-bottom: 3rem !important;
}
.mt-5, .my-5 {
    margin-top: 3rem !important;
}
.ms-content-wrapper .row {
    margin-left: 0;
    margin-right: 0;
    display: flex;
    flex-wrap: wrap;
}
.nav-tabs.nav-justified>li {
    float: none;
    text-align: center;
}
.active .btn{
    background:#357ffa;
    color: #fff;
}
.btn {
    border-radius: 4px;
    padding: 1rem 1rem;
    margin-top: 0;
}
.mrgn-20-bottom {
    margin-bottom: 20px;
}
.logo{
    width:100%;
    float:none;
    display:inline-block;
    text-align:center;
    border-bottom:1px solid #ddd;
    padding-bottom:10px;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
}
img{
    max-width:100%;
}
.logos img {
    max-width: 50px;
    float: left;
}
.logos h1 {
    font-size: 25px;
    /*float: left;*/
    text-transform: uppercase;
    line-height: 26px;
    margin-left: 10px;
    margin-top: 6px;
    color: #305277;
    font-weight: 700;
    font-family: "Open Sans", sans-serif;
}
.logos h1 span {
    font-size: 14px;
    text-transform: none;
    text-align: center;
}
  </style>
<script src="https://use.fontawesome.com/ff258fed17.js"></script>
<body>
<div class="page-wrapper chiller-theme" style="background: #f8fafb;">    
    <main class="page-contents">
        <div class="container-fluid">
            <div class="row">
        <div class="logo">
            <div class="col-md-4"></div>
            <div class="col-md-4">
              <div class="logos"><a href="<?php echo WB_URL; ?>">
                  <!--<img src="assets/img/logo.png" class="ADL main-logo" alt="">-->
                  </a>
                 <h1><?php schoolGenSett(); echo $School_Name; ?><br>
                 <!--<span>-->
                 <!--    ( Affiliated to, CISCE New Delhi Regd.JH043 )</span>-->
                     </h1>
              </div>
            </div>
            <div class="col-md-4"></div>
            </div>
            </div>
            </div>
    <div class="container-fluid">
      <div class="ms-content-wrapper">
          <div class="row">
				<!-- left -->
				<div class="col-12 col-md-6 col-lg-6 d-md-flex align-items-center">
					<div class="w-100 all-text-white">
						<div class="justify-content-center align-self-center">
							<!-- Login Baneer Start -->
							
							 <img class="nones" src="<?php echo WB_STYLE_URL; ?>img/login_screen.png" alt="">
							<!-- Login Baneer End -->
						</div>
						
					</div>
				</div>
				<!-- Right -->
				<div class="col-12 col-md-6 col-xl-7 mx-auto my-5">
					<div class="row h-100">
						<div class="col-12 col-md-10 col-lg-8 text-left mx-auto d-flex align-items-center">
							<div class="w-100">
							    
                        							     <div id="userform">
                                <ul class="nav nav-tabs nav-justified" role="tablist">
                                  <li><span class="btn btn-pill btn-outline-primary" href="#signup"  role="tab" data-toggle="tab">Admin Login</span></li>
                                  <li class="active"><span class="btn btn-pill btn-outline-primary" href="#login"  role="tab" data-toggle="tab">Teacher Login</span></li>
                                </ul>
                                <hr></hr>
                                <div class="tab-content">
                                
                                  <div class="tab-pane fade in" id="signup">
                                    <h2 class="text-uppercase text-center"> Login for Admin</h2>
                                    <?php
                        			  get_active_fin_year();
                        			  $s_finyear = $fin_year;
                        			?>
                                    
                                    <form id="signup" method="post" action="<?php echo WB_URL.'users/userSelf/' ?>">
                                    <input type="hidden" name="action" value="login">
                                      
                                      <div class="row">
                                        <div class="col-xs-12 col-sm-12">
                                          <div class="form-group">
                                            <!--<label>Username<span class="req">*</span> </label>-->
                                            <select name="finyear" class="form-control" id="finyear" required>
                        						<?php
                                                  get_all_fin_year_desc();
                                                  while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                ?>
                                                 <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                 <?php } ?>
                                           </select>
                                          </div>
                                        </div>
                                      </div>
                                      
                                          <div class="form-group">
                                            <label><i class="fa fa-user"></i> &nbsp; Username<span class="req">*</span> </label>
                                            <input type="text" class="form-control" id="admin_email" name="admin_email" placeholder="Username" required data-validation-required-message="Username" autocomplete="off">
                                            <p class="help-block text-danger"></p>
                                          </div>

                                      
                                      <div class="form-group">
                                        <label><i class="fa fa-key"></i> &nbsp; Password<span class="req">*</span> </label>
                                        <input type="password" class="form-control" id="admin_pass"  name="admin_pass" placeholder="Password" required data-validation-required-message="Please enter your password" autocomplete="off">
                                        <p class="help-block text-danger"></p>
                                      </div>
                                      <div class="mrgn-30-top">
                                        <button type="submit" class="btn btn-primary has-icon mrgn-20-bottom"/>
                                        Log in
                                        </button>
                                      </div>
                                    </form>
                                  </div>
                                  
                                  <div class="tab-pane fade active in" id="login">
                                    <h2 class="text-uppercase text-center"> Login for Teacher</h2>
                                    <form id="login" method="post" action="<?php echo WB_URL.'users/teacherSelf/' ?>" onSubmit="return validateForm();">
                                    <input type="hidden" name="action" value="Teacherlogin">
                                      
                                      <div class="row">
                                        <div class="col-xs-12 col-sm-12">
                                          <div class="form-group">
                                            <select name="t_finyear" class="form-control" id="t_finyear" required>
                        						<?php
                                                  get_all_fin_year_desc();
                                                  while($row_finyear = mysqli_fetch_array($get_allfinyear)) {
                                                ?>
                                                 <option value="<?php echo $row_finyear['finyear'] ?>" <?php if($s_finyear == $row_finyear['finyear']) { echo 'selected="selected"'; } ?>><?php echo $row_finyear['from_to'] ?></option>
                                                 <?php } ?>
                                           </select>
                                          </div>
                                        </div>
                                      </div>
                                      
                                      <div class="form-group">
                                        <label><i class="fa fa-user"></i> &nbsp;  Username<span class="req">*</span> </label>
                                        <input type="text" class="form-control" id="userName" name="userName" placeholder="Username" required data-validation-required-message="Username" autocomplete="off">
                                        <p class="help-block text-danger"></p>
                                      </div>
                                      <div class="form-group">
                                        <label><i class="fa fa-key"></i> &nbsp;  Password<span class="req">*</span> </label>
                                        <input type="password" class="form-control" id="passWord" name="passWord" placeholder="Password" required data-validation-required-message="Password" autocomplete="off">
                                        <p class="help-block text-danger"></p>
                                      </div>
                                      <div class="mrgn-30-top">
                                        <button type="submit" class="btn btn-primary has-icon mrgn-20-bottom"/>
                                        Log in
                                        </button>
                                      </div>
                                    </form>
                                  </div>
                                  
                                </div>
                              </div>
							</div>
						</div>
					</div>
				</div>
			</div>
    </div>
    </div>
  </main>
</div>
    

<div class="fotr">
    <div class="container">
        <p>Powered by <a href="http://3scs.in/">3SCS</a></p>
        </div>
    </div>
<script>
$('#form').find('input, textarea').on('keyup blur focus', function (e) {
  
  var $this = $(this),
      label = $this.prev('label');

      if (e.type === 'keyup') {
            if ($this.val() === '') {
          label.removeClass('active highlight');
        } else {
          label.addClass('active highlight');
        }
    } else if (e.type === 'blur') {
        if( $this.val() === '' ) {
            label.removeClass('active highlight'); 
            } else {
            label.removeClass('highlight');   
            }   
    } else if (e.type === 'focus') {
      
      if( $this.val() === '' ) {
            label.removeClass('highlight'); 
            } 
      else if( $this.val() !== '' ) {
            label.addClass('highlight');
            }
    }

});

$('.tab a').on('click', function (e) {
  
  e.preventDefault();
  
  $(this).parent().addClass('active');
  $(this).parent().siblings().removeClass('active');
  
  target = $(this).attr('href');

  $('.tab-content > div').not(target).hide();
  
  $(target).fadeIn(800);
  
});
</script>
<script src="//code.jquery.com/jquery-1.11.3.min.js"></script>
<!-- Latest compiled and minified JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
<script src="<?php echo WB_STYLE_URL; ?>js/matrix.login.js"></script> 

<script src="<?php echo WB_STYLE_URL; ?>js/jquery.min.js"></script>  
  
  <script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/alertify.min.js"></script>
   <?php globalAlerts();?> 
</body>
</html>
