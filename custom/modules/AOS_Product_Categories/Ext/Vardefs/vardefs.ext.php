<?php 
 //WARNING: The contents of this file are auto-generated


 // created: 2016-12-23 14:45:48
$dictionary['AOS_Product_Categories']['fields']['aos_product_categories_aos_contracts'] = array(
'name' => 'aos_product_categories_aos_contracts',
'type' => 'link',
'relationship' => 'aos_product_categories_aos_contracts',
'source'=>'non-db',
'vname'=>'LBL_AOS_PRODUCT_CATEGORIES_AOS_CONTRACTS'
);

// Relationship Definition
$dictionary["AOS_Product_Categories"]["relationships"]['aos_product_categories_aos_contracts'] = array(
'lhs_module'=> 'AOS_Product_Categories',
'lhs_table'=> 'aos_product_categories',
'lhs_key' => 'id', 
'rhs_module'=> 'AOS_Contracts',
'rhs_table'=> 'aos_contracts',
'rhs_key' => 'aos_product_categories_id',
'relationship_type'=>'one-to-many',
);
	
	
 
?>