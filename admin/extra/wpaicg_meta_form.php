<div class="wpaicg_grid_form" id="wpaicg-post-form">
    <div class="wpaicg_grid_form_2">
        <div class="mb-5">
            <input type="text" id="wpai_preview_title" placeholder="Title: e.g. Mobile Phones" class="wpaicg-input" name="_wporg_preview_title" value="<?php 
echo  esc_html( $_wporg_preview_title ) ;
?>">
        </div>
        <div class="mb-5">
            <div class="wpaicg-tabs">
                <ul>
                    <li id="wpaicg-seo-tab-content" data-target="wpaicg-tab-generated-text" class="wpaicg-active">Content</li>
                    <li id="wpaicg-seo-tab-item" data-target="wpaicg-seo-tab" class="<?php 
echo  ( !empty($post->post_excerpt) ? 'wpaicg-has-seo' : '' ) ;
?>">SEO</li>
                </ul>
                <div class="wpaicg-tab-content">
                    <div id="wpaicg-tab-generated-text">
                        <textarea id="wpcgai_preview_box" name="_wporg_generated_text" rows="20" cols="20" class="wpai-content-generator-textarea"></textarea>
                    </div>
                    <div id="wpaicg-seo-tab" style="display: none">
                        <p>Meta Description</p>
                        <textarea id="wpaicg-meta-description" name="_wpaicg_meta_description" rows="20" cols="20"></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-5">
            <button type="button" name="get_preview" id="wpcgai_load_plugin_settings" class="button button-primary button-large">Generate</button>
            <button type="button" style="display:none;" name="action_save_draft" id="wpcgai_save_draft_post_action" class="button button-large">Save Draft</button>
        </div>
    </div>
    <div class="wpaicg_grid_form_1">
        <div class="wpaicg-collapse wpaicg-collapse-active">
            <div class="wpaicg-collapse-title"><span>-</span> Language, Styles and Tones</div>
            <div class="wpaicg-collapse-content">
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="label_title"><?php 
echo  esc_html( __( "Language", "wp-ai-content-generator" ) ) ;
?></label>
                    <select class="wpaicg-input" name="_wporg_language" id="wpai_language">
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
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_writing_style"><?php 
echo  esc_html( __( "Writing Style", "wp-ai-content-generator" ) ) ;
?></label>
                    <select name="_wporg_writing_style" id="wpai_writing_style" class="wpaicg-input">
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
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_writing_tone"><?php 
echo  esc_html( __( "Writing Tone", "wp-ai-content-generator" ) ) ;
?></label>
                    <select name="_wporg_writing_tone" id="wpai_writing_tone" class="wpaicg-input">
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
                </div>
            </div>
        </div>
        <div class="wpaicg-collapse">
            <div class="wpaicg-collapse-title"><span>+</span>Headings</div>
            <div class="wpaicg-collapse-content">
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_number_of_heading"><?php 
echo  esc_html( __( "How many headings?", "wp-ai-content-generator" ) ) ;
?></label>
                    <select id="wpai_number_of_heading" name="_wporg_number_of_heading">
                        <?php 
for ( $i = 1 ;  $i < 16 ;  $i++ ) {
    echo  '<option' . (( $_wporg_number_of_heading == $i ? ' selected' : '' )) . ' value="' . $i . '">' . $i . '</option>' ;
}
?>
                    </select>
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_heading_tag"><?php 
echo  esc_html( __( "Heading Tag?", "wp-ai-content-generator" ) ) ;
?></label>
                    <select name="_wporg_heading_tag" id="wpai_heading_tag" class="wpaicg-input">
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
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_modify_headings2"><?php 
echo  esc_html( __( "Modify Headings?", "wp-ai-content-generator" ) ) ;
?></label>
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
                </div>
            </div>
        </div>
        <div class="wpaicg-collapse">
            <div class="wpaicg-collapse-title"><span>+</span>Keywords</div>
            <div class="wpaicg-collapse-content">
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="label_keywords"><?php 
echo  esc_html( __( "Add Keywords?", "wp-ai-content-generator" ) ) ;
?></label>
                    <?php 
?>
                        <input type="text" class="wpcgai_input" disabled placeholder="Available in Pro">
                        <?php 
?>
                    <p class="wpaicg-help-text"><?php 
echo  esc_html( __( '(Use comma to seperate keywords)', 'wp-ai-content-generator' ) ) ;
?></p>
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="label_words_to_avoid"><?php 
echo  esc_html( __( "Keywords to Avoid?", "wp-ai-content-generator" ) ) ;
?></label>
                    <?php 
?>
                        <input type="text" class="wpcgai_input" disabled placeholder="Available in Pro">
                        <?php 
?>
                    <p class="wpaicg-help-text"><?php 
echo  esc_html( __( '(Use comma to seperate keywords)', 'wp-ai-content-generator' ) ) ;
?></p>
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="label_keywords_bold"><?php 
echo  esc_html( __( "Make Keywords Bold?", "wp-ai-content-generator" ) ) ;
?></label>
                    <?php 
?>
                        <input type="checkbox" disabled id="wpai_add_keywords_bold" class="wpai-content-title-input" name="_wporg_add_keywords_bold" value="0">Available in Pro
                        <?php 
?>
                </div>
            </div>
        </div>
        <div class="wpaicg-collapse">
            <div class="wpaicg-collapse-title"><span>+</span>Image</div>
            <div class="wpaicg-collapse-content">
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_add_img2"><?php 
echo  esc_html( __( "Add Image?", "wp-ai-content-generator" ) ) ;
?></label>
                    <input type="checkbox" name="_wporg_add_img2" id="wpai_add_img2" class="wpai-content-title-input"
                           value="<?php 
echo  ( esc_html( $_wporg_add_img ) == 1 ? "1" : "0" ) ;
?>" <?php 
echo  ( esc_html( $_wporg_add_img ) == 1 ? "checked" : "" ) ;
?> />
                    <input type="hidden" id="wpai_add_img" name="_wporg_add_img" class="wpai-content-title-input" value="<?php 
echo  ( esc_html( $_wporg_add_img ) == 1 ? "1" : "0" ) ;
?>" />
                </div>
                <div class="mb-5">
                    <?php 
$_wpaicg_image_featured = get_option( '_wpaicg_image_featured', false );
?>
                    <label class="wpaicg-form-label" for="_wpaicg_image_featured"><?php 
echo  esc_html( __( "Featured Image?", "wp-ai-content-generator" ) ) ;
?></label>
                    <input<?php 
echo  ( $_wpaicg_image_featured ? ' checked' : '' ) ;
?> type="checkbox" name="wpaicg_image_featured" id="_wpaicg_image_featured" value="1" />
                </div>
                <div class="mb-5">
                    <?php 
$_wporg_img_size = $result->img_size;
?>
                    <label class="wpaicg-form-label" for="_wporg_img_size"><?php 
echo  esc_html( __( "Image Size?", "wp-ai-content-generator" ) ) ;
?></label>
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
                </div>
                <div class="mb-5">
                    <?php 
$_wporg_img_style = get_option( '_wpaicg_image_style', '' );
?>
                    <label class="wpaicg-form-label" for="_wporg_img_style"><?php 
echo  esc_html( __( "Image Style", "wp-ai-content-generator" ) ) ;
?></label>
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
                </div>
            </div>
        </div>
        <div class="wpaicg-collapse">
            <div class="wpaicg-collapse-title"><span>+</span>Additional Content</div>
            <div class="wpaicg-collapse-content">
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_add_tagline2"><?php 
echo  esc_html( __( "Add Tagline?", "wp-ai-content-generator" ) ) ;
?></label>
                    <input type="checkbox" id="wpai_add_tagline2"  name="_wporg_add_tagline2" class="wpai-content-title-input"
                           value="<?php 
echo  ( esc_html( $_wporg_add_tagline ) == 1 ? "1" : "0" ) ;
?>" <?php 
echo  ( esc_html( $_wporg_add_tagline ) == 1 ? "checked" : "" ) ;
?> />
                    <input type="hidden" id="wpai_add_tagline" name="_wporg_add_tagline" class="wpai-content-title-input" value="<?php 
echo  ( esc_html( $_wporg_add_tagline ) == 1 ? "1" : "0" ) ;
?>" />
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_add_intro2"><?php 
echo  esc_html( __( "Add Introduction?", "wp-ai-content-generator" ) ) ;
?></label>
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
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_add_conclusion2"><?php 
echo  esc_html( __( "Add Conclusion?", "wp-ai-content-generator" ) ) ;
?></label>
                    <input type="checkbox" id="wpai_add_conclusion2" name="_wporg_add_conclusion2" class="wpai-content-title-input"
                           value="<?php 
echo  ( esc_html( $_wporg_add_conclusion ) == 1 ? "1" : "0" ) ;
?>" <?php 
echo  ( esc_html( $_wporg_add_conclusion ) == 1 ? "checked" : "" ) ;
?> />
                    <input type="hidden" id="wpai_add_conclusion" name="_wporg_add_conclusion" class="wpai-content-title-input" value="<?php 
echo  ( esc_html( $_wporg_add_conclusion ) == 1 ? "1" : "0" ) ;
?>" />
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="label_faq"><?php 
echo  esc_html( __( "Add Q&A?", "wp-ai-content-generator" ) ) ;
?></label>
                    <?php 
?>
                        <input type="checkbox" value="0" disabled>Available in Pro
                        <?php 
?>
                </div>
            </div>
        </div>
        <div class="wpaicg-collapse">
            <div class="wpaicg-collapse-title"><span>+</span>Links</div>
            <div class="wpaicg-collapse-content">
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_anchor_text"><?php 
echo  esc_html( __( "Anchor Text?", "wp-ai-content-generator" ) ) ;
?></label>
                    <input type="text" id="wpai_anchor_text" placeholder="e.g. battery life" class="wpaicg-input" name="_wporg_anchor_text" value="<?php 
echo  esc_html( $_wporg_anchor_text ) ;
?>">
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_target_url"><?php 
echo  esc_html( __( "Target URL?", "wp-ai-content-generator" ) ) ;
?></label>
                    <input type="url" id="wpai_target_url" placeholder="https://..." class="wpaicg-input" name="_wporg_target_url" value="<?php 
echo  esc_html( $_wporg_target_url ) ;
?>">
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_target_url_cta"><?php 
echo  esc_html( __( "Add Call-to-Action?", "wp-ai-content-generator" ) ) ;
?></label>
                    <input type="url" id="wpai_target_url_cta" placeholder="https://..." class="wpaicg-input" name="_wporg_target_url_cta" value="<?php 
echo  esc_html( $_wporg_target_url_cta ) ;
?>">
                    <p class="wpaicg-help-text"><?php 
echo  esc_html( __( 'Enter target URL.', 'wp-ai-content-generator' ) ) ;
?></p>
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpai_cta_pos"><?php 
echo  esc_html( __( "CTA Position?", "wp-ai-content-generator" ) ) ;
?></label>
                    <select class="wpaicg-input" name="_wporg_cta_pos" id="wpai_cta_pos">
                        <option value="beg" <?php 
echo  ( esc_html( __( $_wporg_cta_pos, "wp-ai-content-generator" ) ) == 'beg' ? 'selected' : '' ) ;
?>>Beginning</option>
                        <option value="end" <?php 
echo  ( esc_html( __( $_wporg_cta_pos, "wp-ai-content-generator" ) ) == 'end' ? 'selected' : '' ) ;
?>>End</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="wpaicg-collapse">
            <div class="wpaicg-collapse-title"><span>+</span>SEO</div>
            <div class="wpaicg-collapse-content">
                <div class="mb-5">
                    <?php 
$_wpaicg_seo_meta_desc = get_option( '_wpaicg_seo_meta_desc', false );
?>
                    <label class="wpaicg-form-label" for="wpaicg_seo_meta_desc"><?php 
echo  esc_html( __( "Meta Description?", "wp-ai-content-generator" ) ) ;
?></label>
                    <input<?php 
echo  ( $_wpaicg_seo_meta_desc ? ' checked' : '' ) ;
?> type="checkbox" name="wpaicg_seo_meta_desc" id="wpaicg_seo_meta_desc" class="wpai-content-title-input" value="1" />
                </div>
                <div class="mb-5">
                    <label class="wpaicg-form-label" for="wpaicg_seo_meta_desc"><?php 
echo  esc_html( __( "Tags", "wp-ai-content-generator" ) ) ;
?></label>
                    <input style="width: 100%;" type="text" name="wpaicg_post_tags" id="wpaicg_post_tags" class="wpcgai_input" value="" />
                    <p class="wpaicg-help-text">(Use comma to seperate tags)</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    jQuery(document).ready(function ($){
        $('.wpaicg-collapse-title').click(function (){
            if(!$(this).hasClass('wpaicg-collapse-active')){
                $('.wpaicg-collapse').removeClass('wpaicg-collapse-active');
                $('.wpaicg-collapse-title span').html('+');
                $(this).find('span').html('-');
                $(this).parent().addClass('wpaicg-collapse-active');
            }
        })
    })
</script>
