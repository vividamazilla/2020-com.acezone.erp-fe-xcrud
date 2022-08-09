<div class="framework<?php echo $this->is_rtl ? ' framework_rtl' : ''?>">
    <?php echo $this->render_table_name(false, 'div', true)?>
    <div class="framework-container"<?php echo ($this->start_minimized) ? ' style="display:none;"' : '' ?>>
        <div class="framework-ajax">
            <?php echo $this->render_view() ?>
            
        </div>
        <div class="framework-overlay"></div>
        
    </div>
</div>

