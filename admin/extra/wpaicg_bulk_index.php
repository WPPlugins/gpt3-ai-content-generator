<?php
$wpaicg_all_categories = get_terms(array(
    'taxonomy' => 'category',
    'hide_empty' => false
));
?>
<div id="wpaicg-bulk-generator">
    <div class="wpaicg-row">
        <div class="wpaicg-col">
            <?php
            include __DIR__.'/wpaicg_alert.php';
            ?>
        </div>
        <div class="wpaicg-col">
            <h2>GPT3 Bulk Content Generator</h2>
            <form action="" method="post" class="wpaicg-form-bulk">
                <input type="hidden" name="action" value="wpaicg_bulk_generator">
                <div class="wpaicg-bulk-item">
                    <label class="wpaicg-label">&nbsp;</label>
                    <div class="wpaicg-bulk-title"><strong>Title</strong></div>
                    <div class="ml-5" style="margin-left: 7px;width: 179px;">Schedule</div>
                    <div class="ml-5" style="margin-left: 7px;">Category</div>
                </div>
                <?php
                for ($i = 0;$i < $wpaicg_number_title; $i++){
                    ?>
                    <div class="wpaicg-bulk-item wpaicg-bulk-item-<?php echo $i;?>">
                        <label class="wpaicg-label"><?php echo esc_html($i+1);?></label>
                        <input<?php echo empty($wpaicg_cron_added) ? ' disabled':''?>  type="text" class="regular-text wpaicg_bulk_title" name="wpaicg_titles[<?php echo $i;?>]">
                        <div class="wpaicg-bulk-schedule ml-5">
                            <input<?php echo $this->wpaicg_is_pro() && !empty($wpaicg_cron_added) ? '' :' disabled placeholder="Available in Pro"'?><?php echo $this->wpaicg_is_pro() ? '' :' placeholder="Available in Pro"'?> type="text" class="wpaicg-item-schedule" name="wpaicg_schedules[<?php echo $i;?>]">
                        </div>
                        <div class="ml-5" style="margin-left: 7px;">
                            <select<?php echo empty($wpaicg_cron_added) ? ' disabled':''?> name="wpaicg_category[<?php echo $i;?>]">
                                <option value="">Category</option>
                                <?php
                                foreach($wpaicg_all_categories as $wpaicg_all_category){
                                    echo '<option value="'.esc_html($wpaicg_all_category->term_id).'">'.esc_html($wpaicg_all_category->name).'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <?php
                }
                if(!$this->wpaicg_is_pro()){
                ?>
                    <a href="<?php echo admin_url('admin.php?page=wpaicg-pricing')?>"><img src="<?php echo esc_html(WPAICG_PLUGIN_URL)?>admin/images/pro_img.png"></a>
                <?php
                }
                ?>
                <div class="wpaicg-bulk-item">
                    <label class="wpaicg-label">&nbsp;</label>
                    <div class="wpaicg-bulk-title p-10">
                        <label>
                            <input<?php echo empty($wpaicg_cron_added) ? ' disabled':''?> checked type="radio" name="post_status" value="draft"> Draft
                        </label>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <label>
                            <input<?php echo empty($wpaicg_cron_added) ? ' disabled':''?> type="radio" name="post_status" value="publish"> Publish
                        </label>
                    </div>
                </div>
                <div class="wpaicg-bulk-item">
                    <label class="paicg-label">&nbsp;</label>
                    <div class="wpaicg-bulk-title wpaicg-text-center">
                        <button<?php echo empty($wpaicg_cron_added) ? ' disabled':''?> class="button button-primary wpaicg-bulk-button">Generate</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    jQuery(document).ready(function ($){
        if($('.wpaicg-item-schedule').length) {
            $('.wpaicg-item-schedule').datetimepicker({
                format: 'Y-m-d H:i',
                startDate: new Date()
            })
        }
        var wpaicg_number_title = <?php echo esc_html($wpaicg_number_title)?>;
        $('.wpaicg-form-bulk').on('submit', function (){
            var wpaicg_button = $('.wpaicg-bulk-button');
            var wpaicg_form = $(this);
            var wpaicg_error_title = 0;
            $('.wpaicg_bulk_title').each(function (idx, wpaicg_input){
                if($(wpaicg_input).val() === ''){
                    wpaicg_error_title += 1;
                }
            });
            if(wpaicg_error_title >= wpaicg_number_title){
                alert('Please enter at least one title');
            }
            else{
                var wpaicg_data = wpaicg_form.serialize();
                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php')?>',
                    data: wpaicg_data,
                    type: 'POST',
                    dataType: 'JSON',
                    beforeSend: function (){
                        wpaicg_button.attr('disabled','disabled');
                    },
                    success: function (res){
                        wpaicg_button.removeAttr('disabled');
                        if(res.status === 'success'){
                            window.location.href = '<?php echo admin_url('admin.php?page=wpaicg_bulk_content')?>&wpaicg_track='+res.id
                        }
                        else{
                            alert('Something went wrong');
                        }
                    },
                    error: function (){
                        wpaicg_button.removeAttr('disabled');
                        alert('Something went wrong');
                    }
                })
            }
            return false;
        })
    })
</script>
