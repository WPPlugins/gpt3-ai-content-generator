<?php
namespace WPAICG;
if(!class_exists('WPAICG_FineTune')){
    class WPAICG_FineTune
    {
        private static  $instance = null ;

        public static function get_instance()
        {
            if ( is_null( self::$instance ) ) {
                self::$instance = new self();
            }
            return self::$instance;
        }

        public function __construct()
        {
            add_action('wp_ajax_wpaicg_finetune_upload', [$this,'wpaicg_finetune_upload']);
            add_action('wp_ajax_wpaicg_get_finetune_file', [$this,'wpaicg_get_finetune_file']);
            add_action('wp_ajax_wpaicg_get_finetune', [$this,'wpaicg_get_finetune']);
            add_action('wp_ajax_wpaicg_create_finetune', [$this,'wpaicg_create_finetune']);
            add_action('wp_ajax_wpaicg_finetune_events', [$this,'wpaicg_finetune_events']);
            add_action('wp_ajax_wpaicg_delete_finetune_file', [$this,'wpaicg_delete_finetune_file']);
            add_action('wp_ajax_wpaicg_delete_finetune', [$this,'wpaicg_delete_finetune']);
            add_action('wp_ajax_wpaicg_cancel_finetune', [$this,'wpaicg_cancel_finetune']);
            add_action('wp_ajax_wpaicg_other_finetune', [$this,'wpaicg_other_finetune']);
            add_action('wp_ajax_wpaicg_fetch_finetunes', [$this,'wpaicg_finetunes']);
            add_action('wp_ajax_wpaicg_fetch_finetune_files', [$this,'wpaicg_files']);
            add_action('wp_ajax_wpaicg_download', [$this,'wpaicg_download']);
            add_action('wp_ajax_wpaicg_create_finetune_modal', [$this,'wpaicg_create_finetune_modal']);
        }

        public function wpaicg_create_finetune_modal()
        {
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            $models = $this->wpaicg_get_models();
            if($models){
                $wpaicg_result['status'] = 'success';
                $wpaicg_result['data'] = $models;
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_get_models()
        {
            $result = false;
            $open_ai = WPAICG_OpenAI::get_instance()->openai();
            if ($open_ai) {
                $result = $open_ai->listModels();
                $json_parse = json_decode($result);
                if(isset($json_parse->error)){
                    echo $json_parse->error->message;
                }
                elseif(isset($json_parse->data) && is_array($json_parse->data) && count($json_parse->data)){
                    $result = array();
                    foreach($json_parse->data  as $item){
                        if($item->owned_by != 'openai' && $item->owned_by != 'system' && $item->owned_by != 'openai-dev' && $item->owned_by != 'openai-internal'){
                            $result[] = $item->id;
                        }
                    }
                    if(count($result)){
                        update_option('wpaicg_custom_models', $result);
                    }
                }
            }
            return $result;
        }

        public function wpaicg_download()
        {
            $open_ai = WPAICG_OpenAI::get_instance()->openai();
            if(isset($_REQUEST['id']) && !empty($_REQUEST['id'])) {
                $id = sanitize_text_field($_REQUEST['id']);
                if (!$open_ai) {
                    echo 'Missing API Setting';
                } else {
                    $result = $open_ai->retrieveFileContent($id);
                    $json_parse = json_decode($result);
                    if(isset($json_parse->error)){
                        echo $json_parse->error->message;
                    }
                    else{
                        $filename = $id.'.csv';
                        header('Content-Type: application/csv');
                        header('Content-Disposition: attachment; filename="'.$filename.'";');
                        $f = fopen('php://output', 'w');
                        $lines = explode("\n", $result);
                        foreach($lines as $line) {
                            $line = explode(';',$line);
                            fputcsv($f, $line, ';');
                        }
                    }
                }
            }
            die();
        }

        public function wpaicg_create_finetune()
        {
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            if(isset($_POST['id']) && !empty($_POST['id'])){
                $wpaicg_file = get_post(sanitize_text_field($_POST['id']));
                if($wpaicg_file){
                    $open_ai = WPAICG_OpenAI::get_instance()->openai();
                    if(!$open_ai){
                        $wpaicg_result['msg'] = 'Missing API Setting';
                        wp_send_json($wpaicg_result);
                    }
                    $model = get_post_meta($wpaicg_file->ID,'wpaicg_model', true);
                    $suffix = get_post_meta($wpaicg_file->ID,'wpaicg_custom_name', true);
                    $dataSend = [
                        'training_file' => $wpaicg_file->post_title
                    ];
                    if(isset($_POST['model']) && !empty($_POST['model'])){
                        $dataSend['model'] = sanitize_text_field($_POST['model']);
                    }
                    else{
                        $dataSend['model'] = $model;
                        $dataSend['suffix'] = $suffix;
                    }
                    $result = $open_ai->createFineTune($dataSend);
                    $result = json_decode($result);
                    if(isset($result->error)){
                        $wpaicg_result['msg'] = $result->error->message;
                    }
                    else{
                        update_post_meta($wpaicg_file->ID,'wpaicg_fine_tune', $result->id);
                        $wpaicg_file_id = wp_insert_post(array(
                            'post_title' => $result->id,
                            'post_date' => date('Y-m-d H:i:s', $result->created_at),
                            'post_status' => 'publish',
                            'post_type' => 'wpaicg_finetune',
                        ));
                        add_post_meta($wpaicg_file_id, 'wpaicg_model', $result->model);
                        add_post_meta($wpaicg_file_id, 'wpaicg_updated_at', date('Y-m-d H:i:s', $result->updated_at));
                        add_post_meta($wpaicg_file_id, 'wpaicg_name', $result->fine_tuned_model);
                        add_post_meta($wpaicg_file_id, 'wpaicg_org', $result->organization_id);
                        add_post_meta($wpaicg_file_id, 'wpaicg_status', $result->status);
                        $wpaicg_result['status'] = 'success';
                        $wpaicg_result['data'] = $result;
                    }
                }
                else{
                    $wpaicg_result['msg'] = 'File not found';
                }
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_finetune_upload()
        {
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            if(isset($_FILES['file']) && empty($_FILES['file']['error'])){
                $open_ai = WPAICG_OpenAI::get_instance()->openai();
                if(!$open_ai){
                    $wpaicg_result['msg'] = 'Missing API Setting';
                    wp_send_json($wpaicg_result);
                }
                $tmp_file = $_FILES['file']['tmp_name'];
                $file_name = basename($_FILES['file']['name']);
                $c_file = curl_file_create($tmp_file, $_FILES['file']['type'],$file_name);
                $purpose = isset($_POST['purpose']) && !empty($_POST['purpose']) ? sanitize_text_field($_POST['purpose']) : 'fine-tune';
                $model = isset($_POST['model']) && !empty($_POST['model']) ? sanitize_text_field($_POST['model']) : 'ada';
                $name = isset($_POST['name']) && !empty($_POST['name']) ? sanitize_title($_POST['name']) : '';
                $result = $open_ai->uploadFile(array(
                    'purpose' => $purpose,
                    'file' => $c_file,
                ));
                $result = json_decode($result);
                if(isset($result->error)){
                    $wpaicg_result['msg'] = $result->error->message;
                }
                else{
                    $wpaicg_file_id = wp_insert_post(array(
                        'post_title' => $result->id,
                        'post_date' => date('Y-m-d H:i:s',$result->created_at),
                        'post_status' => 'publish',
                        'post_type' => 'wpaicg_file',
                    ));
                    if(!is_wp_error($wpaicg_file_id)){
                        $wpaicg_result['status'] = 'success';
                        add_post_meta($wpaicg_file_id, 'wpaicg_filename',$result->filename);
                        add_post_meta($wpaicg_file_id, 'wpaicg_purpose',$result->purpose);
                        add_post_meta($wpaicg_file_id, 'wpaicg_model',$model);
                        add_post_meta($wpaicg_file_id, 'wpaicg_custom_name',$name);
                        add_post_meta($wpaicg_file_id, 'wpaicg_file_size',$result->bytes);
                    }
                    else{
                        $wpaicg_result['msg'] = $wpaicg_file_id->get_error_message();
                    }
                }
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_get_finetune_file()
        {
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            if(isset($_POST['id']) && !empty($_POST['id'])){
                $wpaicg_file = get_post(sanitize_text_field($_POST['id']));
                if($wpaicg_file){
                    $open_ai = WPAICG_OpenAI::get_instance()->openai();
                    if(!$open_ai){
                        $wpaicg_result['msg'] = 'Missing API Setting';
                        wp_send_json($wpaicg_result);
                    }
                    $result = $open_ai->retrieveFileContent($wpaicg_file->post_title);
                    $json_parse = json_decode($result);
                    if(isset($json_parse->error)){
                        $wpaicg_result['msg'] = $json_parse->error->message;
                    }
                    else{
                        $wpaicg_result['status'] = 'success';
                        $wpaicg_result['data'] = $result;
                    }
                }
                else{
                    $wpaicg_result['msg'] = 'File not found';
                }
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_finetune_events()
        {
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            if(isset($_POST['id']) && !empty($_POST['id'])){
                $wpaicg_file = get_post(sanitize_text_field($_POST['id']));
                if($wpaicg_file){
                    $open_ai = WPAICG_OpenAI::get_instance()->openai();
                    if(!$open_ai){
                        $wpaicg_result['msg'] = 'Missing API Setting';
                        wp_send_json($wpaicg_result);
                    }
                    $result = $open_ai->retrieveFineTune($wpaicg_file->post_title);
                    $result = json_decode($result);
                    if(isset($result->error)){
                        $wpaicg_result['msg'] = $result->error->message;
                    }
                    else{
                        $wpaicg_result['status'] = 'success';
                        $wpaicg_result['data'] = $result->events;
                    }
                }
                else{
                    $wpaicg_result['msg'] = 'Fine Tune not found';
                }
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_get_finetune()
        {
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            if(isset($_POST['id']) && !empty($_POST['id'])){
                $wpaicg_file = get_post(sanitize_text_field($_POST['id']));
                if($wpaicg_file){
                    $open_ai = WPAICG_OpenAI::get_instance()->openai();
                    if(!$open_ai){
                        $wpaicg_result['msg'] = 'Missing API Setting';
                        wp_send_json($wpaicg_result);
                    }
                    $result = $open_ai->retrieveFineTune($wpaicg_file->post_title);
                    $result = json_decode($result);
                    if(isset($result->error)){
                        $wpaicg_result['msg'] = $result->error->message;
                    }
                    else{
                        $wpaicg_result['status'] = 'success';
                        $wpaicg_result['data'] = $result;
                    }
                }
                else{
                    $wpaicg_result['msg'] = 'Fine Tune not found';
                }
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_other_finetune()
        {
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            if(
                isset($_POST['id'])
                && !empty($_POST['id'])
                && isset($_POST['type'])
                && !empty($_POST['type'])
                && in_array($_POST['type'], array('hyperparams','result_files','training_files','events'))
            ){
                $wpaicg_type = sanitize_text_field($_POST['type']);
                $wpaicg_file = get_post(sanitize_text_field($_POST['id']));
                if($wpaicg_file){
                    $open_ai = WPAICG_OpenAI::get_instance()->openai();
                    if(!$open_ai){
                        $wpaicg_result['msg'] = 'Missing API Setting';
                        wp_send_json($wpaicg_result);
                    }
                    $result = $open_ai->retrieveFineTune($wpaicg_file->post_title);
                    $result = json_decode($result);
                    if(isset($result->error)){
                        $wpaicg_result['msg'] = $result->error->message;
                    }
                    elseif(isset($result->$wpaicg_type)){
                        $wpaicg_data = $result->$wpaicg_type;
                        ob_start();
                        include WPAICG_PLUGIN_DIR.'admin/views/finetune/'.$wpaicg_type.'.php';
                        $wpaicg_result['html'] = ob_get_clean();
                        $wpaicg_result['status'] = 'success';
                    }
                }
                else{
                    $wpaicg_result['msg'] = 'Fine Tune not found';
                }
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_delete_finetune_file()
        {
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            if(isset($_POST['id']) && !empty($_POST['id'])){
                $wpaicg_file = get_post(sanitize_text_field($_POST['id']));
                if($wpaicg_file){
                    $open_ai = WPAICG_OpenAI::get_instance()->openai();
                    if(!$open_ai){
                        $wpaicg_result['msg'] = 'Missing API Setting';
                        wp_send_json($wpaicg_result);
                    }
                    $result = $open_ai->deleteFile($wpaicg_file->post_title);
                    $result = json_decode($result);
                    if(isset($result->error)){
                        $wpaicg_result['msg'] = $result->error->message;
                    }
                    else{
                        wp_delete_post($wpaicg_file->ID);
                        $wpaicg_result['status'] = 'success';
                    }
                }
                else{
                    $wpaicg_result['msg'] = 'File not found';
                }
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_delete_finetune()
        {
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            if(isset($_POST['id']) && !empty($_POST['id'])){
                $wpaicg_file = get_post(sanitize_text_field($_POST['id']));
                if($wpaicg_file){
                    $open_ai = WPAICG_OpenAI::get_instance()->openai();
                    if(!$open_ai){
                        $wpaicg_result['msg'] = 'Missing API Setting';
                        wp_send_json($wpaicg_result);
                    }
                    $ft_model = get_post_meta($wpaicg_file->ID,'wpaicg_name',true);
                    if(!empty($ft_model)) {
                        $result = $open_ai->deleteFineTune($ft_model);
                        $result = json_decode($result);
                        if (isset($result->error)) {
                            $wpaicg_result['msg'] = $result->error->message;
                        } else {
                            update_post_meta($wpaicg_file->ID,'wpaicg_deleted','1');
                            $wpaicg_result['status'] = 'success';
                        }
                    }
                    else{
                        $wpaicg_result['msg'] = 'That model does not exist';
                    }
                }
                else{
                    $wpaicg_result['msg'] = 'File not found';
                }
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_cancel_finetune()
        {
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            if(isset($_POST['id']) && !empty($_POST['id'])){
                $wpaicg_file = get_post(sanitize_text_field($_POST['id']));
                if($wpaicg_file){
                    $open_ai = WPAICG_OpenAI::get_instance()->openai();
                    if(!$open_ai){
                        $wpaicg_result['msg'] = 'Missing API Setting';
                        wp_send_json($wpaicg_result);
                    }
                    $result = $open_ai->cancelFineTune($wpaicg_file->post_title);
                    $result = json_decode($result);
                    if(isset($result->error)){
                        $wpaicg_result['msg'] = $result->error->message;
                    }
                    else{
                        add_post_meta($wpaicg_file->ID, 'wpaicg_status', 'cancelled');
                        $wpaicg_result['status'] = 'success';
                    }
                }
                else{
                    $wpaicg_result['msg'] = 'File not found';
                }
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_finetunes()
        {
            global $wpdb;
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            $open_ai = WPAICG_OpenAI::get_instance()->openai();
            if(!$open_ai){
                $wpaicg_result['msg'] = 'Missing API Setting';
                wp_send_json($wpaicg_result);
            }
            $result = $open_ai->listFineTunes();
            $result = json_decode($result);
            if(isset($result->error)){
                $wpaicg_result['msg'] = $result->error->message;
            }
            else{
                if(isset($result->data) && is_array($result->data) && count($result->data)){
                    $wpaicg_result['status'] = 'success';
                    $wpaicgExist = array();
                    $finetone_models = array();
                    foreach($result->data as $item){
                        $wpaicgExist[] = $item->id;
                        $wpaicg_check = $wpdb->get_row("SELECT * FROM ".$wpdb->posts." WHERE post_type='wpaicg_finetune' AND post_title='{$item->id}'");
                        if(!$wpaicg_check) {
                            $wpaicg_file_id = wp_insert_post(array(
                                'post_title' => $item->id,
                                'post_date' => date('Y-m-d H:i:s', $item->created_at),
                                'post_status' => 'publish',
                                'post_type' => 'wpaicg_finetune',
                            ));
                            if (!is_wp_error($wpaicg_file_id)) {
                                add_post_meta($wpaicg_file_id, 'wpaicg_model', $item->model);
                                add_post_meta($wpaicg_file_id, 'wpaicg_updated_at', date('Y-m-d H:i:s', $item->updated_at));
                                add_post_meta($wpaicg_file_id, 'wpaicg_name', $item->fine_tuned_model);
                                add_post_meta($wpaicg_file_id, 'wpaicg_org', $item->organization_id);
                                add_post_meta($wpaicg_file_id, 'wpaicg_status', $item->status);
                                add_post_meta($wpaicg_file_id, 'wpaicg_fine_tune', $item->training_files->id);
                            } else {
                                $wpaicg_result['status'] = 'error';
                                $wpaicg_result['msg'] = $wpaicg_file_id->get_error_message();
                                break;
                            }
                        }
                        else{
                            $wpaicg_file_id = $wpaicg_check->ID;
                            update_post_meta($wpaicg_check->ID, 'wpaicg_model', $item->model);
                            update_post_meta($wpaicg_check->ID, 'wpaicg_updated_at', date('Y-m-d H:i:s', $item->updated_at));
                            update_post_meta($wpaicg_check->ID, 'wpaicg_name', $item->fine_tuned_model);
                            update_post_meta($wpaicg_check->ID, 'wpaicg_org', $item->organization_id);
                            update_post_meta($wpaicg_check->ID, 'wpaicg_status', $item->status);
                            update_post_meta($wpaicg_check->ID, 'wpaicg_fine_tune', $item->training_files->id);
                        }
                        if(!empty($item->fine_tuned_model)) {
                            $resultModel = $open_ai->retrieveModel($item->fine_tuned_model);
                            $resultModel = json_decode($resultModel);
                            if(isset($resultModel->error)){
                                wp_delete_post($wpaicg_file_id);
                            }
                            elseif($item->status == 'succeeded'){
                                $finetone_models[] = $item->fine_tuned_model;
                            }
                        }
                    }
                    update_option('wpaicg_custom_models',$finetone_models);
                    if(count($wpaicgExist)){
                        $wpdb->query("DELETE FROM ".$wpdb->posts." WHERE post_type='wpaicg_finetune' AND post_title NOT IN ('".implode("','",$wpaicgExist)."')");
                    }
                    else{
                        $wpdb->query("DELETE FROM ".$wpdb->posts." WHERE post_type='wpaicg_finetune'");
                    }
                }
                else{
                    $wpaicg_result['status'] = 'success';
                    $wpdb->query("DELETE FROM ".$wpdb->posts." WHERE post_type='wpaicg_finetune'");
                }
            }
            wp_send_json($wpaicg_result);
        }

        public function wpaicg_save_files($items)
        {
            global $wpdb;
            $wpaicgExist = array();
            foreach($items as $item){
                if($item->purpose !== 'fine-tune-results' && $item->status != 'deleted') {
                    $wpaicg_check = $wpdb->get_row("SELECT * FROM " . $wpdb->posts . " WHERE post_type='wpaicg_file' AND post_title='{$item->id}'");
                    $wpaicgExist[] = $item->id;
                    if (!$wpaicg_check) {
                        $wpaicg_file_id = wp_insert_post(array(
                            'post_title' => $item->id,
                            'post_date' => date('Y-m-d H:i:s', $item->created_at),
                            'post_status' => 'publish',
                            'post_type' => 'wpaicg_file',
                        ));
                        if (!is_wp_error($wpaicg_file_id)) {
                            add_post_meta($wpaicg_file_id, 'wpaicg_filename', $item->filename);
                            add_post_meta($wpaicg_file_id, 'wpaicg_purpose', $item->purpose);
                            add_post_meta($wpaicg_file_id, 'wpaicg_file_size', $item->bytes);
                        } else {
                            $wpaicg_result['status'] = 'error';
                            $wpaicg_result['msg'] = $wpaicg_file_id->get_error_message();
                            break;
                        }
                    } else {
                        update_post_meta($wpaicg_check->ID, 'wpaicg_filename', $item->filename);
                        update_post_meta($wpaicg_check->ID, 'wpaicg_purpose', $item->purpose);
                        update_post_meta($wpaicg_check->ID, 'wpaicg_file_size', $item->bytes);
                    }

                }
            }
            if(count($wpaicgExist)) {
                $wpdb->query("DELETE FROM " . $wpdb->posts . " WHERE post_type='wpaicg_file' AND post_title NOT IN ('" . implode("','", $wpaicgExist) . "')");
            }
            else{
                $wpdb->query("DELETE FROM ".$wpdb->posts." WHERE post_type='wpaicg_file'");
            }
        }

        public function wpaicg_files()
        {
            global $wpdb;
            $wpaicg_result = array('status' => 'error', 'msg' => 'Something went wrong');
            $open_ai = WPAICG_OpenAI::get_instance()->openai();
            if(!$open_ai){
                $wpaicg_result['msg'] = 'Missing API Setting';
                wp_send_json($wpaicg_result);
            }
            $result = $open_ai->listFiles();
            $result = json_decode($result);
            if(isset($result->error)){
                $wpaicg_result['msg'] = $result->error->message;
            }
            else{
                if(isset($result->data) && is_array($result->data) && count($result->data)){
                    $wpaicg_result['status'] = 'success';
                    $this->wpaicg_save_files($result->data);
                }
                else{
                    $wpaicg_result['status'] = 'success';
                    $wpdb->query("DELETE FROM ".$wpdb->posts." WHERE post_type='wpaicg_file'");
                }
            }
            wp_send_json($wpaicg_result);
        }

        public static function wpaicg_finetune()
        {
            include WPAICG_PLUGIN_DIR.'admin/views/finetune/index.php';
        }
    }
    WPAICG_FineTune::get_instance();
}
