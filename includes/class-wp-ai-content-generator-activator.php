<?php

/**
 * Fired during plugin activation
 *
 * @link       https://github.com/sensahin
 * @since      1.0.0
 *
 * @package    Wp_Ai_Content_Generator
 * @subpackage Wp_Ai_Content_Generator/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Wp_Ai_Content_Generator
 * @subpackage Wp_Ai_Content_Generator/includes
 * @author     Senol Sahin <senols@gmail.com>
 */
class Wp_Ai_Content_Generator_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		self::createTable();
	}
	
	public static function createTable()
	{
		global $wpdb;
		
		$wpaicgTable = $wpdb->prefix . 'wpaicg';
		if($wpdb->get_var("SHOW TABLES LIKE '$wpaicgTable'") != $wpaicgTable) {
			$charset_collate = $wpdb->get_charset_collate();
			$sql = "CREATE TABLE $wpaicgTable (
						ID mediumint(11) NOT NULL AUTO_INCREMENT,
						name text NOT NULL,
						temperature float NOT NULL,
						max_tokens float NOT NULL,
						top_p float NOT NULL,
						best_of float NOT NULL,
						frequency_penalty float NOT NULL,
						presence_penalty float NOT NULL,
						img_size text NOT NULL,
						api_key text NOT NULL,
						added_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
						modified_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
						PRIMARY KEY  (ID)
					) $charset_collate;";
			require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
			dbDelta( $sql );
		}
		$sampleData = [
					'name'						=> 'wpaicg_settings',
					'temperature' 				=> '0.7',
					'max_tokens' 				=> '700',
					'top_p' 					=> '1',
					'best_of' 					=> '1',
					'frequency_penalty' 		=> '0.01',
					'presence_penalty' 			=> '0.01',
					'img_size' 					=> '512x512',
					'api_key' 					=> 'sk..',
					'added_date' 				=> date('Y-m-d H:i:s'),
					'modified_date'				=> date('Y-m-d H:i:s')
					
				];
		
		$result = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $wpaicgTable WHERE name = %s", 'wpaicg_settings' ) );
		
		if(!empty($result->name)){
			$wpdb->update(
				$wpaicgTable,
				$sampleData,
				[
					'name'			=> 'wpaicg_settings'
				],
				[
					'%s',
					'%s',
					'%s',
					'%s',
					'%s',
					'%s',
					'%s'
				],
				[
					'%s'
				]
			);
		}else{
			$wpdb->insert(
				$wpaicgTable,
				$sampleData,
				[
					'%s',
					'%s',
					'%s',
					'%s',
					'%s',
					'%s',
					'%s'
				]
			);
		}
		$wpaicgLogTable = $wpdb->prefix . 'wpaicg_log';
		if($wpdb->get_var("SHOW TABLES LIKE '$wpaicgLogTable'") != $wpaicgLogTable) { 
			$charset_collate_new = $wpdb->get_charset_collate();
			$sql_new = "CREATE TABLE $wpaicgLogTable (
						ID mediumint(11) NOT NULL AUTO_INCREMENT,
						title text NOT NULL,
						post_id text NOT NULL, 
						added_date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
						PRIMARY KEY  (ID)
					) $charset_collate_new;";
			require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
			dbDelta( $sql_new );
		}
	}

} 
