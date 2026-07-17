<?php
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