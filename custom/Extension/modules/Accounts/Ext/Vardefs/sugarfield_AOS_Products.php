<?php
 // created: 2016-12-23 14:45:48
$dictionary['Account']['fields']['account_aos_products'] = array(
'name' => 'account_aos_products',
'type' => 'link',
'relationship' => 'account_aos_products',
'source'=>'non-db',
'vname'=>'LBL_ACCOUNT_AOS_PRODUCTS'
);

// Relationship Definition
$dictionary["Account"]["relationships"]['account_aos_products'] = array(
'lhs_module'=> 'Accounts',
'lhs_table'=> 'accounts',
'lhs_key' => 'id', 
'rhs_module'=> 'AOS_Products',
'rhs_table'=> 'aos_products',
'rhs_key' => 'account_id',
'relationship_type'=>'one-to-many',
);
	
	
 ?>