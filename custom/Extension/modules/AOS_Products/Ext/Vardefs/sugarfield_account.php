<?php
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

