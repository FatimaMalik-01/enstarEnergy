<?php
$dictionary['AOS_Contracts']['fields']['contract_id_auto'] = array(
    'name' => 'contract_id_auto',
    'vname' => 'LBL_CONTRACT_ID_AUTO',
    'type' => 'bool',
    'source' => 'non-db',
    'default' => 1,
);

$dictionary['AOS_Contracts']['fields']['account_number'] = array(
    'name' => 'account_number',
    'vname' => 'LBL_ACCOUNT_NUMBER',
    'type' => 'varchar',
    'len' => 255,
);

$dictionary['AOS_Contracts']['fields']['utility_rate'] = array(
    'name' => 'utility_rate',
    'vname' => 'LBL_UTILITY_RATE',
    'type' => 'varchar',
    'len' => 255,
);
$dictionary['AOS_Contracts']['fields']['usage'] = array(
    'name' => 'usage',
    'vname' => 'LBL_USAGE',
    'type' => 'varchar',
    'len' => 255,
);
$dictionary['AOS_Contracts']['fields']['payment_date'] = array(
    'name' => 'payment_date',
    'vname' => 'LBL_PAYMENT_DATE',
    'type' => 'date',
    'dbType' => 'date',
    'options' => 'date_range_search_dom',
    'inline_edit' => false,
    'enable_range_search' => true,
);

$dictionary['AOS_Contracts']['fields']['service_address_street'] = array(
    'name' => 'service_address_street',
    'vname' => 'LBL_SERVICE_ADDRESS_STREET',
    'type' => 'varchar',
    'len' => '150',
    'group' => 'service_address',
    'comment' => 'Street address for service address',
    'merge_filter' => 'enabled',
);

$dictionary['AOS_Contracts']['fields']['service_address_city'] = array(
    'name' => 'service_address_city',
    'vname' => 'LBL_SERVICE_ADDRESS_CITY',
    'type' => 'varchar',
    'len' => '100',
    'group' => 'service_address',
    'comment' => 'City for service address',
    'merge_filter' => 'enabled',
);

$dictionary['AOS_Contracts']['fields']['service_address_state'] = array(
    'name' => 'service_address_state',
    'vname' => 'LBL_SERVICE_ADDRESS_STATE',
    'type' => 'varchar',
    'len' => '100',
    'group' => 'service_address',
    'comment' => 'State for service address',
    'merge_filter' => 'enabled',
);

$dictionary['AOS_Contracts']['fields']['service_address_postalcode'] = array(
    'name' => 'service_address_postalcode',
    'vname' => 'LBL_SERVICE_ADDRESS_POSTALCODE',
    'type' => 'varchar',
    'len' => '20',
    'group' => 'service_address',
    'comment' => 'Postal code for service address',
    'merge_filter' => 'enabled',
);

$dictionary['AOS_Contracts']['fields']['service_address_country'] = array(
    'name' => 'service_address_country',
    'vname' => 'LBL_SERVICE_ADDRESS_COUNTRY',
    'type' => 'varchar',
    'group' => 'service_address',
    'comment' => 'Country for service address',
    'merge_filter' => 'enabled',
);

$dictionary['AOS_Contracts']['fields']['uom'] = array(
    'required' => false,
    'name' => 'uom',
    'vname' => 'LBL_UOM_UNIT',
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
    'options' => 'uom_unit_list',
    'studio' => 'visible',
    'dependency' => false,
);

