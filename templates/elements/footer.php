<?php
	// If the IN_APP setting isn't already set
	if(!defined('IN_APP')) {
		exit; // exit application
	}
?>
<section class="block block-inverse text-center app-block-map">
	<section class="block-bg-clip">
		<article class="block-bg">
			<aside class="block-bg-img">
				<div class="google-map" id="map"></div>
			</aside>
		</article>
	</section>
</section>

<footer class="block block-inverse app-block-footer" style="background-color:transparent;background-image: url(./assets/img/purple_gradient2.png);background-size:cover;" id="toppen">
	<section class="container m-t-lg text-serif">
		 <section class="row">
			<article class="col-sm-7">
				<ul class="featured-list featured-list-bordered">
					<li class="m-b-md">
						<div class="featured-list-icon">
							<span class="icon icon-location-pin"></span>
						</div>
						<h3 class="m-b-0 p-t">
							<strong>Address</strong>
						</h3>
						<p>
							Ladugårdsgatan 16, Sundbyberg 17466
						</p>
					</li>
					<li class="m-b-md">
						<div class="featured-list-icon">
							<span class="icon icon-mobile"></span>
						</div>
						<h3 class="m-b-0 p-t">
							<strong>Phone</strong>
						</h3>
						<p>
							+46722882161
						</p>
					</li>
					<li class="m-b-md">
						<div class="featured-list-icon">
							<span class="icon icon-mail"></span>
						</div>
						<h3 class="m-b-0 p-t">
							<strong>Email</strong>
						</h3>
						<p>
							<a href="mailto:jocke.langeler@icloud.com" target="_top">jocke.langeler@icloud.com</a>
						</p>
					</li>
				</ul>
			</article>

			<article class="col-sm-5">
				<section class="row">
					 <article class="col-xs-12 m-b-md">
					 	<ul class="list-unstyled list-spaced">
					 		<li><h4>Lorem ipsum dolor sit, consectetur adipiscing.</h4></li>
					 		<li class="text-muted"><em>Morbi leo risus, porta ac consectetur ac, vestibulum at eros. Donec sed odio dui. Sed posuere consectetur est at lobortis. Nullam quis risus eget urna mollis ornare vel eu leo.</em></li>
						</ul>
					</article>

					<article class="col-xs-6">
						<ul class="list-unstyled list-spaced">
							<li><h4>Tech</h4></li>
							<li class="text-muted"><em>Overview</em></li>
							<li class="text-muted"><em>Design</em></li>
							<li class="text-muted"><em>Technology</em></li>
						</ul>
					</article>

					<article class="col-xs-6">
						<ul class="list-unstyled list-spaced">
							<li><h4>Press</h4></li>
							<li class="text-muted"><em>Overview</em></li>
							<li class="text-muted"><em>Design</em></li>
							<li class="text-muted"><em>Technology</em></li>
						</ul>
					</article>
			</article>
		</section>

		<?php
		// Social Media links
		echo "<span class='center-block text-center'>
			<a class='btn btn-primary m-t' href='{$config->facebook}' target='_blank'>
				<i class='fa fa-facebook' aria-hidden='true'></i>
			</a>

			<a class='btn btn-primary m-t' href='{$config->twitter}' target='_blank'>
				<i class='fa fa-twitter' aria-hidden='true'></i>
			</a>

			<a class='btn btn-primary m-t' href='{$config->youtube}' target='_blank'>
				<i class='fa fa-youtube' aria-hidden='true'></i>
			</a>

			<a class='btn btn-primary m-t' href='{$config->google_plus}' target='_blank'>
				<i class='fa fa-google-plus' aria-hidden='true'></i>
			</a>

			<a class='btn btn-primary m-t' href='{$config->google_plus}' target='_blank'>
				<i class='fa fa-github' aria-hidden='true'></i>
			</a>
		</span>";
		?>
	</section>
</footer>
</section> <!-- /Canvas -->

<!-- Scroll To Top -->
<a id="to-top" href="#toppen" class="btn btn-primary" title="Scroll to top.">
	<i class="fa fa-chevron-up fa-fw fa-1x"></i>
</a>
