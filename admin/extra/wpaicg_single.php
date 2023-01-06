<div class="wrap">
    <div id="poststuff">
        <div id="postexcerpt" class="postbox">
            <div class="postbox-header">
                <h2 class="hndle ui-sortable-handle">Single Content Writer</h2>
            </div>
            <div class="inside">
                <form class="wpaicg-single-content-form" id="wpaicg-single-content-form">
                <?php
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
                                <button type="button" name="get_preview" id="wpcgai_load_plugin_settings" class="button button-primary button-large">Generate</button>
                                <!-- <input type="hidden" name="_save_draft" value="draft">   -->
                                <button type="button" style="display:none;" name="action_save_draft" id="wpcgai_load_draft_settings" class="button button-large">Save Draft</button>
                            </div>
                        </td>
                    </tr>
                </table>
                </form>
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
                    function URLSearchParams2JSON_2(STRING) {
                        var searchParams = new URLSearchParams(STRING);
                        var object = {};
                        searchParams.forEach((value, key) => {
                            var keys = key.split('.'),
                                last = keys.pop();
                            keys.reduce((r, a) => r[a] = r[a] || {}, object)[last] = value;
                        });
                        return object;
                    }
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
                        jQuery('#wpcgai_load_draft_settings').click(function(){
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
                                var data = jQuery('.wpaicg-single-content-form').serialize();
                                data = data+'&title='+title+'&content='+content+'&action=wpaicg_save_draft_post_extra';
                                // var data_json = URLSearchParams2JSON_2(data);
                                jQuery.ajax({
                                    url: '<?php echo admin_url('admin-ajax.php')?>',
                                    data: data,
                                    dataType: 'html',
                                    type: 'POST',
                                    beforeSend: function (){
                                        wpaicg_draft_btn.attr('disabled','disabled');
                                        wpaicg_draft_btn.append('<span class="spinner"></span>');
                                        wpaicg_draft_btn.find('.spinner').css('visibility','unset');
                                    },
                                    success: function (res){
                                        res = res.replace('post{','{');
                                        res = JSON.parse(res);
                                        wpaicg_draft_btn.removeAttr('disabled');
                                        wpaicg_draft_btn.find('.spinner').remove();
                                        if(res.status === 'success'){
                                            window.location.href = '<?php echo admin_url('post.php')?>?post='+res.id+'&action=edit';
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
            </div>
        </div>
    </div>
</div>
