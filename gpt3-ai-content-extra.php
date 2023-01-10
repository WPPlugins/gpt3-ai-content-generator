<?php

namespace WPAICG;

use  Orhanerday\OpenAi\OpenAi ;

if ( !class_exists( 'WPAICG_Extra' ) ) {
    final class WPAICG_Extra
    {
        private static  $instance = null ;
        public  $wpaicg_limit_titles = 5 ;
        public  $wpaicg_extra_titles = 15 ;
        public  $wpaicg_token_price = 0.02 / 1000 ;
        public  $wpaicg_debug = true ;
        public static function get_instance()
        {
            if ( is_null( self::$instance ) ) {
                self::$instance = new self();
            }
            return self::$instance;
        }

        public function __construct()
        {
            define( 'WPAICG_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
            define( 'WPAICG_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
            add_action( 'admin_menu', array( $this, 'wpaicg_playground_menu' ) );
            add_action( 'wp_ajax_wpaicg_save_draft_post_extra', array( $this, 'wpaicg_save_draft_post' ) );
            add_action( 'wp_ajax_wpaicg_bulk_generator', array( $this, 'wpaicg_bulk_save' ) );
            add_action( 'wp_ajax_wpaicg_bulk_cancel', array( $this, 'wpaicg_bulk_cancel' ) );
            add_action( 'wp_ajax_wpaicg_bulk_status', array( $this, 'wpaicg_bulk_status' ) );
            add_action( 'wp_ajax_wpaicg_chatbox_message', array( $this, 'wpaicg_chatbox_message' ) );
            add_action( 'wp_ajax_nopriv_wpaicg_chatbox_message', array( $this, 'wpaicg_chatbox_message' ) );
            add_action( 'admin_menu', array( $this, 'wpaicg_change_menu_name' ) );
            add_action( 'admin_head', array( $this, 'wpaicg_hooks_admin_header' ) );
            add_action( 'wp_ajax_wpaicg_read_csv', array( $this, 'wpaicg_read_csv' ) );
            $this->wpaicg_limit_titles = 5;
            add_shortcode( 'wpaicg_chatgpt', [ $this, 'wpaicg_chatbox' ] );
        }

        public function wpaicg_chatbox_message()
        {
            global  $wpdb ;
            $wpaicg_result = array(
                'status' => 'error',
                'msg'    => 'Something went wrong',
            );
            $wpaicg_nonce = $_REQUEST['_wpnonce'];

            if ( !wp_verify_nonce( $wpaicg_nonce, 'wpaicg-chatbox' ) ) {
                $wpaicg_result['msg'] = 'Security check';
            } else {
                $wpaicg_message = ( isset( $_REQUEST['message'] ) && !empty($_REQUEST['message']) ? sanitize_text_field( $_REQUEST['message'] ) : '' );

                if ( !empty($wpaicg_message) ) {
                    $wpaicgTable = $wpdb->prefix . 'wpaicg';
                    $sql = sprintf( 'SELECT `temperature`, `max_tokens`, `top_p`, `best_of`, `frequency_penalty`, `presence_penalty`, `img_size`,`api_key` FROM ' . $wpaicgTable . ' where name="wpaicg_settings"' );
                    $wpaicg_settings = $wpdb->get_row( $sql );

                    if ( $wpaicg_settings && isset( $wpaicg_settings->api_key ) && !empty($wpaicg_settings->api_key) ) {
                        $open_ai = new OpenAi( $wpaicg_settings->api_key );
                        $complete = $open_ai->completion( [
                            'model'             => 'text-davinci-003',
                            'prompt'            => $wpaicg_message,
                            'temperature'       => floatval( $wpaicg_settings->temperature ),
                            'max_tokens'        => intval( $wpaicg_settings->max_tokens ),
                            'frequency_penalty' => floatval( $wpaicg_settings->frequency_penalty ),
                            'presence_penalty'  => floatval( $wpaicg_settings->presence_penalty ),
                            'top_p'             => floatval( $wpaicg_settings->top_p ),
                            'best_of'           => intval( $wpaicg_settings->best_of ),
                        ] );
                        $complete = json_decode( $complete );

                        if ( isset( $complete->error ) ) {
                            $wpaicg_result['msg'] = esc_html( trim( $complete->error->message ) );
                        } else {
                            $wpaicg_result['data'] = $complete->choices[0]->text;
                            $wpaicg_result['status'] = 'success';
                        }

                    } else {
                        $wpaicg_result['msg'] = 'Missing setting';
                    }

                }

            }

            wp_send_json( $wpaicg_result );
        }

        public function wpaicg_chatbox()
        {
            ob_start();
            include WPAICG_PLUGIN_DIR . 'admin/extra/wpaicg_chatbox.php';
            $wpaicg_chatbox = ob_get_clean();
            return $wpaicg_chatbox;
        }

        public function wpaicg_is_pro()
        {
            return wpaicg_gacg_fs()->is_plan__premium_only( 'pro' );
        }

        public function wpaicg_read_csv()
        {
            $wpaicg_result = array(
                'status' => 'error',
                'msg'    => 'Something went wrong',
            );

            if ( !empty($_FILES['file']) && empty($_FILES['file']['error']) ) {
                $wpaicg_file = $_FILES['file'];
                $wpaicg_csv_lines = array();

                if ( ($handle = fopen( $wpaicg_file['tmp_name'], 'r' )) !== false ) {
                    while ( ($data = fgetcsv( $handle, 100, ',' )) !== false ) {
                        if ( isset( $data[0] ) && !empty($data[0]) ) {
                            $wpaicg_csv_lines[] = $data[0];
                        }
                    }
                    fclose( $handle );
                }


                if ( count( $wpaicg_csv_lines ) ) {
                    if ( count( $wpaicg_csv_lines ) > $this->wpaicg_limit_titles ) {

                        if ( $this->wpaicg_is_pro() ) {
                            $wpaicg_result['notice'] = 'Your CSV was including more than ' . $this->wpaicg_limit_titles . ' lines so we are only processing first 10 lines';
                        } else {
                            $wpaicg_result['notice'] = 'Free users can only generate ' . $this->wpaicg_limit_titles . ' titles at a time. Please upgrade to the Pro plan to get access to more fields.';
                        }

                    }
                    $wpaicg_result['status'] = 'success';
                    $wpaicg_result['data'] = implode( '|', array_splice( $wpaicg_csv_lines, 0, $this->wpaicg_limit_titles ) );
                } else {
                    $wpaicg_result['msg'] = 'Your CSV file is empty';
                }

            }

            wp_send_json( $wpaicg_result );
        }

        public function wpaicg_hooks_admin_header()
        {
            ?>
            <script src="<?php
            echo  esc_html( WPAICG_PLUGIN_URL ) ;
            ?>admin/js/jquery.datetimepicker.full.min.js"></script>
            <link rel="stylesheet" media="all" href="<?php
            echo  esc_html( WPAICG_PLUGIN_URL ) ;
            ?>admin/css/wpaicg_extra.css?time=<?php
            echo  time() ;
            ?>">
            <link rel="stylesheet" media="all" href="<?php
            echo  esc_html( WPAICG_PLUGIN_URL ) ;
            ?>admin/css/jquery.datetimepicker.min.css">
            <?php
        }

        public function wpaicg_bulk_cancel()
        {
            $wpaicg_result = array(
                'status' => 'error',
                'msg'    => 'Something went wrong',
            );

            if ( isset( $_POST['ids'] ) && !empty($_POST['ids']) ) {
                $wpaicg_ids = esc_sql( $_POST['ids'] );
                $wpaicg_bulks = get_posts( array(
                    'post_type'      => 'wpaicg_bulk',
                    'post_status'    => array(
                    'publish',
                    'pending',
                    'draft',
                    'trash'
                ),
                    'post__in'       => $wpaicg_ids,
                    'posts_per_page' => -1,
                ) );

                if ( $wpaicg_bulks && is_array( $wpaicg_bulks ) && count( $wpaicg_bulks ) ) {
                    $wpaicg_bulk_id = false;
                    foreach ( $wpaicg_bulks as $wpaicg_bulk ) {
                        $wpaicg_bulk_id = $wpaicg_bulk->post_parent;
                        wp_update_post( array(
                            'ID'          => $wpaicg_bulk->ID,
                            'post_status' => 'inherit',
                        ) );
                    }
                    if ( $wpaicg_bulk_id && !empty($wpaicg_bulk_id) ) {
                        wp_update_post( array(
                            'ID'          => $wpaicg_bulk_id,
                            'post_status' => 'trash',
                        ) );
                    }
                }

            }

            wp_send_json( $wpaicg_result );
        }

        public function wpaicg_valid_date( $date, $format = 'Y-m-d H:i:s' )
        {
            $d = \DateTime::createFromFormat( $format, $date );
            return $d && $d->format( $format ) == $date;
        }

        public function wpaicg_bulk_save()
        {
            $wpaicg_result = array(
                'status' => 'error',
                'msg'    => 'Something went wrong',
            );

            if ( isset( $_POST['wpaicg_titles'] ) && !empty($_POST['wpaicg_titles']) ) {
                $wpaicg_titles = esc_sql( $_POST['wpaicg_titles'] );
                $wpaicg_schedules = ( isset( $_POST['wpaicg_schedules'] ) && !empty($_POST['wpaicg_schedules']) ? esc_sql( $_POST['wpaicg_schedules'] ) : array() );

                if ( is_array( $wpaicg_titles ) ) {
                    $post_status = ( isset( $_POST['post_status'] ) && !empty($_POST['post_status']) ? sanitize_text_field( $_POST['post_status'] ) : 'draft' );
                    $waicg_track_title = '';
                    foreach ( $wpaicg_titles as $wpaicg_title ) {
                        if ( !empty($wpaicg_title) ) {
                            $waicg_track_title .= ( empty($waicg_track_title) ? trim( $wpaicg_title ) : ', ' . $wpaicg_title );
                        }
                    }
                    $wpaicg_source = ( isset( $_POST['source'] ) && !empty($_POST['source']) ? sanitize_text_field( $_POST['source'] ) : 'editor' );

                    if ( !empty($waicg_track_title) ) {
                        $wpaicg_track_id = wp_insert_post( array(
                            'post_type'      => 'wpaicg_tracking',
                            'post_title'     => $waicg_track_title,
                            'post_status'    => 'pending',
                            'post_mime_type' => $wpaicg_source,
                        ) );

                        if ( !is_wp_error( $wpaicg_track_id ) ) {
                            foreach ( $wpaicg_titles as $key => $wpaicg_title ) {

                                if ( !empty($wpaicg_title) ) {
                                    $wpaicg_bulk_data = array(
                                        'post_type'      => 'wpaicg_bulk',
                                        'post_title'     => trim( $wpaicg_title ),
                                        'post_status'    => 'pending',
                                        'post_parent'    => $wpaicg_track_id,
                                        'post_password'  => $post_status,
                                        'post_mime_type' => $wpaicg_source,
                                    );

                                    if ( isset( $wpaicg_schedules[$key] ) && !empty($wpaicg_schedules[$key]) ) {
                                        $wpaicg_item_schedule = $wpaicg_schedules[$key] . ':00';
                                        if ( $this->wpaicg_valid_date( $wpaicg_item_schedule ) ) {
                                            $wpaicg_bulk_data['post_excerpt'] = $wpaicg_item_schedule;
                                        }
                                    }

                                    wp_insert_post( $wpaicg_bulk_data );
                                }

                            }
                            $wpaicg_result['id'] = $wpaicg_track_id;
                            $wpaicg_result['status'] = 'success';
                        }

                    }

                }

            }

            wp_send_json( $wpaicg_result );
        }

        public function wpaicg_bulk_status()
        {
            $wpaicg_result = array(
                'status' => 'error',
                'msg'    => 'Something went wrong',
            );

            if ( isset( $_POST['ids'] ) && !empty($_POST['ids']) ) {
                $wpaicg_ids = esc_sql( $_POST['ids'] );
                $wpaicg_bulks = get_posts( array(
                    'post_type'      => 'wpaicg_bulk',
                    'post_status'    => array(
                    'publish',
                    'pending',
                    'draft',
                    'trash',
                    'inherit'
                ),
                    'post__in'       => $wpaicg_ids,
                    'posts_per_page' => -1,
                ) );

                if ( $wpaicg_bulks && is_array( $wpaicg_bulks ) && count( $wpaicg_bulks ) ) {
                    $wpaicg_result['data'] = array();
                    $wpaicg_result['status'] = 'success';
                    foreach ( $wpaicg_bulks as $wpaicg_bulk ) {
                        $wpaicg_generator_run = get_post_meta( $wpaicg_bulk->ID, '_wpaicg_generator_run', true );
                        $wpaicg_generator_length = get_post_meta( $wpaicg_bulk->ID, '_wpaicg_generator_length', true );
                        $wpaicg_generator_token = get_post_meta( $wpaicg_bulk->ID, '_wpaicg_generator_token', true );
                        $wpaicg_generator_post_id = get_post_meta( $wpaicg_bulk->ID, '_wpaicg_generator_post', true );
                        $wpaicg_result['data'][] = array(
                            'id'       => $wpaicg_bulk->ID,
                            'title'    => $wpaicg_bulk->post_title,
                            'status'   => $wpaicg_bulk->post_status,
                            'duration' => ( $wpaicg_generator_run ? $this->wpaicg_seconds_to_time( (int) $wpaicg_generator_run ) : '' ),
                            'word'     => $wpaicg_generator_length,
                            'token'    => $wpaicg_generator_token,
                            'cost'     => ( !empty($wpaicg_generator_token) ? '$' . number_format( $wpaicg_generator_token * $this->wpaicg_token_price, 2 ) : '' ),
                            'msg'      => get_post_meta( $wpaicg_bulk->ID, '_wpaicg_error', true ),
                            'url'      => ( empty($wpaicg_generator_post_id) ? '' : admin_url( 'post.php?post=' . $wpaicg_generator_post_id . '&action=edit' ) ),
                        );
                    }
                }

            }

            wp_send_json( $wpaicg_result );
        }

        public function wpaicg_bulk_generator()
        {
            global  $wpdb ;
            $wpaicg_cron_added = get_option( '_wpaicg_cron_added', '' );

            if ( empty($wpaicg_cron_added) ) {
                update_option( '_wpaicg_cron_added', time() );
            } else {
                $sql = "SELECT * FROM " . $wpdb->posts . " WHERE post_type='wpaicg_bulk' AND post_status='pending' ORDER BY post_date ASC";
                $wpaicg_single = $wpdb->get_row( $sql );
                update_option( '_wpaicg_crojob_bulk_last_time', time() );

                if ( $wpaicg_single ) {
                    $wpaicg_generator_start = microtime( true );
                    $wpaicg_generator_tokens = 0;
                    $wpaicg_generator_text_length = 0;
                    try {
                        wp_update_post( array(
                            'ID'          => $wpaicg_single->ID,
                            'post_status' => 'draft',
                        ) );
                        $wpaicg_generator_result = WPAICG_Functions::wpaicg_load_db_vaule( $wpaicg_single->post_title );

                        if ( is_array( $wpaicg_generator_result ) && isset( $wpaicg_generator_result['error'] ) && !empty($wpaicg_generator_result['error']) ) {
                            update_post_meta( $wpaicg_single->ID, '_wpaicg_error', $wpaicg_generator_result['error'] );
                            wp_update_post( array(
                                'ID'          => $wpaicg_single->ID,
                                'post_status' => 'trash',
                            ) );
                        } else {
                            $wpaicg_generator_text_length = $wpaicg_generator_result['length'];
                            $wpaicg_generator_tokens = $wpaicg_generator_result['tokens'];
                            $wpaicg_allowed_html_content_post = wp_kses_allowed_html( 'post' );
                            $wpaicg_content = wp_kses( $wpaicg_generator_result['content'], $wpaicg_allowed_html_content_post );
                            $wpaicg_post_status = ( $wpaicg_single->post_password == 'draft' ? 'draft' : 'publish' );
                            $wpaicg_image_attachment_id = false;
                            if(isset($wpaicg_generator_result['img']) && !empty($wpaicg_generator_result['img'])){
                                $wpaicg_image_url = sanitize_url($wpaicg_generator_result['img']);
                                $wpaicg_image_attachment_id = $this->wpaicg_save_image($wpaicg_image_url);
                                if($wpaicg_image_attachment_id){
                                    $wpaicg_image_attachment_url = wp_get_attachment_url($wpaicg_image_attachment_id);
                                    $wpaicg_content = str_replace("__WPAICG_IMAGE__", '<img src="'.$wpaicg_image_attachment_url.'" alt="'.$wpaicg_single->post_title.'" />', $wpaicg_content);
                                }
                            }

                            $wpaicg_post_data = array(
                                'post_title'   => $wpaicg_single->post_title,
                                'post_author'  => $wpaicg_single->post_author,
                                'post_content' => $wpaicg_content,
                                'post_status'  => $wpaicg_post_status,
                            );

                            if ( !empty($wpaicg_single->post_excerpt) ) {
                                $wpaicg_post_data['post_status'] = 'future';
                                $wpaicg_post_data['post_date'] = $wpaicg_single->post_excerpt;
                                $wpaicg_post_data['post_date_gmt'] = $wpaicg_single->post_excerpt;
                            }

                            $wpaicg_post_id = wp_insert_post( $wpaicg_post_data );

                            if ( is_wp_error( $wpaicg_post_id ) ) {
                                update_post_meta( $wpaicg_single->ID, '_wpaicg_error', $wpaicg_post_id->get_error_message() );
                                wp_update_post( array(
                                    'ID'          => $wpaicg_single->ID,
                                    'post_status' => 'trash',
                                ) );
                            } else {
                                $wpaicg_set_featured_image = get_option('_wpaicg_image_featured',false);
                                if($wpaicg_set_featured_image && $wpaicg_image_attachment_id){
                                    update_post_meta( $wpaicg_post_id, '_thumbnail_id', $wpaicg_image_attachment_id );
                                }
                                update_post_meta( $wpaicg_single->ID, '_wpaicg_generator_post', $wpaicg_post_id );
                                wp_update_post( array(
                                    'ID'          => $wpaicg_single->ID,
                                    'post_status' => 'publish',
                                ) );
                            }

                        }

                    } catch ( \Exception $exception ) {
                    }
                    $wpaicg_bulks = get_posts( array(
                        'post_type'      => 'wpaicg_bulk',
                        'post_status'    => array(
                        'publish',
                        'pending',
                        'draft',
                        'trash',
                        'inherit'
                    ),
                        'post_parent'    => $wpaicg_single->post_parent,
                        'posts_per_page' => -1,
                    ) );
                    $wpaicg_bulk_completed = true;
                    $wpaicg_bulk_error = false;
                    foreach ( $wpaicg_bulks as $wpaicg_bulk ) {
                        if ( $wpaicg_bulk->post_status == 'pending' || $wpaicg_bulk->post_status == 'draft' ) {
                            $wpaicg_bulk_completed = false;
                        }

                        if ( $wpaicg_bulk->post_status == 'trash' ) {
                            $wpaicg_bulk_error = true;
                            $wpaicg_bulk_completed = false;
                        }

                    }
                    if ( $wpaicg_bulk_completed ) {
                        wp_update_post( array(
                            'ID'          => $wpaicg_single->post_parent,
                            'post_status' => 'publish',
                        ) );
                    }
                    if ( $wpaicg_bulk_error ) {
                        wp_update_post( array(
                            'ID'          => $wpaicg_single->post_parent,
                            'post_status' => 'draft',
                        ) );
                    }
                    $wpaicg_generator_end = microtime( true ) - $wpaicg_generator_start;
                    update_post_meta( $wpaicg_single->ID, '_wpaicg_generator_run', $wpaicg_generator_end );
                    update_post_meta( $wpaicg_single->ID, '_wpaicg_generator_length', $wpaicg_generator_text_length );
                    update_post_meta( $wpaicg_single->ID, '_wpaicg_generator_token', $wpaicg_generator_tokens );
                }

            }

        }

        public function wpaicg_seconds_to_time( $seconds )
        {
            $dtF = new \DateTime( '@0' );
            $dtT = new \DateTime( "@{$seconds}" );
            return $dtF->diff( $dtT )->format( '%h hours, %i minutes and %s seconds' );
        }

        public function wpaicg_change_menu_name()
        {
            global  $menu ;
            global  $submenu ;
            $submenu['wpaicg'][0][0] = 'Settings';
            $wpaicg_arr = array();
            $wpaicg_next = array();
            foreach ( $submenu['wpaicg'] as $key => $wpaicg_sub ) {

                if ( $key == 1 || $key == 2 ) {
                    $wpaicg_next[] = $wpaicg_sub;
                } else {
                    $wpaicg_arr[] = $wpaicg_sub;
                }

            }
            $submenu['wpaicg'] = array_merge( $wpaicg_arr, $wpaicg_next );
        }

        public function wpaicg_post_image($post_id, $wpaicg_title = '')
        {
            if(isset($_REQUEST['wpaicg_content_changed']) && !empty($_REQUEST['wpaicg_content_changed'])){
                $my_post = array(
                    'ID'          => $post_id,
                    'post_status' => 'draft',
                );
                if ( isset( $_REQUEST['_wporg_preview_title'] ) && $_REQUEST['_wporg_preview_title'] != '' ) {
                    $my_post['post_title'] = $_REQUEST['_wporg_preview_title'];
                }
                if ( isset( $_REQUEST['_wporg_generated_text'] ) && $_REQUEST['_wporg_generated_text'] != '' ) {
                    $my_post['post_content'] = $_REQUEST['_wporg_generated_text'];
                }
                $wpaicg_content = $my_post['post_content'];
                $wpaicg_image_attachment_id = false;
                $wpaicg_set_featured_image = isset($_REQUEST['wpaicg_image_featured']) && $_REQUEST['wpaicg_image_featured'] ? true : false;
                if(isset($_REQUEST['wpaicg_image_url']) && !empty($_REQUEST['wpaicg_image_url'])){
                    $wpaicg_image_url = sanitize_url($_REQUEST['wpaicg_image_url']);
                    $wpaicg_image_attachment_id = $this->wpaicg_save_image($wpaicg_image_url, $wpaicg_title);
                    if($wpaicg_image_attachment_id){
                        $wpaicg_image_attachment_url = wp_get_attachment_url($wpaicg_image_attachment_id);
                        $wpaicg_content = str_replace('<img />', '<img src="'.$wpaicg_image_attachment_url.'" alt="'.$wpaicg_title.'" />', $wpaicg_content);
                        $wpaicg_content = str_replace("<img src=\\'__WPAICG_IMAGE__\\' alt=\\'".$wpaicg_title."\\' />", '<img src="'.$wpaicg_image_attachment_url.'" alt="'.$wpaicg_title.'" />', $wpaicg_content);
                        $wpaicg_content = str_replace("<img src=\'__WPAICG_IMAGE__\' alt=\'".$wpaicg_title."\' />", '<img src="'.$wpaicg_image_attachment_url.'" alt="'.$wpaicg_title.'" />', $wpaicg_content);
                        $wpaicg_content = str_replace("__WPAICG_IMAGE__", '<img src="'.$wpaicg_image_attachment_url.'" alt="'.$wpaicg_title.'" />', $wpaicg_content);
                    }
                }
                $my_post['post_content'] = $wpaicg_content;
                if($wpaicg_set_featured_image && $wpaicg_image_attachment_id){
                    update_post_meta( $post_id, '_thumbnail_id', $wpaicg_image_attachment_id );
                }
                wp_update_post( $my_post );
            }
        }

        public function wpaicg_save_image($imageurl, $wpaicg_title = '')
        {
            $result = false;
            if(!function_exists('wp_generate_attachment_metadata')){
                include_once( ABSPATH . 'wp-admin/includes/image.php' );
            }
            if(!function_exists('download_url')){
                include_once( ABSPATH . 'wp-admin/includes/file.php' );
            }
            if(!function_exists('media_handle_sideload')){
                include_once( ABSPATH . 'wp-admin/includes/media.php' );
            }
            try {
                $tmp = download_url($imageurl);
                if ( is_wp_error( $tmp ) ) return false;
                $array = explode('/', getimagesize($imageurl)['mime']);
                $imagetype = end($array);
                $uniq_name = date('dmY') . (int)microtime(true);
                $filename = $uniq_name . '.' . $imagetype;
                $args = array(
                    'name' => $filename,
                    'tmp_name' => $tmp,
                );
                $attachment_id = media_handle_sideload( $args, 0, '',array(
                    'post_title'     => $wpaicg_title,
                    'post_content'   => $wpaicg_title,
                    'post_excerpt'   => $wpaicg_title
                ));
                update_post_meta($attachment_id,'_wp_attachment_image_alt', $wpaicg_title);
                if(!is_wp_error($attachment_id)){
                    $imagenew = get_post( $attachment_id );
                    $fullsizepath = get_attached_file( $imagenew->ID );
                    $attach_data = wp_generate_attachment_metadata( $attachment_id, $fullsizepath );
                    wp_update_attachment_metadata( $attachment_id, $attach_data );
                    $result = $attachment_id;
                }
            }
            catch (\Exception $exception){

            }
            return $result;
        }

        public function wpaicg_save_draft_post()
        {
            ini_set('max_execution_time', 1000);
            set_time_limit(0);
            $wpaicg_result = array(
                'status' => 'error',
                'msg'    => 'Something went wrong',
            );
            if ( isset( $_POST['title'] ) && !empty($_POST['title']) && isset( $_POST['content'] ) && !empty($_POST['content']) ) {
                $wpaicg_allowed_html_content_post = wp_kses_allowed_html( 'post' );
                $wpaicg_title = sanitize_text_field( $_POST['title'] );
                $wpaicg_content = wp_kses( $_POST['content'], $wpaicg_allowed_html_content_post );
                if(isset($_POST['post_id']) && !empty($_POST['post_id'])){
                    $wpaicg_post_id = sanitize_text_field($_POST['post_id']);
                    wp_update_post(array(
                        'ID' => $wpaicg_post_id,
                        'post_title' => $wpaicg_title,
                        'post_content' => $wpaicg_content,
                    ));
                }
                else {
                    $wpaicg_post_id = wp_insert_post(array(
                        'post_title' => $wpaicg_title,
                        'post_content' => $wpaicg_content,
                    ));
                }
                if ( !is_wp_error( $wpaicg_post_id ) ) {
                    if ( array_key_exists( 'wpaicg_settings', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_meta_key', $_POST['wpaicg_settings'] );
                    }
                    if ( array_key_exists( '_wporg_language', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_language', $_POST['_wporg_language'] );
                    }
                    if ( array_key_exists( '_wporg_preview_title', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_preview_title', $_POST['_wporg_preview_title'] );
                    }
                    if ( array_key_exists( '_wporg_number_of_heading', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_number_of_heading', $_POST['_wporg_number_of_heading'] );
                    }
                    if ( array_key_exists( '_wporg_heading_tag', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_heading_tag', $_POST['_wporg_heading_tag'] );
                    }
                    if ( array_key_exists( '_wporg_writing_style', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_writing_style', $_POST['_wporg_writing_style'] );
                    }
                    if ( array_key_exists( '_wporg_writing_tone', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_writing_tone', $_POST['_wporg_writing_tone'] );
                    }
                    if ( array_key_exists( '_wporg_modify_headings', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_modify_headings', $_POST['_wporg_modify_headings'] );
                    }
                    if ( array_key_exists( '_wporg_add_img', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_add_img', $_POST['_wporg_add_img'] );
                    }
                    if ( array_key_exists( 'wpaicg_image_featured', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wpaicg_image_featured', 1 );
                    }
                    if ( array_key_exists( '_wporg_add_tagline', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_add_tagline', $_POST['_wporg_add_tagline'] );
                    }
                    if ( array_key_exists( '_wporg_add_intro', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_add_intro', $_POST['_wporg_add_intro'] );
                    }
                    if ( array_key_exists( '_wporg_add_conclusion', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_add_conclusion', $_POST['_wporg_add_conclusion'] );
                    }
                    if ( array_key_exists( '_wporg_anchor_text', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_anchor_text', $_POST['_wporg_anchor_text'] );
                    }
                    if ( array_key_exists( '_wporg_target_url', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_target_url', $_POST['_wporg_target_url'] );
                    }
                    if ( array_key_exists( '_wporg_generated_text', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_generated_text', $_POST['_wporg_generated_text'] );
                    }
                    // _wporg_cta_pos
                    if ( array_key_exists( '_wporg_cta_pos', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_cta_pos', $_POST['_wporg_cta_pos'] );
                    }
                    // _wporg_target_url_cta
                    if ( array_key_exists( '_wporg_target_url_cta', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_target_url_cta', $_POST['_wporg_target_url_cta'] );
                    }
                    if ( array_key_exists( '_wporg_img_size', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_img_size', $_POST['_wporg_img_size'] );
                    }
                    if ( array_key_exists( '_wporg_img_style', $_POST ) ) {
                        update_post_meta( $wpaicg_post_id, '_wporg_img_style', $_POST['_wporg_img_style'] );
                    }
                    $this->wpaicg_post_image($wpaicg_post_id,$wpaicg_title);
                    $wpaicg_result['status'] = 'success';
                    $wpaicg_result['id'] = $wpaicg_post_id;
                }

            }

            wp_send_json( $wpaicg_result );
        }

        public function wpaicg_playground_menu()
        {
            add_submenu_page(
                'wpaicg',
                'Single Content Writer',
                'Single Content Writer',
                'manage_options',
                'wpaicg_single_content',
                array( $this, 'wpaicg_single_content' )
            );
            add_submenu_page(
                'wpaicg',
                'Bulk Content Writer',
                'Bulk Content Writer',
                'manage_options',
                'wpaicg_bulk_content',
                array( $this, 'wpaicg_bulk_content' )
            );
            add_submenu_page(
                'wpaicg',
                'Playground',
                'Playground',
                'manage_options',
                'wpaicg_playground',
                array( $this, 'wpaicg_playground_page' )
            );
            add_submenu_page(
                'wpaicg',
                'ChatGPT',
                'ChatGPT',
                'manage_options',
                'wpaicg_chatgpt',
                array( $this, 'wpaicg_chatmode' )
            );
        }

        public function wpaicg_chatmode()
        {
            include WPAICG_PLUGIN_DIR . 'admin/extra/wpaicg_chatmode.php';
        }

        public function wpaicg_playground_page()
        {
            include WPAICG_PLUGIN_DIR . 'admin/extra/wpaicg_playground.php';
        }

        public function wpaicg_single_content()
        {
            include WPAICG_PLUGIN_DIR . 'admin/extra/wpaicg_single.php';
        }

        public function wpaicg_bulk_content()
        {
            include WPAICG_PLUGIN_DIR . 'admin/extra/wpaicg_bulk.php';
        }

    }
    WPAICG_Extra::get_instance();
}

if ( !function_exists( 'wpaicg_extra' ) ) {
    function wpaicg_extra()
    {
        WPAICG_Extra::get_instance();
    }

}
