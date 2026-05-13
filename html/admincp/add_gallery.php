<?php
require_once("header.php");
require_once("sidebar.php");

?>

<div class="wrapper">
            <div class="container">
                <div class="row">
                    <?php require_once("sidebar.php"); ?>
                    <!--/.span3-->
                    <div class="span9">
                        <div class="content">
                        
                           <div class="module">
							<div class="module-head">
								<h3>Add Gallery</h3>
							</div>
							<div class="module-body"> 
 <form method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/manageGallery/' ?>" onsubmit='return validateForm()'> 
          
 <input type="hidden" name="action" value="Add_Gallery">
 
<table width="40%" border="0" cellspacing="0" cellpadding="0">
  <tbody>
  
   <tr>
    <td><label>Category:</label></td>
    <td>
       <?php getGallerycatg(); ?>
       <select name="catg">
        <?php while($row_catg = mysqli_fetch_array($getgallerycatg)) {  ?>
         <option value="<?php echo $row_catg['id'] ?>"><?php echo $row_catg['name'] ?></option>
         <?php } ?>  
       </select>
    </td>
  </tr>

   <tr>
    <td><label>Images:</label></td>
    <td>
         <input type=file name="images[]"><br/>
         <input type=file name="images[]"><br/>
         <input type=file name="images[]"><br/>
         <input type=file name="images[]"><br/>
         <input type=file name="images[]"><br/>
         <input type=file name="images[]"><br/>
         <input type=file name="images[]"><br/>
         <input type=file name="images[]"><br/>
         <input type=file name="images[]"><br/>
         <input type=file name="images[]">         
    </td>
  </tr>
  

  <tr>
    <td></td>
    <td><div style="padding:15px 0 10px 0px; text-align:left">
		<input class="formbut" type="submit" name="submit" value="Submit">
        </div>
    </td>
  </tr>
  
  </tbody>
</table>

  </form> 
</div>
						</div>
                        
                        </div>
                    </div>    
                 </div> 
            </div>
</div>

<?php
require_once("footer.php");
?>


