<?php
/*
Plugin Name: Database Cleaner
Plugin URI: https://meowapps.com
Description: Clean your WordPress database. This plugin is simple, handles risk levels, and aims to work even on oversized databases on which other plugins fail to operate.
Version: 0.0.4
Author: Jordy Meow
Author URI: https://meowapps.com
Text Domain: database-cleaner

Dual licensed under the MIT and GPL licenses:
http://www.opensource.org/licenses/mit-license.php
http://www.gnu.org/licenses/gpl.html
*/

define( 'DBCLNR_VERSION', '0.0.4' );
define( 'DBCLNR_PREFIX', 'dbclnr' );
define( 'DBCLNR_DOMAIN', 'database-cleaner' );
define( 'DBCLNR_ENTRY', __FILE__ );
define( 'DBCLNR_PATH', dirname( __FILE__ ) );
define( 'DBCLNR_URL', plugin_dir_url( __FILE__ ) );

require_once( 'classes/init.php' );

?>
