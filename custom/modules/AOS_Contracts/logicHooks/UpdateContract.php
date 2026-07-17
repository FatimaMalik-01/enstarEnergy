<?php

class UpdateContract
{
    public function statusUpdateContract($bean, $event, $arguments)
    {
        global $db;

        if ($bean->fetched_row['status'] !== $bean->status) {
            
            if ($bean->status == 'In Progress') {
                $status_c = 'Month to Month';
            } else {
                $status_c = $bean->status;
            }

            $query = "UPDATE aos_contracts SET status_c = '{$db->quote($status_c)}' WHERE id = '{$db->quote($bean->id)}' AND deleted = 0";
            $db->query($query);
        }
    }
}
