<?php 
 //WARNING: The contents of this file are auto-generated


//To Handle the sizeof Error
 if (!isset($hook_array) || !is_array($hook_array)) {
    $hook_array = array();
}
if (!isset($hook_array['before_save']) || !is_array($hook_array['before_save'])) {
    $hook_array['before_save'] = array();
}
$hook_array['before_save'][] = array(
    sizeof($hook_array['before_save']) + 1,
    'add user to crm__assistant_configuration table',
    'custom/include/rt_crm_assistant/rt_ca_logichooks/rt_ca_logichooks.php',
    'RT_CA_AddUsers',
    'rt_ca_AddUser',
);

?>