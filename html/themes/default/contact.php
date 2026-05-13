<?php
get_view_header();
?>

<!-- =======================
	Banner innerpage -->
	<div class="left pattern-overlay-4 about-bg">
		<div class="container">
			<div class="row all-text-white">
				<div class="col-md-12 align-self-center">
					<h1 class="font-weight-bold display-4 display-md-5 mb-2  pt-7 pb-6">&nbsp;</h1>
				</div>
			</div>
		</div>
	</div>
	<style>
	.grid-item p{
	    text-align:center;
	    font-size:16px;
	    margin-top:10px;
	}
	.after:after {
    position: absolute;
    content: "";
    width: 30%;
    height: 3px;
    background: #a6cba2;
    bottom: -3px;
    left: 35%;
}
	</style>
	<!-- =======================
	Banner innerpage -->

<!--.............................................
..............About Area...............
.............................................-->

<section class="pt-120 pb-120"><div class="container">
    <div class="row">
        <div class="col-lg-4">
            <div class="quick-contact bg-img" style="background-image: url(&quot;assets/img/bg/quick-contact-bg.png&quot;);">
                <h3>Quick Contact</h3>
                <p>Owning successful salon locations passion to the small town.</p>
                <ul class="quick-contact-list pt-2">
                    <li><i class="fas fa-phone-alt"></i> <a href="tel:0657-2432904"> (office) 0657-2432904 || (Principal) 0657-2430012</a></li>
                    <li><i class="fas fa-envelope"></i> <a href="mailto:adlssss@yahoo.co.in">adlssss@yahoo.co.in</a></li>
                    <li><i class="fas fa-map-marker-alt"></i> Gwalpara Slope, Kadma,Jamshedpur, Jharkhand - 831005</li>
                    <li><i class="fas fa-clock"></i> Mon to Fri – 10.30 am to 1.00 pm<br></li>
                </ul>
                <!--<div class="socials">-->
                <!--    <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i> </a>-->
                <!--    <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i> </a>-->
                <!--    <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i> </a>-->
                <!--    <a href="https://www.pinterest.com/"><i class="fab fa-pinterest"></i></a>-->
                <!--</div>-->
            </div>
        </div>
        <div class="col-lg-8">
            <div class="contact-form-wrap bg-img" style="background-image: url(&quot;assets/img/bg/contact-form-bg.png&quot;);">
                <h3>Send Message Us</h3>
                <form action="http://themelooks.biz/demo/beautain/html/preview/sendmail.php" class="contact-form">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <input type="email" name="email" class="form-control" placeholder="Your Email ID" required="">
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <input type="text" name="number" class="form-control" placeholder="Your Phone No.">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <textarea class="form-control" name="message" placeholder="Your Messages" required=""></textarea>
                        </div>
                        <div class="col-lg-12 mt-2">
                            <div class="d-flex align-items-center flex-wrap">
                                <button type="submit" class="btn"><span>Send Now</span> 
                                <img src="assets/img/icon/btn-arrow.svg" alt="" class="svg"></button>
                                <div class="form-response"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php 
get_view_footer();
?>
