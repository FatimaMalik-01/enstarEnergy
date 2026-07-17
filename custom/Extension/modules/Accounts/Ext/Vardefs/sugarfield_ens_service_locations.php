<?php
 // created: 2016-12-23 14:45:48
$dictionary['Account']['fields']['account_ens_service_locations'] = array(
'name' => 'account_ens_service_locations',
'type' => 'link',
'relationship' => 'account_ens_service_locations',
'source'=>'non-db',
'vname'=>'LBL_ACCOUNT_ENS_SERVICE_LOCATIONS'
);

// Relationship Definition
$dictionary["Account"]["relationships"]['account_ens_service_locations'] = array(
'lhs_module'=> 'Accounts',
'lhs_table'=> 'accounts',
'lhs_key' => 'id', 
'rhs_module'=> 'ens_service_locations',
'rhs_table'=> 'ens_service_locations',
'rhs_key' => 'account_id',
'relationship_type'=>'one-to-many',
);
	
	
 ?>