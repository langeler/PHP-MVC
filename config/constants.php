<?php

// Application
if (!defined("APP_DIR")) {
	define("APP_DIR", ROOT_DIR . DIRECTORY_SEPARATOR . "app");
}

// Configuration
if (!defined("CONF_DIR")) {
	define("CONF_DIR", ROOT_DIR . DIRECTORY_SEPARATOR . "config");
}

// Controller
if (!defined("CLASS_DIR")) {
	define("CLASS_DIR", APP_DIR . DIRECTORY_SEPARATOR . "classes");
}

// Configuration
if (!defined("INSTALL_DIR")) {
	define(
		"INSTALL_DIR",
		ROOT_DIR . DIRECTORY_SEPARATOR . "public" . DIRECTORY_SEPARATOR . "install"
	);
}

// Language translations
if (!defined("LANGUAGE_DIR")) {
	define("LANGUAGE_DIR", APP_DIR . DIRECTORY_SEPARATOR . "languages");
}

// Libraries
if (!defined("LIBS_DIR")) {
	define("LIBS_DIR", APP_DIR . DIRECTORY_SEPARATOR . "libs");
}

// Static views
if (!defined("TPL_DIR")) {
	define("TPL_DIR", APP_DIR . DIRECTORY_SEPARATOR . "templates");
}

// Views
if (!defined("VIEWS_DIR")) {
	define("VIEWS_DIR", TPL_DIR . DIRECTORY_SEPARATOR . "pages");
}
