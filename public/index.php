<?php

/*
 * PerunioCMS
 *
 */

// script name name
define("APP_NAME", "PerunioUMS");

// script version
define("APP_VER", "1.0");

// enable or disable debug mode
define("IS_DEBUG", true);
define("IN_APP", true);
define("ROOT_DIR", dirname(__DIR__, 1));
define("APP_DIR", ROOT_DIR . DIRECTORY_SEPARATOR . "app");
define("TPL_DIR", APP_DIR . DIRECTORY_SEPARATOR . "templates");
define("VIEWS_DIR", TPL_DIR . DIRECTORY_SEPARATOR . "pages");

// prepare the environment and require all needed files
require APP_DIR . DIRECTORY_SEPARATOR . "init.php";

App::run();

ob_end_flush();
