<?php 
include("dbconfig.php");
$GLOBALS['site_url'] = 'http://localhost/real_estate'; 
?>
<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
	<?php include("header.php"); ?>	
</head>
<body>
	<div class="preloader js-preloader">
        <img src="<?php echo $GLOBALS['site_url']; ?>/images/preloader.gif" alt="...">
    </div>
	<div class="page-wrapper">
		<?php include("navbar.php"); ?>
	    <?php include("links.php"); ?>
	</div>
	<?php include("footer.php"); ?>
	<?php include("script.php"); ?>
</body>
</html>