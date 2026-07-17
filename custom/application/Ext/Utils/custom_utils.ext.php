<?php 
 //WARNING: The contents of this file are auto-generated



/**
 * Executes the query $query and returns the rows received as an array
 *
 * @param string $query Query to execute
 *
 * @return array
 */
function getQueryData($query)
{
    global $db;
    $data = array();
    $sql = $db->query($query, true);
    if ($sql->num_rows > 0) {
        while ($rows = $db->fetchByAssoc($sql, false)) {
            $data[] = $rows;
        }
    }
    return $data;
}
?>