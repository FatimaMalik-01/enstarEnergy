<?php 
 //WARNING: The contents of this file are auto-generated


$hook_version = 1;
$hook_array = array();
$hook_array['process_record'] = array();
$hook_array['process_record'][] = array(
    5,
    'Refresh status on list view',
    'custom/modules/AOS_Contracts/logicHooks/RefreshStatusHook.php',
    'RefreshStatusHook',
    'refreshStatus',
);


$hook_version = 1;
$hook_array = array();
$hook_array['after_save'] = array();
$hook_array['after_save'][] = array(
    10,
    'Refresh status on list view',
    'custom/modules/AOS_Contracts/logicHooks/UpdateContract.php',
    'UpdateContract',
    'statusUpdateContract',
);

?>