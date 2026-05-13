<?php global $getpages; global $post_heading; global $post_content; ?>

<div class="footer">
	<div class="container">
    	<div class="col-md-4">
        	<a href="#"><img src="<?php echo WB_STYLE_URL; ?>assets/img/footer_logo.png" class="img-responsive"></a>
        </div>
        
        <div class="col-md-4">
        	<h1>Quick Links</h1>
            <ul>
            	<li><a href="<?php echo WB_URL.'about'; ?>">About Loyola School</a></li>
                <li><a href="<?php echo WB_URL.'about'; ?>">Mission, Vision </a></li>
                <li><a href="<?php echo WB_URL.'about'; ?>">School Crest</a></li>
                <li><a href="<?php echo WB_URL.'about'; ?>">Administration</a></li>
                <li><a href="<?php echo WB_URL.'about'; ?>">Faculty</a></li>
                <li><a href="<?php echo WB_URL.'about'; ?>">Facilities</a></li>
                <li><a href="<?php echo WB_URL.'contact'; ?>">Contacts</a></li>

            </ul>
            
            <!--<ul>
            	<li><a href="#">About Loyola School</a></li>
                <li><a href="#">Mission, Vision</a></li>
                <li><a href="#">School Crest</a></li>
                <li><a href="#">Administration</a></li>
                <li><a href="#">Faculty</a></li>
                <li><a href="#">Facilities</a></li>
                <li><a href="#">School / Class Timings</a></li>

            </ul>-->
        </div>
        <div class="col-md-4">
        	<h1>Quick Contacts</h1>
            <p><i class="fa fa-map-marker"></i>Address : Loyola School, Beldih Triangle, Circuit House Area, Bistupur, Jamshedpur - 831001, Jharkhand </p>
			<p><i class="fa fa-phone"></i>Phone : +91-657-2231795</p>
            <p><i class="fa fa-envelope"></i>Email : loyolajsr@gmail.com</p>
        </div>
    </div>
</div>

<div class="footer-bottom">
	<div class="container">
    	<div class="col-md-6">
        <p>Stay Connected :  &nbsp; 
        <a href="#"><i class="fa fa-facebook"></i></a>
        <a href="#"><i class="fa fa-twitter"></i></a>
        <a href="#"><i class="fa fa-youtube"></i></a>
        <a href="#"><i class="fa fa-linkedin"></i></a>
        </p>
        </div>
        <div class="col-md-6">
        	<p class="pull-right"> Powered By <a target="_blank" href="http://3scs.in/">3scs</a></p>
        </div>
    </div>
</div>

<script>
function toggle(IDS) {
  var sel = document.getElementById('pg').getElementsByTagName('div');
  for (var i=0; i<sel.length; i++) { 
    if (sel[i].id != IDS) { sel[i].style.display = 'none'; }
  }
  var status = document.getElementById(IDS).style.display;
  if (status == 'block') { document.getElementById(IDS).style.display = 'block'; }
                    else { document.getElementById(IDS).style.display = 'block'; }
  return false;
}


$(document).ready(function () {
    $('.side-nav li').click(function(e) {

        $('.side-nav li').removeClass('active');

        var $this = $(this);
        if (!$this.hasClass('active')) {
            $this.addClass('active');
        }
        //e.preventDefault();
    });
});




    $(function(){
$('#MainMenu').find('> li').click(function(){
    $(this).find('ul')
    .stop(true, true).slideToggle(400); 
    return false;       
});    
});




$(document).ready(function () {
    $('.side-nav1 li ul li').click(function(e) {

        $('.side-nav1 li ul li').removeClass('active');

        var $this = $(this);
        if (!$this.hasClass('active')) {
            $this.addClass('active');
        }
        //e.preventDefault();
    });
});



    $(function(){
$('#MainMenu1').find('> li').click(function(){
    $(this).find('ul')
    .stop(true, true).slideToggle(400); 
    return false;       
});    
});

$(function(){
$('#MainMenu2').find('> li').click(function(){
    $(this).find('ul')
    .stop(true, true).slideToggle(400); 
    return false;       
});    
});
</script>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>assets/js/gallery.flexisel.js"></script>
  <script>
 $(document).ready(function() {
      $("#owl-demo1").owlCarousel({
        autoplay: true,
		autoplayspeed: 3000, 
        items : 3,
		margin: 10,
        responsive: { 0: { items: 1 }, 600: { items: 2  }, 1000: { items: 3} }
      });

    });
</script>

<script>
 $(document).ready(function() {
      $("#owl-demo2").owlCarousel({
        autoplay: true,
		autoplayspeed: 3000, 
        items : 3,
		margin: 10,
        responsive: { 0: { items: 1 }, 600: { items: 2  }, 1000: { items: 3} }
      });

    });
</script> 

<script src='<?php echo WB_STYLE_URL; ?>assets/js/bootstrap.js'></script>

<script type="text/javascript" src="<?php echo WB_STYLE_URL; ?>js/alertify.min.js"></script>
<?php globalAlerts();?>

</body>
</html>