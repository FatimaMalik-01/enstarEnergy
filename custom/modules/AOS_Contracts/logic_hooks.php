<?php
$hook_version = 1;
$hook_array = array();
$hook_array['before_save'] = array();
$hook_array['before_save'][] = array(
    1,
    'Auto generate contract ID',
    'custom/modules/AOS_Contracts/logicHooks/ContractLogicHooks.php',
    'ContractLogicHooks',
    'autoGenerateContractID'
);
