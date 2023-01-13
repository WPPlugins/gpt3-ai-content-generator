<?php
require_once __DIR__.'/../../../../../wp-load.php';
global $wpdb;
header('Content-type: text/event-stream');
header('Cache-Control: no-cache');
if(isset($_REQUEST['title']) && !empty($_REQUEST['title'])) {
    $wpaicg_prompt = sanitize_text_field($_REQUEST['title']);
    $wpaicgTable = $wpdb->prefix . 'wpaicg';
    $sql = sprintf('SELECT `temperature`, `max_tokens`, `top_p`, `best_of`, `frequency_penalty`, `presence_penalty`, `img_size`,`api_key` FROM ' . $wpaicgTable . ' where name="wpaicg_settings"');
    $wpaicg_settings = $wpdb->get_row($sql);
    if ($wpaicg_settings && isset($wpaicg_settings->api_key) && !empty($wpaicg_settings->api_key)) {
        $wpaicg_chat_temperature = get_option('wpaicg_chat_temperature',$wpaicg_settings->temperature);
        $wpaicg_chat_max_tokens = get_option('wpaicg_chat_max_tokens',$wpaicg_settings->max_tokens);
        $wpaicg_chat_frequency_penalty = get_option('wpaicg_chat_frequency_penalty',$wpaicg_settings->frequency_penalty);
        $wpaicg_chat_presence_penalty = get_option('wpaicg_chat_presence_penalty',$wpaicg_settings->presence_penalty);
        $wpaicg_args = array(
            'prompt' => $wpaicg_prompt,
            'temperature' => (float)$wpaicg_chat_temperature,
            "max_tokens" => (float)$wpaicg_chat_max_tokens,
            "frequency_penalty" => (float)$wpaicg_chat_frequency_penalty,
            "presence_penalty" => (float)$wpaicg_chat_presence_penalty,
            "stream" => true,
        );
        $wpaicg_openai = new \Orhanerday\OpenAi\OpenAi($wpaicg_settings->api_key);
        $wpaicg_openai->completion($wpaicg_args, function ($curl_info, $data){
            echo $data;
            echo PHP_EOL;
            ob_flush();
            flush();
            return strlen($data);
        });
    }
}
