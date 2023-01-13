<?php
global $wpdb;
$wpaicg_files_page = isset($_GET['wpage']) && !empty($_GET['wpage']) ? sanitize_text_field($_GET['wpage']) : 1;
$wpaicg_files_per_page = 20;
$wpaicg_files_offset = ( $wpaicg_files_page * $wpaicg_files_per_page ) - $wpaicg_files_per_page;
$wpaicg_files_count_sql = "SELECT COUNT(*) FROM ".$wpdb->posts." f WHERE f.post_type='wpaicg_file' AND f.post_status='publish'";
$wpaicg_files_sql = "SELECT f.*
       ,(SELECT fn.meta_value FROM ".$wpdb->postmeta." fn WHERE fn.post_id=f.ID AND fn.meta_key='wpaicg_filename') as filename 
       ,(SELECT fp.meta_value FROM ".$wpdb->postmeta." fp WHERE fp.post_id=f.ID AND fp.meta_key='wpaicg_purpose') as purpose 
       ,(SELECT fm.meta_value FROM ".$wpdb->postmeta." fm WHERE fm.post_id=f.ID AND fm.meta_key='wpaicg_purpose') as model 
       ,(SELECT fc.meta_value FROM ".$wpdb->postmeta." fc WHERE fc.post_id=f.ID AND fc.meta_key='wpaicg_custom_name') as custom_name 
       ,(SELECT fs.meta_value FROM ".$wpdb->postmeta." fs WHERE fs.post_id=f.ID AND fs.meta_key='wpaicg_file_size') as file_size 
       ,(SELECT ft.meta_value FROM ".$wpdb->postmeta." ft WHERE ft.post_id=f.ID AND ft.meta_key='wpaicg_fine_tune') as finetune 
       FROM ".$wpdb->posts." f WHERE f.post_type='wpaicg_file' AND f.post_status='publish' ORDER BY f.post_date DESC LIMIT ".$wpaicg_files_offset.",".$wpaicg_files_per_page;
$wpaicg_files = $wpdb->get_results($wpaicg_files_sql);
$wpaicg_files_total = $wpdb->get_var( $wpaicg_files_count_sql );
$fileTypes = array(
    'fine-tune' => 'Fine-Tune',
//    'answers' => 'Answers',
//    'search' => 'Search',
//    'classifications' => 'Classifications'
);
?>
<h1 class="wp-heading-inline">Files</h1>
<button href="javascript:void(0)" class="page-title-action wpaicg_sync_files">Sync Files</button>
<table class="wp-list-table widefat fixed striped table-view-list comments">
    <thead>
    <tr>
        <th>ID</th>
        <th style="width: 50px;">Size</th>
        <th>Created At</th>
        <th>Filename</th>
        <th>Purpose</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    <?php
    if($wpaicg_files && is_array($wpaicg_files) && count($wpaicg_files)):
        foreach($wpaicg_files as $wpaicg_file):
        ?>
        <tr>
            <td><?php echo esc_html($wpaicg_file->post_title)?></td>
            <td><?php echo esc_html(size_format($wpaicg_file->file_size))?></td>
            <td><?php echo esc_html($wpaicg_file->post_date)?></td>
            <td><?php echo esc_html($wpaicg_file->filename)?></td>
            <td><?php echo !empty($wpaicg_file->purpose) ? esc_html($fileTypes[$wpaicg_file->purpose]) : 'Fine-Tune'?></td>
            <td>
                <?php
                //if(empty($wpaicg_file->finetune) && $wpaicg_file->purpose == 'fine-tune'):
                ?>
                <button data-id="<?php echo esc_html($wpaicg_file->ID);?>" class="button button-small wpaicg_create_fine_tune">Create Fine-Tune</button>
                <?php
                //endif;
                ?>
                <button data-id="<?php echo esc_html($wpaicg_file->ID);?>" class="button button-small wpaicg_retrieve_content">Retrieve Content</button>
                <button data-id="<?php echo esc_html($wpaicg_file->ID);?>" class="button button-small button-link-delete wpaicg_delete_file">Delete</button>
            </td>
        </tr>
        <?php
        endforeach;
    endif;
    ?>
    </tbody>
</table>
<div class="wpaicg-paginate mb-5">
    <?php
    echo paginate_links( array(
        'base'         => admin_url('admin.php?page=wpaicg_finetune&wpage=%#%'),
        'total'        => ceil($wpaicg_files_total / $wpaicg_files_per_page),
        'current'      => $wpaicg_files_page,
        'format'       => '?wpaged=%#%',
        'show_all'     => false,
        'prev_next'    => false,
        'add_args'     => false,
    ));
    ?>
</div>
<h3 style="margin-bottom: 5px">Upload New File</h3>
<?php
$wpaicgMaxFileSize = wp_max_upload_size();
if($wpaicgMaxFileSize > 104857600){
    $wpaicgMaxFileSize = 104857600;
}
?>
<div style="max-width: 500px">
    <table class="form-table">
        <tbody>
        <tr>
            <th scope="row">Dataset (*.jsonl)</th>
            <td>
                <input type="file" id="wpaicg_file_upload">
            </td>
        </tr>
        <tr>
            <th scope="row">Purpose</th>
            <td>
                <select id="wpaicg_file_purpose">
                    <?php
                    foreach ($fileTypes as $key=>$fileType){
                        echo '<option value="'.esc_html($key).'">'.esc_html($fileType).'</option>';
                    }
                    ?>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row">Model Base</th>
            <td>
                <select id="wpaicg_file_model">
                    <option value="ada">ada</option>
                    <option value="babbage">babbage</option>
                    <option value="curie">curie</option>
                    <option value="davinci">davinci</option>
                </select>
            </td>
        </tr>
        <tr>
            <th scope="row">Custom Model Name</th>
            <td>
                <input type="text" class="regular-text" id="wpaicg_file_name">
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <div class="wpaicg_progress" style="display: none"><span></span><small>Uploading</small></div>
                <div class="wpaicg-error-msg"></div>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <button class="button button-primary" id="wpaicg_file_button" style="display: block;width: 100%">Upload</button><br>
                Maximum upload file size: <?php echo size_format($wpaicgMaxFileSize)?>.
                <?php
                if(wp_max_upload_size() < 104857600){
                    ?>
                    (It is supposed to be at least 100mb if you want to upload larger datasets)
                    <?php
                }
                ?>
            </td>
        </tr>
        </tbody>
    </table>
</div>
<script>
    jQuery(document).ready(function ($){
        $('.wpaicg_modal_close').click(function (){
            $('.wpaicg_modal_close').closest('.wpaicg_modal').hide();
            $('.wpaicg_modal_close').closest('.wpaicg_modal').removeClass('wpaicg-small-modal');
            $('.wpaicg-overlay').hide();
        })
        function wpaicgLoading(btn){
            btn.attr('disabled','disabled');
            if(!btn.find('spinner').length){
                btn.append('<span class="spinner"></span>');
            }
            btn.find('.spinner').css('visibility','unset');
        }
        function wpaicgRmLoading(btn){
            btn.removeAttr('disabled');
            btn.find('.spinner').remove();
        }
        var wpaicg_max_file_size = <?php echo $wpaicgMaxFileSize?>;
        var wpaicg_max_size_in_mb = '<?php echo size_format($wpaicgMaxFileSize)?>';
        var wpaicg_file_button = $('#wpaicg_file_button');
        var wpaicg_file_upload = $('#wpaicg_file_upload');
        var wpaicg_file_purpose = $('#wpaicg_file_purpose');
        var wpaicg_file_name = $('#wpaicg_file_name');
        var wpaicg_file_model = $('#wpaicg_file_model');
        var wpaicg_progress = $('.wpaicg_progress');
        var wpaicg_error_message = $('.wpaicg-error-msg');
        var wpaicg_create_fine_tune = $('.wpaicg_create_fine_tune');
        var wpaicg_retrieve_content = $('.wpaicg_retrieve_content');
        var wpaicg_delete_file = $('.wpaicg_delete_file');
        var wpaicg_ajax_url = '<?php echo admin_url('admin-ajax.php')?>';
        $('.wpaicg_sync_files').click(function (){
            var btn = $(this);
            $.ajax({
                url: wpaicg_ajax_url,
                data: {action: 'wpaicg_fetch_finetune_files'},
                dataType: 'JSON',
                type: 'POST',
                beforeSend: function (){
                    wpaicgLoading(btn);
                },
                success: function (res){
                    wpaicgRmLoading(btn);
                    if(res.status === 'success'){
                        window.location.reload();
                    }
                    else{
                        alert(res.msg);
                    }
                },
                error: function (){
                    wpaicgRmLoading(btn);
                    alert('Something went wrong');
                }
            })
        })
        wpaicg_delete_file.click(function (){
            var conf = confirm('Are you sure?');
            if(conf) {
                var btn = $(this);
                var id = btn.attr('data-id');
                $.ajax({
                    url: wpaicg_ajax_url,
                    data: {action: 'wpaicg_delete_finetune_file', id: id},
                    dataType: 'JSON',
                    type: 'POST',
                    beforeSend: function () {
                        wpaicgLoading(btn);
                    },
                    success: function (res) {
                        wpaicgRmLoading(btn);
                        if (res.status === 'success') {
                            window.location.reload();
                        } else {
                            alert(res.msg);
                        }
                    },
                    error: function () {
                        wpaicgRmLoading(btn);
                        alert('Something went wrong');
                    }
                })
            }
        });
        $(document).on('click','#wpaicg_create_finetune_btn', function (e){
            var btn = $(e.currentTarget);
            var id = $('#wpaicg_create_finetune_id').val();
            var model = $('#wpaicg_create_finetune_model').val();
            $.ajax({
                url: wpaicg_ajax_url,
                data: {action: 'wpaicg_create_finetune', id: id, model: model},
                dataType: 'JSON',
                type: 'POST',
                beforeSend: function () {
                    wpaicgLoading(btn);
                },
                success: function (res){
                    wpaicgRmLoading(btn);
                    if(res.status === 'success'){
                        window.location.reload();
                    }
                    else{
                        alert(res.msg);
                    }
                },
                error: function (){
                    wpaicgRmLoading(btn);
                    alert('Something went wrong');
                }
            });
        });
        wpaicg_create_fine_tune.click(function (){
            var btn = $(this);
            var id = btn.attr('data-id');
            $.ajax({
                url: wpaicg_ajax_url,
                data: {action: 'wpaicg_create_finetune_modal'},
                dataType: 'JSON',
                type: 'POST',
                beforeSend: function () {
                    wpaicgLoading(btn);
                },
                success: function (res) {
                    wpaicgRmLoading(btn);
                    if (res.status === 'success') {
                        $('.wpaicg-overlay').show();
                        $('.wpaicg_modal').show();
                        $('.wpaicg_modal_title').html('Choose Model');
                        $('.wpaicg_modal').addClass('wpaicg-small-modal');
                        var html = '<input type="hidden" id="wpaicg_create_finetune_id" value="'+id+'"><p><label>Select Model</label>';
                        html += '<select style="width: 100%" id="wpaicg_create_finetune_model">';
                        html += '<option value="">New Model</option>';
                        $.each(res.data, function(idx, item){
                            html += '<option value="'+item+'">'+item+'</option>';
                        })
                        html += '</select>';
                        html += '</p>';
                        html += '<p><button style="width: 100%" class="button button-primary" id="wpaicg_create_finetune_btn">Create</button></p>'
                        $('.wpaicg_modal_content').append(html)
                    } else {
                        alert(res.msg);
                    }
                },
                error: function () {
                    wpaicgRmLoading(btn);
                    alert('Something went wrong');
                }
            })
        });
        wpaicg_retrieve_content.click(function (){
            var btn = $(this);
            var id = btn.attr('data-id');
            $.ajax({
                url: wpaicg_ajax_url,
                data: {action: 'wpaicg_get_finetune_file', id: id},
                dataType: 'JSON',
                type: 'POST',
                beforeSend: function (){
                    wpaicgLoading(btn);
                },
                success: function (res){
                    wpaicgRmLoading(btn);
                    if(res.status === 'success'){
                        $('.wpaicg_modal_title').html('File Content');
                        $('.wpaicg_modal_content').html('<pre>'+res.data+'</pre>');
                        $('.wpaicg-overlay').show();
                        $('.wpaicg_modal').show();
                    }
                    else{
                        alert(res.msg);
                    }
                },
                error: function (){
                    wpaicgRmLoading(btn);
                    alert('Something went wrong');
                }
            })
        });
        wpaicg_file_button.click(function (){
            if(wpaicg_file_upload[0].files.length === 0){
                alert('Please select file');
            }
            else{
                var wpaicg_file = wpaicg_file_upload[0].files[0];
                var wpaicg_file_extension = wpaicg_file.name.substr( (wpaicg_file.name.lastIndexOf('.') +1) );
                if(wpaicg_file_extension !== 'jsonl'){
                    wpaicg_file_upload.val('');
                    alert('Only accept JSONL file type');
                }
                else if(wpaicg_file.size > wpaicg_max_file_size){
                    wpaicg_file_upload.val('');
                    alert('Dataset allow maximum '+wpaicg_max_size_in_mb)
                }
                else{
                    var formData = new FormData();
                    formData.append('action', 'wpaicg_finetune_upload');
                    formData.append('file', wpaicg_file);
                    formData.append('purpose', wpaicg_file_purpose.val());
                    formData.append('model', wpaicg_file_model.val());
                    formData.append('name', wpaicg_file_name.val());
                    $.ajax({
                        url: wpaicg_ajax_url,
                        type: 'POST',
                        dataType: 'JSON',
                        data: formData,
                        beforeSend: function (){
                            wpaicg_progress.find('span').css('width','0');
                            wpaicg_progress.show();
                            wpaicgLoading(wpaicg_file_button);
                            wpaicg_error_message.hide();
                        },
                        xhr: function() {
                            var xhr = $.ajaxSettings.xhr();
                            xhr.upload.addEventListener("progress", function(evt) {
                                if (evt.lengthComputable) {
                                    var percentComplete = evt.loaded / evt.total;
                                    wpaicg_progress.find('span').css('width',(Math.round(percentComplete * 100))+'%');
                                }
                            }, false);
                            return xhr;
                        },
                        success: function(res) {
                            if(res.status === 'success'){
                                window.location.reload();
                            }
                            else{
                                wpaicgRmLoading(wpaicg_file_button);
                                wpaicg_progress.find('small').html('Error');
                                wpaicg_progress.addClass('wpaicg_error');
                                wpaicg_error_message.html(res.msg);
                                wpaicg_error_message.show();
                            }
                        },
                        cache: false,
                        contentType: false,
                        processData: false,
                        error: function (){
                            wpaicg_file_upload.val('');
                            wpaicgRmLoading(wpaicg_file_button);
                            wpaicg_progress.addClass('wpaicg_error');
                            wpaicg_progress.find('small').html('Error');
                            wpaicg_error_message.html('Something went wrong');
                            wpaicg_error_message.show();
                        }
                    });
                }
            }
        })
    })
</script>
