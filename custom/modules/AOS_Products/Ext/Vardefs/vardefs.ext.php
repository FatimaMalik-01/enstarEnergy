<?php 
 //WARNING: The contents of this file are auto-generated


$dictionary['AOS_Products']['fields']['account_name'] = array(
    'required'  => false,
    'source'    => 'non-db',
    'name'      => 'account_name',
    'vname'     => 'LBL_ACCOUNT_NAME',
    'type'      => 'relate',
    'rname'     => 'name',
    'id_name'   => 'account_id',
    'link'      => 'account_aos_products',
    'table'     => 'accounts',
    'isnull'    => 'true',
    'module'    => 'Accounts',
    );
$dictionary['AOS_Products']['fields']['account_id'] = array(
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
$dictionary['AOS_Products']['fields']['account_aos_products'] = array(
	'name' => 'account_aos_products',
	'type' => 'link',
	'relationship' => 'account_aos_products',
	'source'=>'non-db',
	'vname'=>'LBL_ACCOUNT_AOS_PRODUCTS'
	);




$dictionary['AOS_Products']['fields']['pod_number'] = array(
    'name' => 'pod_number',
    'vname' => 'LBL_POD_NUMBER',
    'type' => 'varchar',
    'len' => 255,
);

$dictionary['AOS_Products']['fields']['ens_service_locations_name'] = array(
    'required'  => false,
    'source'    => 'non-db',
    'name'      => 'ens_service_locations_name',
    'vname'     => 'LBL_ENS_SERVICE_LOCATIONS_NAME',
    'type'      => 'relate',
    'rname'     => 'name',
    'id_name'   => 'ens_service_locations_id',
    'link'      => 'ens_service_locations_aos_products',
    'table'     => 'ens_service_locations',
    'isnull'    => 'true',
    'module'    => 'ens_service_locations',
    );
$dictionary['AOS_Products']['fields']['ens_service_locations_id'] = array(
    'name'              => 'ens_service_locations_id',
    'rname'             => 'id',
    'vname'             => 'LBL_ENS_SERVICE_LOCATIONS_ID',
    'type'              => 'id',
    'table'             => 'ens_service_locations',
    'isnull'            => 'true',
    'module'            => 'ens_service_locations',
    'dbType'            => 'id',
    'reportable'        => false,
    'massupdate'        => false,
    'duplicate_merge'   => 'disabled',
    );
$dictionary['AOS_Products']['fields']['ens_service_locations_aos_products'] = array(
	'name' => 'ens_service_locations_aos_products',
	'type' => 'link',
	'relationship' => 'ens_service_locations_aos_products',
	'source'=>'non-db',
	'vname'=>'LBL_ENS_SERVICE_LOCATIONS_AOS_PRODUCTS'
	);



// created: 2024-02-28 11:47:09
$dictionary["AOS_Products"]["fields"]["ens_payments_aos_products"] = array (
  'name' => 'ens_payments_aos_products',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products',
  'source' => 'non-db',
  'module' => 'ens_payments',
  'bean_name' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_FROM_ENS_PAYMENTS_TITLE',
);


 // created: 2024-02-28 09:07:26
$dictionary['AOS_Products']['fields']['aos_product_category_name']['inline_edit']=false;
$dictionary['AOS_Products']['fields']['aos_product_category_name']['merge_filter']='disabled';

 

 // created: 2024-02-28 08:00:14
$dictionary['AOS_Products']['fields']['name']['inline_edit']=false;
$dictionary['AOS_Products']['fields']['name']['unified_search']=false;

 

 // created: 2024-02-28 09:27:52
$dictionary['AOS_Products']['fields']['part_number']['inline_edit']=false;
$dictionary['AOS_Products']['fields']['part_number']['merge_filter']='disabled';

 
?>