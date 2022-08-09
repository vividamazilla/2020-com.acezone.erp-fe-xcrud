<?php echo $this->render_table_name($mode); ?>
<div class="framework-top-actions">
	<?php 
 if($this->is_next_previous){
	 echo $this->render_previous('Previous','edit','','framework-button framework-green','','edit');
	 echo $this->details_counter();    
	 echo $this->render_next('Next','edit','','framework-button framework-green','','edit');
     echo "<br><br>";  
 }
 ?>
	
    <?php echo $this->render_button('save_new','save','create','framework-button framework-blue','','create,edit') ?>
    <?php echo $this->render_button('save_edit','save','edit','framework-button framework-green','','create,edit') ?>
    <?php echo $this->render_button('save_return','save','list','framework-button framework-purple','','create,edit') ?>
    <?php echo $this->render_button('return','list','','framework-button framework-orange') ?>
</div>
<form data-parsley-validate='' class="parsley-form">
<div class="framework-view">
<?php echo $this->render_fields_list($mode); ?>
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