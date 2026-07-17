<?php 
 //WARNING: The contents of this file are auto-generated


 // created: 2016-11-03 15:22:52
$dictionary['Account']['fields']['provelectric_c']['labelValue']='ProvElectric';

 

 // created: 2016-11-03 15:23:44
$dictionary['Account']['fields']['supplierelectric_c']['labelValue']='SupplierElectric';

 

 // created: 2016-10-25 09:18:15
$dictionary['Account']['fields']['business_c']['labelValue']='Business';

 

 // created: 2014-01-20 12:22:28

 


 // created: 2014-01-20 12:22:29

 


 // created: 2017-09-14 09:40:44
$dictionary['Account']['fields']['name']['inline_edit']=true;
$dictionary['Account']['fields']['name']['comments']='Name of the Company';
$dictionary['Account']['fields']['name']['merge_filter']='disabled';

 

 // created: 2016-10-25 14:32:02
$dictionary['Account']['fields']['title_c']['labelValue']='Title';

 

 // created: 2016-11-03 15:24:02
$dictionary['Account']['fields']['supplier_c']['labelValue']='Supplier Gas';

 

 // created: 2020-02-26 11:04:21
$dictionary['Account']['fields']['county_c']['inline_edit']=1;
$dictionary['Account']['fields']['county_c']['labelValue']='County';

 

 // created: 2016-11-08 08:57:59
$dictionary['Account']['fields']['organization_c']['labelValue']='Organization';

 

 // created: 2016-10-25 14:01:25
$dictionary['Account']['fields']['businessname_c']['labelValue']='BusinessName';

 

 // created: 2018-02-05 08:33:48
$dictionary['Account']['fields']['industry']['len']=100;
$dictionary['Account']['fields']['industry']['inline_edit']=true;
$dictionary['Account']['fields']['industry']['comments']='The company belongs in this industry';
$dictionary['Account']['fields']['industry']['merge_filter']='disabled';

 

 // created: 2014-01-20 12:22:28

 


// created: 2024-02-28 11:47:09
$dictionary["Account"]["fields"]["ens_payments_accounts"] = array (
  'name' => 'ens_payments_accounts',
  'type' => 'link',
  'relationship' => 'ens_payments_accounts',
  'source' => 'non-db',
  'module' => 'ens_payments',
  'bean_name' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_ACCOUNTS_FROM_ENS_PAYMENTS_TITLE',
);



$dictionary['Account']['fields']['SecurityGroups'] = array (
  	'name' => 'SecurityGroups',
    'type' => 'link',
	'relationship' => 'securitygroups_accounts',
	'module'=>'SecurityGroups',
	'bean_name'=>'SecurityGroup',
    'source'=>'non-db',
	'vname'=>'LBL_SECURITYGROUPS',
);






$dictionary["Account"]["fields"]["aos_quotes"] = array (
  'name' => 'aos_quotes',
    'type' => 'link',
    'relationship' => 'account_aos_quotes',
    'module'=>'AOS_Quotes',
    'bean_name'=>'AOS_Quotes',
    'source'=>'non-db',
);

$dictionary["Account"]["relationships"]["account_aos_quotes"] = array (
	'lhs_module'=> 'Accounts', 
	'lhs_table'=> 'accounts', 
	'lhs_key' => 'id',
	'rhs_module'=> 'AOS_Quotes', 
	'rhs_table'=> 'aos_quotes', 
	'rhs_key' => 'billing_account_id',
	'relationship_type'=>'one-to-many',
);

$dictionary["Account"]["fields"]["aos_invoices"] = array (
  'name' => 'aos_invoices',
    'type' => 'link',
    'relationship' => 'account_aos_invoices',
    'module'=>'AOS_Invoices',
    'bean_name'=>'AOS_Invoices',
    'source'=>'non-db',
);

$dictionary["Account"]["relationships"]["account_aos_invoices"] = array (
	'lhs_module'=> 'Accounts', 
	'lhs_table'=> 'accounts', 
	'lhs_key' => 'id',
	'rhs_module'=> 'AOS_Invoices', 
	'rhs_table'=> 'aos_invoices', 
	'rhs_key' => 'billing_account_id',
	'relationship_type'=>'one-to-many',
);

$dictionary["Account"]["fields"]["aos_contracts"] = array (
  'name' => 'aos_contracts',
    'type' => 'link',
    'relationship' => 'account_aos_contracts',
    'module'=>'AOS_Contracts',
    'bean_name'=>'AOS_Contracts',
    'source'=>'non-db',
);

$dictionary["Account"]["relationships"]["account_aos_contracts"] = array (
	'lhs_module'=> 'Accounts', 
	'lhs_table'=> 'accounts', 
	'lhs_key' => 'id',
	'rhs_module'=> 'AOS_Contracts', 
	'rhs_table'=> 'aos_contracts', 
	'rhs_key' => 'contract_account_id',
	'relationship_type'=>'one-to-many',
);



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
	
	
 

 // created: 2014-01-20 12:22:28

 


 // created: 2020-02-26 11:25:26
$dictionary['Account']['fields']['educationserviceprovider_c']['inline_edit']=1;
$dictionary['Account']['fields']['educationserviceprovider_c']['labelValue']='Education Service Provider';

 

 // created: 2016-10-25 14:02:25
$dictionary['Account']['fields']['contactname_c']['labelValue']='Contact Name';

 

 // created: 2016-11-03 15:23:12
$dictionary['Account']['fields']['provider_c']['labelValue']='Provider Gas';

 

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
	
	
 

 // created: 2023-06-21 16:49:13
$dictionary['Account']['fields']['jjwg_maps_lng_c']['inline_edit']=1;

 

 // created: 2023-12-02 02:26:04
$dictionary['Account']['fields']['provelectric_c']['inline_edit']='1';
$dictionary['Account']['fields']['provelectric_c']['labelValue']='Electric Utility';

 

 // created: 2023-12-02 02:26:20
$dictionary['Account']['fields']['supplier_c']['inline_edit']='1';
$dictionary['Account']['fields']['supplier_c']['labelValue']='Gas Supplier';

 

 // created: 2023-06-21 16:49:14
$dictionary['Account']['fields']['jjwg_maps_address_c']['inline_edit']=1;

 

 // created: 2023-09-27 09:22:16
$dictionary['Account']['fields']['billingcontactemail_c']['inline_edit']='1';
$dictionary['Account']['fields']['billingcontactemail_c']['labelValue']='Business Contact email';

 

 // created: 2023-06-21 16:49:14
$dictionary['Account']['fields']['jjwg_maps_geocode_status_c']['inline_edit']=1;

 

 // created: 2023-12-02 02:25:53
$dictionary['Account']['fields']['provider_c']['inline_edit']='1';
$dictionary['Account']['fields']['provider_c']['labelValue']='Gas Utility';

 

 // created: 2023-12-02 02:26:31
$dictionary['Account']['fields']['supplierelectric_c']['inline_edit']='1';
$dictionary['Account']['fields']['supplierelectric_c']['labelValue']='Electric Supplier';

 

 // created: 2023-06-21 16:49:13
$dictionary['Account']['fields']['jjwg_maps_lat_c']['inline_edit']=1;

 

 // created: 2023-09-27 09:22:13
$dictionary['Account']['fields']['billingcontact_c']['inline_edit']='1';
$dictionary['Account']['fields']['billingcontact_c']['labelValue']='Business Contact';

 
?>