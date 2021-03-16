<?php
	// If the IN_APP setting isn't already set
	if(!defined('IN_APP')) {
		exit; // exit application
	}
?>

<div class="block block-inverse app-block-intro" style="background-color:transparent;background-image: url(./assets/img/purple_gradient2.png);background-size:cover;" id="toppen">
	<div class="container text-center">
		<img src="./assets/img/selfie.png">
	</div>
</div>

<div class="block block-bordered-lg app-block-grid">
	<div class="block-bg-clip">
		<div class="block-bg">
			<div class="block-bg-img">
			</div>
		</div>
	</div>

	<?php
		// If user isn't logged in
		if(!Utils::isUserLoggedIn()) {
	?>
	<div class="container m-t">
		<div class="row">
			<div class="col-sm-6">
				<div class="panel panel-primary panel-profile">
					<div class="panel-heading" style="background-image:url(../assets/img/startup-1.jpg);"></div>

					<div class="panel-body text-center">
						<img class="panel-profile-img" src="./assets/img/create_user.svg">
						<h3 class="m-t">Are you new here?</h3>
						<p class="m-b-md">If you're new to this humble place feel free to obtain a personal account, for a more convenient user experience!</p>

						<a href="<?php echo Router::url('/register') ;?>" class="btn btn-block btn-primary">
							<span class="icon icon-plus"></span> Sign up
						</a>
					</div>
				</div>
			</div>

			<div class="col-sm-6">
				<div class="panel panel-primary panel-profile">
					<div class="panel-heading" style="background-image:url(../assets/img/startup-1.jpg);"></div>

					<div class="panel-body text-center">
						<img class="panel-profile-img" src="./assets/img/login_user.svg">
						<h3 class="m-t">Been here before?</h3>
						<p class="m-b-md">If you've already obtained your personal account, don't waste any time and make use of our personalised experience!</p>

						<a href="<?php echo Router::url('/login') ;?>" class="btn btn-block btn-primary">
							<span class="icon icon-user"></span> Sign in
						</a>
					</div>
				</div>
			</div>

			<div class="col-xs-12">
				<div class="callout recover-callout">
					<div class="callout-content">
						<strong>Lost track of your account details?</strong> Recover them in a matter of seconds.
					</div>

					<div class="callout-secondary">
						<a href="<?php echo Router::url('/forgot') ;?>" class="btn btn-sm btn-primary">
							Recover account
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php
		} // End if user isn't logged in

		// If user is logged in
		else {
	?>
	<div class="container m-t">
		<h1>
			Hey,
			<?php
				// Print user display_name
				echo Utils::currentUserInfo('display_name');
			?>
		</h1>
		<p>
			this page need some customization , just saying !
		</p>
	</div>
	<?php
		} // End if user is logged in
	?>
</div>