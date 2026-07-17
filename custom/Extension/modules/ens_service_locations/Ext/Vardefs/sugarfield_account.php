<?php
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

