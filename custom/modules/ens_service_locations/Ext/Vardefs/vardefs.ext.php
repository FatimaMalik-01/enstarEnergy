<?php 
 //WARNING: The contents of this file are auto-generated


$dictionary['ens_service_locations']['fields']['account_name'] = array(
    'required'  => false,
    'source'    => 'non-db',
    'name'      => 'account_name',
    'vname'     => 'LBL_ACCOUNT_NAME',
    'type'      => 'relate',
    'rname'     => 'name',
    'id_name'   => 'account_id',
    'link'      => 'account_ens_service_locations',
    'table'     => 'accounts',
    'isnull'    => 'true',
    'module'    => 'Accounts',
    );
$dictionary['ens_service_locations']['fields']['account_id'] = array(
    'name'              => 'account_id',
    'rname'             => 'id',
    'vname'             => 'LBL_ACCOUNT_ID',
    'type'              => 'id',
    'table'             => 'accounts',
    'isnull'            => 'true',
    'module'            => 'Accounts',
    'dbType'            => 'id',
    'reportable'        => false,
    'massupdate'        => false,
    'duplicate_merge'   => 'disabled',
    );
$dictionary['ens_service_locations']['fields']['account_ens_service_locations'] = array(
	'name' => 'account_ens_service_locations',
	'type' => 'link',
	'relationship' => 'account_ens_service_locations',
	'source'=>'non-db',
	'vname'=>'LBL_ACCOUNT_ENS_SERVICE_LOCATIONS'
	);



// created: 2024-03-08 11:25:13
$dictionary["ens_service_locations"]["fields"]["ens_service_locations_ens_payments_1"] = array (
  'name' => 'ens_service_locations_ens_payments_1',
  'type' => 'link',
  'relationship' => 'ens_service_locations_ens_payments_1',
  'source' => 'non-db',
  'module' => 'ens_payments',
  'bean_name' => 'ens_payments',
  'side' => 'right',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_ENS_PAYMENTS_1_FROM_ENS_PAYMENTS_TITLE',
);


// created: 2024-03-05 12:10:08
$dictionary["ens_service_locations"]["fields"]["ens_service_locations_aos_products_quotes_1"] = array (
  'name' => 'ens_service_locations_aos_products_quotes_1',
  'type' => 'link',
  'relationship' => 'ens_service_locations_aos_products_quotes_1',
  'source' => 'non-db',
  'module' => 'AOS_Products_Quotes',
  'bean_name' => 'AOS_Products_Quotes',
  'side' => 'right',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_AOS_PRODUCTS_QUOTES_1_FROM_AOS_PRODUCTS_QUOTES_TITLE',
);


 // created: 2016-12-23 14:45:48
$dictionary['ens_service_locations']['fields']['ens_service_locations_aos_products'] = array(
'name' => 'ens_service_locations_aos_products',
'type' => 'link',
'relationship' => 'ens_service_locations_aos_products',
'source'=>'non-db',
'vname'=>'LBL_ENS_SERVICE_LOCATIONS_AOS_PRODUCTS'
);

// Relationship Definition
$dictionary["ens_service_locations"]["relationships"]['ens_service_locations_aos_products'] = array(
'lhs_module'=> 'ens_service_locations',
'lhs_table'=> 'ens_service_locations',
'lhs_key' => 'id', 
'rhs_module'=> 'AOS_Products',
'rhs_table'=> 'aos_products',
'rhs_key' => 'ens_service_locations_id',
'relationship_type'=>'one-to-many',
);
	
	
 
?>