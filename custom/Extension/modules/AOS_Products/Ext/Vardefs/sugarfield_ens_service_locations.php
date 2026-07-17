<?php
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

