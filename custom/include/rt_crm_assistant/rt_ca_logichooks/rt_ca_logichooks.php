<?php

if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}
/**Handle Logic function related to the user after save */
class RT_CA_AddUsers
{
	/**Add new user in crm__assistant_configuration */
    public function rt_ca_AddUser($bean, $event, $arguments)
    {
        if (!isset($bean->fetched_row['id'])) {
            $query = 'INSERT into `crm__assistant_configuration` (user_id,is_enable) Values ("' . $bean->id . '",0)';
            $result = $GLOBALS['db']->query($query);
        }
    }
}
