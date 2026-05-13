<?php global $adminPath; global $logoname; global $faviconname; global $getpages; global $getchildpages; global $getchildpages2; global $getchildpages3;
if (!isset($logoname)){$logoname == "logo.png";}
if (!isset($faviconname)){$faviconname == "favicon.png";}
?>
<!-- CSS
  ================================================== -->
  <link rel="shortcut icon" type="image/x-icon" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<!--[if lt IE 9]>
		<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
<!-- Favicons ================================================== -->
<link rel="shortcut icon" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" sizes="72x72" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">
<link rel="apple-touch-icon" sizes="114x114" href="<?php echo WB_STYLE_URL.'images/'.$faviconname.'';?>">


    <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>assets/css/bootstrap.css">
    <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>assets/css/main_p.css">
	<link rel="stylesheet" type="text/css" href="<?php echo WB_STYLE_URL; ?>assets/css/bootstrap-progressbar-3.3.4.css"/> 
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    
    <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>assets/css/login.css">
    
    <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>assets/css/lightboxes.css" media="screen"/>

<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.core.css">
<link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>css/alertify.default.css">

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/jquery-1.9.1.min.js"></script>

<script>
    $(document).ready(function(){
        var i = document.location.href.lastIndexOf("/");
        var currentPHP = document.location.href.substr(i+1);
		
		currentPHP = currentPHP.replace("%20", " ");
		
		var i = document.location.href.lastIndexOf("/");
		//var i = document.location.href.indexOf("/", document.location.href.lastIndexOf("/") + 1);
        var secondPHP = document.location.href.substr(i-1);
		
		
		if(currentPHP == '')
		{
			currentPHP = "home";
		}
		
        $("ul#mnu li a").removeClass('active');
        $("ul#mnu li a[rel^='"+currentPHP+"']").addClass('active');
  });
</script>
</head>

<body>

<!-- ----------------------------------------------------------- */
    HEADER START
/* ----------------------------------------------------------- -->

<!--.............START LOGO SECTION.............-->

<?php /*?><div class="logo-section cf">
    <div class="container">
        <div class="col-md-6">
        	<a class="showee" href="<?php echo WB_URL; ?>"><img style="width:13%; float:left;" src="<?php echo WB_STYLE_URL; ?>assets/img/logo.png" alt=" " class="img-responsive">
            <h3 style="float:left; font-size:30px; font-weight:800; color:#fff; margin-left: 15px;  padding-top: 9px;">Loyola School, Jamshedpur</h3>
            </a>   
<a class="hidee" href="<?php echo WB_URL; ?>"><img src="<?php echo WB_STYLE_URL; ?>assets/img/logo.png" alt=" " class="img-responsive"></a>
        </div>
        <div class="col-md-6">
            <div class="row">
<div style="float:right;" class="col-md-4">
   <h1><a href="<?php echo WB_URL; ?>page/Admission%20Form">Admission Form</a></h1>
               
                </div>
<div style="float:right;" class="col-md-4">
                	
                </div>
                
                
                <div class="col-md-12">
                
                </div>
                
            </div>
        </div>
    </div>
</div><?php */?>

<style>
.header_block {
    float: left;
    display: inline-block;
    text-align: center;
    width: 100%;
    border-bottom: 5px solid #fdcc10;
}
.header_block img {
    float: none;
    display: inline-block;
    text-align: center;
}
.header_block h1 {
    margin: 48px 0px 0px 0px;
    padding: 0;
    float: right;
    text-transform: uppercase;
}
.header_block h1 a {
    color: #fff;
    background: #ff7d03;
    background-image: linear-gradient(#c3b507, #ff7d03);
    padding: 14px 15px;
    text-decoration: none;
    border-radius: 10px;
    font-size: 15px;
    float: left;
    width: 100%;
    text-align: center;
    margin: 0;
    border: 4px solid #003399;
    -webkit-box-shadow: #878787 0px 2px 2px;
    -moz-box-shadow: #878787 0px 2px 2px;
    box-shadow: #878787 0px 2px 2px;
    -webkit-border-radius: 23px;
    -moz-border-radius: 23px;
    border-radius: 23px;
    font-size: 13px;
    font-family: arial, helvetica, sans-serif;
    padding: 10px 20px 10px 20px;
    text-decoration: none;
    display: inline-block;
    text-shadow: 2px 2px 0 rgba(0,0,0,0.3);
    font-weight: bold;
    color: #FFFFFF;
    background-color: #003299;
    background-image: -webkit-gradient(linear, left top, left bottom, from(#003399), to(#0f54de));
    background-image: -webkit-linear-gradient(top, #003399, #0f54de);
    background-image: -moz-linear-gradient(top, #003399, #0f54de);
    background-image: -ms-linear-gradient(top, #003399, #0f54de);
    background-image: -o-linear-gradient(top, #003399, #0f54de);
    background-image: linear-gradient(to bottom, #003399, #0f54de);
    filter: progid:DXImageTransform.Microsoft.gradient(GradientType=0,startColorstr=#3093C7, endColorstr=#1C5A85);
}

.header_block h1 a:hover{
	
	border:4px solid #003399;-webkit-box-shadow: #878787 0px 2px 2px ;-moz-box-shadow: #878787 0px 2px 2px ; box-shadow: #878787 0px 2px 2px ; -webkit-border-radius: 23px; -moz-border-radius: 23px;border-radius: 23px;font-size:13px;font-family:arial, helvetica, sans-serif; padding: 10px 20px 10px 20px; text-decoration:none; display:inline-block;text-shadow: 2px 2px 0 rgba(0,0,0,0.3);font-weight:bold; color: #FFFFFF;
 background-color: #d6ab05; background-image: -webkit-gradient(linear, left top, left bottom, from(#0f54de), to(#003399));
 background-image: -webkit-linear-gradient(top, #0f54de, #003399);
 background-image: -moz-linear-gradient(top, #0f54de, #003399);
 background-image: -ms-linear-gradient(top, #0f54de, #003399);
 background-image: -o-linear-gradient(top, #0f54de, #003399);
 background-image: line
 
	    background-color: #d6ab05;
	}
@media only screen and (max-width: 992px){	
.header_block h1 {
    margin: 0px 0px 15px 0px;
    padding: 0;
    float: none;
    text-transform: uppercase;
    display: inline-block;
}
span1{
	width:100% !important;
	text-align:center;
	margin:2px 0px;
	color:#039 !important;
	}
span2{
	width:100% !important;
	text-align:center;
	margin:2px 0px;
	}
}

</style>

<div class="header_block">
        <div class="container">
            <div class="col-md-8">
            	<img src="<?php echo WB_STYLE_URL.'images/'; ?>loyola_logo.png" alt="Loyola logo" title="Loyola logo" class="img-responsive">
            </div>
             <div class="col-md-4">
   			
        </div>
</div>
</div>

<!--.............END LOGO SECTION.............-->


<!--.............START MENU SECTION.............-->

<?php /*?><div class="menu-section cf">
    <div class="container">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        </button>
        <div class="navbar-right">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-twitter"></i></a>
                <a href="#"><i class="fa fa-youtube"></i></a>
                <a href="#"><i class="fa fa-google-plus"></i></a>
        </div>
        <div class="collapse navbar-collapse navbar-left">
            <ul class="nav navbar-nav">
<?php getPage(); 
while($row_page = mysqli_fetch_array($getpages)) { 
?>  

		<?php if($row_page['id'] == 1) { ?>
        <li><a href="<?php echo WB_URL; ?>"  rel="home"><?php echo $row_page['name']; ?> </a></li>
        <?php } else { 
		
		getPagechild($row_page['id']);
		$num_rows = mysqli_num_rows($getchildpages);
		$liclass= "";
		$aclass= "";
		$href = WB_URL.'page/'.$row_page['name'];
		if($num_rows > 0)
		{
			$liclass = 'class="dropdown"';
			$aclass= 'class="dropdown-toggle" data-toggle="dropdown"';
			$href = "#";
		}
		
		?>
		<li <?php echo $liclass; ?>><a <?php echo $aclass; ?> href="<?php echo $href; ?>" rel="<?php echo $row_page['name']; ?>"><?php echo $row_page['name']; ?> </a>
           
           <?php
		     
			 if($num_rows > 0)
			 {
				 ?>
                  <ul class="dropdown-menu">
                     <?php
					 while($row_childpage = mysqli_fetch_array($getchildpages)) { 
					  ?> 
                        
                        <?php
						getPagechild2($row_childpage['id']);
			            $num_rows = mysqli_num_rows($getchildpages2);
						$liclass= "";
						$aclass= "";
						$href = WB_URL.'page/'.$row_childpage['name'];
						if($num_rows > 0)
						{
							$liclass = 'class="dropdown dropdown-submenu"';
							$aclass= 'class="dropdown-toggle" data-toggle="dropdown"';
							$href = "#";
						}
						
						?> 
                         
                        <li <?php echo $liclass; ?>><a href="<?php echo $href; ?>" <?php echo $aclass; ?>><?php echo $row_childpage['name']; ?></a>
                          
                          <?php
						   if($num_rows > 0)
			               {
						  ?>
                               
                               <ul class="dropdown-menu">
									 <?php
									 while($row_childpage2 = mysqli_fetch_array($getchildpages2)) { 
									 $href = WB_URL.'page/'.$row_childpage2['name'];
									  ?> 
									<li><a href="<?php echo $href; ?>"><?php echo $row_childpage2['name']; ?></a></li>
									<?php } ?>
								</ul>
                               
                          <?php } ?>
                        
                        
                        </li>
                      <?php } ?>
                     
                  </ul>
            <?php
			 }
		     ?>
        </li>
        <?php } ?>
        
        
        
<?php
}
?>
            </ul>
        </div>
    </div>
</div><?php */?>

<!--.............END MENU SECTION.............-->

<!-- ----------------------------------------------------------- */
    HEADER END
/* ----------------------------------------------------------- -->