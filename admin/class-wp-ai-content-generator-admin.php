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
        $wpaicgTable = $wpdb->prefix . 'wpaicg';
        $sql = sprintf( 'SELECT `temperature`, `max_tokens`, `top_p`, `best_of`, `frequency_penalty`,  `presence_penalty`, `img_size`,`api_key` FROM ' . $wpaicgTable . ' where name="wpaicg_settings"' );
        $column = $wpdb->get_row( $sql, ARRAY_A );
        $apikey = $column['api_key'];
        $temperature = floatval( $column['temperature'] );
        $max_tokens = intval( $column['max_tokens'] );
        $top_p = floatval( $column['top_p'] );
        $best_of = intval( $column['best_of'] );
        $frequency_penalty = floatval( $column['frequency_penalty'] );
        $presence_penalty = floatval( $column['presence_penalty'] );
        $img_size = $column['img_size'];
        $open_ai = new OpenAi( $apikey );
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
        $wpai_target_url = sanitize_text_field( $_REQUEST["wpai_target_url"] );
        $wpai_anchor_text = sanitize_text_field( $_REQUEST["wpai_anchor_text"] );
        $wpai_cta_pos = sanitize_text_field( $_REQUEST["wpai_cta_pos"] );
        $wpai_target_url_cta = sanitize_text_field( $_REQUEST["wpai_target_url_cta"] );
        $wpai_modify_headings = intval( $_REQUEST["wpai_modify_headings"] );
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
        
        if ( $wpai_writing_style == "descr" ) {
            
            if ( $wpai_language == "en" ) {
                $writing_style = "descriptive";
            } else {
                
                if ( $wpai_language == "de" ) {
                    $writing_style = "beschreibend";
                } else {
                    
                    if ( $wpai_language == "fr" ) {
                        $writing_style = "descriptif";
                    } else {
                        
                        if ( $wpai_language == "es" ) {
                            $writing_style = "descriptivo";
                        } else {
                            
                            if ( $wpai_language == "it" ) {
                                $writing_style = "descrittivo";
                            } else {
                                
                                if ( $wpai_language == "pt" ) {
                                    $writing_style = "descritivo";
                                } else {
                                    
                                    if ( $wpai_language == "nl" ) {
                                        $writing_style = "beschrijvend";
                                    } else {
                                        
                                        if ( $wpai_language == "ru" ) {
                                            $writing_style = "описательный";
                                        } else {
                                            
                                            if ( $wpai_language == "ja" ) {
                                                $writing_style = "記述的";
                                            } else {
                                                
                                                if ( $wpai_language == "ko" ) {
                                                    $writing_style = "기술적인";
                                                } else {
                                                    
                                                    if ( $wpai_language == "zh" ) {
                                                        $writing_style = "描述性";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "ko" ) {
                                                            $writing_style = "기술적인";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "id" ) {
                                                                $writing_style = "deskriptif";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "tr" ) {
                                                                    $writing_style = "tanımlayıcı";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "hi" ) {
                                                                        $writing_style = "वर्णनात्मक";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "pl" ) {
                                                                            $writing_style = "opisowy";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "uk" ) {
                                                                                $writing_style = "описовий";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "ar" ) {
                                                                                    $writing_style = "وصفي";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ro" ) {
                                                                                        $writing_style = "descriptiv";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "hu" ) {
                                                                                            $writing_style = "leírásos";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "cs" ) {
                                                                                                $writing_style = "popisný";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "el" ) {
                                                                                                    $writing_style = "περιγραφικός";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "bg" ) {
                                                                                                        $writing_style = "описателен";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "sv" ) {
                                                                                                            $writing_style = "beskrivande";
                                                                                                        } else {
                                                                                                            $writing_style = "descriptive";
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    }
                
                }
            
            }
        
        } else {
            
            if ( $wpai_writing_style == "creat" ) {
                
                if ( $wpai_language == "en" ) {
                    $writing_style = "creative";
                } else {
                    
                    if ( $wpai_language == "de" ) {
                        $writing_style = "kreativ";
                    } else {
                        
                        if ( $wpai_language == "fr" ) {
                            $writing_style = "créatif";
                        } else {
                            
                            if ( $wpai_language == "es" ) {
                                $writing_style = "creativo";
                            } else {
                                
                                if ( $wpai_language == "it" ) {
                                    $writing_style = "creativo";
                                } else {
                                    
                                    if ( $wpai_language == "pt" ) {
                                        $writing_style = "criativo";
                                    } else {
                                        
                                        if ( $wpai_language == "nl" ) {
                                            $writing_style = "creatief";
                                        } else {
                                            
                                            if ( $wpai_language == "ru" ) {
                                                $writing_style = "творческий";
                                            } else {
                                                
                                                if ( $wpai_language == "ja" ) {
                                                    $writing_style = "クリエイティブ";
                                                } else {
                                                    
                                                    if ( $wpai_language == "ko" ) {
                                                        $writing_style = "창의적인";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "zh" ) {
                                                            $writing_style = "创造性";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "ko" ) {
                                                                $writing_style = "창의적인";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "id" ) {
                                                                    $writing_style = "kreatif";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "tr" ) {
                                                                        $writing_style = "yaratıcı";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "hi" ) {
                                                                            $writing_style = "रचनात्मक";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "pl" ) {
                                                                                $writing_style = "twórczy";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "uk" ) {
                                                                                    $writing_style = "творчий";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ar" ) {
                                                                                        $writing_style = "إبداعي";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ro" ) {
                                                                                            $writing_style = "creativ";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "hu" ) {
                                                                                                $writing_style = "kreatív";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "cs" ) {
                                                                                                    $writing_style = "tvůrčí";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "el" ) {
                                                                                                        $writing_style = "δημιουργικός";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "bg" ) {
                                                                                                            $writing_style = "творчески";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "sv" ) {
                                                                                                                $writing_style = "kreativ";
                                                                                                            } else {
                                                                                                                $writing_style = "creative";
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    }
                
                }
            
            } else {
                
                if ( $wpai_writing_style == "narra" ) {
                    
                    if ( $wpai_language == "en" ) {
                        $writing_style = "narrative";
                    } else {
                        
                        if ( $wpai_language == "de" ) {
                            $writing_style = "narrativ";
                        } else {
                            
                            if ( $wpai_language == "fr" ) {
                                $writing_style = "narratif";
                            } else {
                                
                                if ( $wpai_language == "es" ) {
                                    $writing_style = "narrativo";
                                } else {
                                    
                                    if ( $wpai_language == "it" ) {
                                        $writing_style = "narrativo";
                                    } else {
                                        
                                        if ( $wpai_language == "pt" ) {
                                            $writing_style = "narrativo";
                                        } else {
                                            
                                            if ( $wpai_language == "nl" ) {
                                                $writing_style = "narratief";
                                            } else {
                                                
                                                if ( $wpai_language == "ru" ) {
                                                    $writing_style = "рассказ";
                                                } else {
                                                    
                                                    if ( $wpai_language == "ja" ) {
                                                        $writing_style = "物語";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "ko" ) {
                                                            $writing_style = "이야기";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "zh" ) {
                                                                $writing_style = "叙事";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "ko" ) {
                                                                    $writing_style = "이야기";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "id" ) {
                                                                        $writing_style = "narratif";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "tr" ) {
                                                                            $writing_style = "anlatıcı";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "hi" ) {
                                                                                $writing_style = "कथा";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "pl" ) {
                                                                                    $writing_style = "opowiadanie";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "uk" ) {
                                                                                        $writing_style = "розповідь";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ar" ) {
                                                                                            $writing_style = "قصة";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ro" ) {
                                                                                                $writing_style = "narrativ";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "hu" ) {
                                                                                                    $writing_style = "narratív";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "cs" ) {
                                                                                                        $writing_style = "příběh";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "el" ) {
                                                                                                            $writing_style = "περιγραφικός";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "bg" ) {
                                                                                                                $writing_style = "рассказ";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "sv" ) {
                                                                                                                    $writing_style = "narrativ";
                                                                                                                } else {
                                                                                                                    $writing_style = "narrative";
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    }
                
                } else {
                    
                    if ( $wpai_writing_style == "persu" ) {
                        
                        if ( $wpai_language == "en" ) {
                            $writing_style = "persuasive";
                        } else {
                            
                            if ( $wpai_language == "de" ) {
                                $writing_style = "überzeugend";
                            } else {
                                
                                if ( $wpai_language == "fr" ) {
                                    $writing_style = "persuasif";
                                } else {
                                    
                                    if ( $wpai_language == "es" ) {
                                        $writing_style = "persuasivo";
                                    } else {
                                        
                                        if ( $wpai_language == "it" ) {
                                            $writing_style = "persuasivo";
                                        } else {
                                            
                                            if ( $wpai_language == "pt" ) {
                                                $writing_style = "persuasivo";
                                            } else {
                                                
                                                if ( $wpai_language == "nl" ) {
                                                    $writing_style = "overtuigend";
                                                } else {
                                                    
                                                    if ( $wpai_language == "ru" ) {
                                                        $writing_style = "убеждение";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "ja" ) {
                                                            $writing_style = "説得力のある";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "ko" ) {
                                                                $writing_style = "설득력 있는";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "zh" ) {
                                                                    $writing_style = "说服力";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "ko" ) {
                                                                        $writing_style = "설득력 있는";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "id" ) {
                                                                            $writing_style = "persuasif";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "tr" ) {
                                                                                $writing_style = "ikna edici";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "hi" ) {
                                                                                    $writing_style = "प्रेरक";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "pl" ) {
                                                                                        $writing_style = "przekonywujący";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "uk" ) {
                                                                                            $writing_style = "переконливий";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ar" ) {
                                                                                                $writing_style = "مقنع";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ro" ) {
                                                                                                    $writing_style = "persuasiv";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "hu" ) {
                                                                                                        $writing_style = "persuasív";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "cs" ) {
                                                                                                            $writing_style = "přesvědčivý";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "el" ) {
                                                                                                                $writing_style = "περιεκτικός";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "bg" ) {
                                                                                                                    $writing_style = "привличащ";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "sv" ) {
                                                                                                                        $writing_style = "persuasiv";
                                                                                                                    } else {
                                                                                                                        $writing_style = "persuasive";
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    } else {
                        
                        if ( $wpai_writing_style == "expos" ) {
                            
                            if ( $wpai_language == "en" ) {
                                $writing_style = "expository";
                            } else {
                                
                                if ( $wpai_language == "de" ) {
                                    $writing_style = "erklärend";
                                } else {
                                    
                                    if ( $wpai_language == "fr" ) {
                                        $writing_style = "exposé";
                                    } else {
                                        
                                        if ( $wpai_language == "es" ) {
                                            $writing_style = "expositivo";
                                        } else {
                                            
                                            if ( $wpai_language == "it" ) {
                                                $writing_style = "espositivo";
                                            } else {
                                                
                                                if ( $wpai_language == "pt" ) {
                                                    $writing_style = "expositivo";
                                                } else {
                                                    
                                                    if ( $wpai_language == "nl" ) {
                                                        $writing_style = "expositief";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "ru" ) {
                                                            $writing_style = "описательный";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "ja" ) {
                                                                $writing_style = "説明的";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "ko" ) {
                                                                    $writing_style = "설명적인";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "zh" ) {
                                                                        $writing_style = "说明性";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "ko" ) {
                                                                            $writing_style = "설명적인";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "id" ) {
                                                                                $writing_style = "eksposisi";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "tr" ) {
                                                                                    $writing_style = "açıklayıcı";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "hi" ) {
                                                                                        $writing_style = "व्याख्यात्मक";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "pl" ) {
                                                                                            $writing_style = "wyjaśniający";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "uk" ) {
                                                                                                $writing_style = "описовий";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ar" ) {
                                                                                                    $writing_style = "وصفي";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ro" ) {
                                                                                                        $writing_style = "expozitiv";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "hu" ) {
                                                                                                            $writing_style = "előadó";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "cs" ) {
                                                                                                                $writing_style = "vysvětlující";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "el" ) {
                                                                                                                    $writing_style = "εξηγητικός";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "bg" ) {
                                                                                                                        $writing_style = "обяснителен";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "sv" ) {
                                                                                                                            $writing_style = "expositorisk";
                                                                                                                        } else {
                                                                                                                            $writing_style = "expository";
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        } else {
                            
                            if ( $wpai_writing_style == "infor" ) {
                                
                                if ( $wpai_language == "en" ) {
                                    $writing_style = "informative";
                                } else {
                                    
                                    if ( $wpai_language == "de" ) {
                                        $writing_style = "informierend";
                                    } else {
                                        
                                        if ( $wpai_language == "fr" ) {
                                            $writing_style = "informatif";
                                        } else {
                                            
                                            if ( $wpai_language == "es" ) {
                                                $writing_style = "informativo";
                                            } else {
                                                
                                                if ( $wpai_language == "it" ) {
                                                    $writing_style = "informativo";
                                                } else {
                                                    
                                                    if ( $wpai_language == "pt" ) {
                                                        $writing_style = "informativo";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "nl" ) {
                                                            $writing_style = "informatief";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "ru" ) {
                                                                $writing_style = "информативный";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "ja" ) {
                                                                    $writing_style = "情報";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "ko" ) {
                                                                        $writing_style = "정보";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "zh" ) {
                                                                            $writing_style = "信息";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "ko" ) {
                                                                                $writing_style = "정보";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "id" ) {
                                                                                    $writing_style = "informasi";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "tr" ) {
                                                                                        $writing_style = "bilgilendirici";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "hi" ) {
                                                                                            $writing_style = "सूचनात्मक";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "pl" ) {
                                                                                                $writing_style = "informacyjny";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "uk" ) {
                                                                                                    $writing_style = "інформативний";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ar" ) {
                                                                                                        $writing_style = "معلوماتي";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ro" ) {
                                                                                                            $writing_style = "informativ";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "hu" ) {
                                                                                                                $writing_style = "informáló";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "cs" ) {
                                                                                                                    $writing_style = "informační";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "el" ) {
                                                                                                                        $writing_style = "πληροφοριακός";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "bg" ) {
                                                                                                                            $writing_style = "информативен";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "sv" ) {
                                                                                                                                $writing_style = "informativ";
                                                                                                                            } else {
                                                                                                                                $writing_style = "informative";
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                                
                                // add reflective
                            } else {
                                
                                if ( $wpai_writing_style == "refle" ) {
                                    
                                    if ( $wpai_language == "en" ) {
                                        $writing_style = "reflective";
                                    } else {
                                        
                                        if ( $wpai_language == "de" ) {
                                            $writing_style = "reflektierend";
                                        } else {
                                            
                                            if ( $wpai_language == "fr" ) {
                                                $writing_style = "réfléchi";
                                            } else {
                                                
                                                if ( $wpai_language == "es" ) {
                                                    $writing_style = "reflexivo";
                                                } else {
                                                    
                                                    if ( $wpai_language == "it" ) {
                                                        $writing_style = "reflessivo";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "pt" ) {
                                                            $writing_style = "reflexivo";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "nl" ) {
                                                                $writing_style = "reflectief";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "ru" ) {
                                                                    $writing_style = "рефлексивный";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "ja" ) {
                                                                        $writing_style = "反射的";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "ko" ) {
                                                                            $writing_style = "반사적인";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "zh" ) {
                                                                                $writing_style = "反射的";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "ko" ) {
                                                                                    $writing_style = "반사적인";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "id" ) {
                                                                                        $writing_style = "reflektif";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "tr" ) {
                                                                                            $writing_style = "yansıtıcı";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "hi" ) {
                                                                                                $writing_style = "चिंतनशील";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "pl" ) {
                                                                                                    $writing_style = "refleksyjny";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "uk" ) {
                                                                                                        $writing_style = "рефлексивний";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ar" ) {
                                                                                                            $writing_style = "مرئي";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "ro" ) {
                                                                                                                $writing_style = "reflectiv";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "hu" ) {
                                                                                                                    $writing_style = "visszatükröző";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "cs" ) {
                                                                                                                        $writing_style = "reflexní";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "el" ) {
                                                                                                                            $writing_style = "αναστρεφτικός";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "bg" ) {
                                                                                                                                $writing_style = "рефлексивен";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "sv" ) {
                                                                                                                                    $writing_style = "reflekterande";
                                                                                                                                } else {
                                                                                                                                    $writing_style = "reflective";
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                    
                                    // add argumentative
                                } else {
                                    
                                    if ( $wpai_writing_style == "argum" ) {
                                        
                                        if ( $wpai_language == "en" ) {
                                            $writing_style = "argumentative";
                                        } else {
                                            
                                            if ( $wpai_language == "de" ) {
                                                $writing_style = "argumentativ";
                                            } else {
                                                
                                                if ( $wpai_language == "fr" ) {
                                                    $writing_style = "argumentatif";
                                                } else {
                                                    
                                                    if ( $wpai_language == "es" ) {
                                                        $writing_style = "argumentativo";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "it" ) {
                                                            $writing_style = "argomentativo";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "pt" ) {
                                                                $writing_style = "argumentativo";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "nl" ) {
                                                                    $writing_style = "argumentatief";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "ru" ) {
                                                                        $writing_style = "аргументативный";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "ja" ) {
                                                                            $writing_style = "論争的";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "ko" ) {
                                                                                $writing_style = "논쟁적인";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "zh" ) {
                                                                                    $writing_style = "争论的";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ko" ) {
                                                                                        $writing_style = "논쟁적인";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "id" ) {
                                                                                            $writing_style = "argumentatif";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "tr" ) {
                                                                                                $writing_style = "tartışmalı";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "hi" ) {
                                                                                                    $writing_style = "विवादात्मक";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "pl" ) {
                                                                                                        $writing_style = "argumentacyjny";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "uk" ) {
                                                                                                            $writing_style = "аргументативний";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "ar" ) {
                                                                                                                $writing_style = "مناقشة";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "ro" ) {
                                                                                                                    $writing_style = "argumentativ";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "hu" ) {
                                                                                                                        $writing_style = "vitatható";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "cs" ) {
                                                                                                                            $writing_style = "argumentativní";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "el" ) {
                                                                                                                                $writing_style = "αργυρολογικός";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "bg" ) {
                                                                                                                                    $writing_style = "аргументативен";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "sv" ) {
                                                                                                                                        $writing_style = "argumentativ";
                                                                                                                                    } else {
                                                                                                                                        $writing_style = "argumentative";
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    } else {
                                        
                                        if ( $wpai_writing_style == "analy" ) {
                                            
                                            if ( $wpai_language == "en" ) {
                                                $writing_style = "analytical";
                                            } else {
                                                
                                                if ( $wpai_language == "de" ) {
                                                    $writing_style = "analytisch";
                                                } else {
                                                    
                                                    if ( $wpai_language == "fr" ) {
                                                        $writing_style = "analytique";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "es" ) {
                                                            $writing_style = "analítico";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "it" ) {
                                                                $writing_style = "analitico";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "pt" ) {
                                                                    $writing_style = "analítico";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "nl" ) {
                                                                        $writing_style = "analytisch";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "ru" ) {
                                                                            $writing_style = "аналитический";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "ja" ) {
                                                                                $writing_style = "分析的";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "ko" ) {
                                                                                    $writing_style = "분석적인";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "zh" ) {
                                                                                        $writing_style = "分析的";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ko" ) {
                                                                                            $writing_style = "분석적인";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "id" ) {
                                                                                                $writing_style = "analitis";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "tr" ) {
                                                                                                    $writing_style = "analitik";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "hi" ) {
                                                                                                        $writing_style = "विश्लेषणीय";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "pl" ) {
                                                                                                            $writing_style = "analizujący";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "uk" ) {
                                                                                                                $writing_style = "аналітичний";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "ar" ) {
                                                                                                                    $writing_style = "تحليلي";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "ro" ) {
                                                                                                                        $writing_style = "analitic";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "hu" ) {
                                                                                                                            $writing_style = "elemző";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "cs" ) {
                                                                                                                                $writing_style = "analytický";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "el" ) {
                                                                                                                                    $writing_style = "αναλυτικός";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "bg" ) {
                                                                                                                                        $writing_style = "аналитичен";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "sv" ) {
                                                                                                                                            $writing_style = "analytisk";
                                                                                                                                        } else {
                                                                                                                                            $writing_style = "analytical";
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        } else {
                                            
                                            if ( $wpai_writing_style == "criti" ) {
                                                
                                                if ( $wpai_language == "en" ) {
                                                    $writing_style = "critical";
                                                } else {
                                                    
                                                    if ( $wpai_language == "de" ) {
                                                        $writing_style = "kritisch";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "fr" ) {
                                                            $writing_style = "critique";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "es" ) {
                                                                $writing_style = "crítico";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "it" ) {
                                                                    $writing_style = "critico";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "pt" ) {
                                                                        $writing_style = "crítico";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "nl" ) {
                                                                            $writing_style = "kritisch";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "ru" ) {
                                                                                $writing_style = "критический";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "ja" ) {
                                                                                    $writing_style = "批判的";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ko" ) {
                                                                                        $writing_style = "비판적인";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "zh" ) {
                                                                                            $writing_style = "批判的";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ko" ) {
                                                                                                $writing_style = "비판적인";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "id" ) {
                                                                                                    $writing_style = "kritikal";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "tr" ) {
                                                                                                        $writing_style = "eleştirel";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "hi" ) {
                                                                                                            $writing_style = "नाजुक";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "pl" ) {
                                                                                                                $writing_style = "krytyczny";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "uk" ) {
                                                                                                                    $writing_style = "критичний";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "ar" ) {
                                                                                                                        $writing_style = "حريص";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "ro" ) {
                                                                                                                            $writing_style = "critic";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "hu" ) {
                                                                                                                                $writing_style = "kritikus";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "cs" ) {
                                                                                                                                    $writing_style = "kritický";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "el" ) {
                                                                                                                                        $writing_style = "κριτικός";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "bg" ) {
                                                                                                                                            $writing_style = "критичен";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "sv" ) {
                                                                                                                                                $writing_style = "kritisk";
                                                                                                                                            } else {
                                                                                                                                                $writing_style = "critical";
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            } else {
                                                
                                                if ( $wpai_writing_style == "evalu" ) {
                                                    
                                                    if ( $wpai_language == "en" ) {
                                                        $writing_style = "evaluative";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "de" ) {
                                                            $writing_style = "evaluierend";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "fr" ) {
                                                                $writing_style = "évaluatif";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "es" ) {
                                                                    $writing_style = "evaluativo";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "it" ) {
                                                                        $writing_style = "valutativo";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "pt" ) {
                                                                            $writing_style = "avaliativo";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "nl" ) {
                                                                                $writing_style = "evaluerend";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "ru" ) {
                                                                                    $writing_style = "оценочный";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ja" ) {
                                                                                        $writing_style = "評価的";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ko" ) {
                                                                                            $writing_style = "평가적인";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "zh" ) {
                                                                                                $writing_style = "评价的";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ko" ) {
                                                                                                    $writing_style = "평가적인";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "id" ) {
                                                                                                        $writing_style = "evaluatif";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "tr" ) {
                                                                                                            $writing_style = "değerlendirici";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "hi" ) {
                                                                                                                $writing_style = "मूल्यांकन करनेवाला";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "pl" ) {
                                                                                                                    $writing_style = "oceniający";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "uk" ) {
                                                                                                                        $writing_style = "оцінювальний";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "ar" ) {
                                                                                                                            $writing_style = "تقييمي";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "ro" ) {
                                                                                                                                $writing_style = "evaluativ";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "hu" ) {
                                                                                                                                    $writing_style = "értékelő";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "cs" ) {
                                                                                                                                        $writing_style = "posuzující";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "el" ) {
                                                                                                                                            $writing_style = "αξιολογητικός";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "bg" ) {
                                                                                                                                                $writing_style = "оценителен";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "sv" ) {
                                                                                                                                                    $writing_style = "bedömning";
                                                                                                                                                } else {
                                                                                                                                                    $writing_style = "evaluative";
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                } else {
                                                    
                                                    if ( $wpai_writing_style == "journ" ) {
                                                        
                                                        if ( $wpai_language == "en" ) {
                                                            $writing_style = "journalistic";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "de" ) {
                                                                $writing_style = "journalistisch";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "fr" ) {
                                                                    $writing_style = "journalistique";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "es" ) {
                                                                        $writing_style = "periodístico";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "it" ) {
                                                                            $writing_style = "giornalistico";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "pt" ) {
                                                                                $writing_style = "jornalístico";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "nl" ) {
                                                                                    $writing_style = "journalistiek";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ru" ) {
                                                                                        $writing_style = "журналистский";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ja" ) {
                                                                                            $writing_style = "ジャーナリスト";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ko" ) {
                                                                                                $writing_style = "저널리스트";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "zh" ) {
                                                                                                    $writing_style = "记者";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ko" ) {
                                                                                                        $writing_style = "저널리스트";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "id" ) {
                                                                                                            $writing_style = "jurnalistik";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "tr" ) {
                                                                                                                $writing_style = "gazeteci";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "hi" ) {
                                                                                                                    $writing_style = "पत्रकारी";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "pl" ) {
                                                                                                                        $writing_style = "dziennikarski";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "uk" ) {
                                                                                                                            $writing_style = "журналістський";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "ar" ) {
                                                                                                                                $writing_style = "صحفي";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "ro" ) {
                                                                                                                                    $writing_style = "jurnalistic";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "hu" ) {
                                                                                                                                        $writing_style = "újságírói";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "cs" ) {
                                                                                                                                            $writing_style = "žurnalistický";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "el" ) {
                                                                                                                                                $writing_style = "Επαγγελματικός";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "bg" ) {
                                                                                                                                                    $writing_style = "журналистически";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "sv" ) {
                                                                                                                                                        $writing_style = "journalistisk";
                                                                                                                                                    } else {
                                                                                                                                                        $writing_style = "journalistic";
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    } else {
                                                        
                                                        if ( $wpai_writing_style == "techn" ) {
                                                            
                                                            if ( $wpai_language == "en" ) {
                                                                $writing_style = "technical";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "de" ) {
                                                                    $writing_style = "technisch";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "fr" ) {
                                                                        $writing_style = "technique";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "es" ) {
                                                                            $writing_style = "técnico";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "it" ) {
                                                                                $writing_style = "tecnico";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "pt" ) {
                                                                                    $writing_style = "técnico";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "nl" ) {
                                                                                        $writing_style = "technisch";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ru" ) {
                                                                                            $writing_style = "технический";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ja" ) {
                                                                                                $writing_style = "技術的";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ko" ) {
                                                                                                    $writing_style = "기술적인";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "zh" ) {
                                                                                                        $writing_style = "技术的";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ko" ) {
                                                                                                            $writing_style = "기술적인";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "id" ) {
                                                                                                                $writing_style = "teknis";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "tr" ) {
                                                                                                                    $writing_style = "teknik";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "hi" ) {
                                                                                                                        $writing_style = "तकनीकी";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "pl" ) {
                                                                                                                            $writing_style = "techniczny";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "uk" ) {
                                                                                                                                $writing_style = "технічний";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "ar" ) {
                                                                                                                                    $writing_style = "فني";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "ro" ) {
                                                                                                                                        $writing_style = "tehnica";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "hu" ) {
                                                                                                                                            $writing_style = "technikai";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "cs" ) {
                                                                                                                                                $writing_style = "technický";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "el" ) {
                                                                                                                                                    $writing_style = "τεχνικός";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "bg" ) {
                                                                                                                                                        $writing_style = "технически";
                                                                                                                                                    } else {
                                                                                                                                                        
                                                                                                                                                        if ( $wpai_language == "sv" ) {
                                                                                                                                                            $writing_style = "teknisk";
                                                                                                                                                        } else {
                                                                                                                                                            $writing_style = "technical";
                                                                                                                                                        }
                                                                                                                                                    
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        } else {
                                                            
                                                            if ( $wpai_writing_style == "repor" ) {
                                                                
                                                                if ( $wpai_language == "en" ) {
                                                                    $writing_style = "report";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "de" ) {
                                                                        $writing_style = "Bericht";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "fr" ) {
                                                                            $writing_style = "rapport";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "es" ) {
                                                                                $writing_style = "informe";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "it" ) {
                                                                                    $writing_style = "rapporto";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "pt" ) {
                                                                                        $writing_style = "relatório";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "nl" ) {
                                                                                            $writing_style = "verslag";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ru" ) {
                                                                                                $writing_style = "отчет";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ja" ) {
                                                                                                    $writing_style = "報告";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ko" ) {
                                                                                                        $writing_style = "보고서";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "zh" ) {
                                                                                                            $writing_style = "报告";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "ko" ) {
                                                                                                                $writing_style = "보고서";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "id" ) {
                                                                                                                    $writing_style = "laporan";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "tr" ) {
                                                                                                                        $writing_style = "rapor";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "hi" ) {
                                                                                                                            $writing_style = "रिपोर्ट";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "pl" ) {
                                                                                                                                $writing_style = "raport";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "uk" ) {
                                                                                                                                    $writing_style = "звіт";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "ar" ) {
                                                                                                                                        $writing_style = "تقرير";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "ro" ) {
                                                                                                                                            $writing_style = "raport";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "hu" ) {
                                                                                                                                                $writing_style = "jelentés";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "cs" ) {
                                                                                                                                                    $writing_style = "zpráva";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "el" ) {
                                                                                                                                                        $writing_style = "αναφορά";
                                                                                                                                                    } else {
                                                                                                                                                        
                                                                                                                                                        if ( $wpai_language == "bg" ) {
                                                                                                                                                            $writing_style = "доклад";
                                                                                                                                                        } else {
                                                                                                                                                            
                                                                                                                                                            if ( $wpai_language == "sv" ) {
                                                                                                                                                                $writing_style = "rapport";
                                                                                                                                                            } else {
                                                                                                                                                                $writing_style = "report";
                                                                                                                                                            }
                                                                                                                                                        
                                                                                                                                                        }
                                                                                                                                                    
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            } else {
                                                                
                                                                if ( $wpai_writing_style == "resea" ) {
                                                                    
                                                                    if ( $wpai_language == "en" ) {
                                                                        $writing_style = "research";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "de" ) {
                                                                            $writing_style = "Forschung";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "fr" ) {
                                                                                $writing_style = "recherche";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "es" ) {
                                                                                    $writing_style = "investigación";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "it" ) {
                                                                                        $writing_style = "ricerca";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "pt" ) {
                                                                                            $writing_style = "pesquisa";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "nl" ) {
                                                                                                $writing_style = "onderzoek";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ru" ) {
                                                                                                    $writing_style = "исследование";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ja" ) {
                                                                                                        $writing_style = "研究";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ko" ) {
                                                                                                            $writing_style = "연구";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "zh" ) {
                                                                                                                $writing_style = "研究";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "ko" ) {
                                                                                                                    $writing_style = "연구";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "id" ) {
                                                                                                                        $writing_style = "penelitian";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "tr" ) {
                                                                                                                            $writing_style = "araştırma";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "hi" ) {
                                                                                                                                $writing_style = "अनुसंधान";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "pl" ) {
                                                                                                                                    $writing_style = "badania";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "uk" ) {
                                                                                                                                        $writing_style = "дослідження";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "ar" ) {
                                                                                                                                            $writing_style = "بحث";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "ro" ) {
                                                                                                                                                $writing_style = "cercetare";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "hu" ) {
                                                                                                                                                    $writing_style = "kutatás";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "cs" ) {
                                                                                                                                                        $writing_style = "výzkum";
                                                                                                                                                    } else {
                                                                                                                                                        
                                                                                                                                                        if ( $wpai_language == "el" ) {
                                                                                                                                                            $writing_style = "ερευνα";
                                                                                                                                                        } else {
                                                                                                                                                            
                                                                                                                                                            if ( $wpai_language == "bg" ) {
                                                                                                                                                                $writing_style = "изследване";
                                                                                                                                                            } else {
                                                                                                                                                                
                                                                                                                                                                if ( $wpai_language == "sv" ) {
                                                                                                                                                                    $writing_style = "forskning";
                                                                                                                                                                } else {
                                                                                                                                                                    $writing_style = "research";
                                                                                                                                                                }
                                                                                                                                                            
                                                                                                                                                            }
                                                                                                                                                        
                                                                                                                                                        }
                                                                                                                                                    
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                } else {
                                                                    
                                                                    if ( $wpai_writing_style == "simpl" ) {
                                                                        
                                                                        if ( $wpai_language == "en" ) {
                                                                            $writing_style = "simple";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "de" ) {
                                                                                $writing_style = "einfach";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "fr" ) {
                                                                                    $writing_style = "simple";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "es" ) {
                                                                                        $writing_style = "simple";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "it" ) {
                                                                                            $writing_style = "semplice";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "pt" ) {
                                                                                                $writing_style = "simples";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "nl" ) {
                                                                                                    $writing_style = "eenvoudig";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ru" ) {
                                                                                                        $writing_style = "простой";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ja" ) {
                                                                                                            $writing_style = "シンプル";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "ko" ) {
                                                                                                                $writing_style = "단순한";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "zh" ) {
                                                                                                                    $writing_style = "简单";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "ko" ) {
                                                                                                                        $writing_style = "단순한";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "id" ) {
                                                                                                                            $writing_style = "sederhana";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "tr" ) {
                                                                                                                                $writing_style = "basit";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "hi" ) {
                                                                                                                                    $writing_style = "सरल";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "pl" ) {
                                                                                                                                        $writing_style = "prosty";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "uk" ) {
                                                                                                                                            $writing_style = "простий";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "ar" ) {
                                                                                                                                                $writing_style = "بسيط";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "ro" ) {
                                                                                                                                                    $writing_style = "simplu";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "hu" ) {
                                                                                                                                                        $writing_style = "egyszerű";
                                                                                                                                                    } else {
                                                                                                                                                        
                                                                                                                                                        if ( $wpai_language == "cs" ) {
                                                                                                                                                            $writing_style = "jednoduchý";
                                                                                                                                                        } else {
                                                                                                                                                            
                                                                                                                                                            if ( $wpai_language == "el" ) {
                                                                                                                                                                $writing_style = "απλός";
                                                                                                                                                            } else {
                                                                                                                                                                
                                                                                                                                                                if ( $wpai_language == "bg" ) {
                                                                                                                                                                    $writing_style = "прост";
                                                                                                                                                                } else {
                                                                                                                                                                    
                                                                                                                                                                    if ( $wpai_language == "sv" ) {
                                                                                                                                                                        $writing_style = "enkel";
                                                                                                                                                                    } else {
                                                                                                                                                                        $writing_style = "simple";
                                                                                                                                                                    }
                                                                                                                                                                
                                                                                                                                                                }
                                                                                                                                                            
                                                                                                                                                            }
                                                                                                                                                        
                                                                                                                                                        }
                                                                                                                                                    
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    } else {
                                                                        // informative
                                                                        
                                                                        if ( $wpai_language == "en" ) {
                                                                            $writing_style = "informative";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "de" ) {
                                                                                $writing_style = "informierend";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "fr" ) {
                                                                                    $writing_style = "informatif";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "es" ) {
                                                                                        $writing_style = "informativo";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "it" ) {
                                                                                            $writing_style = "informativo";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "pt" ) {
                                                                                                $writing_style = "informativo";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "nl" ) {
                                                                                                    $writing_style = "informatief";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ru" ) {
                                                                                                        $writing_style = "информативный";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ja" ) {
                                                                                                            $writing_style = "情報";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "ko" ) {
                                                                                                                $writing_style = "정보";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "zh" ) {
                                                                                                                    $writing_style = "信息";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "ko" ) {
                                                                                                                        $writing_style = "정보";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "id" ) {
                                                                                                                            $writing_style = "informasi";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "tr" ) {
                                                                                                                                $writing_style = "bilgilendirici";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "hi" ) {
                                                                                                                                    $writing_style = "सूचनात्मक";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "pl" ) {
                                                                                                                                        $writing_style = "informacyjny";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "uk" ) {
                                                                                                                                            $writing_style = "інформативний";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "ar" ) {
                                                                                                                                                $writing_style = "معلوماتي";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "ro" ) {
                                                                                                                                                    $writing_style = "informativ";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "hu" ) {
                                                                                                                                                        $writing_style = "információs";
                                                                                                                                                    } else {
                                                                                                                                                        
                                                                                                                                                        if ( $wpai_language == "cs" ) {
                                                                                                                                                            $writing_style = "informační";
                                                                                                                                                        } else {
                                                                                                                                                            
                                                                                                                                                            if ( $wpai_language == "el" ) {
                                                                                                                                                                $writing_style = "πληροφοριακός";
                                                                                                                                                            } else {
                                                                                                                                                                
                                                                                                                                                                if ( $wpai_language == "bg" ) {
                                                                                                                                                                    $writing_style = "информативен";
                                                                                                                                                                } else {
                                                                                                                                                                    
                                                                                                                                                                    if ( $wpai_language == "sv" ) {
                                                                                                                                                                        $writing_style = "informativ";
                                                                                                                                                                    } else {
                                                                                                                                                                        $writing_style = "informative";
                                                                                                                                                                    }
                                                                                                                                                                
                                                                                                                                                                }
                                                                                                                                                            
                                                                                                                                                            }
                                                                                                                                                        
                                                                                                                                                        }
                                                                                                                                                    
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    }
                
                }
            
            }
        
        }
        
        // Optimistic, Worried, Curious, Surprised, Encouraging, Disappointed
        
        if ( $wpai_writing_tone == "asser" ) {
            
            if ( $wpai_language == "en" ) {
                $tone_text = "Writing tone: assertive";
            } else {
                
                if ( $wpai_language == "es" ) {
                    $tone_text = "Tono de escritura: asertivo";
                } else {
                    
                    if ( $wpai_language == "fr" ) {
                        $tone_text = "Ton d'écriture: assertif";
                    } else {
                        
                        if ( $wpai_language == "de" ) {
                            $tone_text = "Schreibton: durchsetzungsfähig";
                        } else {
                            
                            if ( $wpai_language == "it" ) {
                                $tone_text = "Tono di scrittura: assertivo";
                            } else {
                                
                                if ( $wpai_language == "pt" ) {
                                    $tone_text = "Tom de escrita: assertivo";
                                } else {
                                    
                                    if ( $wpai_language == "nl" ) {
                                        $tone_text = "Schrijftoon: assertief";
                                    } else {
                                        
                                        if ( $wpai_language == "ru" ) {
                                            $tone_text = "Тональность текста: утвердительная";
                                        } else {
                                            
                                            if ( $wpai_language == "ja" ) {
                                                $tone_text = "文章の雰囲気: 自信を持って";
                                            } else {
                                                
                                                if ( $wpai_language == "zh" ) {
                                                    $tone_text = "写作氛围: 自信";
                                                } else {
                                                    
                                                    if ( $wpai_language == "ko" ) {
                                                        $tone_text = "글의 분위기: 자신감";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "id" ) {
                                                            $tone_text = "Tingkah laku menulis: asertif";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "tr" ) {
                                                                $tone_text = "Yazım tonu: iddialı";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "hi" ) {
                                                                    $tone_text = "लेखन स्वर: मुखर";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "pl" ) {
                                                                        $tone_text = "Ton pisania: asertywny";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "uk" ) {
                                                                            $tone_text = "Тон письма: напористий";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "ar" ) {
                                                                                $tone_text = "نغمة الكتابة: حازمة";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "ro" ) {
                                                                                    $tone_text = "Tonalitatea scrisului: asertiv";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "hu" ) {
                                                                                        $tone_text = "Írás hangulata: határozott";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "cs" ) {
                                                                                            $tone_text = "Tón psaní: asertivní";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "el" ) {
                                                                                                $tone_text = "Τόνος συγγραφής: αποφασιστικός";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "bg" ) {
                                                                                                    $tone_text = "Тон на писане: асертивен";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "sv" ) {
                                                                                                        $tone_text = "Skrivton: bestämd";
                                                                                                    } else {
                                                                                                        $tone_text = "Writing tone: assertive";
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    }
                
                }
            
            }
        
        } else {
            
            if ( $wpai_writing_tone == "cheer" ) {
                
                if ( $wpai_language == "en" ) {
                    $tone_text = "Writing tone: cheerful";
                } else {
                    
                    if ( $wpai_language == "es" ) {
                        $tone_text = "Tono de escritura: alegre";
                    } else {
                        
                        if ( $wpai_language == "fr" ) {
                            $tone_text = "Ton d'écriture: joyeux";
                        } else {
                            
                            if ( $wpai_language == "de" ) {
                                $tone_text = "Schreibton: fröhlich";
                            } else {
                                
                                if ( $wpai_language == "it" ) {
                                    $tone_text = "Tono di scrittura: allegro";
                                } else {
                                    
                                    if ( $wpai_language == "pt" ) {
                                        $tone_text = "Tom de escrita: alegre";
                                    } else {
                                        
                                        if ( $wpai_language == "nl" ) {
                                            $tone_text = "Schrijftoon: vrolijk";
                                        } else {
                                            
                                            if ( $wpai_language == "ru" ) {
                                                $tone_text = "Тональность текста: веселая";
                                            } else {
                                                
                                                if ( $wpai_language == "ja" ) {
                                                    $tone_text = "文章の雰囲気: 楽しい";
                                                } else {
                                                    
                                                    if ( $wpai_language == "zh" ) {
                                                        $tone_text = "写作氛围: 欢乐";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "ko" ) {
                                                            $tone_text = "글의 분위기: 기쁨";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "id" ) {
                                                                $tone_text = "Tingkah laku menulis: ceria";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "tr" ) {
                                                                    $tone_text = "Yazım tonu: neşeli";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "hi" ) {
                                                                        $tone_text = "लेखन स्वर: हर्षित";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "pl" ) {
                                                                            $tone_text = "Ton pisania: radosny";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "uk" ) {
                                                                                $tone_text = "Тон письма: веселий";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "ar" ) {
                                                                                    $tone_text = "نغمة الكتابة: مرح";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ro" ) {
                                                                                        $tone_text = "Tonalitatea scrisului: vesel";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "hu" ) {
                                                                                            $tone_text = "Írás hangulata: vidám";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "cs" ) {
                                                                                                $tone_text = "Tón psaní: veselý";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "el" ) {
                                                                                                    $tone_text = "Τόνος συγγραφής: χαρούμενος";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "bg" ) {
                                                                                                        $tone_text = "Тон на писане: весел";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "sv" ) {
                                                                                                            $tone_text = "Skrivton: glad";
                                                                                                        } else {
                                                                                                            $tone_text = "Writing tone: cheerful";
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    }
                
                }
            
            } else {
                
                if ( $wpai_writing_tone == "humor" ) {
                    
                    if ( $wpai_language == "en" ) {
                        $tone_text = "Writing tone: humorous";
                    } else {
                        
                        if ( $wpai_language == "es" ) {
                            $tone_text = "Tono de escritura: humorístico";
                        } else {
                            
                            if ( $wpai_language == "fr" ) {
                                $tone_text = "Ton d'écriture: humoristique";
                            } else {
                                
                                if ( $wpai_language == "de" ) {
                                    $tone_text = "Schreibton: humorvoll";
                                } else {
                                    
                                    if ( $wpai_language == "it" ) {
                                        $tone_text = "Tono di scrittura: umoristico";
                                    } else {
                                        
                                        if ( $wpai_language == "pt" ) {
                                            $tone_text = "Tom de escrita: humorístico";
                                        } else {
                                            
                                            if ( $wpai_language == "nl" ) {
                                                $tone_text = "Schrijftoon: humoristisch";
                                            } else {
                                                
                                                if ( $wpai_language == "ru" ) {
                                                    $tone_text = "Тональность текста: юмористическая";
                                                } else {
                                                    
                                                    if ( $wpai_language == "ja" ) {
                                                        $tone_text = "文章の雰囲気: ユーモア";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "zh" ) {
                                                            $tone_text = "写作氛围: 幽默";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "ko" ) {
                                                                $tone_text = "글의 분위기: 유머";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "id" ) {
                                                                    $tone_text = "Tingkah laku menulis: humoris";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "tr" ) {
                                                                        $tone_text = "Yazım tonu: komik";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "hi" ) {
                                                                            $tone_text = "लेखन स्वर: विनोदी";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "pl" ) {
                                                                                $tone_text = "Ton pisania: humorystyczny";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "uk" ) {
                                                                                    $tone_text = "Тон письма: гумористичний";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ar" ) {
                                                                                        $tone_text = "نغمة الكتابة: روح الدعابة";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ro" ) {
                                                                                            $tone_text = "Tonalitatea scrisului: umoristic";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "hu" ) {
                                                                                                $tone_text = "Írás hangulata: humoros";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "cs" ) {
                                                                                                    $tone_text = "Tón psaní: humoristický";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "el" ) {
                                                                                                        $tone_text = "Τόνος συγγραφής: χιουμοριστικός";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "bg" ) {
                                                                                                            $tone_text = "Тон на писане: хумористичен";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "sv" ) {
                                                                                                                $tone_text = "Skrivton: humoristisk";
                                                                                                            } else {
                                                                                                                $tone_text = "Writing tone: humorous";
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    }
                
                } else {
                    
                    if ( $wpai_writing_tone == "inspi" ) {
                        
                        if ( $wpai_language == "en" ) {
                            $tone_text = "Writing tone: inspirational";
                        } else {
                            
                            if ( $wpai_language == "es" ) {
                                $tone_text = "Tono de escritura: inspirador";
                            } else {
                                
                                if ( $wpai_language == "fr" ) {
                                    $tone_text = "Ton d'écriture: inspirant";
                                } else {
                                    
                                    if ( $wpai_language == "de" ) {
                                        $tone_text = "Schreibton: inspirierend";
                                    } else {
                                        
                                        if ( $wpai_language == "it" ) {
                                            $tone_text = "Tono di scrittura: ispiratore";
                                        } else {
                                            
                                            if ( $wpai_language == "pt" ) {
                                                $tone_text = "Tom de escrita: inspirador";
                                            } else {
                                                
                                                if ( $wpai_language == "nl" ) {
                                                    $tone_text = "Schrijftoon: inspirerend";
                                                } else {
                                                    
                                                    if ( $wpai_language == "ru" ) {
                                                        $tone_text = "Тональность текста: вдохновляющая";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "ja" ) {
                                                            $tone_text = "文章の雰囲気: 活気ある";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "zh" ) {
                                                                $tone_text = "写作氛围: 激励";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "ko" ) {
                                                                    $tone_text = "글의 분위기: 영감";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "id" ) {
                                                                        $tone_text = "Tingkah laku menulis: inspiratif";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "tr" ) {
                                                                            $tone_text = "Yazım tonu: ilham verici";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "hi" ) {
                                                                                $tone_text = "लेखन स्वर: प्रेरणादायक";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "pl" ) {
                                                                                    $tone_text = "Ton pisania: inspirujący";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "uk" ) {
                                                                                        $tone_text = "Тон письма: надихаючий";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ar" ) {
                                                                                            $tone_text = "نغمة الكتابة: ملهمة";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ro" ) {
                                                                                                $tone_text = "Tonalitatea scrisului: inspirator";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "cs" ) {
                                                                                                    $tone_text = "Tón psaní: inspirativní";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "hu" ) {
                                                                                                        $tone_text = "Írás hangulata: inspiráló";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "el" ) {
                                                                                                            $tone_text = "Τόνος συγγραφής: εμπνευστικός";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "bg" ) {
                                                                                                                $tone_text = "Тон на писане: вдъхновяващ";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "sv" ) {
                                                                                                                    $tone_text = "Skrivton: inspirerande";
                                                                                                                } else {
                                                                                                                    $tone_text = "Writing tone: inspirational";
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    } else {
                        
                        if ( $wpai_writing_tone == "sarca" ) {
                            
                            if ( $wpai_language == "en" ) {
                                $tone_text = "Writing tone: sarcastic";
                            } else {
                                
                                if ( $wpai_language == "es" ) {
                                    $tone_text = "Tono de escritura: sarcástico";
                                } else {
                                    
                                    if ( $wpai_language == "fr" ) {
                                        $tone_text = "Ton d'écriture: sarcastique";
                                    } else {
                                        
                                        if ( $wpai_language == "de" ) {
                                            $tone_text = "Schreibton: sarkastisch";
                                        } else {
                                            
                                            if ( $wpai_language == "it" ) {
                                                $tone_text = "Tono di scrittura: sarcastico";
                                            } else {
                                                
                                                if ( $wpai_language == "pt" ) {
                                                    $tone_text = "Tom de escrita: sarcástico";
                                                } else {
                                                    
                                                    if ( $wpai_language == "nl" ) {
                                                        $tone_text = "Schrijftoon: sarcastisch";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "ru" ) {
                                                            $tone_text = "Тональность текста: саркастическая";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "ja" ) {
                                                                $tone_text = "文章の雰囲気: 皮肉";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "zh" ) {
                                                                    $tone_text = "写作氛围: 讽刺";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "ko" ) {
                                                                        $tone_text = "글의 분위기: 비꼬는";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "id" ) {
                                                                            $tone_text = "Tingkah laku menulis: sarkastis";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "tr" ) {
                                                                                $tone_text = "Yazım tonu: sarkastik";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "hi" ) {
                                                                                    $tone_text = "लेखन स्वर: व्यंग्यात्मक";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "pl" ) {
                                                                                        $tone_text = "Ton pisania: sarkastyczny";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "uk" ) {
                                                                                            $tone_text = "Тон письма: саркастичний";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ar" ) {
                                                                                                $tone_text = "نغمة الكتابة: ساخرة";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ro" ) {
                                                                                                    $tone_text = "Tonalitatea scrisului: sarkastic";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "cs" ) {
                                                                                                        $tone_text = "Tón psaní: sarkastický";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "hu" ) {
                                                                                                            $tone_text = "Írás hangulata: szarkasztikus";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "el" ) {
                                                                                                                $tone_text = "Τόνος συγγραφής: σαρκαστικός";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "bg" ) {
                                                                                                                    $tone_text = "Тон на писане: саркастичен";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "sv" ) {
                                                                                                                        $tone_text = "Skrivton: sarkastisk";
                                                                                                                    } else {
                                                                                                                        $tone_text = "Writing tone: sarcastic";
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        } else {
                            
                            if ( $wpai_writing_tone == "informal" ) {
                                
                                if ( $wpai_language == "en" ) {
                                    $tone_text = "Writing tone: informal";
                                } else {
                                    
                                    if ( $wpai_language == "es" ) {
                                        $tone_text = "Tono de escritura: informal";
                                    } else {
                                        
                                        if ( $wpai_language == "fr" ) {
                                            $tone_text = "Ton d'écriture: informel";
                                        } else {
                                            
                                            if ( $wpai_language == "de" ) {
                                                $tone_text = "Schreibton: informell";
                                            } else {
                                                
                                                if ( $wpai_language == "it" ) {
                                                    $tone_text = "Tono di scrittura: informale";
                                                } else {
                                                    
                                                    if ( $wpai_language == "pt" ) {
                                                        $tone_text = "Tom de escrita: informal";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "nl" ) {
                                                            $tone_text = "Schrijftoon: informeel";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "ru" ) {
                                                                $tone_text = "Тональность текста: неформальная";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "ja" ) {
                                                                    $tone_text = "文章の雰囲気: 非公式";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "zh" ) {
                                                                        $tone_text = "写作氛围: 非正式";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "ko" ) {
                                                                            $tone_text = "글의 분위기: 비공식";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "id" ) {
                                                                                $tone_text = "Tingkah laku menulis: tidak resmi";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "tr" ) {
                                                                                    $tone_text = "Yazım tonu: resmi olmayan";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "hi" ) {
                                                                                        $tone_text = "लेखन स्वर: अनौपचारिक";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "pl" ) {
                                                                                            $tone_text = "Ton pisania: nieformalny";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "uk" ) {
                                                                                                $tone_text = "Тон письма: неформальний";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ar" ) {
                                                                                                    $tone_text = "لهجة الكتابة: غير رسمية";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ro" ) {
                                                                                                        $tone_text = "Tonalitatea scrisului: neformal";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "cs" ) {
                                                                                                            $tone_text = "Tón psaní: neformální";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "hu" ) {
                                                                                                                $tone_text = "Írás hangulata: nemformális";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "el" ) {
                                                                                                                    $tone_text = "Τόνος συγγραφής: μη επίσημος";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "bg" ) {
                                                                                                                        $tone_text = "Тон на писане: неформален";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "sv" ) {
                                                                                                                            $tone_text = "Skrivton: informell";
                                                                                                                        } else {
                                                                                                                            $tone_text = "Writing tone: informal";
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            } else {
                                
                                if ( $wpai_writing_tone == "neutr" ) {
                                    
                                    if ( $wpai_language == "en" ) {
                                        $tone_text = "Writing tone: neutral";
                                    } else {
                                        
                                        if ( $wpai_language == "es" ) {
                                            $tone_text = "Tono de escritura: neutral";
                                        } else {
                                            
                                            if ( $wpai_language == "fr" ) {
                                                $tone_text = "Ton d'écriture: neutre";
                                            } else {
                                                
                                                if ( $wpai_language == "de" ) {
                                                    $tone_text = "Schreibton: neutral";
                                                } else {
                                                    
                                                    if ( $wpai_language == "it" ) {
                                                        $tone_text = "Tono di scrittura: neutrale";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "pt" ) {
                                                            $tone_text = "Tom de escrita: neutro";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "nl" ) {
                                                                $tone_text = "Schrijftoon: neutraal";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "ru" ) {
                                                                    $tone_text = "Тональность текста: нейтральная";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "ja" ) {
                                                                        $tone_text = "文章の雰囲気: 中立";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "zh" ) {
                                                                            $tone_text = "写作氛围: 中性";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "ko" ) {
                                                                                $tone_text = "글의 분위기: 중립";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "id" ) {
                                                                                    $tone_text = "Tingkah laku menulis: netral";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "tr" ) {
                                                                                        $tone_text = "Yazım tonu: nötr";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "hi" ) {
                                                                                            $tone_text = "राइटिंग टोन: न्यूट्रल";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "pl" ) {
                                                                                                $tone_text = "Ton pisania: neutralny";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "uk" ) {
                                                                                                    $tone_text = "Тон письма: нейтральний";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ar" ) {
                                                                                                        $tone_text = "نغمة الكتابة: محايدة";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ro" ) {
                                                                                                            $tone_text = "Tonalitatea scrisului: neutru";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "cs" ) {
                                                                                                                $tone_text = "Tón psaní: neutrální";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "hu" ) {
                                                                                                                    $tone_text = "Írás hangulata: semleges";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "el" ) {
                                                                                                                        $tone_text = "Τόνος συγγραφής: ουδέτερος";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "bg" ) {
                                                                                                                            $tone_text = "Тон на писане: нейтрален";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "sv" ) {
                                                                                                                                $tone_text = "Skrivton: neutral";
                                                                                                                            } else {
                                                                                                                                $tone_text = "Writing tone: neutral";
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                } else {
                                    
                                    if ( $wpai_writing_tone == "formal" ) {
                                        
                                        if ( $wpai_language == "en" ) {
                                            $tone_text = "Writing tone: formal";
                                        } else {
                                            
                                            if ( $wpai_language == "es" ) {
                                                $tone_text = "Tono de escritura: formal";
                                            } else {
                                                
                                                if ( $wpai_language == "fr" ) {
                                                    $tone_text = "Ton d'écriture: formel";
                                                } else {
                                                    
                                                    if ( $wpai_language == "de" ) {
                                                        $tone_text = "Schreibton: formell";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "it" ) {
                                                            $tone_text = "Tono di scrittura: formale";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "pt" ) {
                                                                $tone_text = "Tom de escrita: formal";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "nl" ) {
                                                                    $tone_text = "Schrijftoon: formeel";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "ru" ) {
                                                                        $tone_text = "Тональность текста: формальная";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "ja" ) {
                                                                            $tone_text = "文章の雰囲気: 正式";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "zh" ) {
                                                                                $tone_text = "写作氛围: 正式";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "ko" ) {
                                                                                    $tone_text = "글의 분위기: 공식";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "id" ) {
                                                                                        $tone_text = "Tingkah laku menulis: resmi";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "tr" ) {
                                                                                            $tone_text = "Yazım tonu: resmi";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "hi" ) {
                                                                                                $tone_text = "लेखन स्वर: औपचारिक";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "pl" ) {
                                                                                                    $tone_text = "Ton pisania: formalny";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "uk" ) {
                                                                                                        $tone_text = "Тон письма: формальний";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ar" ) {
                                                                                                            $tone_text = "نغمة الكتابة: رسمية";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "ro" ) {
                                                                                                                $tone_text = "Tonalitatea scrisului: formal";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "cs" ) {
                                                                                                                    $tone_text = "Tón psaní: formální";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "hu" ) {
                                                                                                                        $tone_text = "Írás hangulata: hivatalos";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "el" ) {
                                                                                                                            $tone_text = "Τόνος συγγραφής: επίσημος";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "bg" ) {
                                                                                                                                $tone_text = "Тон на писане: формален";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "sv" ) {
                                                                                                                                    $tone_text = "Skrivton: formell";
                                                                                                                                } else {
                                                                                                                                    $tone_text = "Writing tone: formal";
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    } else {
                                        
                                        if ( $wpai_writing_tone == "skept" ) {
                                            
                                            if ( $wpai_language == "en" ) {
                                                $tone_text = "Writing tone: skeptical";
                                            } else {
                                                
                                                if ( $wpai_language == "es" ) {
                                                    $tone_text = "Tono de escritura: escéptico";
                                                } else {
                                                    
                                                    if ( $wpai_language == "fr" ) {
                                                        $tone_text = "Ton d'écriture: sceptique";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "de" ) {
                                                            $tone_text = "Schreibton: skeptisch";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "it" ) {
                                                                $tone_text = "Tono di scrittura: scettico";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "pt" ) {
                                                                    $tone_text = "Tom de escrita: cético";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "nl" ) {
                                                                        $tone_text = "Schrijftoon: sceptisch";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "ru" ) {
                                                                            $tone_text = "Тональность текста: скептическая";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "ja" ) {
                                                                                $tone_text = "文章の雰囲気: 思いやりのない";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "zh" ) {
                                                                                    $tone_text = "写作氛围: 怀疑";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ko" ) {
                                                                                        $tone_text = "글의 분위기: 의심";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "id" ) {
                                                                                            $tone_text = "Tingkah laku menulis: skeptis";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "tr" ) {
                                                                                                $tone_text = "Yazım tonu: şüpheci";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "hi" ) {
                                                                                                    $tone_text = "लेखन स्वर: संदेहवादी";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "pl" ) {
                                                                                                        $tone_text = "Ton pisania: sceptyczny";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "uk" ) {
                                                                                                            $tone_text = "Тон письма: скептичний";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "ar" ) {
                                                                                                                $tone_text = "لهجة الكتابة: متشكك";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "ro" ) {
                                                                                                                    $tone_text = "Tonalitatea scrisului: sceptic";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "cs" ) {
                                                                                                                        $tone_text = "Tón psaní: skeptický";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "hu" ) {
                                                                                                                            $tone_text = "Írás hangulata: kételyes";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "el" ) {
                                                                                                                                $tone_text = "Τόνος συγγραφής: αμφιβαλλόμενος";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "bg" ) {
                                                                                                                                    $tone_text = "Тон на писане: скептичен";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "sv" ) {
                                                                                                                                        $tone_text = "Skrivton: skeptisk";
                                                                                                                                    } else {
                                                                                                                                        $tone_text = "Writing tone: skeptical";
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        } else {
                                            
                                            if ( $wpai_writing_tone == "optim" ) {
                                                
                                                if ( $wpai_language == "en" ) {
                                                    $tone_text = "Writing tone: optimistic";
                                                } else {
                                                    
                                                    if ( $wpai_language == "es" ) {
                                                        $tone_text = "Tono de escritura: optimista";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "fr" ) {
                                                            $tone_text = "Ton d'écriture: optimiste";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "de" ) {
                                                                $tone_text = "Schreibton: optimistisch";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "it" ) {
                                                                    $tone_text = "Tono di scrittura: ottimista";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "pt" ) {
                                                                        $tone_text = "Tom de escrita: otimista";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "nl" ) {
                                                                            $tone_text = "Schrijftoon: optimistisch";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "ru" ) {
                                                                                $tone_text = "Тональность текста: оптимистичная";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "ja" ) {
                                                                                    $tone_text = "文章の雰囲気: 楽観的";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "zh" ) {
                                                                                        $tone_text = "写作氛围: 乐观";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ko" ) {
                                                                                            $tone_text = "글의 분위기: 낙관적";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "id" ) {
                                                                                                $tone_text = "Tingkah laku menulis: optimis";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "tr" ) {
                                                                                                    $tone_text = "Yazım tonu: umutlu";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "hi" ) {
                                                                                                        $tone_text = "लेखन स्वर: उम्मीदवादी";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "pl" ) {
                                                                                                            $tone_text = "Ton pisania: optymistyczny";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "uk" ) {
                                                                                                                $tone_text = "Тон письма: оптимістичний";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "ar" ) {
                                                                                                                    $tone_text = "نغمة الكتابة: متفائلة";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "ro" ) {
                                                                                                                        $tone_text = "Tonalitatea scrisului: optimist";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "cs" ) {
                                                                                                                            $tone_text = "Tón psaní: optimistický";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "hu" ) {
                                                                                                                                $tone_text = "Írás hangulata: optimista";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "el" ) {
                                                                                                                                    $tone_text = "Τόνος συγγραφής: θετικός";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "bg" ) {
                                                                                                                                        $tone_text = "Тон на писане: оптимистичен";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "sv" ) {
                                                                                                                                            $tone_text = "Skrivton: optimistisk";
                                                                                                                                        } else {
                                                                                                                                            $tone_text = "Writing tone: optimistic";
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            } else {
                                                
                                                if ( $wpai_writing_tone == "worry" ) {
                                                    
                                                    if ( $wpai_language == "en" ) {
                                                        $tone_text = "Writing tone: worried";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "es" ) {
                                                            $tone_text = "Tono de escritura: preocupado";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "fr" ) {
                                                                $tone_text = "Ton d'écriture: inquiet";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "de" ) {
                                                                    $tone_text = "Schreibton: besorgt";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "it" ) {
                                                                        $tone_text = "Tono di scrittura: preoccupato";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "pt" ) {
                                                                            $tone_text = "Tom de escrita: preocupado";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "nl" ) {
                                                                                $tone_text = "Schrijftoon: bezorgd";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "ru" ) {
                                                                                    $tone_text = "Тональность текста: беспокойная";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ja" ) {
                                                                                        $tone_text = "文章の雰囲気: 心配";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "zh" ) {
                                                                                            $tone_text = "写作氛围: 忧虑";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ko" ) {
                                                                                                $tone_text = "글의 분위기: 걱정";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "id" ) {
                                                                                                    $tone_text = "Tingkah laku menulis: khawatir";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "tr" ) {
                                                                                                        $tone_text = "Yazım tonu: endişeli";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "hi" ) {
                                                                                                            $tone_text = "लेखन स्वर: चिंतित";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "pl" ) {
                                                                                                                $tone_text = "Ton pisania: zaniepokojony";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "uk" ) {
                                                                                                                    $tone_text = "Тон письма: хвилюваний";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "ar" ) {
                                                                                                                        $tone_text = "نغمة الكتابة: قلق";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "ro" ) {
                                                                                                                            $tone_text = "Tonalitatea scrisului: îngrijorat";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "cs" ) {
                                                                                                                                $tone_text = "Tón psaní: obavam";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "hu" ) {
                                                                                                                                    $tone_text = "Írás hangulata: aggódó";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "el" ) {
                                                                                                                                        $tone_text = "Τόνος συγγραφής: ανησυχημένος";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "bg" ) {
                                                                                                                                            $tone_text = "Тон на писане: притеснен";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "sv" ) {
                                                                                                                                                $tone_text = "Skrivton: orolig";
                                                                                                                                            } else {
                                                                                                                                                $tone_text = "Writing tone: worried";
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                } else {
                                                    
                                                    if ( $wpai_writing_tone == "curio" ) {
                                                        
                                                        if ( $wpai_language == "en" ) {
                                                            $tone_text = "Writing tone: curious";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "es" ) {
                                                                $tone_text = "Tono de escritura: curioso";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "fr" ) {
                                                                    $tone_text = "Ton d'écriture: curieux";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "de" ) {
                                                                        $tone_text = "Schreibton: neugierig";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "it" ) {
                                                                            $tone_text = "Tono di scrittura: curioso";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "pt" ) {
                                                                                $tone_text = "Tom de escrita: curioso";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "nl" ) {
                                                                                    $tone_text = "Schrijftoon: nieuwsgierig";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "ru" ) {
                                                                                        $tone_text = "Тональность текста: любопытная";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ja" ) {
                                                                                            $tone_text = "文章の雰囲気: 好奇心旺盛";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "zh" ) {
                                                                                                $tone_text = "写作氛围: 好奇心旺盛";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ko" ) {
                                                                                                    $tone_text = "글의 분위기: 호기심 많은";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "id" ) {
                                                                                                        $tone_text = "Tingkah laku menulis: penasaran";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "tr" ) {
                                                                                                            $tone_text = "Yazım tonu: meraklı";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "hi" ) {
                                                                                                                $tone_text = "लेखन स्वर: उत्सुक";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "pl" ) {
                                                                                                                    $tone_text = "Ton pisania: ciekawy";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "uk" ) {
                                                                                                                        $tone_text = "Тон письма: цікавий";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "ar" ) {
                                                                                                                            $tone_text = "نغمة الكتابة: فضولي";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "ro" ) {
                                                                                                                                $tone_text = "Tonalitatea scrisului: curios";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "cs" ) {
                                                                                                                                    $tone_text = "Tón psaní: zvědavý";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "hu" ) {
                                                                                                                                        $tone_text = "Írás hangulata: kíváncsi";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "el" ) {
                                                                                                                                            $tone_text = "Τόνος συγγραφής: απορετικός";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "bg" ) {
                                                                                                                                                $tone_text = "Тон на писане: любопитен";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "sv" ) {
                                                                                                                                                    $tone_text = "Skrivton: nyfiken";
                                                                                                                                                } else {
                                                                                                                                                    $tone_text = "Writing tone: curious";
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    } else {
                                                        
                                                        if ( $wpai_writing_tone == "surpr" ) {
                                                            
                                                            if ( $wpai_language == "en" ) {
                                                                $tone_text = "Writing tone: surprised";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "es" ) {
                                                                    $tone_text = "Tono de escritura: sorprendido";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "fr" ) {
                                                                        $tone_text = "Ton d'écriture: surpris";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "de" ) {
                                                                            $tone_text = "Schreibton: überrascht";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "it" ) {
                                                                                $tone_text = "Tono di scrittura: sorpreso";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "pt" ) {
                                                                                    $tone_text = "Tom de escrita: surpreso";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "nl" ) {
                                                                                        $tone_text = "Schrijftoon: verrast";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "ru" ) {
                                                                                            $tone_text = "Тональность текста: удивлённая";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ja" ) {
                                                                                                $tone_text = "文章の雰囲気: 驚いた";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "zh" ) {
                                                                                                    $tone_text = "写作氛围: 惊讶";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ko" ) {
                                                                                                        $tone_text = "글의 분위기: 놀란";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "id" ) {
                                                                                                            $tone_text = "Tingkah laku menulis: terkejut";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "tr" ) {
                                                                                                                $tone_text = "Yazım tonu: şaşırmış";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "hi" ) {
                                                                                                                    $tone_text = "लेखन स्वर: अच्छा नहीं लगा";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "pl" ) {
                                                                                                                        $tone_text = "Ton pisania: zaskoczony";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "uk" ) {
                                                                                                                            $tone_text = "Тон письма: здивований";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "ar" ) {
                                                                                                                                $tone_text = "نغمة الكتابة: مندهش";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "ro" ) {
                                                                                                                                    $tone_text = "Tonalitatea scrisului: surprins";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "cs" ) {
                                                                                                                                        $tone_text = "Tón psaní: překvapený";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "hu" ) {
                                                                                                                                            $tone_text = "Írás hangulata: meglepett";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "el" ) {
                                                                                                                                                $tone_text = "Τόνος συγγραφής: έκπληκτος";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "bg" ) {
                                                                                                                                                    $tone_text = "Тон на писане: изненадан";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "sv" ) {
                                                                                                                                                        $tone_text = "Skrivton: förvånad";
                                                                                                                                                    } else {
                                                                                                                                                        $tone_text = "Writing tone: surprised";
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        } else {
                                                            
                                                            if ( $wpai_writing_tone == "encou" ) {
                                                                
                                                                if ( $wpai_language == "en" ) {
                                                                    $tone_text = "Writing tone: encouraging";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "es" ) {
                                                                        $tone_text = "Tono de escritura: alentador";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "fr" ) {
                                                                            $tone_text = "Ton d'écriture: encourageant";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "de" ) {
                                                                                $tone_text = "Schreibton: ermutigend";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "it" ) {
                                                                                    $tone_text = "Tono di scrittura: incoraggiante";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "pt" ) {
                                                                                        $tone_text = "Tom de escrita: encorajador";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "nl" ) {
                                                                                            $tone_text = "Schrijftoon: aanmoedigend";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "ru" ) {
                                                                                                $tone_text = "Тональность текста: поддерживающая";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ja" ) {
                                                                                                    $tone_text = "文章の雰囲気: 勇気づける";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "zh" ) {
                                                                                                        $tone_text = "写作氛围: 鼓励";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ko" ) {
                                                                                                            $tone_text = "글의 분위기: 격려하는";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "id" ) {
                                                                                                                $tone_text = "Tingkah laku menulis: menggalakkan";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "tr" ) {
                                                                                                                    $tone_text = "Yazım tonu: cesaretlendirici";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "hi" ) {
                                                                                                                        $tone_text = "लेखन स्वर: प्रेरणादायक";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "pl" ) {
                                                                                                                            $tone_text = "Ton pisania: zachęcający";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "uk" ) {
                                                                                                                                $tone_text = "Тон письма: підтримуючий";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "ar" ) {
                                                                                                                                    $tone_text = "نغمة الكتابة: مشجعة";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "ro" ) {
                                                                                                                                        $tone_text = "Tonalitatea scrisului: încurajator";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "cs" ) {
                                                                                                                                            $tone_text = "Tón psaní: povzbuzující";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "hu" ) {
                                                                                                                                                $tone_text = "Írás hangulata: bátorító";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "el" ) {
                                                                                                                                                    $tone_text = "Τόνος συγγραφής: ενθαρρυντικός";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "bg" ) {
                                                                                                                                                        $tone_text = "Тон на писане: подкрепяващ";
                                                                                                                                                    } else {
                                                                                                                                                        
                                                                                                                                                        if ( $wpai_language == "sv" ) {
                                                                                                                                                            $tone_text = "Skrivton: uppmuntrande";
                                                                                                                                                        } else {
                                                                                                                                                            $tone_text = "Writing tone: encouraging";
                                                                                                                                                        }
                                                                                                                                                    
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            } else {
                                                                
                                                                if ( $wpai_writing_tone == "disap" ) {
                                                                    
                                                                    if ( $wpai_language == "en" ) {
                                                                        $tone_text = "Writing tone: disappointed";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "es" ) {
                                                                            $tone_text = "Tono de escritura: decepcionado";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "fr" ) {
                                                                                $tone_text = "Ton d'écriture: déçu";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "de" ) {
                                                                                    $tone_text = "Schreibton: enttäuscht";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "it" ) {
                                                                                        $tone_text = "Tono di scrittura: deluso";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "pt" ) {
                                                                                            $tone_text = "Tom de escrita: desapontado";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "nl" ) {
                                                                                                $tone_text = "Schrijftoon: teleurgesteld";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "ru" ) {
                                                                                                    $tone_text = "Тональность текста: расстроенная";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ja" ) {
                                                                                                        $tone_text = "文章の雰囲気: 気の毒";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "zh" ) {
                                                                                                            $tone_text = "写作氛围: 失望";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "ko" ) {
                                                                                                                $tone_text = "글의 분위기: 실망한";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "id" ) {
                                                                                                                    $tone_text = "Tingkah laku menulis: kecewa";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "tr" ) {
                                                                                                                        $tone_text = "Yazım tonu: hayal kırıklığına uğramış";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "hi" ) {
                                                                                                                            $tone_text = "लेखन स्वर: निराशा";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "pl" ) {
                                                                                                                                $tone_text = "Ton pisania: rozczarowany";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "uk" ) {
                                                                                                                                    $tone_text = "Тон письма: розчарований";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "ar" ) {
                                                                                                                                        $tone_text = "لهجة الكتابة: محبط";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "ro" ) {
                                                                                                                                            $tone_text = "Tonalitatea scrisului: dezamăgit";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "cs" ) {
                                                                                                                                                $tone_text = "Tón psaní: zklamaný";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "hu" ) {
                                                                                                                                                    $tone_text = "Írás hangulata: csalódott";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "el" ) {
                                                                                                                                                        $tone_text = "Τόνος συγγραφής: απογοητευμένος";
                                                                                                                                                    } else {
                                                                                                                                                        
                                                                                                                                                        if ( $wpai_language == "bg" ) {
                                                                                                                                                            $tone_text = "Тон на писане: разочарован";
                                                                                                                                                        } else {
                                                                                                                                                            
                                                                                                                                                            if ( $wpai_language == "sv" ) {
                                                                                                                                                                $tone_text = "Skrivton: besviken";
                                                                                                                                                            } else {
                                                                                                                                                                $tone_text = "Writing tone: disappointed";
                                                                                                                                                            }
                                                                                                                                                        
                                                                                                                                                        }
                                                                                                                                                    
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                } else {
                                                                    
                                                                    if ( $wpai_writing_tone == "profe" ) {
                                                                        
                                                                        if ( $wpai_language == "en" ) {
                                                                            $tone_text = "Writing tone: professional";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "es" ) {
                                                                                $tone_text = "Tono de escritura: profesional";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "fr" ) {
                                                                                    $tone_text = "Ton d'écriture: professionnel";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "de" ) {
                                                                                        $tone_text = "Schreibton: professionell";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "it" ) {
                                                                                            $tone_text = "Tono di scrittura: professionale";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "pt" ) {
                                                                                                $tone_text = "Tom de escrita: profissional";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "nl" ) {
                                                                                                    $tone_text = "Schrijftoon: professioneel";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ru" ) {
                                                                                                        $tone_text = "Тональность текста: профессиональная";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ja" ) {
                                                                                                            $tone_text = "文章の雰囲気: プロ";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "zh" ) {
                                                                                                                $tone_text = "写作氛围: 专业";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "ko" ) {
                                                                                                                    $tone_text = "글의 분위기: 전문가";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "id" ) {
                                                                                                                        $tone_text = "Tingkah laku menulis: profesional";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "tr" ) {
                                                                                                                            $tone_text = "Yazım tonu: profesyonel";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "hi" ) {
                                                                                                                                $tone_text = "लेखन स्वर: प्रोफेशनल";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "pl" ) {
                                                                                                                                    $tone_text = "Ton pisania: profesjonalny";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "uk" ) {
                                                                                                                                        $tone_text = "Тон письма: професійний";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "ar" ) {
                                                                                                                                            $tone_text = "لهجة الكتابة: مهني";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "ro" ) {
                                                                                                                                                $tone_text = "Tonalitatea scrisului: profesional";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "cs" ) {
                                                                                                                                                    $tone_text = "Tón psaní: profesionální";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "hu" ) {
                                                                                                                                                        $tone_text = "Írás hangulata: szakmai";
                                                                                                                                                    } else {
                                                                                                                                                        
                                                                                                                                                        if ( $wpai_language == "el" ) {
                                                                                                                                                            $tone_text = "Τόνος συγγραφής: επαγγελματικός";
                                                                                                                                                        } else {
                                                                                                                                                            
                                                                                                                                                            if ( $wpai_language == "bg" ) {
                                                                                                                                                                $tone_text = "Тон на писане: професионален";
                                                                                                                                                            } else {
                                                                                                                                                                
                                                                                                                                                                if ( $wpai_language == "sv" ) {
                                                                                                                                                                    $tone_text = "Skrivton: professionell";
                                                                                                                                                                } else {
                                                                                                                                                                    $tone_text = "Writing tone: professional";
                                                                                                                                                                }
                                                                                                                                                            
                                                                                                                                                            }
                                                                                                                                                        
                                                                                                                                                        }
                                                                                                                                                    
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    } else {
                                                                        // formal
                                                                        
                                                                        if ( $wpai_language == "en" ) {
                                                                            $tone_text = "Writing tone: formal";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "es" ) {
                                                                                $tone_text = "Tono de escritura: formal";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "fr" ) {
                                                                                    $tone_text = "Ton d'écriture: formel";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "de" ) {
                                                                                        $tone_text = "Schreibton: formell";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "it" ) {
                                                                                            $tone_text = "Tono di scrittura: formale";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "pt" ) {
                                                                                                $tone_text = "Tom de escrita: formal";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "nl" ) {
                                                                                                    $tone_text = "Schrijftoon: formeel";
                                                                                                } else {
                                                                                                    
                                                                                                    if ( $wpai_language == "ru" ) {
                                                                                                        $tone_text = "Тональность текста: формальная";
                                                                                                    } else {
                                                                                                        
                                                                                                        if ( $wpai_language == "ja" ) {
                                                                                                            $tone_text = "文章の雰囲気: 正式";
                                                                                                        } else {
                                                                                                            
                                                                                                            if ( $wpai_language == "zh" ) {
                                                                                                                $tone_text = "写作氛围: 正式";
                                                                                                            } else {
                                                                                                                
                                                                                                                if ( $wpai_language == "ko" ) {
                                                                                                                    $tone_text = "글의 분위기: 공식";
                                                                                                                } else {
                                                                                                                    
                                                                                                                    if ( $wpai_language == "id" ) {
                                                                                                                        $tone_text = "Tingkah laku menulis: resmi";
                                                                                                                    } else {
                                                                                                                        
                                                                                                                        if ( $wpai_language == "tr" ) {
                                                                                                                            $tone_text = "Yazım tonu: resmi";
                                                                                                                        } else {
                                                                                                                            
                                                                                                                            if ( $wpai_language == "hi" ) {
                                                                                                                                $tone_text = "लेखन स्वर: औपचारिक";
                                                                                                                            } else {
                                                                                                                                
                                                                                                                                if ( $wpai_language == "pl" ) {
                                                                                                                                    $tone_text = "Ton pisania: formalny";
                                                                                                                                } else {
                                                                                                                                    
                                                                                                                                    if ( $wpai_language == "uk" ) {
                                                                                                                                        $tone_text = "Тон письма: формальний";
                                                                                                                                    } else {
                                                                                                                                        
                                                                                                                                        if ( $wpai_language == "ar" ) {
                                                                                                                                            $tone_text = "نغمة الكتابة: رسمية";
                                                                                                                                        } else {
                                                                                                                                            
                                                                                                                                            if ( $wpai_language == "ro" ) {
                                                                                                                                                $tone_text = "Tonalitatea scrisului: formal";
                                                                                                                                            } else {
                                                                                                                                                
                                                                                                                                                if ( $wpai_language == "cs" ) {
                                                                                                                                                    $tone_text = "Tón psaní: formální";
                                                                                                                                                } else {
                                                                                                                                                    
                                                                                                                                                    if ( $wpai_language == "hu" ) {
                                                                                                                                                        $tone_text = "Írás hangulata: hivatalos";
                                                                                                                                                    } else {
                                                                                                                                                        
                                                                                                                                                        if ( $wpai_language == "el" ) {
                                                                                                                                                            $tone_text = "Τόνος συγγραφής: επίσημος";
                                                                                                                                                        } else {
                                                                                                                                                            
                                                                                                                                                            if ( $wpai_language == "bg" ) {
                                                                                                                                                                $tone_text = "Тон на писане: формален";
                                                                                                                                                            } else {
                                                                                                                                                                
                                                                                                                                                                if ( $wpai_language == "sv" ) {
                                                                                                                                                                    $tone_text = "Skrivton: formell";
                                                                                                                                                                } else {
                                                                                                                                                                    $tone_text = "Writing tone: formal";
                                                                                                                                                                }
                                                                                                                                                            
                                                                                                                                                            }
                                                                                                                                                        
                                                                                                                                                        }
                                                                                                                                                    
                                                                                                                                                    }
                                                                                                                                                
                                                                                                                                                }
                                                                                                                                            
                                                                                                                                            }
                                                                                                                                        
                                                                                                                                        }
                                                                                                                                    
                                                                                                                                    }
                                                                                                                                
                                                                                                                                }
                                                                                                                            
                                                                                                                            }
                                                                                                                        
                                                                                                                        }
                                                                                                                    
                                                                                                                    }
                                                                                                                
                                                                                                                }
                                                                                                            
                                                                                                            }
                                                                                                        
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    }
                
                }
            
            }
        
        }
        
        // if language is english, set the prompt text
        
        if ( $wpai_language == "en" ) {
            
            if ( $wpai_number_of_heading == 1 ) {
                $prompt_text = " blog topic about ";
            } else {
                $prompt_text = " blog topics about ";
            }
            
            $intro_text = "Write an introduction about ";
            $conclusion_text = "Write a conclusion about ";
            $tagline_text = "Write a tagline about ";
            $introduction = "Introduction";
            $conclusion = "Conclusion";
            $faq_text = strval( $wpai_number_of_heading ) . " questions and answers about " . $wpai_preview_title . ".";
            $faq_heading = "Q&A";
            $style_text = "Writing style: " . $writing_style . ".";
            
            if ( empty($wpai_keywords) ) {
                $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
            } else {
                $keyword_text = ". Keywords: " . $wpai_keywords . ".";
                $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
            }
            
            // if $wpai_words_to_avoid is not empty, add it to the prompt
            
            if ( !empty($wpai_words_to_avoid) ) {
                $avoid_text = " Exclude following keywords: " . $wpai_words_to_avoid . ".";
                $myprompt = $myprompt . $avoid_text;
            }
            
            $myintro = $intro_text . $wpai_preview_title;
            $myconclusion = $conclusion_text . $wpai_preview_title;
            $mytagline = $tagline_text . $wpai_preview_title;
            $mycta = "Write a Call to action about: " . $wpai_preview_title . " and create a href tag link to: " . $wpai_target_url_cta . ".";
        } else {
            
            if ( $wpai_language == "de" ) {
                $prompt_text = " blog-Themen über ";
                $intro_text = "Schreiben Sie eine Einführung über ";
                $conclusion_text = "Schreiben Sie ein Fazit über ";
                $tagline_text = "Schreiben Sie eine Tagline über ";
                $introduction = "Einführung";
                $conclusion = "Fazit";
                $faq_text = strval( $wpai_number_of_heading ) . " Fragen und Antworten über " . $wpai_preview_title . ".";
                $faq_heading = "Fragen und Antworten";
                $style_text = "Schreibstil: " . $writing_style . ".";
                
                if ( empty($wpai_keywords) ) {
                    $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                } else {
                    $keyword_text = ". Schlüsselwörter: " . $wpai_keywords . ".";
                    $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                }
                
                // if $wpai_words_to_avoid is not empty, add it to the prompt
                
                if ( !empty($wpai_words_to_avoid) ) {
                    $avoid_text = " Ausschließen folgende Schlüsselwörter: " . $wpai_words_to_avoid . ".";
                    $myprompt = $myprompt . $avoid_text;
                }
                
                $myintro = $intro_text . $wpai_preview_title;
                $myconclusion = $conclusion_text . $wpai_preview_title;
                $mytagline = $tagline_text . $wpai_preview_title;
                $mycta = "Schreiben Sie eine Call to action über: " . $wpai_preview_title . " und erstellen Sie einen href-Tag-Link zu: " . $wpai_target_url_cta . ".";
            } else {
                
                if ( $wpai_language == "fr" ) {
                    $prompt_text = " sujets de blog sur ";
                    $intro_text = "Écrivez une introduction sur ";
                    $conclusion_text = "Écrivez une conclusion sur ";
                    $tagline_text = "Rédigez un slogan sur ";
                    $introduction = "Introduction";
                    $conclusion = "Conclusion";
                    $faq_text = strval( $wpai_number_of_heading ) . " questions et réponses sur " . $wpai_preview_title . ".";
                    $faq_heading = "Questions et réponses";
                    $style_text = "Style d'écriture: " . $writing_style . ".";
                    
                    if ( empty($wpai_keywords) ) {
                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                    } else {
                        $keyword_text = ". Mots clés: " . $wpai_keywords . ".";
                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                    }
                    
                    // if $wpai_words_to_avoid is not empty, add it to the prompt
                    
                    if ( !empty($wpai_words_to_avoid) ) {
                        $avoid_text = " Exclure les mots-clés suivants: " . $wpai_words_to_avoid . ".";
                        $myprompt = $myprompt . $avoid_text;
                    }
                    
                    $myintro = $intro_text . $wpai_preview_title;
                    $myconclusion = $conclusion_text . $wpai_preview_title;
                    $mytagline = $tagline_text . $wpai_preview_title;
                    $mycta = "Écrivez un appel à l'action sur: " . $wpai_preview_title . " et créez un lien href tag vers: " . $wpai_target_url_cta . ".";
                } else {
                    
                    if ( $wpai_language == "es" ) {
                        $prompt_text = " temas de blog sobre ";
                        $intro_text = "Escribe una introducción sobre ";
                        $conclusion_text = "Escribe una conclusión sobre ";
                        $tagline_text = "Escribe una eslogan sobre ";
                        $introduction = "Introducción";
                        $conclusion = "Conclusión";
                        $faq_text = strval( $wpai_number_of_heading ) . " preguntas y respuestas sobre " . $wpai_preview_title . ".";
                        $faq_heading = "Preguntas y respuestas";
                        $style_text = "Estilo de escritura: " . $writing_style . ".";
                        
                        if ( empty($wpai_keywords) ) {
                            $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                        } else {
                            $keyword_text = ". Palabras clave: " . $wpai_keywords . ".";
                            $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                        }
                        
                        // if $wpai_words_to_avoid is not empty, add it to the prompt
                        
                        if ( !empty($wpai_words_to_avoid) ) {
                            $avoid_text = " Excluir las siguientes palabras clave: " . $wpai_words_to_avoid . ".";
                            $myprompt = $myprompt . $avoid_text;
                        }
                        
                        $myintro = $intro_text . $wpai_preview_title;
                        $myconclusion = $conclusion_text . $wpai_preview_title;
                        $mytagline = $tagline_text . $wpai_preview_title;
                        $mycta = "Escribe una llamada a la acción sobre: " . $wpai_preview_title . " y cree un enlace de etiqueta html <a href> para: " . $wpai_target_url_cta . ".";
                    } else {
                        
                        if ( $wpai_language == "it" ) {
                            $prompt_text = " argomenti di blog su ";
                            $intro_text = "Scrivi un'introduzione su ";
                            $conclusion_text = "Scrivi una conclusione su ";
                            $tagline_text = "Scrivi un slogan su ";
                            $introduction = "Introduzione";
                            $conclusion = "Conclusione";
                            $faq_text = strval( $wpai_number_of_heading ) . " domande e risposte su " . $wpai_preview_title . ".";
                            $faq_heading = "Domande e risposte";
                            $style_text = "Stile di scrittura: " . $writing_style . ".";
                            
                            if ( empty($wpai_keywords) ) {
                                $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                            } else {
                                $keyword_text = ". Parole chiave: " . $wpai_keywords . ".";
                                $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                            }
                            
                            // if $wpai_words_to_avoid is not empty, add it to the prompt
                            
                            if ( !empty($wpai_words_to_avoid) ) {
                                $avoid_text = " Escludere le seguenti parole chiave: " . $wpai_words_to_avoid . ".";
                                $myprompt = $myprompt . $avoid_text;
                            }
                            
                            $myintro = $intro_text . $wpai_preview_title;
                            $myconclusion = $conclusion_text . $wpai_preview_title;
                            $mytagline = $tagline_text . $wpai_preview_title;
                            $mycta = "Scrivi un call to action su: " . $wpai_preview_title . " e crea un href tag link a: " . $wpai_target_url_cta . ".";
                        } else {
                            
                            if ( $wpai_language == "pt" ) {
                                $prompt_text = " tópicos de blog sobre ";
                                $intro_text = "Escreva uma introdução sobre ";
                                $conclusion_text = "Escreva uma conclusão sobre ";
                                $tagline_text = "Escreva um slogan sobre ";
                                $introduction = "Introdução";
                                $conclusion = "Conclusão";
                                $faq_text = strval( $wpai_number_of_heading ) . " perguntas e respostas sobre " . $wpai_preview_title . ".";
                                $faq_heading = "Perguntas e respostas";
                                $style_text = "Estilo de escrita: " . $writing_style . ".";
                                
                                if ( empty($wpai_keywords) ) {
                                    $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                } else {
                                    $keyword_text = ". Palavras-chave: " . $wpai_keywords . ".";
                                    $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                }
                                
                                // if $wpai_words_to_avoid is not empty, add it to the prompt
                                
                                if ( !empty($wpai_words_to_avoid) ) {
                                    $avoid_text = " Excluir as seguintes palavras-chave: " . $wpai_words_to_avoid . ".";
                                    $myprompt = $myprompt . $avoid_text;
                                }
                                
                                $myintro = $intro_text . $wpai_preview_title;
                                $myconclusion = $conclusion_text . $wpai_preview_title;
                                $mytagline = $tagline_text . $wpai_preview_title;
                                $mycta = "Escreva um call to action sobre: " . $wpai_preview_title . " e crie um href tag link para: " . $wpai_target_url_cta . ".";
                            } else {
                                
                                if ( $wpai_language == "nl" ) {
                                    $prompt_text = " blogonderwerpen over ";
                                    $intro_text = "Schrijf een inleiding over ";
                                    $conclusion_text = "Schrijf een conclusie over ";
                                    $tagline_text = "Schrijf een slogan over ";
                                    $introduction = "Inleiding";
                                    $conclusion = "Conclusie";
                                    $faq_text = strval( $wpai_number_of_heading ) . " vragen en antwoorden over " . $wpai_preview_title . ".";
                                    $faq_heading = "Vragen en antwoorden";
                                    $style_text = "Schrijfstijl: " . $writing_style . ".";
                                    
                                    if ( empty($wpai_keywords) ) {
                                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                    } else {
                                        $keyword_text = ". Trefwoorden: " . $wpai_keywords . ".";
                                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                    }
                                    
                                    // if $wpai_words_to_avoid is not empty, add it to the prompt
                                    
                                    if ( !empty($wpai_words_to_avoid) ) {
                                        $avoid_text = " Sluit de volgende trefwoorden uit: " . $wpai_words_to_avoid . ".";
                                        $myprompt = $myprompt . $avoid_text;
                                    }
                                    
                                    $myintro = $intro_text . $wpai_preview_title;
                                    $myconclusion = $conclusion_text . $wpai_preview_title;
                                    $mytagline = $tagline_text . $wpai_preview_title;
                                    $mycta = "Schrijf een call to action over: " . $wpai_preview_title . " en maak een href tag link naar: " . $wpai_target_url_cta . ".";
                                } else {
                                    
                                    if ( $wpai_language == "ru" ) {
                                        $prompt_text = "Перечислите ";
                                        $prompt_last = " идей блога о ";
                                        $intro_text = "Напишите введение о ";
                                        $conclusion_text = "Напишите заключение о ";
                                        $tagline_text = "Напишите слоган о ";
                                        $introduction = "Введение";
                                        $conclusion = "Заключение";
                                        $faq_text = strval( $wpai_number_of_heading ) . " вопросов и ответов о " . $wpai_preview_title . ".";
                                        $faq_heading = "Вопросы и ответы";
                                        $style_text = "Стиль написания: " . $writing_style . ".";
                                        
                                        if ( empty($wpai_keywords) ) {
                                            $myprompt = $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . $wpai_preview_title . ".";
                                        } else {
                                            $keyword_text = ". Ключевые слова: " . $wpai_keywords . ".";
                                            $myprompt = $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . $wpai_preview_title . $keyword_text;
                                        }
                                        
                                        // if $wpai_words_to_avoid is not empty, add it to the prompt
                                        
                                        if ( !empty($wpai_words_to_avoid) ) {
                                            $avoid_text = " Исключите следующие ключевые слова: " . $wpai_words_to_avoid . ".";
                                            $myprompt = $myprompt . $avoid_text;
                                        }
                                        
                                        $myintro = $intro_text . $wpai_preview_title;
                                        $myconclusion = $conclusion_text . $wpai_preview_title;
                                        $mytagline = $tagline_text . $wpai_preview_title;
                                        $mycta = "Напишите call to action о: " . $wpai_preview_title . " и сделайте href tag link на: " . $wpai_target_url_cta . ".";
                                    } else {
                                        
                                        if ( $wpai_language == "ja" ) {
                                            $prompt_text = " に関するブログのアイデアを ";
                                            $prompt_last = " つ挙げてください";
                                            $intro_text = " について紹介文を書く";
                                            $conclusion_text = " についての結論を書く";
                                            $tagline_text = " についてのスローガンを書く";
                                            $introduction = "序章";
                                            $conclusion = "結論";
                                            $faq_text = $wpai_preview_title . " に関する " . strval( $wpai_number_of_heading ) . " の質問と回答.";
                                            $faq_heading = "よくある質問";
                                            $style_text = "書き方: " . $writing_style . ".";
                                            
                                            if ( empty($wpai_keywords) ) {
                                                $myprompt = $wpai_preview_title . $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . ".";
                                            } else {
                                                $keyword_text = ". キーワード: " . $wpai_keywords . ".";
                                                $myprompt = $wpai_preview_title . $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . $keyword_text;
                                            }
                                            
                                            // if $wpai_words_to_avoid is not empty, add it to the prompt
                                            
                                            if ( !empty($wpai_words_to_avoid) ) {
                                                $avoid_text = " 次のキーワードを除外します。 " . $wpai_words_to_avoid . ".";
                                                $myprompt = $myprompt . $avoid_text;
                                            }
                                            
                                            $myintro = $wpai_preview_title . $intro_text;
                                            $myconclusion = $wpai_preview_title . $conclusion_text;
                                            $mytagline = $wpai_preview_title . $tagline_text;
                                            // Write a call to action about $wpai_preview_title and create a href tag link to: $wpai_target_url_cta.
                                            $mycta = $wpai_preview_title . " についてのコール・トゥ・アクションを書き、hrefタグリンクを作成します。 " . $wpai_target_url_cta . ".";
                                        } else {
                                            
                                            if ( $wpai_language == "zh" ) {
                                                $prompt_text = " 关于 ";
                                                $of_text = " 的 ";
                                                $piece_text = " 个博客创意";
                                                $intro_text = "写一篇关于 ";
                                                $intro_last = " 的介绍";
                                                $conclusion_text = "写一篇关于 ";
                                                // write a tagline about
                                                $tagline_text = "写一个标语关于 ";
                                                $conclusion_last = " 的结论";
                                                $introduction = "介绍";
                                                $conclusion = "结论";
                                                $faq_text = $wpai_preview_title . " 的 " . strval( $wpai_number_of_heading ) . " 个问题和答案.";
                                                $faq_heading = "常见问题";
                                                $style_text = "写作风格: " . $writing_style . ".";
                                                
                                                if ( empty($wpai_keywords) ) {
                                                    $myprompt = $prompt_text . $wpai_preview_title . $of_text . strval( $wpai_number_of_heading ) . $piece_text . ".";
                                                } else {
                                                    $keyword_text = ". 关键字: " . $wpai_keywords . ".";
                                                    $myprompt = $prompt_text . $wpai_preview_title . $of_text . strval( $wpai_number_of_heading ) . $piece_text . $keyword_text;
                                                }
                                                
                                                // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                
                                                if ( !empty($wpai_words_to_avoid) ) {
                                                    $avoid_text = " 排除以下关键字：" . $wpai_words_to_avoid . ".";
                                                    $myprompt = $myprompt . $avoid_text;
                                                }
                                                
                                                $myintro = $intro_text . $wpai_preview_title . $intro_last;
                                                $myconclusion = $conclusion_text . $wpai_preview_title . $conclusion_last;
                                                $mytagline = $tagline_text . $wpai_preview_title;
                                                // 写一个关于 123 的号召性用语并创建一个 <a href> html 标签链接到：
                                                $mycta = "写一个关于 " . $wpai_preview_title . " 的号召性用语并创建一个 <a href> html 标签链接到： " . $wpai_target_url_cta . ".";
                                            } else {
                                                
                                                if ( $wpai_language == "ko" ) {
                                                    $prompt_text = " 다음과 관련된 ";
                                                    $prompt_last = "가지 블로그 아이디어: ";
                                                    $intro_text = "블로그 토픽에 대한 소개를 작성하십시오 ";
                                                    $conclusion_text = "블로그 토픽에 대한 결론을 작성하십시오 ";
                                                    $introduction = "소개";
                                                    $conclusion = "결론";
                                                    $faq_text = $wpai_preview_title . "에 대한 " . strval( $wpai_number_of_heading ) . "개의 질문과 답변.";
                                                    $faq_heading = "자주 묻는 질문";
                                                    // write a tagline about
                                                    $tagline_text = "에 대한 태그라인 작성 ";
                                                    $style_text = "작성 스타일: " . $writing_style . ".";
                                                    
                                                    if ( empty($wpai_keywords) ) {
                                                        $myprompt = $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . $wpai_preview_title . ".";
                                                    } else {
                                                        $keyword_text = ". 키워드: " . $wpai_keywords . ".";
                                                        $myprompt = $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . $wpai_preview_title . $keyword_text;
                                                    }
                                                    
                                                    // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                    
                                                    if ( !empty($wpai_words_to_avoid) ) {
                                                        $avoid_text = " 다음 키워드를 제외하십시오. " . $wpai_words_to_avoid . ".";
                                                        $myprompt = $myprompt . $avoid_text;
                                                    }
                                                    
                                                    $myintro = $intro_text . $wpai_preview_title;
                                                    $myconclusion = $conclusion_text . $wpai_preview_title;
                                                    $mytagline = $wpai_preview_title . $tagline_text;
                                                    // Write a call to action about $wpai_preview_title and create a href tag link to: $wpai_target_url_cta.
                                                    $mycta = $wpai_preview_title . "에 대한 호출 행동을 작성하고 href 태그 링크를 만듭니다. " . $wpai_target_url_cta . ".";
                                                } else {
                                                    
                                                    if ( $wpai_language == "id" ) {
                                                        $prompt_text = " topik blog tentang ";
                                                        $intro_text = "Tulis pengantar tentang ";
                                                        $conclusion_text = "Tulis kesimpulan tentang ";
                                                        $introduction = "Pengantar";
                                                        $conclusion = "Kesimpulan";
                                                        $faq_text = strval( $wpai_number_of_heading ) . " pertanyaan dan jawaban tentang " . $wpai_preview_title . ".";
                                                        $faq_heading = "Pertanyaan dan jawaban";
                                                        // write a tagline about
                                                        $tagline_text = "Tulis tagline tentang ";
                                                        $style_text = "Gaya penulisan: " . $writing_style . ".";
                                                        
                                                        if ( empty($wpai_keywords) ) {
                                                            $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                        } else {
                                                            $keyword_text = ". Kata kunci: " . $wpai_keywords . ".";
                                                            $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                                        }
                                                        
                                                        // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                        
                                                        if ( !empty($wpai_words_to_avoid) ) {
                                                            $avoid_text = " Hindari kata kunci berikut: " . $wpai_words_to_avoid . ".";
                                                            $myprompt = $myprompt . $avoid_text;
                                                        }
                                                        
                                                        $myintro = $intro_text . $wpai_preview_title;
                                                        $myconclusion = $conclusion_text . $wpai_preview_title;
                                                        $mytagline = $tagline_text . $wpai_preview_title;
                                                        // Write a call to action about $wpai_preview_title and create a href tag link to: $wpai_target_url_cta.
                                                        $mycta = "Tulis panggilan tindakan tentang " . $wpai_preview_title . " dan buat tautan tag href ke: " . $wpai_target_url_cta . ".";
                                                    } else {
                                                        
                                                        if ( $wpai_language == "tr" ) {
                                                            $prompt_text = " hakkında ";
                                                            $prompt_last = " blog başlığı listele.";
                                                            $intro_text = " ile ilgili bir giriş yazısı yaz.";
                                                            $conclusion_text = " ile ilgili bir sonuç yazısı yaz.";
                                                            $introduction = "Giriş";
                                                            $conclusion = "Sonuç";
                                                            $faq_text = $wpai_preview_title . " hakkında " . strval( $wpai_number_of_heading ) . " soru ve cevap.";
                                                            $faq_heading = "SSS";
                                                            // write a tagline about
                                                            $tagline_text = " ile ilgili bir slogan yaz.";
                                                            $style_text = "Yazı stili: " . $writing_style . ".";
                                                            
                                                            if ( empty($wpai_keywords) ) {
                                                                $myprompt = $wpai_preview_title . $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . ".";
                                                            } else {
                                                                $keyword_text = ". Anahtar kelimeler: " . $wpai_keywords . ".";
                                                                $myprompt = $wpai_preview_title . $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . $keyword_text;
                                                            }
                                                            
                                                            // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                            
                                                            if ( !empty($wpai_words_to_avoid) ) {
                                                                $avoid_text = " Bu anahtar kelimeleri kullanma: " . $wpai_words_to_avoid . ".";
                                                                $myprompt = $myprompt . $avoid_text;
                                                            }
                                                            
                                                            $myintro = $wpai_preview_title . $intro_text;
                                                            $myconclusion = $wpai_preview_title . $conclusion_text;
                                                            $mytagline = $wpai_preview_title . $tagline_text;
                                                            // Write a call to action about $wpai_preview_title and create a href tag link to: $wpai_target_url_cta.
                                                            $mycta = $wpai_preview_title . " hakkında bir çağrıyı harekete geçir ve bir href etiketi bağlantısı oluştur: " . $wpai_target_url_cta . ".";
                                                        } else {
                                                            
                                                            if ( $wpai_language == "hi" ) {
                                                                $prompt_text = " के बारे में ";
                                                                $prompt_last = " ब्लॉग विषय सूचीबद्ध करें.";
                                                                $intro_text = "का परिचय लिखिए ";
                                                                $conclusion_text = "के बारे में निष्कर्ष लिखिए ";
                                                                $introduction = "प्रस्तावना";
                                                                $conclusion = "निष्कर्ष";
                                                                $faq_text = $wpai_preview_title . " के बारे में " . strval( $wpai_number_of_heading ) . " प्रश्न और उत्तर.";
                                                                $faq_heading = "सामान्य प्रश्न";
                                                                // write a tagline about
                                                                $tagline_text = " के बारे में एक नारा लिखिए";
                                                                $style_text = "लेखन शैली: " . $writing_style . ".";
                                                                
                                                                if ( empty($wpai_keywords) ) {
                                                                    $myprompt = $wpai_preview_title . $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . ".";
                                                                } else {
                                                                    $keyword_text = ". कीवर्ड: " . $wpai_keywords . ".";
                                                                    $myprompt = $wpai_preview_title . $prompt_text . strval( $wpai_number_of_heading ) . $prompt_last . $keyword_text;
                                                                }
                                                                
                                                                // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                
                                                                if ( !empty($wpai_words_to_avoid) ) {
                                                                    $avoid_text = " निम्नलिखित खोजशब्दों को बाहर करें: " . $wpai_words_to_avoid . ".";
                                                                    $myprompt = $myprompt . $avoid_text;
                                                                }
                                                                
                                                                $myintro = $intro_text . $wpai_preview_title;
                                                                $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                $mytagline = $wpai_preview_title . $tagline_text;
                                                                // Write a call to action about $wpai_preview_title and create a href tag link to: $wpai_target_url_cta.
                                                                $mycta = $wpai_preview_title . " के बारे में कोई कॉल एक्शन लिखें और एक href टैग लिंक बनाएं: " . $wpai_target_url_cta . ".";
                                                            } else {
                                                                
                                                                if ( $wpai_language == "pl" ) {
                                                                    $prompt_text = " tematów blogów o ";
                                                                    $intro_text = "Napisz wprowadzenie o ";
                                                                    $conclusion_text = "Napisz konkluzja o ";
                                                                    $introduction = "Wstęp";
                                                                    $conclusion = "Konkluzja";
                                                                    $faq_text = "Napisz " . strval( $wpai_number_of_heading ) . " pytania i odpowiedzi o " . $wpai_preview_title . ".";
                                                                    $faq_heading = "Pytania i odpowiedzi";
                                                                    // write a tagline about
                                                                    $tagline_text = "Napisz slogan o ";
                                                                    $style_text = "Styl pisania: " . $writing_style . ".";
                                                                    
                                                                    if ( empty($wpai_keywords) ) {
                                                                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                                    } else {
                                                                        $keyword_text = ". Słowa kluczowe:: " . $wpai_keywords . ".";
                                                                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text . ".";
                                                                    }
                                                                    
                                                                    // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                    
                                                                    if ( !empty($wpai_words_to_avoid) ) {
                                                                        $avoid_text = " Wyklucz następujące słowa kluczowe: " . $wpai_words_to_avoid . ".";
                                                                        $myprompt = $myprompt . $avoid_text;
                                                                    }
                                                                    
                                                                    $myintro = $intro_text . $wpai_preview_title;
                                                                    $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                    $mytagline = $tagline_text . $wpai_preview_title;
                                                                    $mycta = "Napisz wezwanie do działania dotyczące " . $wpai_preview_title . " i utwórz link tagu HTML <a href> do: " . $wpai_target_url_cta . ".";
                                                                } else {
                                                                    
                                                                    if ( $wpai_language == "uk" ) {
                                                                        $prompt_text = " теми блогів про ";
                                                                        $intro_text = "Напишіть вступ про ";
                                                                        $conclusion_text = "Напишіть висновок про ";
                                                                        $introduction = "Вступ";
                                                                        $conclusion = "Висновок";
                                                                        $faq_text = "Напишіть " . strval( $wpai_number_of_heading ) . " питання та відповіді про " . $wpai_preview_title . ".";
                                                                        $faq_heading = "Питання та відповіді";
                                                                        // write a tagline about
                                                                        $tagline_text = "Напишіть слоган про ";
                                                                        $style_text = "Стиль письма: " . $writing_style . ".";
                                                                        
                                                                        if ( empty($wpai_keywords) ) {
                                                                            $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                                        } else {
                                                                            $keyword_text = ". Ключові слова: " . $wpai_keywords . ".";
                                                                            $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                                                        }
                                                                        
                                                                        // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                        
                                                                        if ( !empty($wpai_words_to_avoid) ) {
                                                                            $avoid_text = " Виключіть такі ключові слова: " . $wpai_words_to_avoid . ".";
                                                                            $myprompt = $myprompt . $avoid_text;
                                                                        }
                                                                        
                                                                        $myintro = $intro_text . $wpai_preview_title;
                                                                        $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                        $mytagline = $tagline_text . $wpai_preview_title;
                                                                        // Напишіть заклик до дії про Google і створіть посилання на тег html <a href> для:
                                                                        $mycta = "Напишіть заклик до дії про " . $wpai_preview_title . " і створіть посилання на тег html <a href> для: " . $wpai_target_url_cta . ".";
                                                                    } else {
                                                                        
                                                                        if ( $wpai_language == "ar" ) {
                                                                            $prompt_text = " موضوعات المدونات على ";
                                                                            $intro_text = "اكتب مقدمة عن: ";
                                                                            $conclusion_text = "اكتب استنتاجًا عن: ";
                                                                            $introduction = "مقدمة";
                                                                            $conclusion = "استنتاج";
                                                                            $faq_text = "اكتب " . strval( $wpai_number_of_heading ) . " أسئلة وأجوبة عن " . $wpai_preview_title . ".";
                                                                            $faq_heading = "الأسئلة الشائعة";
                                                                            // write a tagline about اكتب شعارًا عن
                                                                            $tagline_text = " اكتب شعارًا عن ";
                                                                            $style_text = "نمط الكتابة: " . $writing_style . ".";
                                                                            
                                                                            if ( empty($wpai_keywords) ) {
                                                                                $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                                            } else {
                                                                                $keyword_text = ". الكلمات الدالة: " . $wpai_keywords . ".";
                                                                                $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                                                            }
                                                                            
                                                                            // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                            
                                                                            if ( !empty($wpai_words_to_avoid) ) {
                                                                                $avoid_text = " تجنب الكلمات التالية: " . $wpai_words_to_avoid . ".";
                                                                                $myprompt = $myprompt . $avoid_text;
                                                                            }
                                                                            
                                                                            $myintro = $intro_text . $wpai_preview_title;
                                                                            $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                            $mytagline = $wpai_preview_title . $tagline_text;
                                                                            $mycta = "اكتب عبارة تحث المستخدم على اتخاذ إجراء بشأن " . $wpai_preview_title . " وأنشئ <a href> رابط وسم html من أجل: " . $wpai_target_url_cta . ".";
                                                                        } else {
                                                                            
                                                                            if ( $wpai_language == "ro" ) {
                                                                                $prompt_text = " subiecte de blog despre ";
                                                                                $intro_text = "Scrieți o introducere despre ";
                                                                                $conclusion_text = "Scrieți o concluzie despre ";
                                                                                $introduction = "Introducere";
                                                                                $conclusion = "Concluzie";
                                                                                $faq_text = "Scrieți " . strval( $wpai_number_of_heading ) . " întrebări și răspunsuri despre " . $wpai_preview_title . ".";
                                                                                $faq_heading = "Întrebări și răspunsuri";
                                                                                // write a tagline about
                                                                                $tagline_text = "Scrieți un slogan despre ";
                                                                                $style_text = "Stilul de scriere: " . $writing_style . ".";
                                                                                
                                                                                if ( empty($wpai_keywords) ) {
                                                                                    $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                                                } else {
                                                                                    $keyword_text = ". Cuvinte cheie: " . $wpai_keywords . ".";
                                                                                    $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                                                                }
                                                                                
                                                                                // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                                
                                                                                if ( !empty($wpai_words_to_avoid) ) {
                                                                                    $avoid_text = " Evitați cuvintele: " . $wpai_words_to_avoid . ".";
                                                                                    $myprompt = $myprompt . $avoid_text;
                                                                                }
                                                                                
                                                                                $myintro = $intro_text . $wpai_preview_title;
                                                                                $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                                $mytagline = $tagline_text . $wpai_preview_title;
                                                                                // Scrieți un îndemn despre Google și creați o etichetă html <a href> link către:
                                                                                $mycta = "Scrieți un îndemn despre " . $wpai_preview_title . " și creați o etichetă html <a href> link către: " . $wpai_target_url_cta . ".";
                                                                            } else {
                                                                                
                                                                                if ( $wpai_language == "hu" ) {
                                                                                    // Írj 5 blogtémát a Google-ról
                                                                                    $prompt_text = " blog témákat a következő témában: ";
                                                                                    $intro_text = "Írj bevezetést ";
                                                                                    $conclusion_text = "Írj következtetést ";
                                                                                    $introduction = "Bevezetés";
                                                                                    $conclusion = "Következtetés";
                                                                                    $faq_text = "Írj " . strval( $wpai_number_of_heading ) . " kérdést és választ a következő témában: " . $wpai_preview_title . ".";
                                                                                    $faq_heading = "GYIK";
                                                                                    // write a tagline about
                                                                                    $tagline_text = "Írj egy tagline-t ";
                                                                                    $style_text = "Írásmód: " . $writing_style . ".";
                                                                                    
                                                                                    if ( empty($wpai_keywords) ) {
                                                                                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                                                    } else {
                                                                                        $keyword_text = ". Kulcsszavak: " . $wpai_keywords . ".";
                                                                                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                                                                    }
                                                                                    
                                                                                    // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                                    
                                                                                    if ( !empty($wpai_words_to_avoid) ) {
                                                                                        $avoid_text = " Kerülje a következő szavakat: " . $wpai_words_to_avoid . ".";
                                                                                        $myprompt = $myprompt . $avoid_text;
                                                                                    }
                                                                                    
                                                                                    $myintro = $intro_text . $wpai_preview_title;
                                                                                    $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                                    $mytagline = $tagline_text . $wpai_preview_title;
                                                                                    // Írjon cselekvésre ösztönzést a 123-ról, és hozzon létre egy <a href> html címke hivatkozást:
                                                                                    $mycta = "Írjon cselekvésre ösztönzést a  " . $wpai_preview_title . "-rol, témában, és hozzon létre egy <a href> html címke hivatkozást: " . $wpai_target_url_cta . ".";
                                                                                } else {
                                                                                    
                                                                                    if ( $wpai_language == "cs" ) {
                                                                                        $prompt_text = " blog témata o ";
                                                                                        $intro_text = "Napi úvodní zprávy o ";
                                                                                        $conclusion_text = "Napi závěrečná zpráva o ";
                                                                                        $introduction = "Úvodní zpráva";
                                                                                        $conclusion = "Závěrečná zpráva";
                                                                                        $faq_text = "Napi " . strval( $wpai_number_of_heading ) . " otázky a odpovědi o " . $wpai_preview_title . ".";
                                                                                        $faq_heading = "Často kladené otázky";
                                                                                        // write a tagline about
                                                                                        $tagline_text = "Napi tagline o ";
                                                                                        $style_text = "Styl psaní: " . $writing_style . ".";
                                                                                        
                                                                                        if ( empty($wpai_keywords) ) {
                                                                                            $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                                                        } else {
                                                                                            $keyword_text = ". Klíčová slova: " . $wpai_keywords . ".";
                                                                                            $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                                                                        }
                                                                                        
                                                                                        // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                                        
                                                                                        if ( !empty($wpai_words_to_avoid) ) {
                                                                                            $avoid_text = " Vyhněte se slovům: " . $wpai_words_to_avoid . ".";
                                                                                            $myprompt = $myprompt . $avoid_text;
                                                                                        }
                                                                                        
                                                                                        $myintro = $intro_text . $wpai_preview_title;
                                                                                        $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                                        $mytagline = $tagline_text . $wpai_preview_title;
                                                                                        // Write a call to action about $wpai_preview_title and create a href tag link to: $wpai_target_url_cta.
                                                                                        $mycta = "Napi hovor k akci o " . $wpai_preview_title . " a vytvořte href tag link na: " . $wpai_target_url_cta . ".";
                                                                                    } else {
                                                                                        
                                                                                        if ( $wpai_language == "el" ) {
                                                                                            $prompt_text = " θέματα ιστολογίου για ";
                                                                                            $intro_text = "Γράψτε μια εισαγωγή για ";
                                                                                            $conclusion_text = "Γράψτε μια συμπέραση για ";
                                                                                            $introduction = "Εισαγωγή";
                                                                                            $conclusion = "Συμπέραση";
                                                                                            $faq_text = "Γράψτε " . strval( $wpai_number_of_heading ) . " ερωτήσεις και απαντήσεις για " . $wpai_preview_title . ".";
                                                                                            $faq_heading = "Συχνές ερωτήσεις";
                                                                                            // write a tagline about
                                                                                            $tagline_text = "Γράψτε μια tagline για ";
                                                                                            $style_text = "Στυλ συγγραφής: " . $writing_style . ".";
                                                                                            
                                                                                            if ( empty($wpai_keywords) ) {
                                                                                                $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                                                            } else {
                                                                                                $keyword_text = ". Λέξεις-κλειδιά: " . $wpai_keywords . ".";
                                                                                                $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                                                                            }
                                                                                            
                                                                                            // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                                            
                                                                                            if ( !empty($wpai_words_to_avoid) ) {
                                                                                                $avoid_text = " Αποφύγετε τις εξής λέξεις: " . $wpai_words_to_avoid . ".";
                                                                                                $myprompt = $myprompt . $avoid_text;
                                                                                            }
                                                                                            
                                                                                            $myintro = $intro_text . $wpai_preview_title;
                                                                                            $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                                            $mytagline = $tagline_text . $wpai_preview_title;
                                                                                            // Write a call to action about $wpai_preview_title and create a href tag link to: $wpai_target_url_cta.
                                                                                            $mycta = "Γράψτε μια κλήση σε ενέργεια για " . $wpai_preview_title . " και δημιουργήστε έναν σύνδεσμο href tag στο: " . $wpai_target_url_cta . ".";
                                                                                        } else {
                                                                                            
                                                                                            if ( $wpai_language == "bg" ) {
                                                                                                $prompt_text = " блог теми за ";
                                                                                                $intro_text = "Напишете въведение за ";
                                                                                                $conclusion_text = "Напишете заключение за ";
                                                                                                $introduction = "Въведение";
                                                                                                $conclusion = "Заключение";
                                                                                                $faq_text = "Напишете " . strval( $wpai_number_of_heading ) . " въпроси и отговори за " . $wpai_preview_title . ".";
                                                                                                $faq_heading = "Често задавани въпроси";
                                                                                                // write a tagline about
                                                                                                $tagline_text = "Напишете tagline за ";
                                                                                                $style_text = "Стил на писане: " . $writing_style . ".";
                                                                                                
                                                                                                if ( empty($wpai_keywords) ) {
                                                                                                    $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                                                                } else {
                                                                                                    $keyword_text = ". Ключови думи: " . $wpai_keywords . ".";
                                                                                                    $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                                                                                }
                                                                                                
                                                                                                // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                                                
                                                                                                if ( !empty($wpai_words_to_avoid) ) {
                                                                                                    $avoid_text = " Избягвайте думите: " . $wpai_words_to_avoid . ".";
                                                                                                    $myprompt = $myprompt . $avoid_text;
                                                                                                }
                                                                                                
                                                                                                $myintro = $intro_text . $wpai_preview_title;
                                                                                                $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                                                $mytagline = $tagline_text . $wpai_preview_title;
                                                                                                // Write a call to action about $wpai_preview_title and create a href tag link to: $wpai_target_url_cta.
                                                                                                $mycta = "Напишете действие за " . $wpai_preview_title . " и създайте връзка href tag към: " . $wpai_target_url_cta . ".";
                                                                                            } else {
                                                                                                
                                                                                                if ( $wpai_language == "sv" ) {
                                                                                                    $prompt_text = " bloggämnen om ";
                                                                                                    $intro_text = "Skriv en introduktion om ";
                                                                                                    $conclusion_text = "Skriv en slutsats om ";
                                                                                                    $introduction = "Introduktion";
                                                                                                    $conclusion = "Slutsats";
                                                                                                    $faq_text = "Skriv " . strval( $wpai_number_of_heading ) . " frågor och svar om " . $wpai_preview_title . ".";
                                                                                                    $faq_heading = "FAQ";
                                                                                                    // write a tagline about
                                                                                                    $tagline_text = "Skriv en tagline om ";
                                                                                                    $style_text = "Skrivstil: " . $writing_style . ".";
                                                                                                    
                                                                                                    if ( empty($wpai_keywords) ) {
                                                                                                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                                                                    } else {
                                                                                                        $keyword_text = ". Nyckelord: " . $wpai_keywords . ".";
                                                                                                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                                                                                    }
                                                                                                    
                                                                                                    // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                                                    
                                                                                                    if ( !empty($wpai_words_to_avoid) ) {
                                                                                                        $avoid_text = " Undvik ord: " . $wpai_words_to_avoid . ".";
                                                                                                        $myprompt = $myprompt . $avoid_text;
                                                                                                    }
                                                                                                    
                                                                                                    $myintro = $intro_text . $wpai_preview_title;
                                                                                                    $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                                                    $mytagline = $tagline_text . $wpai_preview_title;
                                                                                                    // Write a call to action about $wpai_preview_title and create a href tag link to: $wpai_target_url_cta.
                                                                                                    $mycta = "Skriv ett åtgärdsförslag om " . $wpai_preview_title . " och skapa en href tag-länk till: " . $wpai_target_url_cta . ".";
                                                                                                } else {
                                                                                                    $prompt_text = " blog topics about ";
                                                                                                    $intro_text = "Write an introduction about ";
                                                                                                    $conclusion_text = "Write a conclusion about ";
                                                                                                    $introduction = "Introduction";
                                                                                                    $conclusion = "Conclusion";
                                                                                                    $faq_text = "Write " . strval( $wpai_number_of_heading ) . " questions and answers about " . $wpai_preview_title . ".";
                                                                                                    $faq_heading = "Q&A";
                                                                                                    // write a tagline about
                                                                                                    $tagline_text = "Write a tagline about ";
                                                                                                    $style_text = "Writing style: " . $writing_style . ".";
                                                                                                    
                                                                                                    if ( empty($wpai_keywords) ) {
                                                                                                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . ".";
                                                                                                    } else {
                                                                                                        $keyword_text = ". Keywords: " . $wpai_keywords . ".";
                                                                                                        $myprompt = strval( $wpai_number_of_heading ) . $prompt_text . $wpai_preview_title . $keyword_text;
                                                                                                    }
                                                                                                    
                                                                                                    // if $wpai_words_to_avoid is not empty, add it to the prompt
                                                                                                    
                                                                                                    if ( !empty($wpai_words_to_avoid) ) {
                                                                                                        $avoid_text = " Exclude the following keywords: " . $wpai_words_to_avoid . ".";
                                                                                                        $myprompt = $myprompt . $avoid_text;
                                                                                                    }
                                                                                                    
                                                                                                    $myintro = $intro_text . $wpai_preview_title;
                                                                                                    $myconclusion = $conclusion_text . $wpai_preview_title;
                                                                                                    $mytagline = $tagline_text . $wpai_preview_title;
                                                                                                    // Write a call to action about $wpai_preview_title and create a href tag link to: $wpai_target_url_cta.
                                                                                                    $mycta = "Write a call to action about " . $wpai_preview_title . " and create a href tag link to: " . $wpai_target_url_cta . ".";
                                                                                                }
                                                                                            
                                                                                            }
                                                                                        
                                                                                        }
                                                                                    
                                                                                    }
                                                                                
                                                                                }
                                                                            
                                                                            }
                                                                        
                                                                        }
                                                                    
                                                                    }
                                                                
                                                                }
                                                            
                                                            }
                                                        
                                                        }
                                                    
                                                    }
                                                
                                                }
                                            
                                            }
                                        
                                        }
                                    
                                    }
                                
                                }
                            
                            }
                        
                        }
                    
                    }
                
                }
            
            }
        
        }
        
        $complete = $open_ai->completion( [
            'model'             => 'text-davinci-003',
            'prompt'            => $myprompt,
            'temperature'       => $temperature,
            'max_tokens'        => $max_tokens,
            'frequency_penalty' => $frequency_penalty,
            'presence_penalty'  => $presence_penalty,
            'top_p'             => $top_p,
            'best_of'           => $best_of,
        ] );
        $complete = json_decode( $complete );
        // we need to catch the error here
        
        if ( isset( $complete->error ) ) {
            $complete = $complete->error->message;
            // exit
            echo  esc_html( $complete ) ;
            exit;
        } else {
            $complete = $complete->choices[0]->text;
        }
        
        // trim the text
        $complete = trim( $complete );
        $mylist = array();
        $mylist = preg_split( "/\r\n|\n|\r/", $complete );
        // delete 1. 2. 3. etc from beginning of the line
        $mylist = preg_replace( '/^\\d+\\.\\s/', '', $mylist );
        $allresults = "";
        $wpai_heading_tag = sanitize_text_field( $_REQUEST["wpai_heading_tag"] );
        $wpai_modify_headings = intval( $_REQUEST["wpai_modify_headings"] );
        $is_generate_continue = intval( $_REQUEST["is_generate_continue"] );
        $hfHeadings = sanitize_text_field( $_REQUEST["hfHeadings"] );
        $hfHeadings2 = explode( ",", $hfHeadings );
        
        if ( $wpai_modify_headings == 1 && $is_generate_continue == 0 ) {
            foreach ( $mylist as $key => $value ) {
                echo  '<' . $wpai_heading_tag . '>' . $value . '</' . $wpai_heading_tag . '>' ;
            }
            die;
        } else {
            
            if ( $wpai_modify_headings == 1 && $is_generate_continue == 1 ) {
                $mylist = $hfHeadings2;
            } else {
            }
        
        }
        
        foreach ( $mylist as $key => $value ) {
            $withstyle = $value . '. ' . $style_text . ', ' . $tone_text . '.';
            // if avoid is not empty add it to the prompt
            if ( !empty(${$wpai_words_to_avoid}) ) {
                $withstyle = $value . '. ' . $style_text . ', ' . $tone_text . ', ' . $avoid_text . '.';
            }
            $complete = $open_ai->completion( [
                'model'             => 'text-davinci-003',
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
            
            $allresults = $allresults . $result;
        }
        //if myintro is not empty,calls the openai api
        
        if ( $wpai_add_intro == "1" ) {
            $completeintro = $open_ai->completion( [
                'model'             => 'text-davinci-003',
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
                echo  esc_html( $completeintro ) ;
                exit;
            } else {
                $completeintro = $completeintro->choices[0]->text;
                // trim the text
                $completeintro = trim( $completeintro );
                // add <h1>Introuction</h1> to the beginning of the text
                $completeintro = "<h1>" . $introduction . "</h1>" . $completeintro;
                // add intro to the beginning of the text
                $allresults = $completeintro . $allresults;
            }
        
        }
        
        // if wpai_add_faq is checked then call api with faq prompt
        
        if ( $wpai_add_faq == "1" ) {
            $completefaq = $open_ai->completion( [
                'model'             => 'text-davinci-003',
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
                echo  esc_html( $completefaq ) ;
                exit;
            } else {
                $completefaq = $completefaq->choices[0]->text;
                // trim the text
                $completefaq = trim( $completefaq );
                // add <h1>FAQ</h1> to the beginning of the text
                $completefaq = "<h2>" . $faq_heading . "</h2>" . $completefaq;
                // add intro to the beginning of the text
                $allresults = $allresults . $completefaq;
            }
        
        }
        
        //if myconclusion is not empty,calls the openai api
        
        if ( $wpai_add_conclusion == "1" ) {
            $completeconclusion = $open_ai->completion( [
                'model'             => 'text-davinci-003',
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
                echo  esc_html( $completeconclusion ) ;
                exit;
            } else {
                $completeconclusion = $completeconclusion->choices[0]->text;
                // trim the text
                $completeconclusion = trim( $completeconclusion );
                // add <h1>Conclusion</h1> to the beginning of the text
                $completeconclusion = "<h1>" . $conclusion . "</h1>" . $completeconclusion;
                // add intro to the beginning of the text
                $allresults = $allresults . $completeconclusion;
            }
        
        }
        
        // wpai_add_tagline is checked then call the openai api
        
        if ( $wpai_add_tagline == "1" ) {
            $completetagline = $open_ai->completion( [
                'model'             => 'text-davinci-003',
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
                echo  esc_html( $completetagline ) ;
                exit;
            } else {
                $completetagline = $completetagline->choices[0]->text;
                // trim the text
                $completetagline = trim( $completetagline );
                // add <p> to the beginning of the text
                $completetagline = "<p>" . $completetagline . "</p>";
                // add intro to the beginning of the text
                $allresults = $completetagline . $allresults;
            }
        
        }
        
        // if wpai_add_keywords_bold is checked then then find all keywords and bold them. keywords are separated by comma
        if ( $wpai_add_keywords_bold == "1" ) {
            // check to see at least one keyword is entered
            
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
                    $allresults = preg_replace( '/\\b' . $keyword . '\\b/', '<strong>' . $keyword . '</strong>', $allresults );
                }
            }
        
        }
        // if wpai_target_url and wpai_anchor_text is not empty then find wpai_anchor_text in the text and create a link using wpai_target_url
        if ( $wpai_target_url != "" && $wpai_anchor_text != "" ) {
            // create a link if anchor text found.. rules: 1. only for first occurance 2. exact match 3. case insensitive 4. if anchor text found inside any h1,h2,h3,h4,h5,h6, a then skip it. 5. use anchor text to create link dont replace it with existing text
            $allresults = preg_replace(
                '/(?<!<h[1-6]><a href=")(?<!<a href=")(?<!<h[1-6]>)(?<!<h[1-6]><strong>)(?<!<strong>)(?<!<h[1-6]><em>)(?<!<em>)(?<!<h[1-6]><strong><em>)(?<!<strong><em>)(?<!<h[1-6]><em><strong>)(?<!<em><strong>)\\b' . $wpai_anchor_text . '\\b(?![^<]*<\\/a>)(?![^<]*<\\/h[1-6]>)(?![^<]*<\\/strong>)(?![^<]*<\\/em>)(?![^<]*<\\/strong><\\/em>)(?![^<]*<\\/em><\\/strong>)/i',
                '<a href="' . $wpai_target_url . '">' . $wpai_anchor_text . '</a>',
                $allresults,
                1
            );
        }
        // if wpai_target_url_cta is not empty then call api to get cta text and create a link using wpai_target_url_cta
        
        if ( $wpai_target_url_cta != "" ) {
            // call api to get cta text
            $completecta = $open_ai->completion( [
                'model'             => 'text-davinci-003',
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
                echo  esc_html( $completecta ) ;
                exit;
            } else {
                $completecta = $completecta->choices[0]->text;
                // trim the text
                $completecta = trim( $completecta );
                // add <p> to the beginning of the text
                $completecta = "<p>" . $completecta . "</p>";
                
                if ( $wpai_cta_pos == "beg" ) {
                    $allresults = preg_replace(
                        '/(<h[1-6]>)/',
                        $completecta . ' $1',
                        $allresults,
                        1
                    );
                } else {
                    $allresults = $allresults . $completecta;
                }
            
            }
        
        }
        
        // if add image is checked then we should send api request to get image
        
        if ( $wpai_add_img == "1" ) {
            $imgresult = $open_ai->image( [
                "prompt"          => $wpai_preview_title,
                "n"               => 1,
                "size"            => $img_size,
                "response_format" => "url",
            ] );
            // we need to get url from above string.
            $imgresult = json_decode( $imgresult );
            $imgresult = $imgresult->data[0]->url;
            $imgresult = "<img src='" . $imgresult . "' alt='" . $wpai_preview_title . "' />";
            // get half of wpai_number_of_heading and insert image in the middle
            $half = intval( $wpai_number_of_heading ) / 2;
            $half = round( $half );
            $half = $half - 1;
            // use wpai_heading_tag to add heading tag to image
            $allresults = explode( "</" . $wpai_heading_tag . ">", $allresults );
            $allresults[$half] = $allresults[$half] . $imgresult;
            $allresults = implode( "</" . $wpai_heading_tag . ">", $allresults );
            print_r( $allresults );
            die;
        } else {
            print_r( $allresults );
            die;
        }
    
    }
    
    function wpaicg_load_db_vaule_js()
    {
        global  $post ;
        ?>

		<script type="text/javascript">
			jQuery(document).ready(function($) {
				jQuery('.wpcgai_lds-ellipsis').hide();
				jQuery('#wpcgai_load_plugin_settings').on('click', function(e) {
					var h1 = document.getElementsByClassName('wpcgai_lds-ellipsis')[0],

						seconds = 0,
						minutes = 0,
						t;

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


						h1.innerHTML = "Generating content.. Please wait.. <br>" + (minutes ? (minutes > 9 ? minutes : "0" + minutes) : "00") + ":" + (seconds > 9 ? seconds : "0" + seconds);

						timer();
					}

					function timer() {
						t = setTimeout(add, 1000);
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


					console.log("prompt input", wpai_preview_title)
					console.log("number of heading", wpai_number_of_heading)
					console.log("add img", wpai_add_img)
					console.log("language", wpai_language)
					console.log("add intro", wpai_add_intro)
					console.log("add conclusion", wpai_add_conclusion)
					console.log("writing style", wpai_writing_style)
					console.log("writing tone", wpai_writing_tone)
					console.log("keywords", wpai_keywords)
					console.log("keyword bold: ", $("#wpai_add_keywords_bold").val())
					console.log("heading tag: ", $("#wpai_heading_tag").val())
					console.log("words to avoid: ", $("#wpai_words_to_avoid").val())
					console.log("add tagline: ", $("#wpai_add_tagline").val())
					console.log("add faq: ", $("#wpai_add_faq").val())
					console.log("target url: ", $("#wpai_target_url").val())
					console.log("anchor text: ", $("#wpai_anchor_text").val())
					console.log("target url cta: ", $("#wpai_target_url_cta").val())
					console.log("cta pos: ", $("#wpai_cta_pos").val())

					var wpai_modify_headings = $('#wpai_modify_headings').val();
					var is_generate_continue = $('#is_generate_continue').val();
					var hfHeadings = $("#hfHeadings").val();
					
					$('#is_generate_continue').val(0);
					
					$('.wpcgai_menu_editor').html('');
					
					e.preventDefault();

					jQuery('.wpcgai_lds-ellipsis').show();
					timer();
					var data = {
						'action': 'wpaicg_load_values',
						'ai_post_id': '<?php 
        echo  esc_html( $post->ID ) ;
        ?>',
						'wpai_preview_title': wpai_preview_title,
						'wpai_number_of_heading': wpai_number_of_heading,
						'wpai_add_img': wpai_add_img,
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
					};
					$('#wpcgai_preview_box').text('');
					$('#wpcgai_preview_box').val('');
					jQuery.post(ajaxurl, data, function(response)
					{

						
						jQuery('#wpcgai_preview_box').val(response);
						jQuery('.wpcgai_lds-ellipsis').hide();
						h1.textContent = "00:00:00";
						clearTimeout(t);
						
						
						if(wpai_modify_headings == 1 && is_generate_continue == 0)
						{
							//console.log('poup');
							//var str = response;
							var str = $('#wpcgai_preview_box').val();
							$('#wpcgai_preview_box').text('');
							$('#wpcgai_preview_box').val('');
							var html = $.parseHTML(str);
							
							var headings_array = [];
							$.each( html, function( i, el )
								   {
								if(el.nodeName == 'H1' || el.nodeName == 'h1' || el.nodeName == '#H1' || el.nodeName == '#h1' || 
								  el.nodeName == 'H2' || el.nodeName == 'h2' || el.nodeName == '#H2' || el.nodeName == '#h2' ||
								  el.nodeName == 'H3' || el.nodeName == 'h3' || el.nodeName == '#H3' || el.nodeName == '#h3' ||
								   el.nodeName == 'H4' || el.nodeName == 'h4' || el.nodeName == '#H4' || el.nodeName == '#h4' ||
								   el.nodeName == 'H5' || el.nodeName == 'h5' || el.nodeName == '#H5' || el.nodeName == '#h5' ||
								   el.nodeName == 'H6' || el.nodeName == 'h6' || el.nodeName == '#H6' || el.nodeName == '#h6')
								{
									

										headings_array.push(el.textContent);
								}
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
							
							$('#myModal').fadeIn('wpcgai_show');
							$('.modal-backdrop').show();
						}
						else
						{
							jQuery('#wpcgai_load_draft_settings').show();
						}
					});	
				});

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
				<li>Go to posts and create a "New post"</li>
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
			<p>Cloudflare’s default connection timeout is <b>100 seconds</b>. This means that if you are using Cloudflare’s free plan and do not receive all responses from OpenAI within 100 seconds, Cloudflare will timeout and you will not see any content being generated. Enterprise customers can increase this timeout up to <b>6000 seconds</b> through the Cloudflare API or by contacting customer support.</p>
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
                
                $message = "Records successfully updated!";
            }
        
        }
        
        ?>
		<?php 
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
	<li><a href="#tabs-3">How to Use?</a></li>
  </ul>
  
 
<div id="tabs-1">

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

<div class="wpcgai_form_row">
  <label class="wpcgai_label">DALL-E Image Size:</label>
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
		</select>
<a class="wpcgai_help_link" href="https://gptaipower.com/supported-languages/" target="_blank">?</a>
</div>

<div class="wpcgai_form_row">
  <label class="wpcgai_label">Number of Headings:</label>
	<input type="text" class="regular-text" id="label_wpai_number_of_heading"  name="wpaicg_settings[wpai_number_of_heading]" value="<?php 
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
			<option value="analy" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'analy' ? 'selected' : '' ) ;
        ?>>Analytical</option>
			<option value="argum" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'argum' ? 'selected' : '' ) ;
        ?>>Argumentative</option>
			<option value="creat" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'creat' ? 'selected' : '' ) ;
        ?>>Creative</option>
			<option value="criti" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'criti' ? 'selected' : '' ) ;
        ?>>Critical</option>
			<option value="descr" <?php 
        echo  ( esc_html( __( $existingValue['wpai_writing_style'], "wp-ai-content-generator" ) ) == 'descr' ? 'selected' : '' ) ;
        ?>>Descriptive</option>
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
				
			<!-- add text PREMIUM FEATURES -->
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
        ?>
		<h2>How to Use the GPT3 AI Content Writer & Generator Settings</h2>
		<p>1. Go to <a href="<?php 
        echo  esc_html( $new_post_url ) ;
        ?>">Add New Post</a> or <a href="<?php 
        echo  esc_html( $new_post_url ) ;
        ?>?post_type=page">Add New Page</a> or <a href="<?php 
        echo  esc_html( $single_content_page_url ) ;
        ?>">Single Content Writer Page</a>.</p>
		<p>2. Scroll down and find the GPT3 AI Content Writer & Generator box.</p>
		<p>3. Enter your title and click the Generate button.</p>
		<p>4. Click the Save Draft button.</p>
		<p>5. If you are happy with the generated content, click the Publish button.</p>
		<p>6. Done!</p>
		<p><i><b>Note1:</b> Please do not forget to get your api key from <a href="https://beta.openai.com/account/api-keys" target="_blank">OpenAI</a> and enter it in <a href="<?php 
        echo  admin_url( 'admin.php?page=wpaicg' ) ;
        ?>">the settings.</a></i></p>
		<p><i><b>Note2:</b> If you are using Cloudflare, please <a href="https://gptaipower.com/why-is-my-content-generation-process-taking-too-long/" target="_blank">read this</a>.</i></p>
		<p><i><b>Note3:</b> If you are using WP Rocket caching plugin, please de-activate and re-activate your caching plugin.</i></p>
		</div>
</div>


			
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
        $data = array(
            'ID'           => $_POST['post_id'],
            'post_content' => $_POST['content'],
        );
        $p_ = wp_update_post( $data );
        wp_send_json( $p_ );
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
        
        if ( get_post( $post_id )->post_status == 'draft' ) {
            remove_action( 'save_post', [ 'Wp_Ai_Content_Generator_Admin', 'save' ] );
            $my_post = array(
                'ID'          => $post_id,
                'post_status' => 'draft',
            );
            if ( isset( $_POST['_wporg_preview_title'] ) && $_POST['_wporg_preview_title'] != '' ) {
                $my_post['post_title'] = $_POST['_wporg_preview_title'];
            }
            if ( isset( $_POST['_wporg_generated_text'] ) && $_POST['_wporg_generated_text'] != '' ) {
                $my_post['post_content'] = $_POST['_wporg_generated_text'];
            }
            wp_update_post( $my_post );
            // re-hook this function
            add_action( 'save_post', [ 'Wp_Ai_Content_Generator_Admin', 'save' ] );
        }
        
        if ( array_key_exists( '_save_draft', $_POST ) ) {
            
            if ( !wp_is_post_revision( $post_id ) ) {
                // unhook this function so it doesn't loop infinitely
                remove_action( 'save_post', [ 'Wp_Ai_Content_Generator_Admin', 'save' ] );
                $my_post = array(
                    'ID'           => $post_id,
                    'post_title'   => $_POST['_wporg_preview_title'],
                    'post_content' => $_POST['_wporg_generated_text'],
                );
                wp_update_post( $my_post );
                // re-hook this function
                add_action( 'save_post', [ 'Wp_Ai_Content_Generator_Admin', 'save' ] );
            }
        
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
            }
        
        }
        
        ?>

		<table width="100%">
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
						<input type="text" class="wpcgai_input" disabled placeholder="Available in Pro">
					</td>
				</tr>
				<tr>
					<td><label style="font-weight: bold;" for="label_keywords_bold"><?php 
        echo  esc_html( __( "Make Keywords Bold?", "wp-ai-content-generator" ) ) ;
        ?></label></td>
				</tr>
				<tr>
				<td>
						<input type="checkbox" disabled id="wpai_add_keywords_bold" class="wpai-content-title-input" name="_wporg_add_keywords_bold" value="0">Available in Pro</td>
				</tr>
				<tr>
					<td><label style="font-weight: bold;" for="label_words_to_avoid"><?php 
        echo  esc_html( __( "Keywords to Avoid? (Use comma to seperate keywords)", "wp-ai-content-generator" ) ) ;
        ?></label></td>
				</tr>
				<tr>
					<td>
						<input type="text" class="wpcgai_input" disabled placeholder="Available in Pro">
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
				<td><input type="number" placeholder="e.g. 5" id="wpai_number_of_heading" class="wpcgai_input" name="_wporg_number_of_heading" value="<?php 
        echo  esc_html( $_wporg_number_of_heading ) ;
        ?>">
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
						<option value="analy" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'analy' ? 'selected' : '' ) ;
        ?>>Analytical</option>
						<option value="argum" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'argum' ? 'selected' : '' ) ;
        ?>>Argumentative</option>
						<option value="creat" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'creat' ? 'selected' : '' ) ;
        ?>>Creative</option>
						<option value="criti" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'criti' ? 'selected' : '' ) ;
        ?>>Critical</option>
						<option value="descr" <?php 
        echo  ( esc_html( __( $_wporg_writing_style, "wp-ai-content-generator" ) ) == 'descr' ? 'selected' : '' ) ;
        ?>>Descriptive</option>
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
				<td><input type="checkbox" value="0" disabled>Available in Pro</td>
				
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
			</tr>
			<tr>
				<td>
				<textarea id="wpcgai_preview_box" name="_wporg_generated_text" rows="20" cols="20" class="wpai-content-generator-textarea"><?php 
        echo  esc_html( $_wporg_generated_text ) ;
        echo  esc_html( $value ) ;
        ?></textarea>
                    <?php 
        echo  esc_html( $value ) ;
        ?></textarea>
                </td>
			</tr>
			<tr>
				<td>
                    <div class="btn-group" style="display:flex; gap:20px;">
                        <button type="submit" name="get_preview" id="wpcgai_load_plugin_settings" class="button button-primary button-large">Generate</button>
                        <!-- <input type="hidden" name="_save_draft" value="draft">   -->
						<input type="submit" style="display:none;" name="action_save_draft" id="wpcgai_load_draft_settings" class="button button-large" value="Save Draft">
                    </div>
                </td>                
			</tr>
		</table>
		<div class="wpcgai_lds-ellipsis">
			<div></div>
			<div></div>
			<div></div>
			<div></div>
		</div>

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
		e.stopPropagation();
	});
	
	jQuery("#wpcgai_add_new_heading").on("click", function(e)
	{
		var randomnum = Math.floor((Math.random() * 100000) + 1);
		
		var itemTemplate = "<li><div>";

		itemTemplate += "<input type='text' id='text' value='' placeholder='Type heading text...' style='width: 90%;'/>";		
		
		itemTemplate += "<span class='wpcgai_sort_heading'><i class='fa fa-bars'></i></span>";
		
		itemTemplate += "<span id='wpcgai_remove_heading'><i class='fa fa-trash-o'></i></span>";
		
		itemTemplate += "<div style='display: none;'><span id='identifier'>" + randomnum + "</span>";
		itemTemplate += "</div>";
		itemTemplate += "</div></li>";
		jQuery(".wpcgai_menu_editor").append(itemTemplate);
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