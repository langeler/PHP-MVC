<?php

/*
 * PerunioMVC
 *
 */

// enable or disable debug mode
define("IS_DEBUG", true);
define("IN_APP", true);

define("ROOT_DIR", dirname(__DIR__, 1));

require ROOT_DIR . "/vendor/autoload.php";

App::run();

ob_end_flush();
