<?php
/**
* MagPal functions and definitions.
*
* @link https://developer.wordpress.org/themes/basics/theme-functions/
*
* @package MagPal WordPress Theme
* @copyright Copyright (C) 2025 ThemesDNA
* @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or later
* @author ThemesDNA <themesdna@gmail.com>
*/

define( 'MAGPAL_PROURL', 'https://themesdna.com/magpal-pro-wordpress-theme/' );
define( 'MAGPAL_CONTACTURL', 'https://themesdna.com/contact/' );
define( 'MAGPAL_THEMEOPTIONSDIR', trailingslashit( get_template_directory() ) . 'setup' );

// Add new constant that returns true if WooCommerce is active
define( 'MAGPAL_WOOCOMMERCE_ACTIVE', class_exists( 'WooCommerce' ) );

require_once( trailingslashit( MAGPAL_THEMEOPTIONSDIR ) . 'theme-options.php' );
require_once( trailingslashit( MAGPAL_THEMEOPTIONSDIR ) . 'theme-functions.php' );