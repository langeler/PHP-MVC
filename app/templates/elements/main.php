<!-- Right PUSH sidebar -->
<nav class="push-sidebar push-sidebar-right hidden app-side-navbar" id="sidebar-right">
	<ul class="nav nav-pills nav-stacked sidebar">
		<?php
			echo "<li class='nav-header text-center m-t'>
				General
			</li>";

			// highlight for homepage
			echo "<li ";
			echo $page_title == "Home" ? "class='active'" : "";
			echo ">";
				echo "<a href='./.'>
					<i class='nav-icon fa fa-home' aria-hidden='true'></i>
					Home
				</a>
			</li>";

			// highlight for products
			echo "<li ";
			echo $ProductPage == true ? "class='active'" : "";
			echo ">";
				echo "<a href='./products.php'>
					<i class='nav-icon fa fa-shopping-cart' aria-hidden='true'></i>
					Products
				</a>
			</li>";

			echo "<li class='dropdown'>
					<a href='#' class='dropdown-toggle' data-toggle='dropdown'>
						<i class='nav-icon fa fa-tags' aria-hidden='true'></i>
						Articles <span class='caret'></span>
					</a>";

				// query pages
				$page_stmt = $page_obj->readAll_PublishedPages();
				$page_num = $page_stmt->rowCount();

				// display the pages if there are any
				if($page_num > 0){
					echo "<ul class='dropdown-menu nav nav-pills nav-stacked'>";
					while($page_row = $page_stmt->fetch(PDO::FETCH_ASSOC)){

						$page_row_page_id = $page_row['id'];
						$page_row_title = $page_row['title'];
						$page_row_slug = $page_row['slug'];

						echo (isset($page_obj->id) && $page_row_page_id == $page_obj->id) ? "<li class='active'>" : "<li>";
							echo "<a href='./page.php?slug={$page_row_slug}'>{$page_row_title}</a></li>";
					}
					echo "</ul>";
				}
			echo "</li>";

			// divider
			echo "<hr class='custom-divider' />";

			echo "<li class='nav-header text-center'>
				Personal
			</li>";

			// if user is logged in, display profile picture and cover photo
			if($utility->logged_in()) {

				echo "<li class='dropdown'>
					<a href='#' class='dropdown-toggle' data-toggle='dropdown'>
						<i class='nav-icon fa fa-user' aria-hidden='true'></i>
						Account <span class='caret'></span>
					</a>";

					echo "<ul class='dropdown-menu nav nav-pills nav-stacked'>";

					// highlight for profile -->
					echo "<li ";
					echo $page_title=="Edit Profile" ? "class='active'" : "";
					echo ">";
					echo "<a href='./profile.php'>";
						echo "<i class='nav-icon fa fa-cog' aria-hidden='true'></i>";
						echo "Edit profile";
					echo "</a>";
					echo "</li>";

					// highlight for orders -->
					echo "<li ";
					echo $page_title == "Orders" ? "class='active'" : "";
					echo ">";
					echo "<a href='./orders.php'>";
						echo "<i class='nav-icon fa fa-history' aria-hidden='true'></i>";
						echo "Order history";
					echo "</a>";
					echo "</li>";

					echo "</ul>";
				echo "</li>";

				// highlight for logout -->
				echo "<li ";
				echo $page_title=="Logout" ? "class='active'" : "";
				echo ">";
					echo "<a href='./logout.php'>";
						echo "<i class='nav-icon fa fa-sign-out' aria-hidden='true'></i>";
						echo "Logout";
					echo "</a>";
				echo "</li>";
			}

			else {

				// highlight for login -->
				echo "<li ";
				echo $page_title=="Login" ? "class='active'" : "";
				echo ">";
					echo "<a href='./login.php'>";
						echo "<i class='nav-icon fa fa-sign-in' aria-hidden='true'></i>";
						echo "Login";
					echo "</a>";
				echo "</li>";

				// highlight for register -->
				echo "<li ";
				echo $page_title=="Register" ? "class='active'" : "";
				echo ">";
					echo "<a href='./register.php'>";
						echo "<i class='nav-icon fa fa-user-plus' aria-hidden='true'></i>";
						echo "Register";
					echo "</a>";
				echo "</li>";

				// highlight for recover -->
				echo "<li ";
				echo $page_title=="Recover" ? "class='active'" : "";
				echo ">";
					echo "<a href='./recover.php'>";
						echo "<i class='nav-icon fa fa-question-circle' aria-hidden='true'></i>";
						echo "Recover";
					echo "</a>";
				echo "</li>";

				// divider
				echo "<hr class='custom-divider' />";
			}

			// set requiered permission id
			$user_permission->permission_id = 2;

			// if user is logged in and has admin access, display dashboard navigation
			if($utility->logged_in() && $user_permission->matchExists()) {

				// divider
				echo "<hr class='custom-divider' />";

				echo "<li class='nav-header text-center'>
					Administrative
				</li>";

				// highlight for dashboard -->
				echo "<li ";
				echo $page_title=="Overview" ? "class='active'" : "";
				echo ">
					<a href='./dashboard.php'>
						<i class='nav-icon icon icon-home' aria-hidden='true'></i>
						Dashboard
					</a>
				</li>";

				// highlight for Articles -->
				echo "<li ";
				echo $page_title=="Drafted Articles"
						|| $page_title=="Published Articles"
						|| $page_title=="Create Article"
						|| $page_title=="Update Article"
						|| $page_title=="Article Search Results" ? "class='active'" : "";
				echo ">
					<a href='./read_pages.php'>
						<i class='nav-icon icon icon-open-book' aria-hidden='true'></i>
						Articles
					</a>
				</li>";

				echo "<li class='dropdown'>
					<a href='#' class='dropdown-toggle' data-toggle='dropdown'>
						<i class='nav-icon fa fa-user' aria-hidden='true'></i>
						Store management <span class='caret'></span>
					</a>";

					echo "<ul class='dropdown-menu nav nav-pills nav-stacked'>";

					// highlight for Categories -->
					echo "<li ";
					echo $page_title=="Categories"
						|| $page_title=="Sub Categories"
						|| $page_title=="Create Category"
						|| $page_title=="Update Category"
						|| $page_title=="Category Search Results" ? "class='active'" : "";
					echo ">
						<a href='./read_categories.php'>
							<i class='nav-icon icon icon-list' aria-hidden='true'></i>
							Categories
						</a>
					</li>";

					// highlight for Orders -->
					echo "<li ";
					echo $page_title=="Pending Orders"
						|| $page_title=="Completed Orders"
						|| $page_title=="Order Search Results"
						|| $page_title=="Order History"
						|| $page_title=="Order Details" ? "class='active'" : "";
					echo ">
						<a href='./read_orders.php'>
							<i class='nav-icon icon icon-bar-graph' aria-hidden='true'></i>
							Orders
						</a>
					</li>";

					// highlight for Products -->
					echo "<li ";
					echo $page_title=="Active Products"
						|| $page_title=="Inactive Products"
						|| $page_title=="Product Types"
						|| $page_title=="Create Product"
						|| $page_title=="Update Product"
						|| $page_title=="Product Search Results" ? "class='active'" : "";
					echo ">
						<a href='./read_products.php'>
							<i class='nav-icon icon icon-price-tag' aria-hidden='true'></i>
							Products
						</a>
					</li>";
					echo "</ul>";
				echo "</li>";


				echo "<li class='dropdown'>
					<a href='#' class='dropdown-toggle' data-toggle='dropdown'>
						<i class='nav-icon fa fa-user' aria-hidden='true'></i>
						User management <span class='caret'></span>
					</a>";

					echo "<ul class='dropdown-menu nav nav-pills nav-stacked'>";

					// highlight for Messages -->
					echo "<li ";
					echo $page_title=="Unread Messages"
						|| $page_title=="Read Messages"
						|| $page_title=="Read Message"
						|| $page_title=="Message Search Results" ? "class='active'" : "";
					echo ">
						<a href='./read_messages.php'>
							<i class='nav-icon icon icon-mail' aria-hidden='true'></i>
							Messsages
						</a>
					</li>";

					// highlight for Permissions -->
					echo "<li ";
					echo $page_title=="Create Permission"
						|| $page_title=="Permissions"
						|| $page_title=="Update Permission"
						|| $page_title=="Delete Permission"
						|| $page_title=="Permission Search Results" ? "class='active'" : "";
					echo ">
						<a href='./read_permissions.php'>
							<i class='nav-icon icon icon-lock' aria-hidden='true'></i>
							Permissions
						</a>
					</li>";

					// highlight for Sites -->
					echo "<li ";
					echo $page_title=="Public Sites"
						|| $page_title=="Private Sites"
						|| $page_title=="Update site"
						|| $page_title=="Site Search Results" ? "class='active'" : "";
					echo ">
						<a href='./read_sites.php'>
							<i class='nav-icon icon icon-laptop' aria-hidden='true'></i>
							Sites
						</a>
					</li>";

					// highlight for Users -->
					echo "<li ";
					echo $page_title=="Users"
						|| $page_title=="Create User"
						|| $page_title=="Update User"
						|| $page_title=="User Search Results"
						|| strip_tags($page_title)=="Users / Edit User"
						|| strip_tags($page_title)=="Users / Create User" ? "class='active'" : "";
					echo ">
						<a href='./read_users.php'>
							<i class='nav-icon icon icon-users' aria-hidden='true'></i>
							Users
						</a>
					</li>";
					echo "</ul>";
				echo "</li>";

				// highlight for Configuration -->
				echo "<li ";
				echo $page_title=="Configuration" ? "class='active'" : "";
				echo ">
					<a href='./update_configuration.php'>
						<i class='nav-icon icon icon-tools' aria-hidden='true'></i>
						Configuration
					</a>
				</li>";

				// highlight for Settings -->
				echo "<li ";
				echo $page_title=="Settings" ? "class='active'" : "";
				echo ">
					<a href='./update_settings.php'>
						<i class='nav-icon icon icon-cog' aria-hidden='true'></i>
						Settings
					</a>
				</li>";
			}
			echo "</ul>";
		?>
	</ul>
</nav>

<!-- Right button -->
<button type="button" class="btn btn-primary push-toggle push-toggle-right" data-toggle="push" data-distance="-250" data-target="#sidebar-right">
	<span class="icon icon-menu"></span>
	<span class="sr-only">
		Toggle right navigation
	</span>
</button>