<?php
class DBEngine
{
    public static function getJSON($targetTable = '', $filters = array(), $targetColumn = array(), $debug = false)
    {
        try {
            include_once('../framework/framework_config.php');
            $connect = mysqli_connect(Xcrud_config::$dbhost, Xcrud_config::$dbuser, Xcrud_config::$dbpass, Xcrud_config::$dbname);
            $result = $connect->query("SELECT COLUMN_NAME, NUMERIC_PRECISION, CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = 'app_20__acezone_erp' AND TABLE_NAME = '$targetTable'");
            $availableColumns = array();
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $availableColumns[] = $row;
                }
            }
            $filteredtargetColumn = array();
            foreach ($targetColumn as $columns) {
                if (in_array($columns, array_column($availableColumns, 'COLUMN_NAME'))) {
                    $filteredtargetColumn[] = $columns;
                }
            }
            $filteredselector = array();
            foreach ($filters as $keys => $value) {
                if (in_array($keys, array_column($availableColumns, 'COLUMN_NAME'))) {
                    if ($value == null) {
                        $filteredselector[$keys] = $value;
                    } else {
                        $filteredselector[$keys] = "'" . $value . "'";
                    }
                }
            }
            $selectColumn = '*';
            if (count($filteredtargetColumn) > 0) {
                if (count($filteredtargetColumn) > 1) {
                    $selectColumn = implode(',', $filteredtargetColumn);
                } else {
                    $selectColumn =  $filteredtargetColumn[0];
                }
            }
            $querystring = "SELECT $selectColumn FROM $targetTable";
            if (is_array($filteredselector) && count($filteredselector) > 0) {
                $querystring .= " WHERE ";
                $selector = array();
                foreach ($filteredselector as $key => $filter) {
                    $selector[] = "$key = $filter";
                }
                $querystring .= implode(" AND ", $selector);
            }
            $querystring .=" ORDER by id desc";
            if ($debug) {
                return $querystring;
            }
            $result = $connect->query($querystring);
            $response = false;
            if ($result && $result->num_rows == 0) {
                $response = array();
            }
            if ($result && $result->num_rows > 0) {
                $response = array();
                while ($row = $result->fetch_assoc()) {
                    $response[] = $row;
                }
            }
            return $response;
        } catch (Exception $th) {
            return $th->getMessage();
        }
    }
}
