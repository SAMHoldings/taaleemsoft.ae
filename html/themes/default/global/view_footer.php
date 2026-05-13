<?php global $getpages; global $post_heading; global $post_content; ?>


  <div class="footer">
	<div class="container">
    	
        <div class="col-md-6">
        	<p style=" margin-top: 8px; text-align: right; "> © Copyright 2026   |   Loyola School   |   All Rights Reserved </p>
        	
        </div>
    </div>
    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function() {
    let count = localStorage.getItem('page_view_count');

    if (!count) {
        count = 40356;  // Start the counter at 50,000
    } else {
        count = parseInt(count) + 1;
    }

    localStorage.setItem('page_view_count', count);
    document.getElementById('count').innerText = count;
});
</script>
<script src="<?php echo WB_STYLE_URL; ?>assets/js/jquery.min.js"></script>
<script src="<?php echo WB_STYLE_URL; ?>assets/js/counter.js"></script>
    <script src="<?php echo WB_STYLE_URL; ?>assets/js/owl.carousel.js"></script>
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

  <script>
 $(document).ready(function() {
      $("#owl-demo3").owlCarousel({
        autoplay: true,
		autoplayspeed: 3000, 
        items : 1,
        nav: true,
		margin: 10,
        responsive: { 0: { items: 1}, 600: { items: 1}, 1000: { items: 1} }
      });

    });
</script>

<script src='<?php echo WB_STYLE_URL; ?>assets/js/bootstrap.js'></script>

<?php globalAlerts();?>

</body>
</html>

