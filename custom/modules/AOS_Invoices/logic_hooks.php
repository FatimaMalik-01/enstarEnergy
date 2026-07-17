<?php
$hook_version = 1;
$hook_array = array();
$hook_array['before_save'] = array();
$hook_array['before_save'][] = array(
    1,
    'Set Invoice Status',
    'custom/modules/AOS_Invoices/logicHooks/AOS_InvoicesLogicHooks.php',
    'AOS_InvoicesLogicHooks',
    'setInvoiceStatus'
);
