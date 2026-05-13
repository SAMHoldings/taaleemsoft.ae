<?php
get_view_header();

getGallerycatgDetails($catg_id);
?>

<section class="page-container cf">
        <div class="page-headers">
            <div class="container">
                 <h1><?php echo $catg_name; ?></h1>
            </div>
        </div>
        <div class="page-middle" style="min-height:280px;">
            <div class="container">
                <div class="middle">
                    <div class="col-md-12">
                        <div class="row">
                           
                                 
                                  <div class="col-md-12">
									   <ul class="gallerypage">
										<?php getGallery_oncatg($catg_id); while($row = mysqli_fetch_array($getgallery)) { ?>
                                        <li class="col-md-3" style="padding:0px;"><a class="example-image-link" href="<?php echo WB_UPLOAD_PICS_URL.$row['images'] ?>" data-lightbox="example-set" title="Click on the right side of the image to move forward.">
                                        <img class="example-image" src="<?php echo WB_UPLOAD_PICS_URL.$row['images'] ?>" alt="" width="100%" height="100%" /></a></li>
                                        <?php } ?>
                                        </ul>
                                  </div>      
							
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



<!--end / container-->

<script>
function validateForm()
{
  var name =document.forms[0]["name"].value;
  var phone =document.forms[0]["phone"].value;
  var email =document.forms[0]["email"].value;
  
var x=document.forms[0]["email"].value;
var atpos=x.indexOf("@");
var dotpos=x.lastIndexOf(".");

  if (name == '')
  {
  alert("Please enter Name");
  return false;
  }
  else if (phone == '')
  {
  alert("Please enter Phone");
  return false;
  }
  else if (email == '')
  {
  alert("Please enter e-mail address");
  return false;
  }
  else if (atpos<1 || dotpos<atpos+2 || dotpos+2>=x.length)
  {
  alert("Please enter valid e-mail address");
  return false;
  }
}
</script>

<?php 
get_view_footer();
?>
