<?php

require plugin_dir_path( dirname( __FILE__ ) ) . 'vendor/autoload.php';

use Orhanerday\OpenAi\OpenAi; 

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://github.com/sensahin
 * @since      1.0.0
 *
 * @package    Wp_Ai_Content_Generator
 * @subpackage Wp_Ai_Content_Generator/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Wp_Ai_Content_Generator
 * @subpackage Wp_Ai_Content_Generator/admin
 * @author     Senol Sahin <senols@gmail.com>
 */


class Wp_Ai_Content_Generator_Admin {


	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/wp-ai-content-generator-admin.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/wp-ai-content-generator-admin.js', array( 'jquery' ), $this->version, false );
	}

	
	public function wpaicg_load_db_vaule() {
		
		global $wpdb; 

		$wpaicgTable 	= $wpdb->prefix . 'wpaicg';
		$sql 		= sprintf( 'SELECT `temperature`, `max_tokens`, `top_p`, `best_of`, `frequency_penalty`,  `presence_penalty`, `img_size`,`api_key` FROM '.$wpaicgTable.' where name="wpaicg_settings"');
		$column 	= $wpdb->get_row( $sql,ARRAY_A);

		$apikey = $column['api_key'];
		$temperature = floatval($column['temperature']);
		$max_tokens = intval($column['max_tokens']);
		$top_p = floatval($column['top_p']);
		$best_of = intval($column['best_of']);
		$frequency_penalty = floatval($column['frequency_penalty']);
		$presence_penalty = floatval($column['presence_penalty']);
		$img_size = $column['img_size'];

		$open_ai = new OpenAi($apikey);

		$wpai_preview_title = sanitize_text_field($_REQUEST["wpai_preview_title"]);
		$wpai_number_of_heading = sanitize_text_field($_REQUEST["wpai_number_of_heading"]);
		$wpai_add_img = intval( $_REQUEST["wpai_add_img"] );

		$prompt_text = " blog topics about ";

		$myprompt = strval($wpai_number_of_heading) . $prompt_text . $wpai_preview_title;

		$complete = $open_ai->completion([
			'model' => 'text-davinci-003',
			'prompt' => $myprompt,	
			'temperature' => $temperature,
			'max_tokens' => $max_tokens,
			'frequency_penalty' => $frequency_penalty,
			'presence_penalty' => $presence_penalty,
			'top_p' => $top_p,
			'best_of' => $best_of
		]);

		$complete = json_decode($complete);

		// we need to catch the error here
		if (isset($complete->error)) {
			$complete = $complete->error->message;
			// exit
			echo esc_html($complete);
			exit;
		} else {
			$complete = $complete->choices[0]->text;
		}

		// trim the text
		$complete = trim($complete);

		$mylist = array();

		$mylist = preg_split("/\r\n|\n|\r/", $complete);

		// delete 1. 2. 3. etc from beginning of the line
		$mylist = preg_replace('/^\d+\.\s/', '', $mylist);

		$allresults = "";

		foreach ($mylist as $key => $value) {
			$complete = $open_ai->completion([
				'model' => 'text-davinci-003',
				'prompt' => $value,
				'temperature' => $temperature,
				'max_tokens' => $max_tokens,
				'frequency_penalty' => $frequency_penalty,
				'presence_penalty' => $presence_penalty,
				'top_p' => $top_p,
				'best_of' => $best_of
			]);

			$complete = json_decode($complete);

			$complete = $complete->choices[0]->text;

			// trim the text
			$complete = trim($complete);

			$result = "<h1>" . $value . "</h1>" . $complete;

			$allresults = $allresults . $result;

		}

		// if add image is checked then we should send api request to get image
		if ($wpai_add_img == "1") {
			$imgresult = $open_ai->image([
				"prompt" => $wpai_preview_title,
				"n" => 1,
				"size" => $img_size,
				"response_format" => "url",
			 ]);
	
	
			// we need to get url from above string.
			$imgresult = json_decode($imgresult);
			$imgresult = $imgresult->data[0]->url;
	
			$imgresult = "<img src='" . $imgresult . "' alt='" . $wpai_preview_title . "' />";
	
			// get half of wpai_number_of_heading and insert image in the middle
			$half = intval($wpai_number_of_heading) / 2;
			$half = round($half);
			$half = $half - 1;
	
			$allresults = explode("</h1>", $allresults);
	
			$allresults[$half] = $allresults[$half] . $imgresult;
	
			$allresults = implode("</h1>", $allresults);
	
			print_r($allresults);
			die();
		}
		else {
			print_r($allresults);
			die();
		}

	}

	function wpaicg_load_db_vaule_js() { 

		global $post;
		?>

		<script type="text/javascript" >
		jQuery(document).ready(function($) {
			jQuery('.lds-ellipsis').hide();
			jQuery('#load_plugin_settings').on('click',function(e){

				var wpai_preview_title = $("#wpai_preview_title").val();
				var wpai_number_of_heading = $("#wpai_number_of_heading").val();
				var wpai_add_img = $("#wpai_add_img").val();
    if ($('#wpai_add_img').is(':checked')){
		wpai_add_img = 1;
	}else{
		wpai_add_img = 0;
	}

				console.log("prompt input",wpai_preview_title)
				e.preventDefault();
				jQuery('.lds-ellipsis').show();
				var data = {
					'action': 'wpaicg_load_values',
					'ai_post_id': '<?php echo esc_html($post->ID); ?>',
					'wpai_preview_title': wpai_preview_title,
					'wpai_number_of_heading': wpai_number_of_heading,
					'wpai_add_img': wpai_add_img,
				}; 
				jQuery.post(ajaxurl, data, function(response) {
  
        jQuery('#preview_box').val(response);
    
					
					jQuery('.lds-ellipsis').hide();
					console.log(response)
				});
			});
			
		});
		</script>  <style>.inside input[type=text],input[type=number], textarea {
    width: 100%;
}</style><?php
	}

	public function wpaicg_options_page(){
		add_menu_page(__( 'GPT3 AI Content Generator', 'wp-ai-content-generator' ),'GPT3 AI Content Generator','manage_options','wpaicg',array($this,'wpaicg_api_settings'),'dashicons-megaphone',6); 
	}

	public function wpaicg_help_menu(){
		add_submenu_page( 'wpaicg', 'Help', 'Help', 'manage_options', 'wpaicg_help', array($this,'wpaicg_help_page') );
	}

	public function wpaicg_help_page(){
		?>
		<div class="wrap">
			<h1>Help</h1>
			<h2>GPT3-AI Content Generator is a GPT-3 powered content generation plugin.</h2>
						
			<p>GPT3-AI uses OpenAI's powerfull da-vinci API. So you need to get API key from OpenAI in order to use the plugin.</p>

			<h2>Installation</h2>
			<ol>
			<li>Enter your OpenAI API key. You can get it from <a href="https://beta.openai.com/" target="_blank">OpenAI</a></li>
			<li>Setup temperature, max tokens, best of, frequenct penalty. You can get more information about these parameters from <a href="https://beta.openai.com/docs/api-reference/completions/create" target="_blank">OpenAI</a></li>
			</ol>

			<h2>How to use the plugin</h2>
			<ol>
			<li>Go to posts and create a "New post"</li>
			<li>Enter title, for example: Tesla Electric cars.</li>
			<li>Enter number of headings, for example: 7 (This will generate 7 headings)</li>
			<li>Click generate.</li>
			<li>Copy response and paste it in your text editor. Make sure to switch to "Text" mode.</li>
			</ol>

			<h2>Parameters</h2>
			<ol>
			<li><b>Temperature:</b> The higher the temperature, the more random-looking the text. Lower temperature results in more predictable text.</li>
			<li><b>Max tokens:</b> The maximum number of tokens to generate. By default, this is 64.</li>
			<li><b>Best of:</b> The number of different completions to request. By default, this is 1.</li>
			<li><b>Frequenct penalty:</b> The value of the frequency penalty. By default, this is 0.0.</li>
			<li><b>Top p:</b> The cumulative probability threshold to use when sampling from candidates. By default, this is 1.0.</li>
			<li><b>Presence penalty:</b> The value of the presence penalty. By default, this is 0.0.</li>
			</ol>

			<h2>Contact</h2>
			<p> If you have any questions, please contact me at <a href="mailto:senols@gmail.com">senols@gmail.com</a> </p>

		</div>
		<?php
	}

	public function wpaicg_api_settings(){
		$flag		= true;
		$errors		= '';
		if( isset( $_POST['wpaicg_submit'] ) ) {
			
			global $wpdb;
			$table 		= $wpdb->prefix . 'wpaicg';
			$result 	= $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE name = %s", 'wpaicg_settings' ) );
			$newData	= [];
			extract($_POST['wpaicg_settings']);
			
			if( empty( floatval($temperature) ) || empty( intval($max_tokens) ) || empty( floatval($top_p) ) || empty( intval($best_of) ) || empty( floatval($frequency_penalty) ) || empty( $api_key ) || empty( $img_size ) || empty( floatval($presence_penalty) )){
				$errors 	= "*please fill all details";
				$flag		= false;
			}
			
			$data = [
						'name'				=> 'wpaicg_settings',
						'temperature' 		=> $temperature,
						'max_tokens' 		=> $max_tokens,
						'top_p' 			=> $top_p,
						'best_of' 			=> $best_of,
						'frequency_penalty' => $frequency_penalty,
						'presence_penalty' 	=> $presence_penalty,
						'img_size' 			=> $img_size,
						'api_key' 			=> $api_key,
						'added_date' 		=> date('Y-m-d H:i:s'),
						'modified_date' 	=> date('Y-m-d H:i:s')
						
					];
					
				
			if( $flag == true ){
				if(!empty($result->name)){
					$wpdb->update(
						$table,
						$data,
						[
							'name'			=> 'wpaicg_settings'
						],
						[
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
						$table,
						$data,
						[
							'%s',
							'%s',
							'%s',
							'%s'
						]
					);
				}
				
				$message = "Records successfully updated!";
			}			
		}			
		?>
			<div class="wrap" id="titlediv">
				<form action="<?php echo esc_url( $_SERVER['REQUEST_URI'] ); ?>" method="post">	
					<table class="form-table">
						<tr>
							<h1><?php echo esc_html( __("WP-AI Settings","wp-ai-content-generator") ); ?></h1>
						</tr>
						<tr>
							<?php 
								if(!empty($message) && $flag == true):
									echo "<h4 style='color:green;'>" . esc_html( $message ) . "</h4>";
								else: 
									echo "<h4 style='color:red;'>" . esc_html( $errors ) . "</h4>";
								endif;
							?>
						</tr>
						<?php 
						global $wpdb;
						$table 			= $wpdb->prefix . 'wpaicg';
						$existingValue 	= $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE name = %s", 'wpaicg_settings' ),ARRAY_A );
						
						$fieldsArray = ['temperature', 'max_tokens', 'top_p', 'best_of', 'frequency_penalty', 'presence_penalty','api_key','img_size'];
						foreach($fieldsArray as $key=>$name): ?>
						<tr>
							<th scope="row">
								<label style="text-transform: capitalize;" for="label_<?php echo esc_html($key); ?>">
								<?php echo esc_html(__(str_replace('_',' ',$name).":","wp-ai-content-generator")); ?>
							</label>
						</th>
							<td>
								<input type="text" id="label_<?php echo esc_html($key); ?>" value="<?php echo esc_html($existingValue[$name]); ?>" class="regular-text"  name="wpaicg_settings[<?php echo esc_html($name); ?>]"/>
							</td>
						</tr>
						<?php endforeach; ?>
						<tr>
							<!-- add link to get api key from openai website -->
							<td><a href="https://beta.openai.com/account/api-keys" target="_blank"><?php echo esc_html(__("Get API Key","wp-ai-content-generator")); ?></a></td>
						<tr>				
							<td style="padding:0;">
								<p class="submit">
								<button type="submit" value="save" name="wpaicg_submit" class="button button-primary button-large"><span ><em ><?php echo esc_html(__("Save","wp-ai-content-generator")); ?></em></span></button>
								</p>
							</td>
						</tr>
					</table>
				</form>
			</div>
		<?php
	}

	public static function add_wp_ai_metabox() {
		$screens = [ 'post', 'wporg_cpt' ];
		foreach ( $screens as $screen ) {
			add_meta_box(
				'wpaicg_preview', 
				__('GPT-3 Content Generator', 'wwu-api'), 
				[ self::class, 'html' ], 
				$screen,
				'advanced',
				'high'
			);
		}
	}

		/**
	 * Save the meta box selections.
	 *
	 * @param int $post_id  The post ID.
	 */
	public static function save( int $post_id ) {
		if ( array_key_exists( 'wpaicg_settings', $_POST ) ) {
			update_post_meta(
				$post_id,
				'_wporg_meta_key',
				$_POST['wpaicg_settings']
			);

			
		}
	}

		/**
	 * Display the meta box HTML to the user.
	 *
	 * @param WP_Post $post   Post object.
	 */
	public static function html( $post ) {
		$value = get_post_meta( $post->ID, '_wporg_meta_key', true );
		$_wporg_preview_title = get_post_meta( $post->ID, '_wporg_preview_title', true );
		$_wporg_number_of_heading = get_post_meta( $post->ID, '_wporg_number_of_heading', true );
		$_wporg_add_img = get_post_meta( $post->ID, '_wporg_add_img', true );

		?>
		
		<table width="100%">
			<tr>
			<td><label for="label_title"><?php echo esc_html(__("Title","wp-ai-content-generator")); ?></label></td>
			</tr>
			<tr>
				<td><input type="text" id="wpai_preview_title" rows="20" cols="20" placeholder="Tesla Electric Cars" class="wpai-content-title-input" name="_wporg_preview_title" value="<?php echo esc_html($_wporg_preview_title); ?>"></td>
			</tr>
			<tr>
			<td><label for="label_title"><?php echo esc_html(__("How many headings?","wp-ai-content-generator")); ?></label></td>
			</tr>
			<tr>
				<td><input type="number" placeholder="5" id="wpai_number_of_heading" rows="20" cols="20" class="wpai-content-title-input" name="_wporg_number_of_heading" value="<?php echo esc_html($_wporg_number_of_heading); ?>">
			</td>
			</tr>
			<tr>
			<td><label for="label_img"><?php echo esc_html(__("Add Image?","wp-ai-content-generator")); ?></label></td>
			</tr>
			<tr>
				<td><input type="checkbox" id="wpai_add_img" class="wpai-content-title-input" name="_wporg_add_img" value="1"></td>
			</tr>
			<tr>
				<td><textarea id="preview_box" rows="20" cols="20" class="wpai-content-generator-textarea"><?php echo esc_html($value); ?></textarea></td>
			</tr>
			<tr>
				<td><button type="submit" name="get_preview" id="load_plugin_settings" class="button button-primary button-large">Generate</button></td>
			</tr>
		</table>
		<div class="lds-ellipsis">
			<div></div><div></div><div></div><div></div>
		</div>		
		<?php
	}

}

add_action( 'add_meta_boxes', [ 'Wp_Ai_Content_Generator_Admin', 'add_wp_ai_metabox' ] );
add_action( 'save_post', [ 'Wp_Ai_Content_Generator_Admin', 'save' ] );