<?php
set_time_limit(0);
$wpaicg_running = __DIR__.'/wpaicg_running.txt';
if(!file_exists($wpaicg_running)) {
    $wpaicg_file = fopen($wpaicg_running, "a") or die("Unable to open file!");
    $txt = 'running';
    fwrite($wpaicg_file, $txt);
    fclose($wpaicg_file);
    @chmod($wpaicg_running,0777);
    require_once __DIR__ . '/../../../wp-load.php';
    $wpaicg_generator_content = \WPAICG\WPAICG_Extra::get_instance();
    $wpaicg_generator_content->wpaicg_bulk_generator();
    @unlink($wpaicg_running);
}
