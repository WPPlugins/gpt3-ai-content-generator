<?php

/**
 * Fired during plugin deactivation
 *
 * @link       https://gptaipower.com
 * @since      1.0.0
 *
 * @package    Wp_Ai_Content_Generator
 * @subpackage Wp_Ai_Content_Generator/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Wp_Ai_Content_Generator
 * @subpackage Wp_Ai_Content_Generator/includes
 * @author     Senol Sahin <senols@gmail.com>
 */
class Wp_Ai_Content_Generator_Deactivator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	 
	public static function deactivate() {
		self::truncateTable();
	}
	
	public static function truncateTable()
	{
		global $wpdb;
		
		$wpaicgTable = $wpdb->prefix . 'wpaicg';
		$wpdb->query( "TRUNCATE TABLE $wpaicgTable" );

		$wpaicgTable2 = $wpdb->prefix . 'wpaicg_log';
		$wpdb->query( "TRUNCATE TABLE $wpaicgTable2" );

		$wpdb->query( "DROP TABLE IF EXISTS $wpaicgTable" );
	}
}


