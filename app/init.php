<?php

ob_start();

//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//set template dir
Template::make()->setTemplateDir(TPL_DIR);

//check if we need to install the script
if (!defined("IN_INSTALLER")) {
	if (file_exists(INSTALL_DIR . "index.php")) {
		if (!checkIfInstalled()) {
			Utils::redirect(Router::url("/", true, true) . "install/index.php");
		}
	}

	//set website language
	setLanguage();

	// include default routers
	require APP_DIR . DIRECTORY_SEPARATOR . "routes.php";
}
