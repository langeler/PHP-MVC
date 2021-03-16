<?php
	// If the IN_APP setting isn't already set
	if(!defined('IN_APP')) {
		exit; // exit application
	}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">

	<title>
	<?php echo
		Utils::h(
			getOption('website_name','PerunioUMS')
		);?>
	</title>

	<!-- SEO meta tags -->
	<meta name="description" content="">
	<meta name="keywords" content="">
	<meta name="author" content="">

	<!-- Stylesheets (CSS) -->
	<link rel="stylesheet" href="<?php echo Utils::assetUrl('/./assets/css/main.css') ;?>">

	<!--[if lt IE 9]>
		<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->
</head>
<body>

<!-- Canvas -->
<section class="canvas" id="canvas">
	<?php echo $this->element('navbar') ;?>

<div class="container">
	<?php echo $this->element('flashes') ;?>
</div>

	<?php echo $this->fetch('content') ;?>

	<?php echo $this->element('footer') ;?>
</section>

	<!-- JQuery library (JavaScript) -->
	<script src="<?php echo Utils::assetUrl('/./assets/js/jquery.min.js') ;?>"></script>

	<!-- Google Maps API JavaScript -->
	<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBMPknjpYjzI3FZAkX0Wct8zYuaqFfpQwQ"></script>

	<!-- Extended Bootstrap framework (JavaScript) -->
	<script src="<?php echo Utils::assetUrl('/./assets/js/bootstrap/bootstrap.js') ;?>"></script>

	<!-- Custom JavaScript -->
	<script src="<?php echo Utils::assetUrl('/./assets/js/custom/image-grid.js') ;?>"></script>
	<script src="<?php echo Utils::assetUrl('/./assets/js/custom/zoom.js') ;?>"></script>
	<script src="<?php echo Utils::assetUrl('/./assets/js/custom/application.js') ;?>"></script>

	<!-- Custom AJAX JavaScript -->
	<script src="<?php echo Utils::assetUrl('/./assets/js/ajax.js') ;?>"></script>
</body>
</html>