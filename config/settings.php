<?php

//
// Application settings
//

// Application name
define("APP_NAME", "PerunioMVC");

// Application version
define("APP_VER", "1.0");

// TimeZone settings
define("TIME_ZONE", "Europe/Stockholm");

// Session name
define("SESSION_NAME", APP_NAME . "_session");

if (!defined("IN_APP")) {
	define("IN_APP", true); // If not in installer
}

if (!defined("IS_DEBUG")) {
	define("IS_DEBUG", false);
}

// Error reporting
error_reporting(E_ALL);

// Set ini settings
ini_set("display_errors", IS_DEBUG ? "1" : "0");
ini_set("session.name", SESSION_NAME);
ini_set("session.use_only_cookies", "1");
ini_set("session.cookie_httponly", "1");
ini_set("session.hash_function", "1");

// Set TimeZone
date_default_timezone_set(TIME_ZONE);

// Start session
if (session_id() == "") {
	session_start();
}

// Strips magic quote slashes (Deeply).
if (get_magic_quotes_gpc()) {
	$_GET = deepStripslashes($_GET);
	$_POST = deepStripslashes($_POST);
	$_COOKIE = deepStripslashes($_COOKIE);
	$_REQUEST = deepStripslashes($_REQUEST);
}
