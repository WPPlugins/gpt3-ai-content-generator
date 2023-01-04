<?php
global $wpdb;

?>
<style>
    .text-center{
        text-align: center;
    }
    .wpaicg_generator_button .spinner{
        display: none;
    }
    .button.wpaicg_generator_stop{
        display: none;
    }
</style>
<div class="wrap fs-section">
    <h2 class="nav-tab-wrapper">
        <a href="javascript:void(0)" class="nav-tab nav-tab-active">Playground</a>
    </h2>
    <div id="poststuff">
        <div id="fs_account">
            <table class="form-table">
                <tbody>
                <tr>
                    <th scope="row">Enter your prompt</th>
                    <td>
                        <input type="text" class="regular-text wpaicg_prompt" value="Write a product description about: Training Socks.">
                        &nbsp;<button class="button wpaicg_generator_button"><span class="spinner"></span>Generate</button>
                        &nbsp;<button class="button button-primary wpaicg_generator_stop">Stop</button>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Result</th>
                    <td>
                        <?php
                        wp_editor('','wpaicg_generator_result', array('media_buttons' => true, 'textarea_name' => 'wpaicg_generator_result'));
                        ?>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
    jQuery(document).ready(function ($){
        var wpaicg_generator_working = false;
        var eventGenerator = false;
        var wpaicg_limitLines = 10;
        function stopOpenAIGenerator(){
            $('.wpaicg_generator_stop').hide();
            wpaicg_generator_working = false;
            $('.wpaicg_generator_button .spinner').hide();
            $('.wpaicg_generator_button').removeAttr('disabled');
            eventGenerator.close();
        }
        $('.wpaicg_generator_button').click(function(){
            var btn = $(this);
            var title = $('.wpaicg_prompt').val();
            if(!wpaicg_generator_working && title !== ''){
                var count_line = 0;
                var wpaicg_generator_result = $('.wpaicg_generator_result');
                btn.attr('disabled','disabled');
                btn.find('.spinner').show();
                btn.find('.spinner').css('visibility','unset');
                wpaicg_generator_result.val('');
                wpaicg_generator_working = true;
                $('.wpaicg_generator_stop').show();
                eventGenerator = new EventSource('<?php echo esc_html(WPAICG_PLUGIN_URL);?>admin/openai-generator.php?title='+title);
                var editor = tinyMCE.get('wpaicg_generator_result');
                var basicEditor = true;
                if ( $('#wp-wpaicg_generator_result-wrap').hasClass('tmce-active') && editor ) {
                    basicEditor = false;
                }
                var currentContent = '';
                eventGenerator.onmessage = function (e) {
                    if(basicEditor){
                        currentContent = $('#wpaicg_generator_result').val();
                    }
                    else{
                        currentContent = editor.getContent();
                        currentContent = currentContent.replace(/<\/?p(>|$)/g, "");
                    }
                    if(e.data === "[DONE]"){
                        count_line += 1;
                        if(basicEditor) {
                            $('#wpaicg_generator_result').val(currentContent+'<br><br>');
                        }
                        else{
                            editor.setContent(currentContent+'<br><br>');
                        }
                    }
                    else{
                        if(basicEditor){
                            $('#wpaicg_generator_result').val(currentContent+JSON.parse(e.data).choices[0].text);
                        }
                        else{
                            editor.setContent(currentContent+JSON.parse(e.data).choices[0].text);
                        }
                    }
                    if(count_line === wpaicg_limitLines){
                        stopOpenAIGenerator();
                    }
                };
                eventGenerator.onerror = function (e) {
                };
            }
        });
        $('.wpaicg_generator_stop').click(function (){
            stopOpenAIGenerator();
        })
    })
</script>