<?php
set_time_limit(0);
error_reporting(E_ALL);
ini_set("log_errors", 1);
ini_set("error_log", __DIR__."/php-error.log");
$wpaicg_running = __DIR__.'/wpaicg_running.txt';
if(!file_exists($wpaicg_running)) {
    $wpaicg_file = fopen($wpaicg_running, "a") or die("Unable to open file!");
    $txt = 'running';
    fwrite($wpaicg_file, $txt);
    fclose($wpaicg_file);
    try {
        $_SERVER["REQUEST_METHOD"] = 'GET';
        chmod($wpaicg_running,0777);
        require_once __DIR__ . '/../../../wp-load.php';
        $wpaicg_generator_content = \WPAICG\WPAICG_Extra::get_instance();
        $wpaicg_generator_content->wpaicg_bulk_generator();
    }
    catch (\Exception $exception){
        $wpaicg_error = __DIR__.'/wpaicg_error.txt';
        $wpaicg_file = fopen($wpaicg_error, "a") or die("Unable to open file!");
        $txt = $exception->getMessage();
        fwrite($wpaicg_file, $txt);
        fclose($wpaicg_file);

    }
    @unlink($wpaicg_running);
}
