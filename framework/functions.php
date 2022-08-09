<?php
function publish_action($framework)
{
    if ($framework->get('primary'))
    {
        $db = Xcrud_db::get_instance();
        $query = 'UPDATE base_fields SET `bool` = b\'1\' WHERE id = ' . (int)$framework->get('primary');
        $db->query($query);
    }
}

function get_pages(){
	foreach (new DirectoryIterator(__DIR__) as $file) {
	  if ($file->isFile()) {
	      print $file->getFilename() . "\n";
	  }
	}
}

function bulk_delete($framework)
{
	//print_r($framework.selected);
	$selected = $framework->get('selected');
	$table = $framework->get('table');
	$identifier = $framework->get('identifier');
	$cnt = count($selected);

	$insertString = "";
	$count = 0;
	foreach($selected as $value){
		$count++;
		if($count == 1){
			$insertString .= $value;
		}else{
			$insertString .= "," . $value;
		}
	}

    $db = Xcrud_db::get_instance();
    $query = "DELETE from $table WHERE $identifier IN ($insertString)" ;
	//echo $query;
    $db->query($query);

    $framework->set_exception('Bulk Delete', 'You have Deleted ' . $cnt . ' items', 'error');
	//$framework->set_exception('You have deleted ' . $cnt . ' items', 'error');
}

function unpublish_action($framework)
{
    if ($framework->get('primary'))
    {
        $db = Xcrud_db::get_instance();
        $query = 'UPDATE base_fields SET `bool` = b\'0\' WHERE id = ' . (int)$framework->get('primary');
        $db->query($query);
    }
}

function exception_example($postdata, $primary, $framework)
{
    // get random field from $postdata
    $postdata_prepared = array_keys($postdata->to_array());
    shuffle($postdata_prepared);
    $random_field = array_shift($postdata_prepared);
    // set error message
    $framework->set_exception($random_field, 'This is a test error', 'error');
}

function test_column_callback($value, $fieldname, $primary, $row, $framework)
{
    return $value . ' - nice!';
}

function after_upload_example($field, $file_name, $file_path, $params, $framework)
{
    $ext = trim(strtolower(strrchr($file_name, '.')), '.');
    if ($ext != 'pdf' && $field == 'uploads.simple_upload')
    {
        unlink($file_path);
        $framework->set_exception('simple_upload', 'This is not PDF', 'error');
    }
}

function movetop($framework)
{
    if ($framework->get('primary') !== false)
    {
        $primary = (int)$framework->get('primary');
        $db = Xcrud_db::get_instance();
        $query = 'SELECT `officeCode` FROM `offices` ORDER BY `ordering`,`officeCode`';
        $db->query($query);
        $result = $db->result();
        $count = count($result);

        $sort = array();
        foreach ($result as $key => $item)
        {
            if ($item['officeCode'] == $primary && $key != 0)
            {
                array_splice($result, $key - 1, 0, array($item));
                unset($result[$key + 1]);
                break;
            }
        }

        foreach ($result as $key => $item)
        {
            $query = 'UPDATE `offices` SET `ordering` = ' . $key . ' WHERE officeCode = ' . $item['officeCode'];
            $db->query($query);
        }
    }
}
function movebottom($framework)
{
    if ($framework->get('primary') !== false)
    {
        $primary = (int)$framework->get('primary');
        $db = Xcrud_db::get_instance();
        $query = 'SELECT `officeCode` FROM `offices` ORDER BY `ordering`,`officeCode`';
        $db->query($query);
        $result = $db->result();
        $count = count($result);

        $sort = array();
        foreach ($result as $key => $item)
        {
            if ($item['officeCode'] == $primary && $key != $count - 1)
            {
                unset($result[$key]);
                array_splice($result, $key + 1, 0, array($item));
                break;
            }
        }

        foreach ($result as $key => $item)
        {
            $query = 'UPDATE `offices` SET `ordering` = ' . $key . ' WHERE officeCode = ' . $item['officeCode'];
            $db->query($query);
        }
    }
}

function show_description($value, $fieldname, $primary_key, $row, $framework)
{
    $result = '';
    if ($value == '1')
    {
        $result = '<i class="fa fa-check" />' . 'OK';
    }
    elseif ($value == '2')
    {
        $result = '<i class="fa fa-circle-o" />' . 'Pending';
    }
    return $result;
}

function custom_field($value, $fieldname, $primary_key, $row, $framework)
{
    return '<input type="text" readonly class="framework-input" name="' . $framework->fieldname_encode($fieldname) . '" value="' . $value .
        '" />';
}
function unset_val($postdata)
{
    $postdata->del('Paid');
}

function format_phone($new_phone)
{
    $new_phone = preg_replace("/[^0-9]/", "", $new_phone);

    if (strlen($new_phone) == 7)
        return preg_replace("/([0-9]{3})([0-9]{4})/", "$1-$2", $new_phone);
    elseif (strlen($new_phone) == 10)
        return preg_replace("/([0-9]{3})([0-9]{3})([0-9]{4})/", "($1) $2-$3", $new_phone);
    else
        return $new_phone;
}

function before_list_example($list, $framework)
{
    var_dump($list);
}

function after_update_test($pd, $pm, $xc)
{
    $xc->search = 0;
}

/*function after_upload_test($field, &$filename, $file_path, $upload_config, $this)
{
    $filename = 'bla-bla-bla';
}*/

function encrypt_password($postdata, $framework){
  // echo '<pre>';
  // var_dump($postdata);
  // exit;
  $password = $postdata->get('password');
  $password = sha1($password.md5($password.sha1($password)));
  $postdata->set('password', $password);
}

function aczkmerchantstoreenquiry_before($postdata, $primary)
{
    // echo '<pre>';
    // var_dump($postdata);
    // $url = 'http://hf1oztq7a7z0iwj2.requestcatcher.com/';
    // $ch = curl_init($url);
    // $payload = json_encode(array("postdata" => $postdata));
    // curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    // curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
    // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // $result = curl_exec($ch);
    // curl_close($ch);
    include_once('../AczkMerchantStoreEnquiry_Dispose_Mail.php');
    // exit;
}