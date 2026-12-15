# PHP 7 MVC Project

A rework of [PerunioUMS](https://github.com/langeler/PerunioUMS), a PHP 5 user management system, towards PHP 7: the same home-made MVC core, users, roles and page permissions, but with Composer, a separate `public/` web root, configuration split into its own folder and PHPMailer 6 installed through Composer. The Composer package is named `langeler/perunio-mvc`.

- **Status:** unfinished rework, not maintained (16–18 March 2021, 7 commits)
- **Runs on:** `composer.json` requires PHP ≥ 7.0. It does **not** start on PHP 8 without changes: `config/settings.php` calls `get_magic_quotes_gpc()` (removed in PHP 8.0), and `public/install/` fails with `Class "Template" not found` (checked with PHP 8.6, December 2026). Not checked on PHP 7.

## What changed from PerunioUMS

| | PerunioUMS (2017) | This project (2021) |
|---|---|---|
| PHP | 5 | ≥ 7.0 |
| Web root | repository root | `public/` (`index.php`, `install/`, `resources/`) |
| Configuration | `app/config/` | `config/` (`constants`, `database`, `functions`, `settings`), autoloaded by Composer |
| Class loading | own autoloader | Composer classmap over `app/` |
| E-mail | PHPMailer 5.2 bundled | PHPMailer ^6.3 via Composer (`vendor/` committed) |
| Templates | `pages/`, `templates/` | `app/templates/{pages,elements,emails,layouts,system}` |
| CAPTCHA | EasyCaptcha | removed (an unused `elements/captcha.php` template remains) |

The routes, classes (`Router`, `Template`, `DB`, `Container`, `User`, `Permissions`, `Pages`, `Options`, `Installer`) and English/Swedish language files are carried over.

## Features

- Registration with e-mail activation, login/logout, password recovery by e-mail token
- Account page (username, display name, e-mail, password)
- Admin pages for users, permission groups, custom pages (private pages with attached permission groups, each routed automatically) and site configuration
- Two-step web installer (tables, then admin account)
- Front end: Bootstrap 3 and jQuery

## Tech stack

PHP 7 (OOP, no framework), MySQL via PDO, Composer, PHPMailer 6, Bootstrap 3, jQuery.

## Project structure

```
public/            web root: index.php, install/, resources/ (CSS/JS)
app/
  classes/         core (Router, Template, DB, Container, Obj, Utils), system, exceptions
  templates/       pages, layout, elements, e-mail templates, error page
  languages/       en, sv
  routes.php, init.php
config/            constants, database, functions, settings
vendor/            Composer dependencies (PHPMailer), committed
assets/            Less/CSS/font/image UI kit (application, dashboard, marketing) and a FlavorBay
                   cookie-policy PDF; not referenced by the templates
app/libs/PHPMailer leftover copy of the old bundled PHPMailer
```

## Setup (PHP 7)

1. `composer install` (or use the committed `vendor/`).
2. Set the database connection in `config/database.php`.
3. Point the web server's document root at `public/` and open `/install/` to create the tables and the admin account.

## License

`composer.json` declares MIT. There is no LICENSE file.
