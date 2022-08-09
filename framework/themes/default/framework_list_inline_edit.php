<form data-parsley-validate='' class="parsley-form">
<div class="framework-view" >	
<?php echo $this->render_inline_edit_fields_list($mode); ?>
<?php 
if($this->inline_edit_save == "enter_button_only" || $this->inline_edit_save == "button_only") {
	echo $this->render_button('save_return','save','list','framework-button framework-purple','','create,edit','');
}else{
	echo '<p class="framework-action" data-task="save" data-editmode="inline"></p>';
}
?>
</div>
</form>
<div class="framework-nav">
    <?php echo $this->render_benchmark(); ?>
</div>
<?php
if($this->parsley_active){
	include("framework_parsley.php");
}
?>