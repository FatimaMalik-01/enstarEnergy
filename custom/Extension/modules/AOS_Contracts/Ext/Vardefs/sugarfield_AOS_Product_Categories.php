<?php
$dictionary['AOS_Contracts']['fields']['aos_product_categories_name'] = array(
    'required'  => false,
    'source'    => 'non-db',
    'name'      => 'aos_product_categories_name',
    'vname'     => 'LBL_AOS_PRODUCT_CATEGORIES',
    'type'      => 'relate',
    'rname'     => 'name',
    'id_name'   => 'aos_product_categories_id',
    'link'      => 'aos_product_categories_aos_contracts',
    'table'     => 'aos_product_categories',
    'isnull'    => 'true',
    'module'    => 'AOS_Product_Categories',
    );
$dictionary['AOS_Contracts']['fields']['aos_product_categories_id'] = array(
    'name'              => 'aos_product_categories_id',
    'rname'             => 'id',
    'vname'             => 'LBL_AOS_PRODUCT_CATEGORIES_ID',
    'type'              => 'id',
    'table'             => 'aos_product_categories',
    'isnull'            => 'true',
    'module'            => 'AOS_Product_Categories',
    'dbType'            => 'id',
    'reportable'        => false,
    'massupdate'        => false,
    'duplicate_merge'   => 'disabled',
    );
$dictionary['AOS_Contracts']['fields']['aos_product_categories_aos_contracts'] = array(
	'name' => 'aos_product_categories_aos_contracts',
	'type' => 'link',
	'relationship' => 'aos_product_categories_aos_contracts',
	'source'=>'non-db',
	'vname'=>'LBL_AOS_PRODUCT_CATEGORIES_AOS_CONTRACTS'
	);

