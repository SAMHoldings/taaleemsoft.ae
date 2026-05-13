<?php
require_once("header.php");
require_once("sidebar.php");

if (isset($ACTION[2])){
		 $cid = $ACTION[2];
	} else {
		$_SESSION['err'] =  "Unknown Request";
		header ('location:'.WB_URL.$adminPath.'');
		exit();
	}	
getGallerycatgDetails($cid);

?>

  <link rel="stylesheet" href="<?php echo WB_STYLE_URL; ?>datepicker/jquery-ui.css">

  <script src="<?php echo WB_STYLE_URL; ?>datepicker/jquery-ui.js"></script>
  <script>
  $(function() {
    $("#datepicker").datepicker();
  });
  </script>

<div class="wrapper">
            <div class="container">
                <div class="row">
                    <?php require_once("sidebar.php"); ?>
                    <!--/.span3-->
                    <div class="span9">
                        <div class="content">
                        
                           <div class="module">
							<div class="module-head">
								<h3>Edit Gallery Category</h3>
							</div>
							<div class="module-body">
 <form method="post" enctype="multipart/form-data" action="<?php echo WB_URL.'conf/manageGallerycatg/' ?>"> 
  
  <input type="hidden" name="action" value="Edit_Catg">
  <input type="hidden" name="e_id" value="<?php echo $cid?>">
          
<table width="80%" border="0" cellspacing="0" cellpadding="0">
  <tbody>
  
   <tr>
    <td><label>Name:</label></td>
    <td><input required size="40" maxlength="255" name="name" type="text" value="<?php echo $catg_name; ?>" /> </td>
  </tr>
  
  <tr>
    <td></td>
    <td><div style="padding:15px 0 10px 0px; text-align:left">
		<input class="formbut" type="submit" name="submit" value="Update">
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
