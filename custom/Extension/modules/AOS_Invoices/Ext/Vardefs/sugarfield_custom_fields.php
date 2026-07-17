<?php

$dictionary['AOS_Invoices']['fields']['invoice_type'] = array(
    'required' => true,
    'name' => 'invoice_type',
    'vname' => 'LBL_INVOICE_TYPE',
    'type' => 'enum',
    'massupdate' => 0,
    'default' => '',
    'comments' => '',
    'help' => '',
    'importable' => 'true',
    'duplicate_merge' => 'disabled',
    'duplicate_merge_dom_value' => '0',
    'audited' => false,
    'reportable' => true,
    'len' => 100,
    'size' => '20',
    'options' => 'invoice_type_list',
    'studio' => 'visible',
    'dependency' => false,
);
