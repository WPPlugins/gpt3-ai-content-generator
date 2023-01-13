<?php
$wpaicg_action = isset($_GET['action']) && !empty($_GET['action']) && in_array($_GET['action'], array('fine-tunes','files')) ? sanitize_text_field($_GET['action']) : 'help';
?>
<div class="wrap fs-section">
    <h2 class="nav-tab-wrapper">
        <a href="<?php echo admin_url('admin.php?page=wpaicg_finetune')?>" class="nav-tab<?php echo $wpaicg_action == 'help' ? ' nav-tab-active' : ''?>">Preparation</a>
        <a href="<?php echo admin_url('admin.php?page=wpaicg_finetune&action=files')?>" class="nav-tab<?php echo $wpaicg_action == 'files' ? ' nav-tab-active' : ''?>">Datasets</a>
        <a href="<?php echo admin_url('admin.php?page=wpaicg_finetune&action=fine-tunes')?>" class="nav-tab<?php echo $wpaicg_action == 'fine-tunes' ? ' nav-tab-active' : ''?>">Trainings</a>
    </h2>
    <div id="poststuff">
        <?php
        include(WPAICG_PLUGIN_DIR.'admin/views/finetune/'.$wpaicg_action.'.php');
        ?>
    </div>
</div>
