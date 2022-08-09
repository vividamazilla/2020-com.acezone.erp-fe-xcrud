<?php

    session_start();
    include_once('framework/framework.php');
	$db = Xcrud_db::get_instance();
	foreach (new DirectoryIterator(__DIR__ . "/pages") as $file) {
	  if ($file->isFile()) {
	      print $file->getFilename() . "\n";
	  }
	}
	
?>

<button class="btn btn-primary" onclick="showPages();">Show Pages</button>
<script>
	function showPages(){		
		 Xcrud.request('.framework-ajax',Xcrud.list_data('.framework-ajax',{action: 'get_pages', task:'action',selected:items,table:'million',identifier:'id'}))	     
	}
</script>
