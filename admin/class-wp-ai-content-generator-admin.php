<?php

require plugin_dir_path( dirname( __FILE__ ) ) . 'vendor/autoload.php';
use  Orhanerday\OpenAi\OpenAi ;
/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://gptaipower.com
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
class Wp_Ai_Content_Generator_Admin
{
    /**
     * The ID of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $plugin_name    The ID of this plugin.
     */
    private  $plugin_name ;
    /**
     * The version of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string    $version    The current version of this plugin.
     */
    private  $version ;
    /**
     * Initialize the class and set its properties.
     *
     * @since    1.0.0
     * @param      string    $plugin_name       The name of this plugin.
     * @param      string    $version    The version of this plugin.
     */
    public function __construct( $plugin_name, $version )
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }
    
    /**
     * Register the stylesheets for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_styles()
    {
        wp_enqueue_style(
            $this->plugin_name,
            plugin_dir_url( __FILE__ ) . 'css/wp-ai-content-generator-admin.css',
            array(),
            $this->version,
            'all'
        );
        wp_enqueue_style(
            'jquery-ui',
            plugin_dir_url( __FILE__ ) . 'css/jquery-ui.css',
            array(),
            $this->version,
            'all'
        );
        wp_enqueue_style(
            'font-awesome',
            plugin_dir_url( __FILE__ ) . 'css/font-awesome.min.css',
            array(),
            $this->version,
            'all'
        );
    }
    
    /**
     * Register the JavaScript for the admin area.
     *
     * @since    1.0.0
     */
    public function enqueue_scripts()
    {
        wp_enqueue_script(
            $this->plugin_name,
            plugin_dir_url( __FILE__ ) . 'js/wp-ai-content-generator-admin.js',
            array( 'jquery' ),
            $this->version,
            false
        );
        wp_enqueue_script( 'jquery' );
        wp_enqueue_script( 'jquery-ui-sortable' );
        wp_enqueue_script( 'jquery-ui-tabs' );
    }
    
    public function wpaicg_load_db_vaule()
    {
        global  $wpdb ;
        ini_set( 'max_execution_time', 1000 );
        set_time_limit( 0 );
        $wpaicg_result = array(
            'status'      => 'error',
            'msg'         => 'Something went wrong',
            'data'        => '',
            'content'     => '',
            'next_step'   => 'content',
            'img'         => '',
            'description' => '',
        );
        $open_ai = \WPAICG\WPAICG_OpenAI::get_instance()->openai();
        
        if ( !$open_ai ) {
            $wpaicg_result['msg'] = 'Missing API Setting';
            wp_send_json( $wpaicg_result );
            exit;
        }
        
        $temperature = floatval( $open_ai->temperature );
        $max_tokens = intval( $open_ai->max_tokens );
        $top_p = floatval( $open_ai->top_p );
        $best_of = intval( $open_ai->best_of );
        $frequency_penalty = floatval( $open_ai->frequency_penalty );
        $presence_penalty = floatval( $open_ai->presence_penalty );
        $img_size = $open_ai->img_size;
        $wpai_preview_title = sanitize_text_field( $_REQUEST["wpai_preview_title"] );
        $wpai_number_of_heading = sanitize_text_field( $_REQUEST["wpai_number_of_heading"] );
        $wpai_add_img = intval( $_REQUEST["wpai_add_img"] );
        $wpai_language = sanitize_text_field( $_REQUEST["wpai_language"] );
        $wpai_add_intro = intval( $_REQUEST["wpai_add_intro"] );
        $wpai_add_conclusion = intval( $_REQUEST["wpai_add_conclusion"] );
        $wpai_writing_style = sanitize_text_field( $_REQUEST["wpai_writing_style"] );
        $wpai_writing_tone = sanitize_text_field( $_REQUEST["wpai_writing_tone"] );
        $wpai_keywords = sanitize_text_field( $_REQUEST["wpai_keywords"] );
        $wpai_add_keywords_bold = intval( $_REQUEST["wpai_add_keywords_bold"] );
        $wpai_heading_tag = sanitize_text_field( $_REQUEST["wpai_heading_tag"] );
        $wpai_words_to_avoid = sanitize_text_field( $_REQUEST["wpai_words_to_avoid"] );
        $wpai_add_tagline = intval( $_REQUEST["wpai_add_tagline"] );
        $wpai_add_faq = intval( $_REQUEST["wpai_add_faq"] );
        $wpaicg_seo_meta_desc = intval( $_REQUEST["wpaicg_seo_meta_desc"] );
        $wpai_target_url = sanitize_text_field( $_REQUEST["wpai_target_url"] );
        $wpai_anchor_text = sanitize_text_field( $_REQUEST["wpai_anchor_text"] );
        $wpai_cta_pos = sanitize_text_field( $_REQUEST["wpai_cta_pos"] );
        $wpai_target_url_cta = sanitize_text_field( $_REQUEST["wpai_target_url_cta"] );
        $wpai_img_size = sanitize_text_field( $_REQUEST["wpai_img_size"] );
        $wpai_img_size = ( empty($wpai_img_size) ? $img_size : $wpai_img_size );
        $wpai_img_style = sanitize_text_field( $_REQUEST["wpai_img_style"] );
        $_wpaicg_image_style = get_option( '_wpaicg_image_style', '' );
        $wpai_img_style = ( empty($wpai_img_style) ? $_wpaicg_image_style : $wpai_img_style );
        $wpai_modify_headings = intval( $_REQUEST["wpai_modify_headings"] );
        /*
         * Multi Thread Ajax Request
         * */
        $wpaicg_step = ( isset( $_REQUEST['step'] ) && !empty($_REQUEST['step']) ? sanitize_text_field( $_REQUEST['step'] ) : 'heading' );
        // if language is not set, set it to english
        if ( empty($wpai_language) ) {
            $wpai_language = "en";
        }
        // if number of heading is not set, set it to 5
        if ( empty($wpai_number_of_heading) ) {
            $wpai_number_of_heading = 5;
        }
        // if writing style is not set, set it to descriptive
        if ( empty($wpai_writing_style) ) {
            $wpai_writing_style = "infor";
        }
        // if writing tone is not set, set it to assertive
        if ( empty($wpai_writing_tone) ) {
            $wpai_writing_tone = "formal";
        }
        // if heading tag is not set, set it to h2
        if ( empty($wpai_heading_tag) ) {
            $wpai_heading_tag = "h2";
        }
        // Analytical, Critical, Evaluative, Journalistic
        // if writing style is descriptive, set the prompt text
        $wpaicg_language_file = plugin_dir_path( dirname( __FILE__ ) ) . 'admin/languages/' . $wpai_language . '.json';
        if ( !file_exists( $wpaicg_language_file ) ) {
            $wpaicg_language_file = plugin_dir_path( dirname( __FILE__ ) ) . 'admin/languages/en.json';
        }
        $wpaicg_language_json = file_get_contents( $wpaicg_language_file );
        $wpaicg_languages = json_decode( $wpaicg_language_json, true );
        $writing_style = ( isset( $wpaicg_languages['writing_style'][$wpai_writing_style] ) ? $wpaicg_languages['writing_style'][$wpai_writing_style] : 'infor' );
        $tone_text = ( isset( $wpaicg_languages['writing_tone'][$wpai_writing_tone] ) ? $wpaicg_languages['writing_tone'][$wpai_writing_tone] : 'formal' );
        
        if ( $wpai_number_of_heading == 1 ) {
            $prompt_text = ( isset( $wpaicg_languages['prompt_text_1'] ) ? $wpaicg_languages['prompt_text_1'] : '' );
        } else {
            $prompt_text = ( isset( $wpaicg_languages['prompt_text'] ) ? $wpaicg_languages['prompt_text'] : '' );
        }
        
        $intro_text = ( isset( $wpaicg_languages['intro_text'] ) ? $wpaicg_languages['intro_text'] : '' );
        $conclusion_text = ( isset( $wpaicg_languages['conclusion_text'] ) ? $wpaicg_languages['conclusion_text'] : '' );
        $tagline_text = ( isset( $wpaicg_languages['tagline_text'] ) ? $wpaicg_languages['tagline_text'] : '' );
        $introduction = ( isset( $wpaicg_languages['introduction'] ) ? $wpaicg_languages['introduction'] : '' );
        $conclusion = ( isset( $wpaicg_languages['conclusion'] ) ? $wpaicg_languages['conclusion'] : '' );
        
        if ( $wpai_language == 'hi' || $wpai_language == 'tr' || $wpai_language == 'ja' || $wpai_language == 'zh' || $wpai_language == 'ko' ) {
            $faq_text = ( isset( $wpaicg_languages['faq_text'] ) ? sprintf( $wpaicg_languages['faq_text'], $wpai_preview_title, strval( $wpai_number_of_heading ) ) : '' );
        } else {
            $faq_text = ( isset( $wpaicg_languages['faq_text'] ) ? sprintf( $wpaicg_languages['faq_text'], strval( $wpai_number_of_heading ), $wpai_preview_title ) : '' );
        }
        
        $faq_heading = ( isset( $wpaicg_languages['faq_heading'] ) ? $wpaicg_languages['faq_heading'] : '' );
        $style_text = ( isset( $wpaicg_languages['style_text'] ) ? sprintf( $wpaicg_languages['style_text'], $writing_style ) : '' );
        $of_text = ( isset( $wpaicg_languages['of_text'] ) ? $wpaicg_languages['of_text'] : '' );
        $prompt_last = ( isset( $wpaicg_languages['prompt_last'] ) ? $wpaicg_languages['prompt_last'] : '' );
        $piece_text = ( isset( $wpaicg_languages['piece_text'] ) ? $wpaicg_languages['piece_text'] : '' );
        
        if ( $wpai_language == 'ru' || $wpai_language == 'ko' ) {
            
            if ( empty($wpai_keywords) ) {
                $myprompt = $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . $wpai_preview_title . ".";
            } else {
                $keyword_text = ( isset( $wpaicg_languages['keyword_text'] ) ? sprintf( $wpaicg_languages['keyword_text'], $wpai_keywords ) : '' );
                $myprompt = $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . $wpai_preview_title . $keyword_text;
            }
        
        } elseif ( $wpai_language == 'zh' ) {
            
            if ( empty($wpai_keywords) ) {
                $myprompt = $prompt_text . $wpai_preview_title . $of_text . strval( $wpai_number_of_heading ) . $piece_text . ".";
            } else {
                $keyword_text = ( isset( $wpaicg_languages['keyword_text'] ) ? sprintf( $wpaicg_languages['keyword_text'], $wpai_keywords ) : '' );
                $myprompt = $prompt_text . $wpai_preview_title . $of_text . strval( $wpai_number_of_heading ) . $piece_text . $keyword_text;
            }
        
        } elseif ( $wpai_language == 'ja' || $wpai_language == 'hi' || $wpai_language == 'tr' ) {
            
            if ( empty($wpai_keywords) ) {
                $myprompt = $wpai_preview_title . $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . ".";
            } else {
                $keyword_text = ( isset( $wpaicg_languages['keyword_text'] ) ? sprintf( $wpaicg_languages['keyword_text'], $wpai_keywords ) : '' );
                $myprompt = $wpai_preview_title . $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . $keyword_text;
            }
        
        } else {
            
            if ( empty($wpai_keywords) ) {
                $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
            } else {
                $keyword_text = ( isset( $wpaicg_languages['keyword_text'] ) ? sprintf( $wpaicg_languages['keyword_text'], $wpai_keywords ) : '' );
                $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
            }
        
        }
        
        
        if ( !empty($wpai_words_to_avoid) ) {
            $avoid_text = ( isset( $wpaicg_languages['avoid_text'] ) ? sprintf( $wpaicg_languages['avoid_text'], $wpai_words_to_avoid ) : '' );
            $myprompt = $myprompt . $avoid_text;
        }
        
        
        if ( $wpai_language == 'ja' || $wpai_language == 'tr' ) {
            $myintro = $wpai_preview_title . $intro_text;
            $myconclusion = $wpai_preview_title . $conclusion_text;
            $mytagline = $wpai_preview_title . $tagline_text;
        } else {
            
            if ( $wpai_language == 'ko' || $wpai_language == 'hi' || $wpai_language == 'ar' ) {
                $myintro = $intro_text . $wpai_preview_title;
                $myconclusion = $conclusion_text . $wpai_preview_title;
                $mytagline = $wpai_preview_title . $tagline_text;
            } else {
                $myintro = $intro_text . $wpai_preview_title;
                $myconclusion = $conclusion_text . $wpai_preview_title;
                $mytagline = $tagline_text . $wpai_preview_title;
            }
        
        }
        
        $mycta = ( isset( $wpaicg_languages['mycta'] ) ? sprintf( $wpaicg_languages['mycta'], $wpai_preview_title, $wpai_target_url_cta ) : '' );
        $wpai_heading_tag = sanitize_text_field( $_REQUEST["wpai_heading_tag"] );
        $wpai_modify_headings = intval( $_REQUEST["wpai_modify_headings"] );
        $is_generate_continue = intval( $_REQUEST["is_generate_continue"] );
        $hfHeadings = sanitize_text_field( $_REQUEST["hfHeadings"] );
        $hfHeadings2 = explode( ",", $hfHeadings );
        $wpaicg_ai_model = get_option( 'wpaicg_ai_model', 'text-davinci-003' );
        /*Generate Heading*/
        if ( $wpaicg_step == 'heading' ) {
            
            if ( $wpai_modify_headings == 1 && $is_generate_continue == 1 ) {
                $mylist = $hfHeadings2;
                $wpaicg_result['next_step'] = 'content';
                $wpaicg_result['data'] = $hfHeadings;
                $wpaicg_result['status'] = 'success';
            } else {
                $complete = $open_ai->completion( [
                    'model'             => $wpaicg_ai_model,
                    'prompt'            => $myprompt,
                    'temperature'       => $temperature,
                    'max_tokens'        => $max_tokens,
                    'frequency_penalty' => $frequency_penalty,
                    'presence_penalty'  => $presence_penalty,
                    'top_p'             => $top_p,
                    'best_of'           => $best_of,
                ] );
                $complete = json_decode( $complete );
                
                if ( isset( $complete->error ) ) {
                    $complete = $complete->error->message;
                    // exit
                    $wpaicg_result['msg'] = esc_html( $complete );
                } else {
                    $complete = $complete->choices[0]->text;
                    $complete = trim( $complete );
                    $mylist = array();
                    $mylist = preg_split( "/\r\n|\n|\r/", $complete );
                    // delete 1. 2. 3. etc from beginning of the line
                    $mylist = preg_replace( '/^\\d+\\.\\s/', '', $mylist );
                    $mylist = array_splice( $mylist, 0, strval( $wpai_number_of_heading ) );
                    $wpaicg_result['next_step'] = 'content';
                    $wpaicg_result['data'] = implode( ',', $mylist );
                    $wpaicg_result['status'] = 'success';
                    if ( $wpai_modify_headings == 1 && $is_generate_continue == 0 ) {
                        $wpaicg_result['next_step'] = 'modify_heading';
                    }
                }
            
            }
        
        }
        /*
         * Generate Content
         * */
        
        if ( $wpaicg_step == 'content' ) {
            $mylist = $hfHeadings2;
            $allresults = '';
            foreach ( $mylist as $key => $value ) {
                $withstyle = $value . '. ' . $style_text . ', ' . $tone_text . '.';
                // if avoid is not empty add it to the prompt
                if ( !empty(${$wpai_words_to_avoid}) ) {
                    $withstyle = $value . '. ' . $style_text . ', ' . $tone_text . ', ' . $avoid_text . '.';
                }
                $complete = $open_ai->completion( [
                    'model'             => $wpaicg_ai_model,
                    'prompt'            => $withstyle,
                    'temperature'       => $temperature,
                    'max_tokens'        => $max_tokens,
                    'frequency_penalty' => $frequency_penalty,
                    'presence_penalty'  => $presence_penalty,
                    'top_p'             => $top_p,
                    'best_of'           => $best_of,
                ] );
                $complete = json_decode( $complete );
                $complete = $complete->choices[0]->text;
                // trim the text
                $complete = trim( $complete );
                $value = str_replace( '\\/', '', $value );
                $value = str_replace( '\\', '', $value );
                // trim value
                $value = trim( $value );
                // we will add h tag if the user wants to
                
                if ( $wpai_heading_tag == "h1" ) {
                    $result = "<h1>" . $value . "</h1>" . $complete;
                } elseif ( $wpai_heading_tag == "h2" ) {
                    $result = "<h2>" . $value . "</h2>" . $complete;
                } elseif ( $wpai_heading_tag == "h3" ) {
                    $result = "<h3>" . $value . "</h3>" . $complete;
                } elseif ( $wpai_heading_tag == "h4" ) {
                    $result = "<h4>" . $value . "</h4>" . $complete;
                } elseif ( $wpai_heading_tag == "h5" ) {
                    $result = "<h5>" . $value . "</h5>" . $complete;
                } elseif ( $wpai_heading_tag == "h6" ) {
                    $result = "<h6>" . $value . "</h6>" . $complete;
                } else {
                    $result = "<h2>" . $value . "</h2>" . $complete;
                }
                
                $allresults .= $result;
            }
            $wpaicg_result['content'] = $allresults;
            $wpaicg_result['status'] = 'success';
            $wpaicg_result['next_step'] = 'intro';
        }
        
        /*
         * Generato Intro
         * */
        $wpaicg_allowed_html_content_post = wp_kses_allowed_html( 'post' );
        
        if ( $wpaicg_step == 'intro' ) {
            $wpaicg_content = ( isset( $_REQUEST['content'] ) ? wp_kses( $_REQUEST['content'], $wpaicg_allowed_html_content_post ) : '' );
            
            if ( $wpai_add_intro == "1" ) {
                $completeintro = $open_ai->completion( [
                    'model'             => $wpaicg_ai_model,
                    'prompt'            => $myintro,
                    'temperature'       => $temperature,
                    'max_tokens'        => $max_tokens,
                    'frequency_penalty' => $frequency_penalty,
                    'presence_penalty'  => $presence_penalty,
                    'top_p'             => $top_p,
                    'best_of'           => $best_of,
                ] );
                $completeintro = json_decode( $completeintro );
                // we need to catch the error here
                
                if ( isset( $completeintro->error ) ) {
                    $completeintro = $completeintro->error->message;
                    // exit
                    $wpaicg_result['msg'] = esc_html( $completeintro );
                } else {
                    $completeintro = $completeintro->choices[0]->text;
                    // trim the text
                    $completeintro = trim( $completeintro );
                    // add <h1>Introuction</h1> to the beginning of the text
                    $completeintro = "<h1>" . $introduction . "</h1>" . $completeintro;
                    // add intro to the beginning of the text
                    $wpaicg_content = $completeintro . $wpaicg_content;
                    $wpaicg_result['content'] = $wpaicg_content;
                    $wpaicg_result['status'] = 'success';
                    $wpaicg_result['next_step'] = 'faq';
                }
            
            } else {
                $wpaicg_result['content'] = $wpaicg_content;
                $wpaicg_result['status'] = 'success';
                $wpaicg_result['next_step'] = 'faq';
            }
        
        }
        
        /*
         * Generate FAQ
         * */
        
        if ( $wpaicg_step == 'faq' ) {
            $wpaicg_content = ( isset( $_REQUEST['content'] ) ? wp_kses( $_REQUEST['content'], $wpaicg_allowed_html_content_post ) : '' );
            
            if ( $wpai_add_faq == "1" ) {
                $completefaq = $open_ai->completion( [
                    'model'             => $wpaicg_ai_model,
                    'prompt'            => $faq_text,
                    'temperature'       => $temperature,
                    'max_tokens'        => $max_tokens,
                    'frequency_penalty' => $frequency_penalty,
                    'presence_penalty'  => $presence_penalty,
                    'top_p'             => $top_p,
                    'best_of'           => $best_of,
                ] );
                $completefaq = json_decode( $completefaq );
                // we need to catch the error here
                
                if ( isset( $completefaq->error ) ) {
                    $completefaq = $completefaq->error->message;
                    // exit
                    $wpaicg_result['msg'] = esc_html( $completefaq );
                } else {
                    $completefaq = $completefaq->choices[0]->text;
                    // trim the text
                    $completefaq = trim( $completefaq );
                    // add <h1>FAQ</h1> to the beginning of the text
                    $completefaq = "<h2>" . $faq_heading . "</h2>" . $completefaq;
                    // add intro to the beginning of the text
                    $wpaicg_content = $wpaicg_content . $completefaq;
                    $wpaicg_result['content'] = $wpaicg_content;
                    $wpaicg_result['status'] = 'success';
                    $wpaicg_result['next_step'] = 'conclusion';
                }
            
            } else {
                $wpaicg_result['content'] = $wpaicg_content;
                $wpaicg_result['status'] = 'success';
                $wpaicg_result['next_step'] = 'conclusion';
            }
        
        }
        
        /*
         * Generate Conclusion
         * */
        
        if ( $wpaicg_step == 'conclusion' ) {
            $wpaicg_content = ( isset( $_REQUEST['content'] ) ? wp_kses( $_REQUEST['content'], $wpaicg_allowed_html_content_post ) : '' );
            
            if ( $wpai_add_conclusion == "1" ) {
                $completeconclusion = $open_ai->completion( [
                    'model'             => $wpaicg_ai_model,
                    'prompt'            => $myconclusion,
                    'temperature'       => $temperature,
                    'max_tokens'        => $max_tokens,
                    'frequency_penalty' => $frequency_penalty,
                    'presence_penalty'  => $presence_penalty,
                    'top_p'             => $top_p,
                    'best_of'           => $best_of,
                ] );
                $completeconclusion = json_decode( $completeconclusion );
                // we need to catch the error here
                
                if ( isset( $completeconclusion->error ) ) {
                    $completeconclusion = $completeconclusion->error->message;
                    // exit
                    $wpaicg_result['msg'] = esc_html( $completeconclusion );
                } else {
                    $completeconclusion = $completeconclusion->choices[0]->text;
                    // trim the text
                    $completeconclusion = trim( $completeconclusion );
                    // add <h1>Conclusion</h1> to the beginning of the text
                    $completeconclusion = "<h1>" . $conclusion . "</h1>" . $completeconclusion;
                    // add intro to the beginning of the text
                    $wpaicg_content = $wpaicg_content . $completeconclusion;
                    $wpaicg_result['content'] = $wpaicg_content;
                    $wpaicg_result['status'] = 'success';
                    $wpaicg_result['next_step'] = 'tagline';
                }
            
            } else {
                $wpaicg_result['content'] = $wpaicg_content;
                $wpaicg_result['status'] = 'success';
                $wpaicg_result['next_step'] = 'tagline';
            }
        
        }
        
        
        if ( $wpaicg_step == 'tagline' ) {
            $wpaicg_content = ( isset( $_REQUEST['content'] ) ? wp_kses( $_REQUEST['content'], $wpaicg_allowed_html_content_post ) : '' );
            
            if ( $wpai_add_tagline == "1" ) {
                $completetagline = $open_ai->completion( [
                    'model'             => $wpaicg_ai_model,
                    'prompt'            => $mytagline,
                    'temperature'       => $temperature,
                    'max_tokens'        => $max_tokens,
                    'frequency_penalty' => $frequency_penalty,
                    'presence_penalty'  => $presence_penalty,
                    'top_p'             => $top_p,
                    'best_of'           => $best_of,
                ] );
                $completetagline = json_decode( $completetagline );
                // we need to catch the error here
                
                if ( isset( $completetagline->error ) ) {
                    $completetagline = $completetagline->error->message;
                    // exit
                    $wpaicg_result['msg'] = esc_html( $completetagline );
                } else {
                    $completetagline = $completetagline->choices[0]->text;
                    // trim the text
                    $completetagline = trim( $completetagline );
                    // add <p> to the beginning of the text
                    $completetagline = "<p>" . $completetagline . "</p>";
                    // add intro to the beginning of the text
                    $wpaicg_content = $completetagline . $wpaicg_content;
                    $wpaicg_result['content'] = $wpaicg_content;
                    $wpaicg_result['status'] = 'success';
                    
                    if ( $wpaicg_seo_meta_desc ) {
                        $wpaicg_result['next_step'] = 'seo';
                    } else {
                        $wpaicg_result['next_step'] = 'addition';
                    }
                
                }
            
            } else {
                $wpaicg_result['content'] = $wpaicg_content;
                $wpaicg_result['status'] = 'success';
                
                if ( $wpaicg_seo_meta_desc ) {
                    $wpaicg_result['next_step'] = 'seo';
                } else {
                    $wpaicg_result['next_step'] = 'addition';
                }
            
            }
        
        }
        
        
        if ( $wpaicg_step == 'seo' ) {
            $wpaicg_content = ( isset( $_REQUEST['content'] ) ? wp_kses( $_REQUEST['content'], $wpaicg_allowed_html_content_post ) : '' );
            $wpaicg_result['status'] = 'success';
            
            if ( $wpaicg_seo_meta_desc ) {
                $meta_desc_prompt = ( isset( $wpai_languages['meta_desc_prompt'] ) && !empty($wpai_languages['meta_desc_prompt']) ? sprintf( $wpai_languages['meta_desc_prompt'], $wpai_preview_title ) : 'Write a meta description about: ' . $wpai_preview_title . '. Max: 155 characters' );
                $completeseo = $open_ai->completion( [
                    'model'             => $wpaicg_ai_model,
                    'prompt'            => $meta_desc_prompt,
                    'temperature'       => $temperature,
                    'max_tokens'        => $max_tokens,
                    'frequency_penalty' => $frequency_penalty,
                    'presence_penalty'  => $presence_penalty,
                    'top_p'             => $top_p,
                    'best_of'           => $best_of,
                ] );
                $completeseo = json_decode( $completeseo );
                // we need to catch the error here
                
                if ( isset( $completeseo->error ) ) {
                    $completeseo = $completeseo->error->message;
                    $wpaicg_result['status'] = 'error';
                    $wpaicg_result['msg'] = esc_html( $completeseo );
                } else {
                    $completeseo = $completeseo->choices[0]->text;
                    $wpaicg_result['description'] = trim( $completeseo );
                }
            
            }
            
            $wpaicg_result['content'] = $wpaicg_content;
            $wpaicg_result['next_step'] = 'addition';
        }
        
        
        if ( $wpaicg_step == 'addition' ) {
            $wpaicg_content = ( isset( $_REQUEST['content'] ) ? wp_kses( $_REQUEST['content'], $wpaicg_allowed_html_content_post ) : '' );
            if ( $wpai_add_keywords_bold == "1" ) {
                
                if ( $wpai_keywords != "" ) {
                    // split keywords by comma if there are more than one but if there is only one then it will not split
                    
                    if ( strpos( $wpai_keywords, ',' ) !== false ) {
                        $keywords = explode( ",", $wpai_keywords );
                    } else {
                        $keywords = array( $wpai_keywords );
                    }
                    
                    // loop through keywords and bold them
                    foreach ( $keywords as $keyword ) {
                        $keyword = trim( $keyword );
                        // replace keyword with bold keyword but make sure exact match is found. for example if the keyword is "the" then it should not replace "there" with "there".. capital dont matter
                        $wpaicg_content = preg_replace( '/\\b' . $keyword . '\\b/', '<strong>' . $keyword . '</strong>', $wpaicg_content );
                    }
                }
            
            }
            if ( $wpai_target_url != "" && $wpai_anchor_text != "" ) {
                // create a link if anchor text found.. rules: 1. only for first occurance 2. exact match 3. case insensitive 4. if anchor text found inside any h1,h2,h3,h4,h5,h6, a then skip it. 5. use anchor text to create link dont replace it with existing text
                $wpaicg_content = preg_replace(
                    '/(?<!<h[1-6]><a href=")(?<!<a href=")(?<!<h[1-6]>)(?<!<h[1-6]><strong>)(?<!<strong>)(?<!<h[1-6]><em>)(?<!<em>)(?<!<h[1-6]><strong><em>)(?<!<strong><em>)(?<!<h[1-6]><em><strong>)(?<!<em><strong>)\\b' . $wpai_anchor_text . '\\b(?![^<]*<\\/a>)(?![^<]*<\\/h[1-6]>)(?![^<]*<\\/strong>)(?![^<]*<\\/em>)(?![^<]*<\\/strong><\\/em>)(?![^<]*<\\/em><\\/strong>)/i',
                    '<a href="' . $wpai_target_url . '">' . $wpai_anchor_text . '</a>',
                    $wpaicg_content,
                    1
                );
            }
            $wpaicg_result['status'] = 'success';
            
            if ( $wpai_target_url_cta != "" ) {
                $completecta = $open_ai->completion( [
                    'model'             => $wpaicg_ai_model,
                    'prompt'            => $mycta,
                    'temperature'       => $temperature,
                    'max_tokens'        => $max_tokens,
                    'frequency_penalty' => $frequency_penalty,
                    'presence_penalty'  => $presence_penalty,
                    'top_p'             => $top_p,
                    'best_of'           => $best_of,
                ] );
                $completecta = json_decode( $completecta );
                // we need to catch the error here
                
                if ( isset( $completecta->error ) ) {
                    $completecta = $completecta->error->message;
                    // exit
                    $wpaicg_result['status'] = 'error';
                    $wpaicg_result['msg'] = esc_html( $completecta );
                } else {
                    $completecta = $completecta->choices[0]->text;
                    // trim the text
                    $completecta = trim( $completecta );
                    // add <p> to the beginning of the text
                    $completecta = "<p>" . $completecta . "</p>";
                    
                    if ( $wpai_cta_pos == "beg" ) {
                        $wpaicg_content = preg_replace(
                            '/(<h[1-6]>)/',
                            $completecta . ' $1',
                            $wpaicg_content,
                            1
                        );
                    } else {
                        $wpaicg_content = $wpaicg_content . $completecta;
                    }
                    
                    $wpaicg_result['status'] = 'success';
                }
            
            }
            
            $wpaicg_result['content'] = $wpaicg_content;
            $wpaicg_result['next_step'] = 'image';
        }
        
        
        if ( $wpaicg_step == 'image' ) {
            $wpaicg_content = ( isset( $_REQUEST['content'] ) ? wp_kses( $_REQUEST['content'], $wpaicg_allowed_html_content_post ) : '' );
            $wpaicg_result['status'] = 'success';
            
            if ( $wpai_add_img == "1" ) {
                
                if ( !empty($_wpaicg_image_style) ) {
                    $_wpaicg_art_style = ( isset( $wpaicg_languages['art_style'] ) && !empty($wpaicg_languages['art_style']) ? ' ' . $wpaicg_languages['art_style'] : '' );
                    $_wpaicg_image_style = ( isset( $wpaicg_languages['img_styles'][$wpai_img_style] ) && !empty($wpaicg_languages['img_styles'][$wpai_img_style]) ? ' ' . $wpaicg_languages['img_styles'][$wpai_img_style] : '' );
                }
                
                $imgresult = $open_ai->image( [
                    "prompt"          => $wpai_preview_title . $_wpaicg_art_style . $_wpaicg_image_style,
                    "n"               => 1,
                    "size"            => $wpai_img_size,
                    "response_format" => "url",
                ] );
                $imgresult = json_decode( $imgresult );
                
                if ( isset( $imgresult->error ) ) {
                    $wpaicg_result['status'] = 'no_image';
                    $wpaicg_result['msg'] = esc_html( $imgresult->error->message );
                } else {
                    $imgresult = $imgresult->data[0]->url;
                    $wpaicg_result['img'] = trim( $imgresult );
                    $imgresult = "__WPAICG_IMAGE__";
                    // get half of wpai_number_of_heading and insert image in the middle
                    $half = intval( $wpai_number_of_heading ) / 2;
                    $half = round( $half );
                    $half = $half - 1;
                    // use wpai_heading_tag to add heading tag to image
                    $wpaicg_content = explode( "</" . $wpai_heading_tag . ">", $wpaicg_content );
                    $wpaicg_content[$half] = $wpaicg_content[$half] . $imgresult;
                    $wpaicg_content = implode( "</" . $wpai_heading_tag . ">", $wpaicg_content );
                }
            
            }
            
            $wpaicg_result['next_step'] = 'DONE';
            $wpaicg_result['content'] = $wpaicg_content;
        }
        
        wp_send_json( $wpaicg_result );
    }
    
    function wpaicg_load_db_vaule_js()
    {
        global  $post ;
        ?>

        <script type="text/javascript">
            jQuery(document).ready(function($) {
                $('.wpaicg_sync_finetune').click(function (){
                    var btn = $(this);
                    $.ajax({
                        url: '<?php 
        echo  admin_url( 'admin-ajax.php' ) ;
        ?>',
                        data: {action: 'wpaicg_fetch_finetunes'},
                        dataType: 'JSON',
                        type: 'POST',
                        beforeSend: function (){
                            btn.html('Loading..');
                        },
                        success: function (res){
                            btn.html("Sync");
                            if(res.status === 'success'){
                                window.location.reload();
                            }
                            else{
                                alert(res.msg);
                            }
                        },
                        error: function (){
                            btn.html("Sync");
                            alert('Something went wrong');
                        }
                    })
                })
                $('#wpaicg-meta-description').on('keyup', function (){
                    if($(this).val() === ''){
                        $('#wpaicg-seo-tab-item').removeClass('wpaicg-has-seo');
                    }
                    else{
                        $('#wpaicg-seo-tab-item').addClass('wpaicg-has-seo');
                    }
                });
                $('#wpcgai_preview_box').on('keyup', function (){
                    if($(this).val() === ''){
                        $('#wpaicg-seo-tab-content').removeClass('wpaicg-has-seo');
                    }
                    else{
                        $('#wpaicg-seo-tab-content').addClass('wpaicg-has-seo');
                    }
                });
                $('.wpaicg-tabs ul li').click(function(){
                    if(!$(this).hasClass('wpaicg-active')) {
                        var targetID = $(this).attr('data-target');
                        $('.wpaicg-tabs ul li').removeClass('wpaicg-active');
                        $('.wpaicg-tab-content > div').hide();
                        $(this).addClass('wpaicg-active');
                        $('#' + targetID).show();
                    }
                });
                var oldStep = '';
                var wpaicg_generator_process = $('.wpaicg-generating-process');
                function wpaicg_ShowError(msg, timer){
                    clearTimeout(window['wpaicgTimer']);
                    wpaicg_generator_process.append('<div class="wpaicg-error-msg">'+msg+'</div>');
                }
                function wpaicg_generatorProcess(step, message){
                    if(step === 'finished') {
                        wpaicg_generator_process.append('<div class="wpaicg-generating-process-' + step + '"><p>' + message + '</p></div>');
                    }
                    else{
                        wpaicg_generator_process.append('<div class="wpaicg-generating-process-' + step + '"><p>' + message + '</p><span>In Progress..</span></div>');
                    }
                }
                jQuery('#wpcgai_load_plugin_settings').on('click', function(e) {
                    var h1 = $('.wpaicg-timer'), seconds = 0, minutes = 0,t;

                    function add() {
                        seconds++;
                        if (seconds >= 60) {
                            seconds = 0;
                            minutes++;
                        }
                        if (minutes >= 60) {
                            minutes = 0;
                            hours++;
                        }
                        var htmlTimer = (minutes ? (minutes > 9 ? minutes : "0" + minutes) : "00") + ":" + (seconds > 9 ? seconds : "0" + seconds);
                        h1.html(htmlTimer);

                        timer();
                    }

                    function timer() {
                        window['wpaicgTimer'] = setTimeout(add, 1000);
                    }
                    var wpai_preview_title = $("#wpai_preview_title").val();
                    // we need to display error if title is empty
                    if (wpai_preview_title == "") {
                        alert("Please enter title");
                        return false;
                    }
                    var wpai_number_of_heading = $("#wpai_number_of_heading").val();
                    // we need to display error if number of heading is empty
                    if (wpai_number_of_heading == "") {
                        alert("Please enter number of heading");
                        return false;
                    }
                    if(wpai_number_of_heading > 15){
                        alert("Limited 15 headings");
                        return false;
                    }
                    var wpaicg_image_featured = $('#_wpaicg_image_featured:checked').val();
                    wpaicg_image_featured = wpaicg_image_featured ? wpaicg_image_featured : 0;
                    var wpai_add_img = $("#wpai_add_img").val();
                    var wpai_language = $("#wpai_language").val();
                    var wpai_add_intro = $("#wpai_add_intro").val();
                    var wpai_add_conclusion = $("#wpai_add_conclusion").val();
                    var wpaicg_seo_meta_desc = $("#wpaicg_seo_meta_desc:checked").val();
                    var wpai_writing_style = $("#wpai_writing_style").val();
                    var wpai_writing_tone = $("#wpai_writing_tone").val();
                    var wpai_keywords = $("#wpai_keywords").val();
                    var wpai_add_keywords_bold = $("#wpai_add_keywords_bold").val();
                    var wpai_heading_tag = $("#wpai_heading_tag").val();
                    var wpai_words_to_avoid = $("#wpai_words_to_avoid").val();
                    var wpai_add_tagline = $("#wpai_add_tagline").val();
                    var wpai_add_faq = $("#wpai_add_faq").val();
                    var wpai_target_url = $("#wpai_target_url").val();
                    var wpai_anchor_text = $("#wpai_anchor_text").val();
                    var wpai_target_url_cta = $("#wpai_target_url_cta").val();
                    var wpai_cta_pos = $("#wpai_cta_pos").val();
                    var wpai_img_size = $("#_wporg_img_size").val();
                    var wpai_img_style = $("#_wporg_img_style").val();

                    var wpai_modify_headings = $('#wpai_modify_headings').val();
                    var is_generate_continue = $('#is_generate_continue').val();
                    var hfHeadings = $("#hfHeadings").val();
                    console.log("prompt input", wpai_preview_title)
                    console.log("number of heading", wpai_number_of_heading)
                    console.log("add img", wpai_add_img)
                    console.log("language", wpai_language)
                    console.log("add intro", wpai_add_intro)
                    console.log("add conclusion", wpai_add_conclusion)
                    console.log("writing style", wpai_writing_style)
                    console.log("writing tone", wpai_writing_tone)
                    console.log("modify heading", wpai_modify_headings)
                    console.log("Headings ", hfHeadings)
                    console.log("keywords", wpai_keywords)
                    console.log("keyword bold: ", $("#wpai_add_keywords_bold").val())
                    console.log("heading tag: ", $("#wpai_heading_tag").val())
                    console.log("words to avoid: ", $("#wpai_words_to_avoid").val())
                    console.log("add tagline: ", $("#wpai_add_tagline").val())
                    console.log("add faq: ", $("#wpai_add_faq").val())
                    console.log("target url: ", $("#wpai_target_url").val())
                    console.log("anchor text: ", $("#wpai_anchor_text").val())
                    console.log("target url cta: ", $("#wpai_target_url_cta").val())
                    console.log("cta pos: ", $("#wpai_cta_pos").val());

                    $('#is_generate_continue').val(0);

                    $('.wpcgai_menu_editor').html('');

                    e.preventDefault();

                    jQuery('.wpcgai_lds-ellipsis').show();
                    if(window['wpaicgTimer'] !== undefined){
                        clearTimeout(window['wpaicgTimer']);
                    }
                    timer();
                    var data = {
                        'action': 'wpaicg_load_values',
                        'ai_post_id': '<?php 
        echo  esc_html( $post->ID ) ;
        ?>',
                        'wpai_preview_title': wpai_preview_title,
                        'wpai_number_of_heading': wpai_number_of_heading,
                        'wpai_add_img': wpai_add_img,
                        'wpaicg_image_featured': wpaicg_image_featured,
                        'wpai_language': wpai_language,
                        'wpai_add_intro': wpai_add_intro,
                        'wpai_add_conclusion': wpai_add_conclusion,
                        'wpai_writing_style': wpai_writing_style,
                        'wpai_writing_tone': wpai_writing_tone,
                        'wpai_keywords': wpai_keywords,
                        'wpai_add_keywords_bold': wpai_add_keywords_bold,
                        'wpai_heading_tag': wpai_heading_tag,
                        'wpai_words_to_avoid': wpai_words_to_avoid,
                        'wpai_add_tagline': wpai_add_tagline,
                        'wpai_add_faq': wpai_add_faq,
                        'wpai_target_url': wpai_target_url,
                        'wpai_anchor_text': wpai_anchor_text,
                        'wpai_modify_headings': wpai_modify_headings,
                        'is_generate_continue': is_generate_continue,
                        'hfHeadings': hfHeadings,
                        'wpai_target_url_cta' : wpai_target_url_cta,
                        'wpai_cta_pos' : wpai_cta_pos,
                        'step': 'heading',
                        'wpaicg_content': '',
                        'wpai_img_size': wpai_img_size,
                        'wpai_img_style': wpai_img_style,
                        'wpaicg_seo_meta_desc': wpaicg_seo_meta_desc
                    };
                    $('#wpcgai_preview_box').text('');
                    $('#wpcgai_preview_box').val('');
                    $('#wpaicg-meta-description').val('');
                    $('#wpaicg-meta-description').text('');
                    wpaicg_generator_process.empty();
                    oldStep = 'heading';
                    wpaicg_generatorProcess(oldStep,'Generating Headings');
                    $('#wpcgai_load_plugin_settings').attr('disabled','disabled');
                    if(!$('#wpcgai_load_plugin_settings .spinner').length) {
                        $('#wpcgai_load_plugin_settings').append('<span class="spinner"></span>');
                    }
                    $('#wpcgai_load_plugin_settings').find('.spinner').css('visibility','unset');
                    $('#wpaicg-seo-tab-item').removeClass('wpaicg-has-seo');
                    $('#wpaicg-seo-tab-content').removeClass('wpaicg-has-seo');
                    $.post(ajaxurl, data, function(response){
                        if(response.status === 'success'){
                            if(wpai_modify_headings == 1 && is_generate_continue == 0){
                                clearTimeout(window['wpaicgTimer']);
                                var str = response.data;
                                var html = str.split(',');

                                var headings_array = [];
                                $.each( html, function( i, el )
                                {
                                    headings_array.push(el);
                                });
                                $.each(headings_array, function(key, value)
                                {
                                    value = value.replace("'", "&#39;");
                                    var randomnum = Math.floor((Math.random() * 100000) + 1);
                                    var itemTemplate = "<li><div>";
                                    itemTemplate += "<input type='text' id='text' value='" + value + "' style='width: 90%;'/>";
                                    itemTemplate += "<span class='wpcgai_sort_heading'><i class='fa fa-bars'></i></span>";
                                    itemTemplate += "<span id='wpcgai_remove_heading'><i class='fa fa-trash-o'></i></span>";
                                    itemTemplate += "<div style='display: none;'><span id='identifier'>" + randomnum + "</span>";
                                    itemTemplate += "</div>";
                                    itemTemplate += "</div></li>";
                                    $(".wpcgai_menu_editor").prepend(itemTemplate);
                                });
                                $('#myModal').show();
                                $('.modal-backdrop').show();
                            }
                            else{
                                wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep).addClass('finished');
                                wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep+' span').html('Done');
                                data.step = 'content';
                                oldStep = data.step;
                                wpaicg_generatorProcess('content','Generating Content');
                                data.hfHeadings = response.data;
                                wpaicgStepWorking(data, t);
                            }
                        }
                        else{
                            wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep).addClass('wpaicg-error');
                            wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep+' span').html('Error');
                            wpaicg_ShowError(response.msg, t);
                            $('#wpcgai_load_plugin_settings').removeAttr('disabled');
                            $('#wpcgai_load_plugin_settings').find('.spinner').remove();
                        }
                    }).fail(function (){
                        wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep).addClass('error');
                        wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep+' span').html('Error');
                        wpaicg_ShowError('The server is currently overloaded with other requests. Sorry about that! You can retry your request, or contact us through our help center at help.openai.com if the error persists..', t);
                        $('#wpcgai_load_plugin_settings').removeAttr('disabled');
                        $('#wpcgai_load_plugin_settings').find('.spinner').remove();
                    });
                });
                function wpaicgStepWorking(data,timer){
                    var wpai_add_img = $("#wpai_add_img").val();
                    var wpai_language = $("#wpai_language").val();
                    var wpai_add_intro = $("#wpai_add_intro").val();
                    var wpai_add_conclusion = $("#wpai_add_conclusion").val();
                    var wpai_writing_style = $("#wpai_writing_style").val();
                    var wpai_writing_tone = $("#wpai_writing_tone").val();
                    var wpai_keywords = $("#wpai_keywords").val();
                    var wpai_add_keywords_bold = $("#wpai_add_keywords_bold").val();
                    var wpai_heading_tag = $("#wpai_heading_tag").val();
                    var wpai_words_to_avoid = $("#wpai_words_to_avoid").val();
                    var wpai_add_tagline = $("#wpai_add_tagline").val();
                    var wpai_add_faq = $("#wpai_add_faq").val();
                    var wpai_target_url = $("#wpai_target_url").val();
                    var wpai_anchor_text = $("#wpai_anchor_text").val();
                    var wpai_target_url_cta = $("#wpai_target_url_cta").val();
                    var wpai_cta_pos = $("#wpai_cta_pos").val();
                    $.post(ajaxurl, data, function(response){
                        if(response.status === 'success' || response.status === 'no_image'){
                            if(response.next_step === 'DONE'){
                                $('#wpcgai_load_plugin_settings').removeAttr('disabled');
                                $('#wpcgai_load_plugin_settings').find('.spinner').remove();
                                if(response.img !== undefined && response.img !== ''){
                                    $('#wpcgai_save_draft_post_action').parent().append('<input type="hidden" name="wpaicg_image_url" value="'+response.img+'">')
                                }
                                if(oldStep === 'image' && response.status === 'no_image'){
                                    wpaicg_generator_process.find('.wpaicg-generating-process-' + oldStep).addClass('wpaicg-error');
                                    wpaicg_generator_process.find('.wpaicg-generating-process-' + oldStep + ' span').html('Rejected');
                                }
                                else{
                                    wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep).addClass('finished');
                                    wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep+' span').html('Done');
                                }
                                wpaicg_generatorProcess('finished','Finished');
                                $('#wpcgai_preview_box').val(response.content.replaceAll('\\',''));
                                if(response.content !== ''){
                                    $('#wpaicg-seo-tab-content').addClass('wpaicg-has-seo');
                                }
                                setTimeout(function(){
                                    $('.wpcgai_lds-ellipsis').hide();
                                },3000);
                                $('#wpcgai_save_draft_post_action').parent().append('<input type="hidden" name="wpaicg_content_changed" value="true">')
                                clearTimeout(window['wpaicgTimer']);
                                $('#wpcgai_save_draft_post_action').show();
                            }
                            else{
                                if(oldStep === 'image' && response.status === 'no_image'){
                                    wpaicg_generator_process.find('.wpaicg-generating-process-' + oldStep).addClass('wpaicg-error');
                                    wpaicg_generator_process.find('.wpaicg-generating-process-' + oldStep + ' span').html('No Img');
                                }
                                else {
                                    wpaicg_generator_process.find('.wpaicg-generating-process-' + oldStep).addClass('finished');
                                    wpaicg_generator_process.find('.wpaicg-generating-process-' + oldStep + ' span').html('Done');
                                }
                                if(response.description !== ''){
                                    $('#wpaicg-seo-tab-item').addClass('wpaicg-has-seo');
                                    $('#wpaicg-meta-description').val(response.description);
                                }
                                data.step = response.next_step;
                                if(wpai_add_intro == 1 && data.step == 'intro'){
                                    wpaicg_generatorProcess('intro','Generating Introduction');
                                }
                                if(wpai_add_faq == 1 && data.step == 'faq'){
                                    wpaicg_generatorProcess('faq','Generating Q&A');
                                }
                                if(wpai_add_conclusion == 1 && data.step == 'conclusion'){
                                    wpaicg_generatorProcess('conclusion','Generating Conclusion');
                                }
                                if(wpai_add_tagline == 1 && data.step == 'tagline'){
                                    wpaicg_generatorProcess('tagline','Generating Tagline');
                                }
                                if(data.step == 'seo'){
                                    wpaicg_generatorProcess('seo','Generating SEO');
                                }
                                if(data.step == 'addition'){
                                    wpaicg_generatorProcess('addition','Applying Changes');
                                }
                                if(wpai_add_img == 1 && data.step == 'image'){
                                    wpaicg_generatorProcess('image','Generating DALL-E Image');
                                }
                                oldStep = data.step;
                                data.content = response.content.replaceAll('\\','');
                                wpaicgStepWorking(data, timer)
                            }
                        }
                        else{
                            if(oldStep !== 'heading' && oldStep !== 'content'){
                                if(response.description !== ''){
                                    $('#wpaicg-seo-tab-item').addClass('wpaicg-has-seo');
                                    $('#wpaicg-meta-description').val(response.description);
                                }
                                if(response.content !== ''){
                                    $('#wpaicg-seo-tab-content').addClass('wpaicg-has-seo');
                                    $('#wpcgai_preview_box').val(response.content.replaceAll('\\',''));
                                    $('#wpcgai_save_draft_post_action').parent().append('<input type="hidden" name="wpaicg_content_changed" value="true">');
                                }
                                if(response.img !== undefined && response.img !== ''){
                                    $('#wpcgai_save_draft_post_action').parent().append('<input type="hidden" name="wpaicg_image_url" value="'+response.img+'">')
                                }
                            }
                            wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep).addClass('wpaicg-error');
                            wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep+' span').html('Error');
                            wpaicg_ShowError(response.msg, timer);
                            $('#wpcgai_load_plugin_settings').removeAttr('disabled');
                            $('#wpcgai_load_plugin_settings').find('.spinner').remove();
                        }
                    }).fail(function (){
                        wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep).addClass('wpaicg-error');
                        wpaicg_generator_process.find('.wpaicg-generating-process-'+oldStep+' span').html('Error');
                        wpaicg_ShowError('It appears that your web server is currently configured to timeout after 1 minute. Therefore content generation process is stopped. We recommend contacting your hosting provider and asking them to increase the timeout limit.', timer);
                        $('#wpcgai_load_plugin_settings').removeAttr('disabled');
                        $('#wpcgai_load_plugin_settings').find('.spinner').remove();
                    });
                }
                jQuery('#wpcgai_save_draft_post_action').click(function(){
                    var wpaicg_draft_btn = jQuery(this);
                    var title = jQuery('#wpai_preview_title').val();
                    var content = jQuery('#wpcgai_preview_box').val();
                    if(title === ''){
                        alert('Please enter title');
                    }
                    else if(content === ''){
                        alert('Please wait content generated')
                    }
                    else {
                        var data = $('#wpaicg-post-form select').serialize()+'&'+$('#wpaicg-post-form input').serialize()+'&'+$('#wpaicg-post-form textarea').serialize();
                        data = data+'&title='+title+'&content='+content+'&action=wpaicg_save_draft_post_extra';
                        if($('#post_ID').length){
                            data += '&post_id='+$('#post_ID').val();
                        }
                        // var data_json = URLSearchParams2JSON_2(data);
                        jQuery.ajax({
                            url: '<?php 
        echo  admin_url( 'admin-ajax.php' ) ;
        ?>',
                            data: data,
                            dataType: 'html',
                            type: 'POST',
                            beforeSend: function (){
                                wpaicg_draft_btn.attr('disabled','disabled');
                                wpaicg_draft_btn.append('<span class="spinner"></span>');
                                wpaicg_draft_btn.find('.spinner').css('visibility','unset');
                            },
                            success: function (res){
                                res = res.replace('postrevision{','{');
                                res = res.replace('revisionrevision{','{');
                                res = res.replace('postrevisionrevision{','{');
                                res = res.replace('postrevisionrevisionrevision{','{');
                                res = res.replace('postrevisionrevisionrevisionrevision{','{');
                                res = res.replaceAll('revision{','{');
                                res = res.replaceAll('post{','{');
                                res = JSON.parse(res);
                                wpaicg_draft_btn.removeAttr('disabled');
                                wpaicg_draft_btn.find('.spinner').remove();
                                if(res.status === 'success'){
                                    window.location.href = '<?php 
        echo  admin_url( 'post.php' ) ;
        ?>?post='+res.id+'&action=edit';
                                }
                                else{
                                    alert(res.msg);
                                }
                            },
                            error: function (){
                                wpaicg_draft_btn.removeAttr('disabled');
                                wpaicg_draft_btn.find('.spinner').remove();
                                alert('Something went wrong');
                            }
                        });
                    }
                })
            });

        </script>
        <?php 
    }
    
    public function wpaicg_options_page()
    {
        add_menu_page(
            __( 'GPT3 AI Content Generator', 'wp-ai-content-generator' ),
            'GPT3 AI Content Generator',
            'manage_options',
            'wpaicg',
            array( $this, 'wpaicg_api_settings' ),
            'dashicons-megaphone',
            6
        );
    }
    
    public function wpaicg_help_menu()
    {
        add_submenu_page(
            'wpaicg',
            'Help',
            'Help',
            'manage_options',
            'wpaicg_help',
            array( $this, 'wpaicg_help_page' )
        );
    }
    
    public function wpaicg_logs_menu()
    {
        add_submenu_page(
            'wpaicg',
            'Logs',
            'Logs',
            'manage_options',
            'wpaicg_logs',
            array( $this, 'wpaicg_logs_page' )
        );
    }
    
    public function wpaicg_logs_page()
    {
        global  $wpdb ;
        $result = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}wpaicg_log", OBJECT );
        $reversedArray = array_reverse( $result );
        ?>

        <div class="wrap">
            <h1>GPT3 Logs</h1>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                    <tr>
                        <td scope="col">ID</td>
                        <td scope="col">Title</td>
                        <td scope="col">Date</td>
                        <td scope="col">Action</td>
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
        $counter = 1;
        foreach ( $reversedArray as $results ) {
            ?>
                        <tr>
                            <td><?php 
            echo  esc_html( $counter ) ;
            ?></td>
                            <td><a href="<?php 
            echo  get_edit_post_link( $results->post_id ) ;
            ?>"><?php 
            echo  $results->title ;
            ?></a></td>
                            <td><?php 
            echo  $results->added_date ;
            ?></td>
                            <td>
                                <a href="<?php 
            echo  get_edit_post_link( $results->post_id ) ;
            ?>">
                                    <span class="dashicons dashicons-edit-page"></span>
                                </a>
                            </td>
                        </tr>
                        <?php 
            $counter++;
        }
        ?>
                    </tbody>
                </table>
            </div>

        </div>
        <?php 
    }
    
    public function wpaicg_help_page()
    {
        ?>
        <div class="wrap">
            <h1>Help</h1>

            <h2>Installation</h2>
            <ol>
                <li>Enter your OpenAI API key. You can get it from <a href="https://beta.openai.com/" target="_blank">OpenAI</a></li>
                <li>Setup temperature, max tokens, best of, frequenct penalty. You can get more information about these parameters from <a href="https://beta.openai.com/docs/api-reference/completions/create" target="_blank">OpenAI</a></li>
            </ol>

            <h2>How to use the plugin</h2>
            <ol>
                <li>Go to Single Content Writer.</li>
                <li>Enter title, for example: Mobile Phones.</li>
                <li>Enter number of headings, for example: 7 (This will generate 7 headings)</li>
                <li>Click generate.</li>
                <li>Click save draft.</li>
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

            <h2>Documentation</h2>
            <p>For more information about the plugin, please visit <a href="https://gptaipower.com/category/docs/" target="_blank">here</a></p>

            <h2>Contact</h2>
            <p> If you have any questions, please contact me at <a href="mailto:senols@gmail.com">senols@gmail.com</a> or join our Discord community <a href="https://discord.gg/EtkpBZYY6v" target="_blank">here</a></p>

            <h2>Known Issues for Cloudflare Users</h2>
            <p>If you are encountering situations where the plugin appears to be unresponsive, even after waiting for several minutes. In some cases, this may be due to network settings that are preventing the plugin from receiving a response from OpenAI.</p>
            <p>Cloudflareâ€™s default connection timeout is <b>100 seconds</b>. This means that if you are using Cloudflareâ€™s free plan and do not receive all responses from OpenAI within 100 seconds, Cloudflare will timeout and you will not see any content being generated. Enterprise customers can increase this timeout up to <b>6000 seconds</b> through the Cloudflare API or by contacting customer support.</p>
            <p>To fix this issue, you have two options:
            <ul>
                <li>1. Try disabling any Cloudflare or proxy settings that you may have enabled on your website. This will allow the plugin to communicate directly with OpenAI, which should resolve the issue and allow the plugin to generate content as expected.</li>
                <li>2. Upgrade your Cloudflare plan to increase your timeout duration.</li>
            </ul>
            <p>Please read <a href="https://gptaipower.com/why-is-my-content-generation-process-taking-too-long/ target=_blank">this article</a> for more information.</p>
        </div>
        <?php 
    }
    
    public function wpaicg_api_settings()
    {
        $flag = true;
        $errors = '';
        
        if ( isset( $_POST['wpaicg_submit'] ) ) {
            global  $wpdb ;
            $table = $wpdb->prefix . 'wpaicg';
            $result = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE name = %s", 'wpaicg_settings' ) );
            $newData = [];
            extract( $_POST['wpaicg_settings'] );
            
            if ( !is_numeric( $temperature ) || floatval( $temperature ) < 0 || floatval( $temperature ) > 1 ) {
                $errors = 'Please enter a valid temperature value between 0 and 1.';
                $flag = false;
            }
            
            
            if ( !is_numeric( $max_tokens ) || floatval( $max_tokens ) < 64 || floatval( $max_tokens ) > 1400 ) {
                $errors = 'Please enter a valid max token value between 64 and 1400.';
                $flag = false;
            }
            
            
            if ( !is_numeric( $top_p ) || floatval( $top_p ) < 0 || floatval( $top_p ) > 1 ) {
                $errors = 'Please enter a valid top p value between 0 and 1.';
                $flag = false;
            }
            
            
            if ( !is_numeric( $best_of ) || floatval( $best_of ) < 1 || floatval( $best_of ) > 20 ) {
                $errors = 'Please enter a valid best of value between 1 and 20.';
                $flag = false;
            }
            
            
            if ( !is_numeric( $frequency_penalty ) || floatval( $frequency_penalty ) < 0 || floatval( $frequency_penalty ) > 2 ) {
                $errors = 'Please enter a valid frequency penalty value between 0 and 2.';
                $flag = false;
            }
            
            
            if ( !is_numeric( $presence_penalty ) || floatval( $presence_penalty ) < 0 || floatval( $presence_penalty ) > 2 ) {
                $errors = 'Please enter a valid presence penalty value between 0 and 2.';
                $flag = false;
            }
            
            // if api_key is empty then give error
            
            if ( isset( $_POST['wpaicg_chat_temperature'] ) && (!is_numeric( $_POST['wpaicg_chat_temperature'] ) || floatval( $_POST['wpaicg_chat_temperature'] ) < 0 || floatval( $_POST['wpaicg_chat_temperature'] ) > 1) ) {
                $errors = 'Please enter a valid temperature value between 0 and 1.';
                $flag = false;
            }
            
            
            if ( isset( $_POST['wpaicg_chat_max_tokens'] ) && (!is_numeric( $_POST['wpaicg_chat_max_tokens'] ) || floatval( $_POST['wpaicg_chat_max_tokens'] ) < 64 || floatval( $_POST['wpaicg_chat_max_tokens'] ) > 1400) ) {
                $errors = 'Please enter a valid max token value between 64 and 1400.';
                $flag = false;
            }
            
            
            if ( isset( $_POST['wpaicg_chat_top_p'] ) && (!is_numeric( $_POST['wpaicg_chat_top_p'] ) || floatval( $_POST['wpaicg_chat_top_p'] ) < 0 || floatval( $_POST['wpaicg_chat_top_p'] ) > 1) ) {
                $errors = 'Please enter a valid top p value between 0 and 1.';
                $flag = false;
            }
            
            
            if ( isset( $_POST['wpaicg_chat_best_of'] ) && (!is_numeric( $_POST['wpaicg_chat_best_of'] ) || floatval( $_POST['wpaicg_chat_best_of'] ) < 1 || floatval( $_POST['wpaicg_chat_best_of'] ) > 20) ) {
                $errors = 'Please enter a valid best of value between 1 and 20.';
                $flag = false;
            }
            
            
            if ( isset( $_POST['wpaicg_chat_frequency_penalty'] ) && (!is_numeric( $_POST['wpaicg_chat_frequency_penalty'] ) || floatval( $_POST['wpaicg_chat_frequency_penalty'] ) < 0 || floatval( $_POST['wpaicg_chat_frequency_penalty'] ) > 2) ) {
                $errors = 'Please enter a valid frequency penalty value between 0 and 2.';
                $flag = false;
            }
            
            
            if ( isset( $_POST['wpaicg_chat_presence_penalty'] ) && (!is_numeric( $_POST['wpaicg_chat_presence_penalty'] ) || floatval( $_POST['wpaicg_chat_presence_penalty'] ) < 0 || floatval( $_POST['wpaicg_chat_presence_penalty'] ) > 2) ) {
                $errors = 'Please enter a valid presence penalty value between 0 and 2.';
                $flag = false;
            }
            
            // if api_key is empty then give error
            
            if ( empty($api_key) ) {
                $errors = 'Please enter a valid API key.';
                $flag = false;
            }
            
            $data = [
                'name'                   => 'wpaicg_settings',
                'temperature'            => $temperature,
                'max_tokens'             => $max_tokens,
                'top_p'                  => $top_p,
                'best_of'                => $best_of,
                'frequency_penalty'      => $frequency_penalty,
                'presence_penalty'       => $presence_penalty,
                'img_size'               => $img_size,
                'api_key'                => $api_key,
                'wpai_language'          => $wpai_language,
                'wpai_modify_headings'   => ( isset( $wpai_modify_headings ) ? 1 : 0 ),
                'wpai_add_img'           => ( isset( $wpai_add_img ) ? 1 : 0 ),
                'wpai_add_tagline'       => ( isset( $wpai_add_tagline ) ? 1 : 0 ),
                'wpai_add_intro'         => ( isset( $wpai_add_intro ) ? 1 : 0 ),
                'wpai_add_faq'           => ( isset( $wpai_add_faq ) ? 1 : 0 ),
                'wpai_add_conclusion'    => ( isset( $wpai_add_conclusion ) ? 1 : 0 ),
                'wpai_add_keywords_bold' => ( isset( $wpai_add_keywords_bold ) ? 1 : 0 ),
                'wpai_number_of_heading' => $wpai_number_of_heading,
                'wpai_heading_tag'       => $wpai_heading_tag,
                'wpai_writing_style'     => $wpai_writing_style,
                'wpai_writing_tone'      => $wpai_writing_tone,
                'wpai_cta_pos'           => $wpai_cta_pos,
                'added_date'             => date( 'Y-m-d H:i:s' ),
                'modified_date'          => date( 'Y-m-d H:i:s' ),
            ];
            
            if ( $flag == true ) {
                
                if ( !empty($result->name) ) {
                    $wpdb->update(
                        $table,
                        $data,
                        [
                        'name' => 'wpaicg_settings',
                    ],
                        [
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s'
                    ],
                        [ '%s' ]
                    );
                } else {
                    $wpdb->insert( $table, $data, [
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s',
                        '%s'
                    ] );
                }
                
                if ( isset( $_POST['_wpaicg_chatbox_you'] ) ) {
                    update_option( '_wpaicg_chatbox_you', sanitize_text_field( $_POST['_wpaicg_chatbox_you'] ) );
                }
                if ( isset( $_POST['_wpaicg_ai_thinking'] ) ) {
                    update_option( '_wpaicg_ai_thinking', sanitize_text_field( $_POST['_wpaicg_ai_thinking'] ) );
                }
                if ( isset( $_POST['_wpaicg_typing_placeholder'] ) ) {
                    update_option( '_wpaicg_typing_placeholder', sanitize_text_field( $_POST['_wpaicg_typing_placeholder'] ) );
                }
                if ( isset( $_POST['_wpaicg_chatbox_welcome_message'] ) ) {
                    update_option( '_wpaicg_chatbox_welcome_message', sanitize_text_field( $_POST['_wpaicg_chatbox_welcome_message'] ) );
                }
                if ( isset( $_POST['_wpaicg_chatbox_ai_name'] ) ) {
                    update_option( '_wpaicg_chatbox_ai_name', sanitize_text_field( $_POST['_wpaicg_chatbox_ai_name'] ) );
                }
                
                if ( isset( $_POST['_wpaicg_image_featured'] ) ) {
                    update_option( '_wpaicg_image_featured', sanitize_text_field( $_POST['_wpaicg_image_featured'] ) );
                } else {
                    delete_option( '_wpaicg_image_featured' );
                }
                
                
                if ( isset( $_POST['_wpaicg_seo_meta_desc'] ) ) {
                    update_option( '_wpaicg_seo_meta_desc', sanitize_text_field( $_POST['_wpaicg_seo_meta_desc'] ) );
                } else {
                    delete_option( '_wpaicg_seo_meta_desc' );
                }
                
                if ( isset( $_POST['_wpaicg_image_style'] ) ) {
                    update_option( '_wpaicg_image_style', sanitize_text_field( $_POST['_wpaicg_image_style'] ) );
                }
                
                if ( isset( $_POST['wpaicg_woo_generate_title'] ) ) {
                    update_option( 'wpaicg_woo_generate_title', sanitize_text_field( $_POST['wpaicg_woo_generate_title'] ) );
                } else {
                    delete_option( 'wpaicg_woo_generate_title' );
                }
                
                
                if ( isset( $_POST['wpaicg_woo_generate_description'] ) ) {
                    update_option( 'wpaicg_woo_generate_description', sanitize_text_field( $_POST['wpaicg_woo_generate_description'] ) );
                } else {
                    delete_option( 'wpaicg_woo_generate_description' );
                }
                
                
                if ( isset( $_POST['wpaicg_woo_generate_short'] ) ) {
                    update_option( 'wpaicg_woo_generate_short', sanitize_text_field( $_POST['wpaicg_woo_generate_short'] ) );
                } else {
                    delete_option( 'wpaicg_woo_generate_short' );
                }
                
                
                if ( isset( $_POST['wpaicg_woo_generate_tags'] ) ) {
                    update_option( 'wpaicg_woo_generate_tags', sanitize_text_field( $_POST['wpaicg_woo_generate_tags'] ) );
                } else {
                    delete_option( 'wpaicg_woo_generate_tags' );
                }
                
                
                if ( isset( $_POST['wpaicg_ai_model'] ) ) {
                    update_option( 'wpaicg_chat_model', sanitize_text_field( $_POST['wpaicg_chat_model'] ) );
                } else {
                    update_option( 'wpaicg_chat_model', 'text-davinci-003' );
                }
                
                
                if ( isset( $_POST['wpaicg_ai_model'] ) ) {
                    update_option( 'wpaicg_ai_model', sanitize_text_field( $_POST['wpaicg_ai_model'] ) );
                } else {
                    update_option( 'wpaicg_ai_model', 'text-davinci-003' );
                }
                
                
                if ( isset( $_POST['wpaicg_chat_temperature'] ) ) {
                    update_option( 'wpaicg_chat_temperature', sanitize_text_field( $_POST['wpaicg_chat_temperature'] ) );
                } else {
                    delete_option( 'wpaicg_chat_temperature' );
                }
                
                
                if ( isset( $_POST['wpaicg_chat_max_tokens'] ) ) {
                    update_option( 'wpaicg_chat_max_tokens', sanitize_text_field( $_POST['wpaicg_chat_max_tokens'] ) );
                } else {
                    delete_option( 'wpaicg_chat_max_tokens' );
                }
                
                
                if ( isset( $_POST['wpaicg_chat_top_p'] ) ) {
                    update_option( 'wpaicg_chat_top_p', sanitize_text_field( $_POST['wpaicg_chat_top_p'] ) );
                } else {
                    delete_option( 'wpaicg_chat_top_p' );
                }
                
                
                if ( isset( $_POST['wpaicg_chat_best_of'] ) ) {
                    update_option( 'wpaicg_chat_best_of', sanitize_text_field( $_POST['wpaicg_chat_best_of'] ) );
                } else {
                    delete_option( 'wpaicg_chat_best_of' );
                }
                
                
                if ( isset( $_POST['wpaicg_chat_frequency_penalty'] ) ) {
                    update_option( 'wpaicg_chat_frequency_penalty', sanitize_text_field( $_POST['wpaicg_chat_frequency_penalty'] ) );
                } else {
                    delete_option( 'wpaicg_chat_frequency_penalty' );
                }
                
                
                if ( isset( $_POST['wpaicg_chat_presence_penalty'] ) ) {
                    update_option( 'wpaicg_chat_presence_penalty', sanitize_text_field( $_POST['wpaicg_chat_presence_penalty'] ) );
                } else {
                    delete_option( 'wpaicg_chat_presence_penalty' );
                }
                
                
                if ( isset( $_POST['_wpaicg_seo_meta_tag'] ) ) {
                    update_option( '_wpaicg_seo_meta_tag', sanitize_text_field( $_POST['_wpaicg_seo_meta_tag'] ) );
                } else {
                    delete_option( '_wpaicg_seo_meta_tag' );
                }
                
                $message = "Records successfully updated!";
            }
        
        }
        
        global  $wpdb ;
        $table = $wpdb->prefix . 'wpaicg';
        $existingValue = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE name = %s", 'wpaicg_settings' ), ARRAY_A );
        function help_img()
        {
            return plugins_url( "gpt3-ai-content-generator/admin/images/help-icon.png" );
        }
        
        ?>
        <script>
            jQuery( function() {
                jQuery( "#wpcgai_tabs" ).tabs();
            } );
        </script>

        <h3>GPT3 AI Content Writer & Generator Settings</h3>
        <?php 
        
        if ( !empty($message) && $flag == true ) {
            echo  "<h4 id='setting_message' style='color: green;'>" . esc_html( $message ) . "</h4>" ;
        } else {
            echo  "<h4 id='setting_message' style='color: red;'>" . esc_html( $errors ) . "</h4>" ;
        }
        
        $wpaicg_custom_models = get_option( 'wpaicg_custom_models', array() );
        $wpaicg_custom_models = array_merge( array(
            'text-davinci-003',
            'text-curie-001',
            'text-babbage-001',
            'text-ada-001'
        ), $wpaicg_custom_models );
        ?>
        <script type="text/javascript">
            jQuery(document).ready(function()
            {
                if(jQuery("#wpcgai_setting_message").text() != '')
                {
                    jQuery("#wpcgai_setting_message").delay(4000).slideUp(300);
                }
            });
        </script>
        <div class="wpcgai_container">
            <div id="wpcgai_tabs">
                <form action="<?php 
        echo  esc_url( $_SERVER['REQUEST_URI'] ) ;
        ?>" method="post">
                    <ul>
                        <li><a href="#tabs-1">AI Engine</a></li>
                        <li><a href="#tabs-2">Content</a></li>
                        <li><a href="#tabs-6">SEO</a></li>
                        <?php 
        if ( class_exists( 'woocommerce' ) ) {
            ?>
                            <li><a href="#tabs-7">WooCommerce</a></li>
                            <?php 
        }
        ?>
                        <li><a href="#tabs-5">DALL-E</a></li>
                        <li><a href="#tabs-4">ChatGPT</a></li>
                        <li><a href="#tabs-3">How to Use?</a></li>
                    </ul>


                    <div id="tabs-1">
                        <?php 
        $wpaicg_ai_model = get_option( 'wpaicg_ai_model', '' );
        ?>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label" for="wpaicg_ai_model">Model:</label>
                            <select class="regular-text" id="wpaicg_ai_model"  name="wpaicg_ai_model" >
                                <?php 
        foreach ( $wpaicg_custom_models as $wpaicg_custom_model ) {
            echo  '<option' . (( $wpaicg_ai_model == $wpaicg_custom_model ? ' selected' : '' )) . ' value="' . $wpaicg_custom_model . '">' . $wpaicg_custom_model . '</option>' ;
        }
        ?>
                            </select>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/gpt-3-model-settings/" target="_blank">?</a>
                            <a class="wpaicg_sync_finetune" href="javascript:void(0)">Sync</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Temperature:</label>
                            <input type="text" class="regular-text" id="label_temperature" name="wpaicg_settings[temperature]" value="<?php 
        echo  esc_html( $existingValue['temperature'] ) ;
        ?>">
                            <a class="wpcgai_help_link" href="https://gptaipower.com/gpt-3-temperature-settings/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Max Tokens:</label>
                            <input type="text" class="regular-text" id="label_max_tokens" name="wpaicg_settings[max_tokens]" value="<?php 
        echo  esc_html( $existingValue['max_tokens'] ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/max-tokens/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Top P:</label>
                            <input type="text" class="regular-text" id="label_top_p" name="wpaicg_settings[top_p]" value="<?php 
        echo  esc_html( $existingValue['top_p'] ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/top_p/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Best Of:</label>
                            <input type="text" class="regular-text" id="label_best_of" name="wpaicg_settings[best_of]" value="<?php 
        echo  esc_html( $existingValue['best_of'] ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/best-of/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Frequency Penalty:</label>
                            <input type="text" class="regular-text" id="label_frequency_penalty" name="wpaicg_settings[frequency_penalty]" value="<?php 
        echo  esc_html( $existingValue['frequency_penalty'] ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/frequency-penalty/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Presence Penalty:</label>
                            <input type="text" class="regular-text" id="label_presence_penalty" name="wpaicg_settings[presence_penalty]" value="<?php 
        echo  esc_html( $existingValue['presence_penalty'] ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/presence-penalty/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Api Key:</label>
                            <input type="text" class="regular-text" id="label_api_key" name="wpaicg_settings[api_key]" value="<?php 
        echo  esc_html( $existingValue['api_key'] ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/bring-your-own-key-model/" target="_blank">?</a>
                            <a class="wpcgai_help_link" href="https://beta.openai.com/account/api-keys" target="_blank">Get Your Api Key</a>
                        </div>
                    </div>

                    <div id="tabs-2">
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Language:</label>
                            <select class="regular-text" id="label_wpai_language"  name="wpaicg_settings[wpai_language]" >
                                <option value="en" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'en' ? 'selected' : '' ) ;
        ?>>English</option>
                                <option value="ar" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'ar' ? 'selected' : '' ) ;
        ?>>Arabic</option>
                                <option value="bg" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'bg' ? 'selected' : '' ) ;
        ?>>Bulgarian</option>
                                <option value="zh" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'zh' ? 'selected' : '' ) ;
        ?>>Chinese</option>
                                <option value="cs" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'cs' ? 'selected' : '' ) ;
        ?>>Czech</option>
                                <option value="nl" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'nl' ? 'selected' : '' ) ;
        ?>>Dutch</option>
                                <option value="fr" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'fr' ? 'selected' : '' ) ;
        ?>>French</option>
                                <option value="de" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'de' ? 'selected' : '' ) ;
        ?>>German</option>
                                <option value="el" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'el' ? 'selected' : '' ) ;
        ?>>Greek</option>
                                <option value="hi" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'hi' ? 'selected' : '' ) ;
        ?>>Hindi</option>
                                <option value="hu" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'hu' ? 'selected' : '' ) ;
        ?>>Hungarian</option>
                                <option value="id" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'id' ? 'selected' : '' ) ;
        ?>>Indonesian</option>
                                <option value="it" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'it' ? 'selected' : '' ) ;
        ?>>Italian</option>
                                <option value="ja" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'ja' ? 'selected' : '' ) ;
        ?>>Japanese</option>
                                <option value="ko" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'ko' ? 'selected' : '' ) ;
        ?>>Korean</option>
                                <option value="pl" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'pl' ? 'selected' : '' ) ;
        ?>>Polish</option>
                                <option value="pt" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'pt' ? 'selected' : '' ) ;
        ?>>Portuguese</option>
                                <option value="ro" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'ro' ? 'selected' : '' ) ;
        ?>>Romanian</option>
                                <option value="ru" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'ru' ? 'selected' : '' ) ;
        ?>>Russian</option>
                                <option value="es" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'es' ? 'selected' : '' ) ;
        ?>>Spanish</option>
                                <option value="sv" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'sv' ? 'selected' : '' ) ;
        ?>>Swedish</option>
                                <option value="tr" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'tr' ? 'selected' : '' ) ;
        ?>>Turkish</option>
                                <option value="uk" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'uk' ? 'selected' : '' ) ;
        ?>>Ukranian</option>
                                <option value="vi" <?php 
        echo  ( esc_html( __( $existingValue['wpai_language'], "wp-ai-content-generator" ) ) == 'vi' ? 'selected' : '' ) ;
        ?>>Vietnamese</option>
                            </select>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/supported-languages/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Number of Headings:</label>
                            <input type="number" min="1" max="15" class="regular-text" id="label_wpai_number_of_heading"  name="wpaicg_settings[wpai_number_of_heading]" value="<?php 
        echo  esc_html( $existingValue['wpai_number_of_heading'] ) ;
        ?>" placeholder="e.g. 5" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/number-of-headings/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Modify Headings:</label>
                            <input type="checkbox" id="label_wpai_modify_headings" name="wpaicg_settings[wpai_modify_headings]"
                                   value="<?php 
        echo  esc_html( $existingValue['wpai_modify_headings'] ) ;
        ?>"
                                <?php 
        echo  ( esc_html( $existingValue['wpai_modify_headings'] ) == 1 ? " checked" : "" ) ;
        ?>
                            />
                            <a class="wpcgai_help_link" href="https://gptaipower.com/modifying-headings/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Add Image:</label>
                            <input type="checkbox" id="label_wpai_add_img" name="wpaicg_settings[wpai_add_img]"
                                   value="<?php 
        echo  esc_html( $existingValue['wpai_add_img'] ) ;
        ?>"
                                <?php 
        echo  ( esc_html( $existingValue['wpai_add_img'] ) == 1 ? " checked" : "" ) ;
        ?>
                            />
                            <a class="wpcgai_help_link" href="https://gptaipower.com/adding-images-with-openais-dall-e-model/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Add Tagline:</label>
                            <input type="checkbox" id="label_wpai_add_tagline" name="wpaicg_settings[wpai_add_tagline]"
                                   value="<?php 
        echo  esc_html( $existingValue['wpai_add_tagline'] ) ;
        ?>"
                                <?php 
        echo  ( esc_html( $existingValue['wpai_add_tagline'] ) == 1 ? " checked" : "" ) ;
        ?>
                            />
                            <a class="wpcgai_help_link" href="https://gptaipower.com/adding-a-tagline/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Add Introduction:</label>
                            <input type="checkbox" id="label_wpai_add_intro" name="wpaicg_settings[wpai_add_intro]"
                                   value="<?php 
        echo  esc_html( $existingValue['wpai_add_intro'] ) ;
        ?>"
                                <?php 
        echo  ( esc_html( $existingValue['wpai_add_intro'] ) == 1 ? " checked" : "" ) ;
        ?>
                            />
                            <a class="wpcgai_help_link" href="https://gptaipower.com/adding-an-introduction/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Add Q&A:</label>
                            <?php 
        ?>
                                <input type="checkbox" value="0" disabled>Available in Pro
                                <?php 
        ?>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/adding-a-qa/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Add Conclusion:</label>
                            <input type="checkbox" id="label_wpai_add_conclusion" name="wpaicg_settings[wpai_add_conclusion]"
                                   value="<?php 
        echo  esc_html( $existingValue['wpai_add_conclusion'] ) ;
        ?>"
                                <?php 
        echo  ( esc_html( $existingValue['wpai_add_conclusion'] ) == 1 ? " checked" : "" ) ;
        ?>
                            />
                            <a class="wpcgai_help_link" href="https://gptaipower.com/adding-a-conclusion/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Make Keywords Bold:</label>
                            <?php 
        ?>
                                <input type="checkbox" value="0" disabled class="pro_chk">Available in Pro
                                <?php 
        ?>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/adding-keywords/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Heading Tag:</label>
                            <select class="regular-text" id="label_wpai_heading_tag" name="wpaicg_settings[wpai_heading_tag]" >
                                <option value="h1" <?php 
        echo  ( esc_html( __( $existingValue['wpai_heading_tag'], "wp-ai-content-generator" ) ) == 'h1' ? 'selected' : '' ) ;
        ?>>h1</option>
                                <option value="h2" <?php 
        echo  ( esc_html( __( $existingValue['wpai_heading_tag'], "wp-ai-content-generator" ) ) == 'h2' ? 'selected' : '' ) ;
        ?>>h2</option>
                                <option value="h3" <?php 
        echo  ( esc_html( __( $existingValue['wpai_heading_tag'], "wp-ai-content-generator" ) ) == 'h3' ? 'selected' : '' ) ;
        ?>>h3</option>
                                <option value="h4" <?php 
        echo  ( esc_html( __( $existingValue['wpai_heading_tag'], "wp-ai-content-generator" ) ) == 'h4' ? 'selected' : '' ) ;
        ?>>h4</option>
                                <option value="h5" <?php 
        echo  ( esc_html( __( $existingValue['wpai_heading_tag'], "wp-ai-content-generator" ) ) == 'h5' ? 'selected' : '' ) ;
        ?>>h5</option>
                                <option value="h6" <?php 
        echo  ( esc_html( __( $existingValue['wpai_heading_tag'], "wp-ai-content-generator" ) ) == 'h6' ? 'selected' : '' ) ;
        ?>>h6</option>
                            </select>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/adding-heading-tags/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Writing Style:</label>
                            <select class="regular-text" id="label_wpai_writing_style" name="wpaicg_settings[wpai_writing_style]" >
                                <option value="infor" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'infor' ? 'selected' : '' ) ;
        ?>>Informative</option>
                                <option value="acade" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'acade' ? 'selected' : '' ) ;
        ?>>Academic</option>
                                <option value="analy" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'analy' ? 'selected' : '' ) ;
        ?>>Analytical</option>
                                <option value="argum" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'argum' ? 'selected' : '' ) ;
        ?>>Argumentative</option>
                                <option value="artic" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'artic' ? 'selected' : '' ) ;
        ?>>Articulate</option>
                                <option value="casua" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'casua' ? 'selected' : '' ) ;
        ?>>Casual</option>
                                <option value="collo" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'collo' ? 'selected' : '' ) ;
        ?>>Colloquial</option>
                                <option value="compa" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'compa' ? 'selected' : '' ) ;
        ?>>Comparative</option>
                                <option value="conci" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'conci' ? 'selected' : '' ) ;
        ?>>Concise</option>
                                <option value="creat" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'creat' ? 'selected' : '' ) ;
        ?>>Creative</option>
                                <option value="criti" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'criti' ? 'selected' : '' ) ;
        ?>>Critical</option>
                                <option value="descr" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'descr' ? 'selected' : '' ) ;
        ?>>Descriptive</option>
                                <option value="detai" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'detai' ? 'selected' : '' ) ;
        ?>>Detailed</option>
                                <option value="evalu" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'evalu' ? 'selected' : '' ) ;
        ?>>Evaluative</option>
                                <option value="expos" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'expos' ? 'selected' : '' ) ;
        ?>>Expository</option>
                                <option value="journ" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'journ' ? 'selected' : '' ) ;
        ?>>Journalistic</option>
                                <option value="narra" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'narra' ? 'selected' : '' ) ;
        ?>>Narrative</option>
                                <option value="persu" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'persu' ? 'selected' : '' ) ;
        ?>>Persuasive</option>
                                <option value="refle" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'refle' ? 'selected' : '' ) ;
        ?>>Reflective</option>
                                <option value="simpl" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'simpl' ? 'selected' : '' ) ;
        ?>>Simple</option>
                                <option value="techn" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'techn' ? 'selected' : '' ) ;
        ?>>Technical</option>
                                <!-- add text PREMIUM FEATURES -->
                                <?php 
        ?>
                                    <!-- add text PREMIUM FEATURES -->
                                    <option disabled> -- PREMIUM FEATURES -- </option>
                                    <option disabled>Business</option>
                                    <option disabled>Report</option>
                                    <option disabled>Research</option>
                                    <?php 
        ?>
                            </select>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/selecting-a-writing-style/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Writing Tone:</label>
                            <select class="regular-text" id="label_wpai_writing_tone" name="wpaicg_settings[wpai_writing_tone]" >
                                <option value="formal" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_tone'], "wp-ai-content-generator" ) ) == 'formal' ? 'selected' : '' ) ;
        ?>>Formal</option>
                                <option value="asser" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_tone'], "wp-ai-content-generator" ) ) == 'asser' ? 'selected' : '' ) ;
        ?>>Assertive</option>
                                <option value="cheer" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_tone'], "wp-ai-content-generator" ) ) == 'cheer' ? 'selected' : '' ) ;
        ?>>Cheerful</option>
                                <option value="humor" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_tone'], "wp-ai-content-generator" ) ) == 'humor' ? 'selected' : '' ) ;
        ?>>Humorous</option>
                                <option value="informal" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_tone'], "wp-ai-content-generator" ) ) == 'informal' ? 'selected' : '' ) ;
        ?>>Informal</option>
                                <option value="inspi" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_tone'], "wp-ai-content-generator" ) ) == 'inspi' ? 'selected' : '' ) ;
        ?>>Inspirational</option>
                                <option value="neutr" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_tone'], "wp-ai-content-generator" ) ) == 'neutr' ? 'selected' : '' ) ;
        ?>>Neutral</option>
                                <option value="profe" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_tone'], "wp-ai-content-generator" ) ) == 'profe' ? 'selected' : '' ) ;
        ?>>Professional</option>
                                <option value="sarca" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_tone'], "wp-ai-content-generator" ) ) == 'sarca' ? 'selected' : '' ) ;
        ?>>Sarcastic</option>
                                <option value="skept" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_tone'], "wp-ai-content-generator" ) ) == 'skept' ? 'selected' : '' ) ;
        ?>>Skeptical</option>
                                <?php 
        ?>
                                    <option disabled> -- PREMIUM FEATURES -- </option>
                                    <option value="curio" disabled>Curious</option>
                                    <option value="disap" disabled>Disappointed</option>
                                    <option value="encou" disabled>Encouraging</option>
                                    <option value="optim" disabled>Optimistic</option>
                                    <option value="surpr" disabled>Surprised</option>
                                    <option value="worry" disabled>Worried</option>
                                    <?php 
        ?>
                            </select>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/selecting-a-writing-tone/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Call-to-Action Position:</label>
                            <select class="regular-text" id="label_wpai_cta_pos" name="wpaicg_settings[wpai_cta_pos]" >
                                <option value="beg" <?php 
        echo  ( esc_html( __( $existingValue['wpai_cta_pos'], "wp-ai-content-generator" ) ) == 'beg' ? 'selected' : '' ) ;
        ?>>Beginning</option>
                                <option value="end" <?php 
        echo  ( esc_html( __( $existingValue['wpai_cta_pos'], "wp-ai-content-generator" ) ) == 'end' ? 'selected' : '' ) ;
        ?>>End</option>
                            </select>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/adding-links-and-call-to-action/" target="_blank">?</a>
                        </div>

                    </div>
                    <div id="tabs-3">
                        <div>
                            <?php 
        $new_post_url = admin_url( 'post-new.php' );
        $single_content_page_url = admin_url( 'admin.php?page=wpaicg_single_content' );
        $bulk_content_page_url = admin_url( 'admin.php?page=wpaicg_bulk_content' );
        $train_your_ai_page_url = admin_url( 'admin.php?page=wpaicg_finetune' );
        ?>
                            <h2>How to Use Single Content Writer</h2>
                            <p>1. Go to <a href="<?php 
        echo  esc_html( $single_content_page_url ) ;
        ?>">Single Content Writer Page</a> or <a href="<?php 
        echo  esc_html( $new_post_url ) ;
        ?>">Add New Post</a> or <a href="<?php 
        echo  esc_html( $new_post_url ) ;
        ?>?post_type=page">Add New Page</a>.</p>
                            <p>2. Enter your title and click the Generate button.</p>
                            <p>3. Click the Save Draft button.</p>
                            <p>4. If you are happy with the generated content, click the Publish button.</p>
                            <p>5. Done!</p>
                            <hr>
                            <h2>How to Use Bulk Content Writer</h2>
                            <p>1. Go to <a href="<?php 
        echo  esc_html( $bulk_content_page_url ) ;
        ?>">Bulk Content Writer Page</a>.</p>
                            <p>2. Make sure to complete Cron Job setup. Guide <a href="https://gptaipower.com/how-to-add-cron-job/" target="_blank">here</a>.</p>
                            <p>3. In the Bulk Editor tab, enter your title, select Draft or Publish then hit generate button.</p>
                            <p>4. In the CSV tab, upload a CSV with the title value in each line and hit generate button. Free plan is limited to generate 5 article at a time.</p>
                            <p>5. In the Copy-Paste tab, copy and paste your titles and hit generate button. Free plan is limited to generate 5 article at a time.</p>
                            <p>6. You can track your content generation status in the "Queue" tab.</p>
                            <p>7. Done!</p>
                            <hr>
                            <h2>How to Use WooCommerce Product Writer</h2>
                            <?php 
        $woo_commerce_product_url2 = admin_url( 'post-new.php?post_type=product' );
        ?>
                            <p>GPT3 powered AI can write your WooCommerce product title, description, short description and tags.</p>
                            <p>Please note: the WooCommerce settings will only be visible <u>if the WooCommerce plugin is installed</u> on your site.</p>
                            <p>1. Go to WooCommerce > Add New Product</p>
                            <p>2. Scroll down to the "GPT3 Product Writer" section.</p>
                            <p>3. Select all checkboxes.</p>
                            <p>4. Click on the "Generate" button.</p>
                            <p>5. Click on the "Save Draft" button.</p>
                            <p>6. Done!</p>
                            <hr>

                            <h2>How to Add ChatBox to your page.</h2>
                            <p>To add the chat bot to your website, please include the shortcode <code>[wpaicg_chatgpt]</code> in the desired location on your site. This will allow your users to interact with the bot directly from the frontend of your website. Please be aware that using the bot will consume your OPENAI tokens. Make sure to monitor your token usage and refill as needed to ensure that the bot remains operational for your users.</p>
                            <hr>
                            <h2>How to Fine-Tune your model.</h2>
                            <p>You can train your own model based on an existing GPT model.<p>
                            <p>Vist <a href="<?php 
        echo  esc_html( $train_your_ai_page_url ) ;
        ?>">Train Your AI</a> page to learn more about it.</p>
                            <hr>
                            <p><i><b>Note1:</b> Please do not forget to get your api key from <a href="https://beta.openai.com/account/api-keys" target="_blank">OpenAI</a> and enter it in <a href="<?php 
        echo  admin_url( 'admin.php?page=wpaicg' ) ;
        ?>">the settings.</a></i></p>
                            <p><i><b>Note2:</b> If you are using Cloudflare, please <a href="https://gptaipower.com/why-is-my-content-generation-process-taking-too-long/" target="_blank">read this</a>.</i></p>
                            <p><i><b>Note3:</b> If you are using WP Rocket caching plugin, please de-activate and re-activate your caching plugin.</i></p>
                            <p><i><b>Note4:</b> If your server have a timeout limit than most probably you will not be able to generate longer contents. Please ask your hosting provider to increase server timeout limit at least to 2-3 minutes to generate longer contents.</i></p>
                        </div>
                    </div>
                    <div id="tabs-4">
                        <?php 
        $wpaicg_chat_model = get_option( 'wpaicg_chat_model', '' );
        ?>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label" for="wpaicg_chat_model">Model:</label>
                            <select class="regular-text" id="wpaicg_chat_model"  name="wpaicg_chat_model" >
                                <?php 
        foreach ( $wpaicg_custom_models as $wpaicg_custom_model ) {
            echo  '<option' . (( $wpaicg_chat_model == $wpaicg_custom_model ? ' selected' : '' )) . ' value="' . $wpaicg_custom_model . '">' . $wpaicg_custom_model . '</option>' ;
        }
        ?>
                            </select>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/gpt-3-model-settings/" target="_blank">?</a>
                            <a class="wpaicg_sync_finetune" href="javascript:void(0)">Sync</a>
                        </div>
                        <!--More fields-->
                        <?php 
        $wpaicg_chat_temperature = get_option( 'wpaicg_chat_temperature', $existingValue['temperature'] );
        $wpaicg_chat_max_tokens = get_option( 'wpaicg_chat_max_tokens', $existingValue['max_tokens'] );
        $wpaicg_chat_top_p = get_option( 'wpaicg_chat_top_p', $existingValue['top_p'] );
        $wpaicg_chat_best_of = get_option( 'wpaicg_chat_best_of', $existingValue['best_of'] );
        $wpaicg_chat_frequency_penalty = get_option( 'wpaicg_chat_frequency_penalty', $existingValue['frequency_penalty'] );
        $wpaicg_chat_presence_penalty = get_option( 'wpaicg_chat_presence_penalty', $existingValue['presence_penalty'] );
        ?>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Temperature:</label>
                            <input type="text" class="regular-text" id="label_temperature" name="wpaicg_chat_temperature" value="<?php 
        echo  esc_html( $wpaicg_chat_temperature ) ;
        ?>">
                            <a class="wpcgai_help_link" href="https://gptaipower.com/gpt-3-temperature-settings/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Max Tokens:</label>
                            <input type="text" class="regular-text" id="label_max_tokens" name="wpaicg_chat_max_tokens" value="<?php 
        echo  esc_html( $wpaicg_chat_max_tokens ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/max-tokens/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Top P:</label>
                            <input type="text" class="regular-text" id="label_top_p" name="wpaicg_chat_top_p" value="<?php 
        echo  esc_html( $wpaicg_chat_top_p ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/top_p/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Best Of:</label>
                            <input type="text" class="regular-text" id="label_best_of" name="wpaicg_chat_best_of" value="<?php 
        echo  esc_html( $wpaicg_chat_best_of ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/best-of/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Frequency Penalty:</label>
                            <input type="text" class="regular-text" id="label_frequency_penalty" name="wpaicg_chat_frequency_penalty" value="<?php 
        echo  esc_html( $wpaicg_chat_frequency_penalty ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/frequency-penalty/" target="_blank">?</a>
                        </div>

                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Presence Penalty:</label>
                            <input type="text" class="regular-text" id="label_presence_penalty" name="wpaicg_chat_presence_penalty" value="<?php 
        echo  esc_html( $wpaicg_chat_presence_penalty ) ;
        ?>" >
                            <a class="wpcgai_help_link" href="https://gptaipower.com/presence-penalty/" target="_blank">?</a>
                        </div>
                        <p>You can customize your chat box below.</p>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">AI Name:</label>
                            <input type="text" class="regular-text" name="_wpaicg_chatbox_ai_name" value="<?php 
        echo  esc_html( get_option( '_wpaicg_chatbox_ai_name', 'AI' ) ) ;
        ?>" >
                        <a class="wpcgai_help_link" href="https://gptaipower.com/customizing-chatgpt/" target="_blank">?</a>
                        </div>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">You:</label>
                            <input type="text" class="regular-text" name="_wpaicg_chatbox_you" value="<?php 
        echo  esc_html( get_option( '_wpaicg_chatbox_you', 'You' ) ) ;
        ?>" >
                        <a class="wpcgai_help_link" href="https://gptaipower.com/customizing-chatgpt/" target="_blank">?</a>
                        </div>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">AI Thinking:</label>
                            <input type="text" class="regular-text" name="_wpaicg_ai_thinking" value="<?php 
        echo  esc_html( get_option( '_wpaicg_ai_thinking', 'AI thinking' ) ) ;
        ?>" >
                        <a class="wpcgai_help_link" href="https://gptaipower.com/customizing-chatgpt/" target="_blank">?</a>
                        </div>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Placeholder:</label>
                            <input type="text" class="regular-text" name="_wpaicg_typing_placeholder" value="<?php 
        echo  esc_html( get_option( '_wpaicg_typing_placeholder', 'Type a message' ) ) ;
        ?>" >
                        <a class="wpcgai_help_link" href="https://gptaipower.com/customizing-chatgpt/" target="_blank">?</a>
                        </div>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Welcome Message:</label>
                            <input type="text" class="regular-text" name="_wpaicg_chatbox_welcome_message" value="<?php 
        echo  esc_html( get_option( '_wpaicg_chatbox_welcome_message', 'Hello human, I am a GPT3 powered AI chat bot. Ask me anything!' ) ) ;
        ?>" >
                        <a class="wpcgai_help_link" href="https://gptaipower.com/customizing-chatgpt/" target="_blank">?</a>
                        </div>
                        <p>To add the chat bot to your website, please include the shortcode <code>[wpaicg_chatgpt]</code> in the desired location on your site. This will allow your users to interact with the bot directly from the frontend of your website. Please be aware that using the bot will consume your OpenAI tokens. Make sure to monitor your token usage and refill as needed to ensure that the bot remains operational for your users.</p>
                    </div>
                    <div id="tabs-5">
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Image Size:</label>
                            <select class="regular-text" id="label_img_size" name="wpaicg_settings[img_size]" >
                                <option value="256x256" <?php 
        echo  ( esc_html( __( $existingValue['img_size'], "wp-ai-content-generator" ) ) == '256x256' ? 'selected' : '' ) ;
        ?>>Small (256x256)</option>
                                <option value="512x512" <?php 
        echo  ( esc_html( __( $existingValue['img_size'], "wp-ai-content-generator" ) ) == '512x512' ? 'selected' : '' ) ;
        ?>>Medium (512x512)</option>
                                <option value="1024x1024" <?php 
        echo  ( esc_html( __( $existingValue['img_size'], "wp-ai-content-generator" ) ) == '1024x1024' ? 'selected' : '' ) ;
        ?>>Big (1024x1024)</option>
                            </select>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/dall-e-image-size/" target="_blank">?</a>
                        </div>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Style:</label>
                            <?php 
        $_wpaicg_image_style = get_option( '_wpaicg_image_style', '' );
        ?>
                            <select class="regular-text" id="label_img_style" name="_wpaicg_image_style" >
                                <option value="">None</option>
                                <option<?php 
        echo  ( esc_html( $_wpaicg_image_style ) == 'abstract' ? ' selected' : '' ) ;
        ?> value="abstract">Abstract</option>
                                <option<?php 
        echo  ( esc_html( $_wpaicg_image_style ) == 'modern' ? ' selected' : '' ) ;
        ?> value="modern">Modern</option>
                                <option<?php 
        echo  ( esc_html( $_wpaicg_image_style ) == 'impressionist' ? ' selected' : '' ) ;
        ?> value="impressionist">Impressionist</option>
                                <option<?php 
        echo  ( esc_html( $_wpaicg_image_style ) == 'popart' ? ' selected' : '' ) ;
        ?> value="popart">Pop Art</option>
                                <option<?php 
        echo  ( esc_html( $_wpaicg_image_style ) == 'cubism' ? ' selected' : '' ) ;
        ?> value="cubism">Cubism</option>
                                <option<?php 
        echo  ( esc_html( $_wpaicg_image_style ) == 'surrealism' ? ' selected' : '' ) ;
        ?> value="surrealism">Surrealism</option>
                                <option<?php 
        echo  ( esc_html( $_wpaicg_image_style ) == 'contemporary' ? ' selected' : '' ) ;
        ?> value="contemporary">Contemporary</option>
                                <option<?php 
        echo  ( esc_html( $_wpaicg_image_style ) == 'cantasy' ? ' selected' : '' ) ;
        ?> value="cantasy">Fantasy</option>
                                <option<?php 
        echo  ( esc_html( $_wpaicg_image_style ) == 'graffiti' ? ' selected' : '' ) ;
        ?> value="graffiti">Graffiti</option>
                            </select>
                            <a class="wpcgai_help_link" href="https://gptaipower.com/customizing-dall-e-generated-images-with-the-art-style-feature/" target="_blank">?</a>
                        </div>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Featured Image?:</label>
                            <?php 
        $_wpaicg_image_featured = get_option( '_wpaicg_image_featured', false );
        ?>
                            <input<?php 
        echo  ( $_wpaicg_image_featured ? ' checked' : '' ) ;
        ?> type="checkbox" id="label_wpai_add_conclusion" name="_wpaicg_image_featured" value="1">
                            <a class="wpcgai_help_link" href="https://gptaipower.com/enabling-the-featured-dall-e-image-feature/" target="_blank">?</a>
                        </div>
                    </div>
                    <div id="tabs-6">
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Meta Description:</label>
                            <?php 
        $_wpaicg_seo_meta_desc = get_option( '_wpaicg_seo_meta_desc', false );
        ?>
                            <input<?php 
        echo  ( $_wpaicg_seo_meta_desc ? ' checked' : '' ) ;
        ?> type="checkbox" name="_wpaicg_seo_meta_desc" value="1">
                            <a class="wpcgai_help_link" href="https://gptaipower.com/generate-meta-description-for-your-posts-with-gpt/" target="_blank">?</a>
                        </div>
                        <div class="wpcgai_form_row">
                            <label class="wpcgai_label">Include in HTML:</label>
                            <?php 
        $_wpaicg_seo_meta_tag = get_option( '_wpaicg_seo_meta_tag', false );
        ?>
                            <input<?php 
        echo  ( $_wpaicg_seo_meta_tag ? ' checked' : '' ) ;
        ?> type="checkbox" name="_wpaicg_seo_meta_tag" value="1">
                            <a class="wpcgai_help_link" href="https://gptaipower.com/generate-meta-description-for-your-posts-with-gpt/" target="_blank">?</a>
                        </div>
                    </div>
                    <?php 
        
        if ( class_exists( 'woocommerce' ) ) {
            ?>
                        <div id="tabs-7">
                            <div class="wpcgai_form_row">
                                <label class="wpcgai_label">Write a SEO friendly product title?:</label>
                                <?php 
            $wpaicg_woo_generate_title = get_option( 'wpaicg_woo_generate_title', false );
            ?>
                                <input<?php 
            echo  ( $wpaicg_woo_generate_title ? ' checked' : '' ) ;
            ?> type="checkbox" name="wpaicg_woo_generate_title" value="1">
                                <a class="wpcgai_help_link" href="https://gptaipower.com/optimize-your-woocommerce-product-listings-with-gpt-3-ai/" target="_blank">?</a>
                            </div>
                            <div class="wpcgai_form_row">
                                <label class="wpcgai_label">Write a product description?:</label>
                                <?php 
            $wpaicg_woo_generate_description = get_option( 'wpaicg_woo_generate_description', false );
            ?>
                                <input<?php 
            echo  ( $wpaicg_woo_generate_description ? ' checked' : '' ) ;
            ?> type="checkbox" name="wpaicg_woo_generate_description" value="1">
                                <a class="wpcgai_help_link" href="https://gptaipower.com/optimize-your-woocommerce-product-listings-with-gpt-3-ai/" target="_blank">?</a>
                            </div>
                            <div class="wpcgai_form_row">
                                <label class="wpcgai_label">Write a short product description?:</label>
                                <?php 
            $wpaicg_woo_generate_short = get_option( 'wpaicg_woo_generate_short', false );
            ?>
                                <input<?php 
            echo  ( $wpaicg_woo_generate_short ? ' checked' : '' ) ;
            ?> type="checkbox" name="wpaicg_woo_generate_short" value="1">
                                <a class="wpcgai_help_link" href="https://gptaipower.com/optimize-your-woocommerce-product-listings-with-gpt-3-ai/" target="_blank">?</a>
                            </div>
                            <div class="wpcgai_form_row">
                                <label class="wpcgai_label">Generate product tags?:</label>
                                <?php 
            $wpaicg_woo_generate_tags = get_option( 'wpaicg_woo_generate_tags', false );
            ?>
                                <input<?php 
            echo  ( $wpaicg_woo_generate_tags ? ' checked' : '' ) ;
            ?> type="checkbox" name="wpaicg_woo_generate_tags" value="1">
                                <a class="wpcgai_help_link" href="https://gptaipower.com/optimize-your-woocommerce-product-listings-with-gpt-3-ai/" target="_blank">?</a>
                            </div>
                        </div>
                    <?php 
        }
        
        ?>

                    <table>
                        <tr>
                            <td><input type="submit" value="Save" name="wpaicg_submit" class="button button-primary button-large">
                            </td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
        <?php 
    }
    
    public static function add_wp_ai_metabox()
    {
        $screens = [ 'post', 'page', 'wporg_cpt' ];
        foreach ( $screens as $screen ) {
            add_meta_box(
                'wpaicg_preview',
                __( 'GPT-3 AI Content Writer & Generator', 'wwu-api' ),
                [ self::class, 'html' ],
                $screen,
                'advanced',
                'default'
            );
        }
    }
    
    public function wpaicg_set_post_content_()
    {
        //        $wpaicgExtra = \WPAICG\WPAICG_Extra::get_instance();
        //        $wpaicgExtra->wpaicg_post_image($_REQUEST['post_id']);
        wp_send_json( 'success' );
        die;
    }
    
    /**
     * Save the meta box selections.
     *
     * @param int $post_id  The post ID.
     */
    public static function save( int $post_id )
    {
        global  $wpdb ;
        $tablename = $wpdb->prefix . 'wpaicg_log';
        if ( array_key_exists( '_wporg_preview_title', $_POST ) ) {
            
            if ( !empty($_POST["_wporg_preview_title"]) && !empty($_POST["_wporg_generated_text"]) ) {
                $select_row = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}wpaicg_log", OBJECT );
                $insert_post_id = "";
                foreach ( $select_row as $selectData ) {
                    $insert_post_id = $selectData->post_id;
                }
                
                if ( $insert_post_id == $post_id ) {
                    $wpdb->update( $tablename, array(
                        'title'      => $_POST['_wporg_preview_title'],
                        'added_date' => date( 'Y-m-d H:i:s' ),
                        'post_id'    => $post_id,
                    ), array( '%s', '%s', '%s' ) );
                } else {
                    $get_post_name = get_post_type( $post_id );
                    echo  $get_post_name ;
                    if ( $get_post_name == "post" ) {
                        $wpdb->insert( $tablename, array(
                            'title'      => $_POST['_wporg_preview_title'],
                            'added_date' => date( 'Y-m-d H:i:s' ),
                            'post_id'    => $post_id,
                        ), array( '%s', '%s', '%s' ) );
                    }
                }
            
            }
        
        }
        if ( array_key_exists( 'wpaicg_settings', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_meta_key', $_POST['wpaicg_settings'] );
        }
        if ( array_key_exists( '_wporg_language', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_language', $_POST['_wporg_language'] );
        }
        if ( array_key_exists( '_wporg_preview_title', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_preview_title', $_POST['_wporg_preview_title'] );
        }
        if ( array_key_exists( '_wporg_number_of_heading', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_number_of_heading', $_POST['_wporg_number_of_heading'] );
        }
        if ( array_key_exists( '_wporg_heading_tag', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_heading_tag', $_POST['_wporg_heading_tag'] );
        }
        if ( array_key_exists( '_wporg_writing_style', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_writing_style', $_POST['_wporg_writing_style'] );
        }
        if ( array_key_exists( '_wporg_writing_tone', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_writing_tone', $_POST['_wporg_writing_tone'] );
        }
        if ( array_key_exists( '_wporg_modify_headings', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_modify_headings', $_POST['_wporg_modify_headings'] );
        }
        if ( array_key_exists( '_wporg_add_img', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_add_img', $_POST['_wporg_add_img'] );
        }
        if ( array_key_exists( 'wpaicg_image_featured', $_POST ) ) {
            update_post_meta( $post_id, '_wpaicg_image_featured', $_POST['wpaicg_image_featured'] );
        }
        if ( array_key_exists( '_wporg_add_tagline', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_add_tagline', $_POST['_wporg_add_tagline'] );
        }
        if ( array_key_exists( '_wporg_add_intro', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_add_intro', $_POST['_wporg_add_intro'] );
        }
        if ( array_key_exists( '_wporg_add_conclusion', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_add_conclusion', $_POST['_wporg_add_conclusion'] );
        }
        if ( array_key_exists( '_wporg_anchor_text', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_anchor_text', $_POST['_wporg_anchor_text'] );
        }
        if ( array_key_exists( '_wporg_target_url', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_target_url', $_POST['_wporg_target_url'] );
        }
        if ( array_key_exists( '_wporg_generated_text', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_generated_text', $_POST['_wporg_generated_text'] );
        }
        // _wporg_cta_pos
        if ( array_key_exists( '_wporg_cta_pos', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_cta_pos', $_POST['_wporg_cta_pos'] );
        }
        // _wporg_target_url_cta
        if ( array_key_exists( '_wporg_target_url_cta', $_POST ) ) {
            update_post_meta( $post_id, '_wporg_target_url_cta', $_POST['_wporg_target_url_cta'] );
        }
    }
    
    /**
     * Display the meta box HTML to the user.
     *
     * @param WP_Post $post   Post object.
     */
    public static function html( $post )
    {
        
        if ( strstr( $_SERVER['REQUEST_URI'], 'wp-admin/post-new.php' ) ) {
            $mode = 'NEW';
            global  $wpdb ;
            $table = $wpdb->prefix . 'wpaicg';
            $result = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE name = %s", 'wpaicg_settings' ) );
            $value = '';
            $_wporg_preview_title = '';
            $_wporg_language = $result->wpai_language;
            $_wporg_number_of_heading = $result->wpai_number_of_heading;
            $_wporg_writing_style = $result->wpai_writing_style;
            $_wporg_writing_tone = $result->wpai_writing_tone;
            $_wporg_heading_tag = $result->wpai_heading_tag;
            $_wporg_target_url = '';
            $_wporg_cta_pos = $result->wpai_cta_pos;
            $_wporg_target_url_cta = '';
            $_wporg_keywords = "";
            $_wporg_add_keywords_bold = $result->wpai_add_keywords_bold;
            $_wporg_words_to_avoid = '';
            $_wporg_modify_headings = $result->wpai_modify_headings;
            $_wporg_add_img = $result->wpai_add_img;
            $_wporg_add_tagline = $result->wpai_add_tagline;
            $_wporg_add_intro = $result->wpai_add_intro;
            $_wporg_add_faq = $result->wpai_add_faq;
            $_wporg_add_conclusion = $result->wpai_add_conclusion;
            $_wporg_anchor_text = '';
            $_wporg_generated_text = '';
            $_wpaicg_post_tags = '';
            $_wporg_img_size = $result->img_size;
            $_wporg_img_style = get_option( '_wpaicg_image_style', '' );
            $_wpaicg_seo_meta_desc = get_option( '_wpaicg_seo_meta_desc', false );
        } else {
            
            if ( strstr( $_SERVER['REQUEST_URI'], 'wp-admin/post.php' ) ) {
                $mode = 'EDIT';
                $value = get_post_meta( $post->ID, '_wporg_meta_key', true );
                $_wporg_preview_title = get_post_meta( $post->ID, '_wporg_preview_title', true );
                $_wporg_number_of_heading = get_post_meta( $post->ID, '_wporg_number_of_heading', true );
                $_wporg_add_img = get_post_meta( $post->ID, '_wporg_add_img', true );
                $_wporg_language = get_post_meta( $post->ID, '_wporg_language', true );
                $_wporg_add_intro = get_post_meta( $post->ID, '_wporg_add_intro', true );
                $_wporg_add_conclusion = get_post_meta( $post->ID, '_wporg_add_conclusion', true );
                $_wporg_writing_style = get_post_meta( $post->ID, '_wporg_writing_style', true );
                $_wporg_writing_tone = get_post_meta( $post->ID, '_wporg_writing_tone', true );
                $_wporg_keywords = get_post_meta( $post->ID, '_wporg_keywords', true );
                $_wporg_add_keywords_bold = get_post_meta( $post->ID, '_wporg_add_keywords_bold', true );
                $_wporg_heading_tag = get_post_meta( $post->ID, '_wporg_heading_tag', true );
                $_wporg_words_to_avoid = get_post_meta( $post->ID, '_wporg_words_to_avoid', true );
                $_wporg_add_tagline = get_post_meta( $post->ID, '_wporg_add_tagline', true );
                $_wporg_add_faq = get_post_meta( $post->ID, '_wporg_add_faq', true );
                $_wporg_target_url = get_post_meta( $post->ID, '_wporg_target_url', true );
                $_wporg_anchor_text = get_post_meta( $post->ID, '_wporg_anchor_text', true );
                $_wporg_generated_text = get_post_meta( $post->ID, '_wporg_generated_text', true );
                $_wporg_cta_pos = get_post_meta( $post->ID, '_wporg_cta_pos', true );
                $_wporg_target_url_cta = get_post_meta( $post->ID, '_wporg_target_url_cta', true );
                $_wporg_modify_headings = get_post_meta( $post->ID, '_wporg_modify_headings', true );
                $_wporg_img_size = get_post_meta( $post->ID, '_wporg_img_size', true );
                $_wporg_img_style = get_post_meta( $post->ID, '_wporg_img_style', true );
                $_wpaicg_seo_meta_desc = get_post_meta( $post->ID, '_wpaicg_seo_meta_desc', true );
                $_wpaicg_post_tags = get_post_meta( $post->ID, '_wpaicg_post_tags', true );
            }
        
        }
        
        ?>

        <table width="100%" id="wpaicg-post-form">
            <tr>
                <td><label style="font-weight: bold;" for="label_title"><?php 
        echo  esc_html( __( "Language", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <select name="_wporg_language" id="wpai_language">
                        <option value="en" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'en' ? 'selected' : '' ) ;
        ?>>English</option>
                        <option value="ar" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'ar' ? 'selected' : '' ) ;
        ?>>Arabic</option>
                        <option value="bg" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'bg' ? 'selected' : '' ) ;
        ?>>Bulgarian</option>
                        <option value="zh" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'zh' ? 'selected' : '' ) ;
        ?>>Chinese</option>
                        <option value="cs" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'cs' ? 'selected' : '' ) ;
        ?>>Czech</option>
                        <option value="nl" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'nl' ? 'selected' : '' ) ;
        ?>>Dutch</option>
                        <option value="fr" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'fr' ? 'selected' : '' ) ;
        ?>>French</option>
                        <option value="de" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'de' ? 'selected' : '' ) ;
        ?>>German</option>
                        <option value="el" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'el' ? 'selected' : '' ) ;
        ?>>Greek</option>
                        <option value="hi" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'hi' ? 'selected' : '' ) ;
        ?>>Hindi</option>
                        <option value="hu" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'hu' ? 'selected' : '' ) ;
        ?>>Hungarian</option>
                        <option value="id" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'id' ? 'selected' : '' ) ;
        ?>>Indonesian</option>
                        <option value="it" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'it' ? 'selected' : '' ) ;
        ?>>Italian</option>
                        <option value="ja" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'ja' ? 'selected' : '' ) ;
        ?>>Japanese</option>
                        <option value="ko" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'ko' ? 'selected' : '' ) ;
        ?>>Korean</option>
                        <option value="pl" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'pl' ? 'selected' : '' ) ;
        ?>>Polish</option>
                        <option value="pt" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'pt' ? 'selected' : '' ) ;
        ?>>Portuguese</option>
                        <option value="ro" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'ro' ? 'selected' : '' ) ;
        ?>>Romanian</option>
                        <option value="ru" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'ru' ? 'selected' : '' ) ;
        ?>>Russian</option>
                        <option value="es" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'es' ? 'selected' : '' ) ;
        ?>>Spanish</option>
                        <option value="sv" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'sv' ? 'selected' : '' ) ;
        ?>>Swedish</option>
                        <option value="tr" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'tr' ? 'selected' : '' ) ;
        ?>>Turkish</option>
                        <option value="uk" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'uk' ? 'selected' : '' ) ;
        ?>>Ukranian</option>
                        <option value="vi" <?php 
        echo  ( esc_html( __( $_wporg_language, "wp-ai-content-generator" ) ) == 'vi' ? 'selected' : '' ) ;
        ?>>Vietnamese</option>
                    </select>
                </td>
            <tr>
                <td><label style="font-weight: bold;" for="label_title"><?php 
        echo  esc_html( __( "Title", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td><input type="text" id="wpai_preview_title" rows="20" cols="20" placeholder="e.g. Mobile Phones" class="wpcgai_input" name="_wporg_preview_title" value="<?php 
        echo  esc_html( $_wporg_preview_title ) ;
        ?>"></td>
            </tr>
            <?php 
        ?>
            <tr>
                <td><label style="font-weight: bold;" for="label_keywords"><?php 
        echo  esc_html( __( "Add Keywords? (Use comma to seperate keywords)", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <?php 
        ?>
                        <input type="text" class="wpcgai_input" disabled placeholder="Available in Pro">
                        <?php 
        ?>
                </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_keywords_bold"><?php 
        echo  esc_html( __( "Make Keywords Bold?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <?php 
        ?>
                        <input type="checkbox" disabled id="wpai_add_keywords_bold" class="wpai-content-title-input" name="_wporg_add_keywords_bold" value="0">Available in Pro
                        <?php 
        ?>
                </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_words_to_avoid"><?php 
        echo  esc_html( __( "Keywords to Avoid? (Use comma to seperate keywords)", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <?php 
        ?>
                        <input type="text" class="wpcgai_input" disabled placeholder="Available in Pro">
                        <?php 
        ?>
                </td>
            </tr>

            <?php 
        ?>


            <tr>
                <td><label style="font-weight: bold;" for="label_title"><?php 
        echo  esc_html( __( "How many headings?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <select id="wpai_number_of_heading" name="_wporg_number_of_heading">
                        <?php 
        for ( $i = 1 ;  $i < 16 ;  $i++ ) {
            echo  '<option' . (( $_wporg_number_of_heading == $i ? ' selected' : '' )) . ' value="' . $i . '">' . $i . '</option>' ;
        }
        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_title"><?php 
        echo  esc_html( __( "Modify Headings?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <input type="checkbox" id="wpai_modify_headings2" name="_wporg_modify_headings2" class="wpai-content-title-input"
                           value="<?php 
        echo  ( esc_html( $_wporg_modify_headings ) == 1 ? "1" : "0" ) ;
        ?>" <?php 
        echo  ( esc_html( $_wporg_modify_headings ) == 1 ? "checked" : "" ) ;
        ?> />

                    <input type="hidden" id="wpai_modify_headings" name="_wporg_modify_headings" class="wpai-content-title-input" value="<?php 
        echo  ( esc_html( $_wporg_modify_headings ) == 1 ? "1" : "0" ) ;
        ?>" />

                    <input type="hidden" id="hfHeadings" name="hfHeadings" />
                    <input type="hidden" id="is_generate_continue" name="is_generate_continue" value='0' />
                </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_title"><?php 
        echo  esc_html( __( "Heading Tag?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <select name="_wporg_heading_tag" id="wpai_heading_tag">
                        <option value="h1" <?php 
        echo  ( esc_html( __( $_wporg_heading_tag, "wp-ai-content-generator" ) ) == 'h1' ? 'selected' : '' ) ;
        ?>>h1</option>
                        <option value="h2" <?php 
        echo  ( esc_html( __( $_wporg_heading_tag, "wp-ai-content-generator" ) ) == 'h2' ? 'selected' : '' ) ;
        ?>>h2</option>
                        <option value="h3" <?php 
        echo  ( esc_html( __( $_wporg_heading_tag, "wp-ai-content-generator" ) ) == 'h3' ? 'selected' : '' ) ;
        ?>>h3</option>
                        <option value="h4" <?php 
        echo  ( esc_html( __( $_wporg_heading_tag, "wp-ai-content-generator" ) ) == 'h4' ? 'selected' : '' ) ;
        ?>>h4</option>
                        <option value="h5" <?php 
        echo  ( esc_html( __( $_wporg_heading_tag, "wp-ai-content-generator" ) ) == 'h5' ? 'selected' : '' ) ;
        ?>>h5</option>
                        <option value="h6" <?php 
        echo  ( esc_html( __( $_wporg_heading_tag, "wp-ai-content-generator" ) ) == 'h6' ? 'selected' : '' ) ;
        ?>>h6</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_style"><?php 
        echo  esc_html( __( "Writing Style", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <select name="_wporg_writing_style" id="wpai_writing_style">
                        <option value="infor" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'infor' ? 'selected' : '' ) ;
        ?>>Informative</option>
                        <option value="acade" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'acade' ? 'selected' : '' ) ;
        ?>>Academic</option>
                        <option value="analy" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'analy' ? 'selected' : '' ) ;
        ?>>Analytical</option>
                        <option value="argum" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'argum' ? 'selected' : '' ) ;
        ?>>Argumentative</option>
                        <option value="artic" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'artic' ? 'selected' : '' ) ;
        ?>>Articulate</option>
                        <option value="casua" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'casua' ? 'selected' : '' ) ;
        ?>>Casual</option>
                        <option value="collo" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'collo' ? 'selected' : '' ) ;
        ?>>Colloquial</option>
                        <option value="compa" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'compa' ? 'selected' : '' ) ;
        ?>>Comparative</option>
                        <option value="conci" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'conci' ? 'selected' : '' ) ;
        ?>>Concise</option>
                        <option value="creat" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'creat' ? 'selected' : '' ) ;
        ?>>Creative</option>
                        <option value="criti" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'criti' ? 'selected' : '' ) ;
        ?>>Critical</option>
                        <option value="descr" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'descr' ? 'selected' : '' ) ;
        ?>>Descriptive</option>
                        <option value="detai" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'detai' ? 'selected' : '' ) ;
        ?>>Detailed</option>
                        <option value="evalu" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'evalu' ? 'selected' : '' ) ;
        ?>>Evaluative</option>
                        <option value="expos" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'expos' ? 'selected' : '' ) ;
        ?>>Expository</option>
                        <option value="journ" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'journ' ? 'selected' : '' ) ;
        ?>>Journalistic</option>
                        <option value="narra" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'narra' ? 'selected' : '' ) ;
        ?>>Narrative</option>
                        <option value="persu" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'persu' ? 'selected' : '' ) ;
        ?>>Persuasive</option>
                        <option value="refle" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'refle' ? 'selected' : '' ) ;
        ?>>Reflective</option>
                        <option value="simpl" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'simpl' ? 'selected' : '' ) ;
        ?>>Simple</option>
                        <option value="techn" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'techn' ? 'selected' : '' ) ;
        ?>>Technical</option>

                        <?php 
        ?>
                            <!-- add text PREMIUM FEATURES -->
                            <option disabled> -- PREMIUM FEATURES -- </option>
                            <option disabled>Business</option>
                            <option disabled>Report</option>
                            <option disabled>Research</option>
                            <?php 
        ?>
                    </select>
                </td>
            <tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_tone"><?php 
        echo  esc_html( __( "Writing Tone", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <select name="_wporg_writing_tone" id="wpai_writing_tone">
                        <option value="formal" <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'formal' ? 'selected' : '' ) ;
        ?>>Formal</option>
                        <option value="asser" <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'asser' ? 'selected' : '' ) ;
        ?>>Assertive</option>
                        <option value="cheer" <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'cheer' ? 'selected' : '' ) ;
        ?>>Cheerful</option>
                        <option value="humor" <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'humor' ? 'selected' : '' ) ;
        ?>>Humorous</option>
                        <option value="informal" <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'informal' ? 'selected' : '' ) ;
        ?>>Informal</option>
                        <option value="inspi" <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'inspi' ? 'selected' : '' ) ;
        ?>>Inspirational</option>
                        <option value="neutr" <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'neutr' ? 'selected' : '' ) ;
        ?>>Neutral</option>
                        <option value="profe" <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'profe' ? 'selected' : '' ) ;
        ?>>Professional</option>
                        <option value="sarca" <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'sarca' ? 'selected' : '' ) ;
        ?>>Sarcastic</option>
                        <option value="skept" <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'skept' ? 'selected' : '' ) ;
        ?>>Skeptical</option>
                        <?php 
        ?>
                            <!-- add text PREMIUM FEATURES -->
                            <option disabled> -- PREMIUM FEATURES -- </option>
                            <option value="curio" disabled <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'curio' ? 'selected' : '' ) ;
        ?>>Curious</option>
                            <option value="disap" disabled <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'disap' ? 'selected' : '' ) ;
        ?>>Disappointed</option>
                            <option value="encou" disabled <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'encou' ? 'selected' : '' ) ;
        ?>>Encouraging</option>
                            <option value="optim" disabled <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'optim' ? 'selected' : '' ) ;
        ?>>Optimistic</option>
                            <option value="surpr" disabled <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'surpr' ? 'selected' : '' ) ;
        ?>>Surprised</option>
                            <option value="worry" disabled <?php 
        echo  ( esc_html( __( $_wporg_writing_tone, "wp-ai-content-generator" ) ) == 'worry' ? 'selected' : '' ) ;
        ?>>Worried</option>
                            <?php 
        ?>


                    </select>
                </td>
            <tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_img"><?php 
        echo  esc_html( __( "Add Image?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>

            <tr>
                <td>
                    <input type="checkbox" name="_wporg_add_img2" id="wpai_add_img2" class="wpai-content-title-input"
                           value="<?php 
        echo  ( esc_html( $_wporg_add_img ) == 1 ? "1" : "0" ) ;
        ?>" <?php 
        echo  ( esc_html( $_wporg_add_img ) == 1 ? "checked" : "" ) ;
        ?> />
                    <input type="hidden" id="wpai_add_img" name="_wporg_add_img" class="wpai-content-title-input" value="<?php 
        echo  ( esc_html( $_wporg_add_img ) == 1 ? "1" : "0" ) ;
        ?>" />
                </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="_wpaicg_image_featured"><?php 
        echo  esc_html( __( "Featured Image?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <?php 
        $_wpaicg_image_featured = get_option( '_wpaicg_image_featured', false );
        $_wpaicg_post_image_featured = get_post_meta( $post->ID, '_wpaicg_image_featured', true );
        ?>
                    <input<?php 
        echo  ( $_wpaicg_image_featured ? ' checked' : '' ) ;
        ?> type="checkbox" name="wpaicg_image_featured" id="_wpaicg_image_featured" class="wpai-content-title-input" value="1" />
                </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="_wporg_img_size"><?php 
        echo  esc_html( __( "Image Size?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <select class="regular-text" id="_wporg_img_size" name="_wporg_img_size" >
                        <option value="256x256"<?php 
        echo  ( $_wporg_img_size == '256x256' ? ' selected' : '' ) ;
        ?>>Small (256x256)</option>
                        <option value="512x512"<?php 
        echo  ( $_wporg_img_size == '512x512' ? ' selected' : '' ) ;
        ?>>Medium (512x512)</option>
                        <option value="1024x1024"<?php 
        echo  ( $_wporg_img_size == '1024x102' ? ' selected' : '' ) ;
        ?>>Big (1024x1024)</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="_wporg_img_style"><?php 
        echo  esc_html( __( "Image Style?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <select class="regular-text" id="_wporg_img_style" name="_wporg_img_style" >
                        <option value="">None</option>
                        <option<?php 
        echo  ( esc_html( $_wporg_img_style ) == 'abstract' ? ' selected' : '' ) ;
        ?> value="abstract">Abstract</option>
                        <option<?php 
        echo  ( esc_html( $_wporg_img_style ) == 'modern' ? ' selected' : '' ) ;
        ?> value="modern">Modern</option>
                        <option<?php 
        echo  ( esc_html( $_wporg_img_style ) == 'impressionist' ? ' selected' : '' ) ;
        ?> value="impressionist">Impressionist</option>
                        <option<?php 
        echo  ( esc_html( $_wporg_img_style ) == 'popart' ? ' selected' : '' ) ;
        ?> value="popart">Pop Art</option>
                        <option<?php 
        echo  ( esc_html( $_wporg_img_style ) == 'cubism' ? ' selected' : '' ) ;
        ?> value="cubism">Cubism</option>
                        <option<?php 
        echo  ( esc_html( $_wporg_img_style ) == 'surrealism' ? ' selected' : '' ) ;
        ?> value="surrealism">Surrealism</option>
                        <option<?php 
        echo  ( esc_html( $_wporg_img_style ) == 'contemporary' ? ' selected' : '' ) ;
        ?> value="contemporary">Contemporary</option>
                        <option<?php 
        echo  ( esc_html( $_wporg_img_style ) == 'cantasy' ? ' selected' : '' ) ;
        ?> value="cantasy">Fantasy</option>
                        <option<?php 
        echo  ( esc_html( $_wporg_img_style ) == 'graffiti' ? ' selected' : '' ) ;
        ?> value="graffiti">Graffiti</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_tagline"><?php 
        echo  esc_html( __( "Add Tagline?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <input type="checkbox" id="wpai_add_tagline2"  name="_wporg_add_tagline2" class="wpai-content-title-input"
                           value="<?php 
        echo  ( esc_html( $_wporg_add_tagline ) == 1 ? "1" : "0" ) ;
        ?>" <?php 
        echo  ( esc_html( $_wporg_add_tagline ) == 1 ? "checked" : "" ) ;
        ?> />
                    <input type="hidden" id="wpai_add_tagline" name="_wporg_add_tagline" class="wpai-content-title-input" value="<?php 
        echo  ( esc_html( $_wporg_add_tagline ) == 1 ? "1" : "0" ) ;
        ?>" />
                </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_intro"><?php 
        echo  esc_html( __( "Add Introduction?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <input type="checkbox" id="wpai_add_intro2" name="_wporg_add_intro2" class="wpai-content-title-input"
                           value="<?php 
        echo  ( esc_html( $_wporg_add_intro ) == 1 ? "1" : "0" ) ;
        ?>" <?php 
        echo  ( esc_html( $_wporg_add_intro ) == 1 ? "checked" : "" ) ;
        ?> />
                    <input type="hidden" id="wpai_add_intro" name="_wporg_add_intro" class="wpai-content-title-input"
                           value="<?php 
        echo  ( esc_html( $_wporg_add_intro ) == 1 ? "1" : "0" ) ;
        ?>" />
                </td>
            </tr>
            <?php 
        ?>
            <tr> <!-- add text PREMIUM FEATURES -->
                <td><label style="font-weight: bold;" for="label_faq"><?php 
        echo  esc_html( __( "Add Q&A?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <?php 
        ?>
                        <input type="checkbox" value="0" disabled>Available in Pro
                        <?php 
        ?>

                </td>

            </tr>
            <?php 
        ?>
            <tr>
                <td><label style="font-weight: bold;" for="label_conclusion"><?php 
        echo  esc_html( __( "Add Conclusion?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <input type="checkbox" id="wpai_add_conclusion2" name="_wporg_add_conclusion2" class="wpai-content-title-input"
                           value="<?php 
        echo  ( esc_html( $_wporg_add_conclusion ) == 1 ? "1" : "0" ) ;
        ?>" <?php 
        echo  ( esc_html( $_wporg_add_conclusion ) == 1 ? "checked" : "" ) ;
        ?> />
                    <input type="hidden" id="wpai_add_conclusion" name="_wporg_add_conclusion" class="wpai-content-title-input" value="<?php 
        echo  ( esc_html( $_wporg_add_conclusion ) == 1 ? "1" : "0" ) ;
        ?>" />
                </td>
            </tr>
            <tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_anchor_text"><?php 
        echo  esc_html( __( "Anchor Text?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <td>
                <input type="text" id="wpai_anchor_text" placeholder="e.g. battery life" class="wpcgai_input" name="_wporg_anchor_text" value="<?php 
        echo  esc_html( $_wporg_anchor_text ) ;
        ?>">
            </td>
            </tr>
            <tr>
                <td><label style="font-weight: bold;" for="label_target_url"><?php 
        echo  esc_html( __( "Target URL?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <td>
                <input type="url" id="wpai_target_url" placeholder="https://..." class="wpcgai_input" name="_wporg_target_url" value="<?php 
        echo  esc_html( $_wporg_target_url ) ;
        ?>">
            </td>
            <tr>
                <td><label style="font-weight: bold;" for="label_cta"><?php 
        echo  esc_html( __( "Add Call-to-Action? Enter target URL.", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <td>
                <input type="url" id="wpai_target_url_cta" placeholder="https://..." class="wpcgai_input" name="_wporg_target_url_cta" value="<?php 
        echo  esc_html( $_wporg_target_url_cta ) ;
        ?>">
            </td>
            <tr>
                <td><label style="font-weight: bold;" for="label_cta_pos"><?php 
        echo  esc_html( __( "Call-to-Action Position?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
            </tr>
            <tr>
                <td>
                    <select name="_wporg_cta_pos" id="wpai_cta_pos">
                        <option value="beg" <?php 
        echo  ( esc_html( __( $_wporg_cta_pos, "wp-ai-content-generator" ) ) == 'beg' ? 'selected' : '' ) ;
        ?>>Beginning</option>
                        <option value="end" <?php 
        echo  ( esc_html( __( $_wporg_cta_pos, "wp-ai-content-generator" ) ) == 'end' ? 'selected' : '' ) ;
        ?>>End</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>
                    <label class="wpaicg-form-label" for="wpaicg_seo_meta_desc"><?php 
        echo  esc_html( __( "Meta Description?", "wp-ai-content-generator" ) ) ;
        ?></label>
                </td>
            </tr>
            <tr>
                <td>
                    <input<?php 
        echo  ( $_wpaicg_seo_meta_desc ? ' checked' : '' ) ;
        ?> type="checkbox" name="wpaicg_seo_meta_desc" id="wpaicg_seo_meta_desc" class="wpai-content-title-input" value="1" />
                </td>
            </tr>
            <tr>
                <td>
                    <label class="wpaicg-form-label" for="wpaicg_seo_meta_desc"><?php 
        echo  esc_html( __( "Tags", "wp-ai-content-generator" ) ) ;
        ?></label>
                </td>
            </tr>
            <tr>
                <td>
                    <input style="width: 100%;" type="text" name="wpaicg_post_tags" id="wpaicg_post_tags" class="wpcgai_input" value="<?php 
        echo  esc_html( $_wpaicg_post_tags ) ;
        ?>" />
                    <p class="wpaicg-help-text">(Use comma to seperate tags)</p>
                </td>
            </tr>
            <tr>
                <td>
                    <?php 
        $wpaicg_post_excerpt = get_post_meta( $post->ID, '_wpaicg_meta_description', true );
        ?>
                    <div class="wpaicg-tabs">
                        <ul>
                            <li id="wpaicg-seo-tab-content" data-target="wpaicg-tab-generated-text" class="wpaicg-active<?php 
        echo  ( !empty($_wporg_generated_text) ? ' wpaicg-has-seo' : '' ) ;
        ?>">Content</li>
                            <li id="wpaicg-seo-tab-item" data-target="wpaicg-seo-tab" class="<?php 
        echo  ( !empty($wpaicg_post_excerpt) ? 'wpaicg-has-seo' : '' ) ;
        ?>">SEO</li>
                        </ul>
                        <div class="wpaicg-tab-content">
                            <div id="wpaicg-tab-generated-text">
                                <textarea id="wpcgai_preview_box" name="_wporg_generated_text" rows="20" cols="20" class="wpai-content-generator-textarea"><?php 
        echo  esc_html( $_wporg_generated_text ) ;
        ?></textarea>
                            </div>
                            <div id="wpaicg-seo-tab" style="display: none">
                                <p>Meta Description</p>
                                <textarea id="wpaicg-meta-description" name="_wpaicg_meta_description" rows="20" cols="20"><?php 
        echo  $wpaicg_post_excerpt ;
        ?></textarea>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="btn-group" style="display:flex; gap:20px;">
                        <button type="submit" name="get_preview" id="wpcgai_load_plugin_settings" class="button button-primary button-large">Generate</button>
                        <!-- <input type="hidden" name="_save_draft" value="draft">   -->
                        <button type="button" style="display:none;" name="action_save_draft" id="wpcgai_save_draft_post_action" class="button button-large">Save Draft</button>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Modal -->
        <div class="modal fade" id="myModal" role="dialog" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog">

                <!-- Modal content-->
                <div class="wpcgai_modal-content">
                    <div class="wpcgai_modal-header">
                        <!--<button type="button" class="close" data-dismiss="modal">&times;</button>-->
                        <h4 class="wpcgai_modal-title">Modify Headings</h4>
                        <span>You can modify, sort, add or delete headings.</span>
                    </div>
                    <div class="wpcgai_modal-body">
                        <ol class="wpcgai_menu_editor"></ol>
                        <a href="javascript:;" id="wpcgai_add_new_heading">+ Add new heading</a>
                    </div>
                    <div class="wpcgai_modal-footer">
                        <button type="button" class="button button-secondary button-large m_close">CANCEL</button>
                        <button type="button" class="button button-primary button-large m_generate">GENERATE</button>
                    </div>
                </div>

            </div>
        </div>

        <script>
            jQuery("#wpai_modify_headings2").change(function()
            {
                if(this.checked)
                    jQuery('#wpai_modify_headings').attr('value', 1);
                else
                    jQuery('#wpai_modify_headings').attr('value', 0);
            });

            jQuery("#wpai_add_img2").change(function()
            {
                if(this.checked)
                    jQuery('#wpai_add_img').attr('value', 1);
                else
                    jQuery('#wpai_add_img').attr('value', 0);
            });

            jQuery("#wpai_add_tagline2").change(function()
            {
                if(this.checked)
                    jQuery('#wpai_add_tagline').attr('value', 1);
                else
                    jQuery('#wpai_add_tagline').attr('value', 0);
            });

            jQuery("#wpai_add_intro2").change(function()
            {
                if(this.checked)
                    jQuery('#wpai_add_intro').attr('value', 1);
                else
                    jQuery('#wpai_add_intro').attr('value', 0);
            });

            jQuery("#wpai_add_faq2").change(function()
            {
                if(this.checked)
                    jQuery('#wpai_add_faq').attr('value', 1);
                else
                    jQuery('#wpai_add_faq').attr('value', 0);
            });

            jQuery("#wpai_add_conclusion2").change(function()
            {
                if(this.checked)
                    jQuery('#wpai_add_conclusion').attr('value', 1);
                else
                    jQuery('#wpai_add_conclusion').attr('value', 0);
            });

            jQuery("#wpai_add_keywords_bold2").change(function()
            {
                if(this.checked)
                    jQuery('#wpai_add_keywords_bold').attr('value', 1);
                else
                    jQuery('#wpai_add_keywords_bold').attr('value', 0);
            });

            jQuery(".m_generate").on("click", function(e)
            {
                var menuholder = new Array();
                var menuholder2 = new Array();

                var menu_data = jQuery(".wpcgai_menu_editor").children();
                var firstli = menu_data;

                firstli.each(function ()
                {
                    var menus_html = jQuery(this).children();

                    var identifier = jQuery(this).find("#identifier").text();
                    var text = jQuery(this).find("#text").val();

                    if(text == '')
                    {
                        menuholder = new Array();
                        menuholder2 = new Array();
                        alert('Heading input can\'t be blank!');
                    }
                    else
                    {
                        var menuObj = new Object();
                        menuObj['Identifier'] = identifier;
                        menuObj['Text'] = text;

                        menuholder.push(menuObj);
                        menuholder2.push(text);
                    }
                });

                if(menuholder.length > 0)
                {
                    jQuery('#wpai_number_of_heading').val(menuholder.length);

                    jQuery("#hfHeadings2").val(JSON.stringify(menuholder));

                    jQuery("#hfHeadings").val(menuholder2);

                    jQuery("#is_generate_continue").val(1);

                    jQuery('#myModal').fadeOut('wpcgai_hide');
                    jQuery('.modal-backdrop').hide();

                    jQuery('#wpcgai_load_plugin_settings').click();
                }
                else if(firstli.length == 0)
                {
                    alert('No heading found.');
                }
            });

            jQuery(".m_close").on("click", function(e)
            {
                jQuery('#myModal').fadeOut('wpcgai_hide');
                jQuery('.modal-backdrop').hide();
                jQuery('.wpcgai_lds-ellipsis').hide();
                clearTimeout(window['wpaicgTimer']);
                console.log('acc');
                jQuery('#wpcgai_load_plugin_settings').removeAttr('disabled');
                jQuery('#wpcgai_load_plugin_settings .spinner').remove();
                e.stopPropagation();
            });

            jQuery("#wpcgai_add_new_heading").on("click", function(e)
            {
                if(jQuery('#myModal .wpcgai_menu_editor li').length >= 10){
                    alert('Limited 10 headings')
                }
                else{
                    var randomnum = Math.floor((Math.random() * 100000) + 1);

                    var itemTemplate = "<li><div>";

                    itemTemplate += "<input type='text' id='text' value='' placeholder='Type heading text...' style='width: 90%;'/>";

                    itemTemplate += "<span class='wpcgai_sort_heading'><i class='fa fa-bars'></i></span>";

                    itemTemplate += "<span id='wpcgai_remove_heading'><i class='fa fa-trash-o'></i></span>";

                    itemTemplate += "<div style='display: none;'><span id='identifier'>" + randomnum + "</span>";
                    itemTemplate += "</div>";
                    itemTemplate += "</div></li>";
                    jQuery(".wpcgai_menu_editor").append(itemTemplate);
                }
            });

            jQuery(document).ready(function ()
            {
                var menuHolder = jQuery('.wpcgai_menu_editor');
                menuHolder.sortable({
                    handle: 'div',
                    items: 'li',
                    toleranceElement: '> div',
                    maxLevels: 2,
                    isTree: true,
                    tolerance: 'pointer'
                });

                jQuery("body").on('click', '#wpcgai_remove_heading', function ()
                {
                    var p = jQuery(this).parent().parent();
                    jQuery(p).remove();
                });
            });
        </script>


        <?php 
    }

}
add_action( 'add_meta_boxes', [ 'Wp_Ai_Content_Generator_Admin', 'add_wp_ai_metabox' ] );
add_action( 'save_post', [ 'Wp_Ai_Content_Generator_Admin', 'save' ] );