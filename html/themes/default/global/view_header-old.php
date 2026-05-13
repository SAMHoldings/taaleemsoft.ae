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
    <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>assets/css/main.css">
	<link rel="stylesheet" type="text/css" href="<?php echo WB_STYLE_URL; ?>assets/css/bootstrap-progressbar-3.3.4.css"/> 
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    
    <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>assets/css/login.css">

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

<div class="logo-section cf">
    <div class="container">
        <div class="col-md-6">
        	<a class="showee" href="<?php echo WB_URL; ?>"><img src="<?php echo WB_STYLE_URL; ?>assets/img/logo.png" alt=" " class="img-responsive"></a>
<a class="hidee" href="<?php echo WB_URL; ?>"><img src="<?php echo WB_STYLE_URL; ?>assets/img/small_logo1.png" alt=" " class="img-responsive"></a>
        </div>
        <div class="col-md-6">
            <div class="row">
<div style="float:right;" class="col-md-4">
                <?PHP if(isset($_SESSION['student_id']) && !empty($_SESSION['student_id'])) { ?>  
                    <h1><a href="<?php echo WB_URL; ?>parentlogout">Logout</a></h1>
                <?php } else { ?>
                	<h1><a href="<?php echo WB_URL; ?>parent_login">Login</a></h1>
                <?php } ?>    
                </div>
<div style="float:right;" class="col-md-4">
                	<h1><a target="_blank" href="http://loyolacollege.in/">B. Ed College</a></h1>
                </div>
                
                
                <div class="col-md-12">
                    <form id="search" role="form" action="#" method="post">
                        <input type="text" placeholder="Keyword" class="search" name="search"/>
                        <button type="submit" class="btn" value="">
                        	<div class="icon"><i class="fa fa-search"></i></div>
                        </button>
                    </form>
                </div>
                
            </div>
        </div>
    </div>
</div>


<!--.............END LOGO SECTION.............-->


<!--.............START MENU SECTION.............-->

<div class="menu-section cf">
    <div class="container">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
        <span class="sr-only">Toggle navigation</span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        </button>
        <div class="navbar-right">
            <div class="col-md-12">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-twitter"></i></a>
                <a href="#"><i class="fa fa-youtube"></i></a>
                <a href="#"><i class="fa fa-google-plus"></i></a>
            </div>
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
</div>

<!--.............END MENU SECTION.............-->

<!-- ----------------------------------------------------------- */
    HEADER END
/* ----------------------------------------------------------- -->