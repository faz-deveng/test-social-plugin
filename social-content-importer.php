<?php
/**
 * Plugin Name: Social Content Importer
 * Plugin URI:  https://nowfinance.com.au
 * Description: Imports TikTok, Instagram, and LinkedIn content into the social-videos post type using ACF fields.
 * Version:     1.3.0
 * Author:      NOW Finance
 * Author URI:  https://nowfinance.com.au
 * Text Domain: social-content-importer
 * License:     GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/bootstrap.php';

nsci_bootstrap( __FILE__ );
