<?php

$dictionary["AOS_Products_Quotes"]["fields"]['group_name']['required'] = true;

$dictionary["AOS_Products_Quotes"]["fields"]['meter_no'] = array(
    'name' => 'meter_no',
    'vname' => 'LBL_METER_NO',
    'type' => 'varchar',
    'len' => '100',
    'audited' => 'true',
);

$dictionary['AOS_Products_Quotes']['fields']['commission_status'] = array(
    'required' => false,
    'name' => 'commission_status',
    'vname' => 'LBL_COMMISSION_STATUS',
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
    'options' => 'commission_status_list',
    'studio' => 'visible',
    'dependency' => false,
);

$dictionary["AOS_Products_Quotes"]["fields"]['usage_start_date'] = array(
    'name' => 'usage_start_date',
    'vname' => 'LBL_USAGE_START_DATE',
    'type' => 'date',
);

$dictionary["AOS_Products_Quotes"]["fields"]['usage_end_date'] = array(
    'name' => 'usage_end_date',
    'vname' => 'LBL_USAGE_END_DATE',
    'type' => 'date',
);