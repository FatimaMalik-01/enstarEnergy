<?php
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
