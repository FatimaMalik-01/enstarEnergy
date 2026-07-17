<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2024-03-05 12:10:08
$dictionary["AOS_Products_Quotes"]["fields"]["ens_service_locations_aos_products_quotes_1"] = array (
  'name' => 'ens_service_locations_aos_products_quotes_1',
  'type' => 'link',
  'relationship' => 'ens_service_locations_aos_products_quotes_1',
  'source' => 'non-db',
  'module' => 'ens_service_locations',
  'bean_name' => 'ens_service_locations',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_AOS_PRODUCTS_QUOTES_1_FROM_ENS_SERVICE_LOCATIONS_TITLE',
  'id_name' => 'ens_servic80bfcations_ida',
);
$dictionary["AOS_Products_Quotes"]["fields"]["ens_service_locations_aos_products_quotes_1_name"] = array (
  'name' => 'ens_service_locations_aos_products_quotes_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_AOS_PRODUCTS_QUOTES_1_FROM_ENS_SERVICE_LOCATIONS_TITLE',
  'save' => true,
  'id_name' => 'ens_servic80bfcations_ida',
  'link' => 'ens_service_locations_aos_products_quotes_1',
  'table' => 'ens_service_locations',
  'module' => 'ens_service_locations',
  'rname' => 'name',
);
$dictionary["AOS_Products_Quotes"]["fields"]["ens_servic80bfcations_ida"] = array (
  'name' => 'ens_servic80bfcations_ida',
  'type' => 'link',
  'relationship' => 'ens_service_locations_aos_products_quotes_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_AOS_PRODUCTS_QUOTES_1_FROM_AOS_PRODUCTS_QUOTES_TITLE',
);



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

// created: 2024-02-28 11:47:09
$dictionary["AOS_Products_Quotes"]["fields"]["ens_payments_aos_products_quotes"] = array (
  'name' => 'ens_payments_aos_products_quotes',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products_quotes',
  'source' => 'non-db',
  'module' => 'ens_payments',
  'bean_name' => false,
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_ENS_PAYMENTS_TITLE',
  'id_name' => 'ens_payments_aos_products_quotesens_payments_ida',
);
$dictionary["AOS_Products_Quotes"]["fields"]["ens_payments_aos_products_quotes_name"] = array (
  'name' => 'ens_payments_aos_products_quotes_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_ENS_PAYMENTS_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_aos_products_quotesens_payments_ida',
  'link' => 'ens_payments_aos_products_quotes',
  'table' => 'ens_payments',
  'module' => 'ens_payments',
  'rname' => 'name',
);
$dictionary["AOS_Products_Quotes"]["fields"]["ens_payments_aos_products_quotesens_payments_ida"] = array (
  'name' => 'ens_payments_aos_products_quotesens_payments_ida',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products_quotes',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'left',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_ENS_PAYMENTS_TITLE',
);

?>