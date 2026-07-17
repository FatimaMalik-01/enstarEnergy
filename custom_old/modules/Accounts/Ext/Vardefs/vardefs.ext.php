<?php 
 //WARNING: The contents of this file are auto-generated


 // created: 2016-11-03 15:22:52
$dictionary['Account']['fields']['provelectric_c']['labelValue']='ProvElectric';

 

 // created: 2016-10-25 14:02:25
$dictionary['Account']['fields']['contactname_c']['labelValue']='ContactName';

 


$dictionary['Account']['fields']['SecurityGroups'] = array (
  	'name' => 'SecurityGroups',
    'type' => 'link',
	'relationship' => 'securitygroups_accounts',
	'module'=>'SecurityGroups',
	'bean_name'=>'SecurityGroup',
    'source'=>'non-db',
	'vname'=>'LBL_SECURITYGROUPS',
);






 // created: 2014-01-20 12:22:28

 


 // created: 2014-01-20 12:22:28

 


 // created: 2016-11-08 08:57:59
$dictionary['Account']['fields']['organization_c']['labelValue']='Organization';

 

 // created: 2016-11-03 15:24:02
$dictionary['Account']['fields']['supplier_c']['labelValue']='Supplier Gas';

 

 // created: 2020-02-26 11:04:21
$dictionary['Account']['fields']['county_c']['inline_edit']=1;
$dictionary['Account']['fields']['county_c']['labelValue']='County';

 

 // created: 2020-02-26 11:25:26
$dictionary['Account']['fields']['educationserviceprovider_c']['inline_edit']=1;
$dictionary['Account']['fields']['educationserviceprovider_c']['labelValue']='Education Service Provider';

 

 // created: 2016-10-25 14:01:25
$dictionary['Account']['fields']['businessname_c']['labelValue']='BusinessName';

 

 // created: 2014-01-20 12:22:29

 


 // created: 2016-10-25 14:32:02
$dictionary['Account']['fields']['title_c']['labelValue']='Title';

 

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



 // created: 2016-10-25 09:18:15
$dictionary['Account']['fields']['business_c']['labelValue']='Business';

 

 // created: 2016-11-03 15:23:44
$dictionary['Account']['fields']['supplierelectric_c']['labelValue']='SupplierElectric';

 

 // created: 2016-11-03 15:23:12
$dictionary['Account']['fields']['provider_c']['labelValue']='Provider Gas';

 

 // created: 2017-09-14 09:40:44
$dictionary['Account']['fields']['name']['inline_edit']=true;
$dictionary['Account']['fields']['name']['comments']='Name of the Company';
$dictionary['Account']['fields']['name']['merge_filter']='disabled';

 

 // created: 2014-01-20 12:22:28

 


 // created: 2018-02-05 08:33:48
$dictionary['Account']['fields']['industry']['len']=100;
$dictionary['Account']['fields']['industry']['inline_edit']=true;
$dictionary['Account']['fields']['industry']['comments']='The company belongs in this industry';
$dictionary['Account']['fields']['industry']['merge_filter']='disabled';

 

 // created: 2023-06-21 16:49:13
$dictionary['Account']['fields']['jjwg_maps_lng_c']['inline_edit']=1;

 

 // created: 2023-06-21 16:49:14
$dictionary['Account']['fields']['jjwg_maps_address_c']['inline_edit']=1;

 

 // created: 2023-06-21 16:49:14
$dictionary['Account']['fields']['jjwg_maps_geocode_status_c']['inline_edit']=1;

 

 // created: 2023-06-21 19:09:33
$dictionary['Account']['fields']['supplier_c']['inline_edit']='1';
$dictionary['Account']['fields']['supplier_c']['labelValue']='Supplier Gas';

 

 // created: 2023-06-21 16:49:13
$dictionary['Account']['fields']['jjwg_maps_lat_c']['inline_edit']=1;

 
?>