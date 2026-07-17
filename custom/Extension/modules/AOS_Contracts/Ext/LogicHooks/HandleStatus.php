<?php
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
