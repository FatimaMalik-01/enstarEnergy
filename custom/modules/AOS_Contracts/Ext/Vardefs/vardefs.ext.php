<?php 
 //WARNING: The contents of this file are auto-generated


 // created: 2016-10-25 14:52:38
$dictionary['AOS_Contracts']['fields']['supplier_commission'] = array (
  'name' => 'supplier_commission',
  'vname' => 'LBL_SUPPLIER_COMMISSION',
  'type' => 'varchar',
  'len' => 255
);

 // created: 2016-10-25 14:54:11
$dictionary['AOS_Contracts']['fields']['total_contract_value']['duplicate_merge']='enabled';
$dictionary['AOS_Contracts']['fields']['total_contract_value']['duplicate_merge_dom_value']='1';
$dictionary['AOS_Contracts']['fields']['total_contract_value']['merge_filter']='disabled';

 

// created: 2024-03-01 09:53:41
$dictionary["AOS_Contracts"]["fields"]["aos_contracts_aos_invoices_1"] = array (
  'name' => 'aos_contracts_aos_invoices_1',
  'type' => 'link',
  'relationship' => 'aos_contracts_aos_invoices_1',
  'source' => 'non-db',
  'module' => 'AOS_Invoices',
  'bean_name' => 'AOS_Invoices',
  'side' => 'right',
  'vname' => 'LBL_AOS_CONTRACTS_AOS_INVOICES_1_FROM_AOS_INVOICES_TITLE',
);



$dictionary['AOS_Contracts']['fields']['status_c'] = array (
  'name' => 'status_c',
  'vname' => 'LBL_STATUS_C',
  'type' => 'varchar',
  'len' => '255',
  'size' => '20',
);


 // created: 2018-06-06 13:22:13
$dictionary['AOS_Contracts']['fields']['supplier_c']['inline_edit']=1;
$dictionary['AOS_Contracts']['fields']['supplier_c']['labelValue']='Supplier';

 

 // created: 2016-10-25 14:57:29
$dictionary['AOS_Contracts']['fields']['contractrate_c']['labelValue']='ContractRate';

 

$dictionary['AOS_Contracts']['fields']['contract_id_auto'] = array(
    'name' => 'contract_id_auto',
    'vname' => 'LBL_CONTRACT_ID_AUTO',
    'type' => 'bool',
    'source' => 'non-db',
    'default' => 1,
);

$dictionary['AOS_Contracts']['fields']['account_number'] = array(
    'name' => 'account_number',
    'vname' => 'LBL_ACCOUNT_NUMBER',
    'type' => 'varchar',
    'len' => 255,
);

$dictionary['AOS_Contracts']['fields']['utility_rate'] = array(
    'name' => 'utility_rate',
    'vname' => 'LBL_UTILITY_RATE',
    'type' => 'varchar',
    'len' => 255,
);
$dictionary['AOS_Contracts']['fields']['usage'] = array(
    'name' => 'usage',
    'vname' => 'LBL_USAGE',
    'type' => 'varchar',
    'len' => 255,
);
$dictionary['AOS_Contracts']['fields']['payment_date'] = array(
    'name' => 'payment_date',
    'vname' => 'LBL_PAYMENT_DATE',
    'type' => 'date',
    'dbType' => 'date',
    'options' => 'date_range_search_dom',
    'inline_edit' => false,
    'enable_range_search' => true,
);

$dictionary['AOS_Contracts']['fields']['service_address_street'] = array(
    'name' => 'service_address_street',
    'vname' => 'LBL_SERVICE_ADDRESS_STREET',
    'type' => 'varchar',
    'len' => '150',
    'group' => 'service_address',
    'comment' => 'Street address for service address',
    'merge_filter' => 'enabled',
);

$dictionary['AOS_Contracts']['fields']['service_address_city'] = array(
    'name' => 'service_address_city',
    'vname' => 'LBL_SERVICE_ADDRESS_CITY',
    'type' => 'varchar',
    'len' => '100',
    'group' => 'service_address',
    'comment' => 'City for service address',
    'merge_filter' => 'enabled',
);

$dictionary['AOS_Contracts']['fields']['service_address_state'] = array(
    'name' => 'service_address_state',
    'vname' => 'LBL_SERVICE_ADDRESS_STATE',
    'type' => 'varchar',
    'len' => '100',
    'group' => 'service_address',
    'comment' => 'State for service address',
    'merge_filter' => 'enabled',
);

$dictionary['AOS_Contracts']['fields']['service_address_postalcode'] = array(
    'name' => 'service_address_postalcode',
    'vname' => 'LBL_SERVICE_ADDRESS_POSTALCODE',
    'type' => 'varchar',
    'len' => '20',
    'group' => 'service_address',
    'comment' => 'Postal code for service address',
    'merge_filter' => 'enabled',
);

$dictionary['AOS_Contracts']['fields']['service_address_country'] = array(
    'name' => 'service_address_country',
    'vname' => 'LBL_SERVICE_ADDRESS_COUNTRY',
    'type' => 'varchar',
    'group' => 'service_address',
    'comment' => 'Country for service address',
    'merge_filter' => 'enabled',
);

$dictionary['AOS_Contracts']['fields']['uom'] = array(
    'required' => false,
    'name' => 'uom',
    'vname' => 'LBL_UOM_UNIT',
    'type' => 'enum',
    'massupdate' => 0,
    'default' => '',
    'comments' => '',
    'help' => '',
    'importable' => 'true',
    'duplicate_merge' => 'disabled',
    'duplicate_merge_dom_value' => '0',
    'audited' => false,
    'reportable' => true,
    'len' => 100,
    'size' => '20',
    'options' => 'uom_unit_list',
    'studio' => 'visible',
    'dependency' => false,
);



 // created: 2016-10-25 14:52:38
$dictionary['AOS_Contracts']['fields']['line_items']['function'] = array(
    'name' => 'custom_display_lines',
    'returns' => 'html',
    'include' => 'custom/modules/AOS_Products_Quotes/Line_Items.php'
);

// Enable auditing for start_date and end_date in Contracts
$dictionary['AOS_Contracts']['fields']['start_date']['audited'] = true;
$dictionary['AOS_Contracts']['fields']['end_date']['audited'] = true;


 // created: 2018-06-07 10:33:57
$dictionary['AOS_Contracts']['fields']['product_c']['inline_edit']=1;
$dictionary['AOS_Contracts']['fields']['product_c']['labelValue']='Association';

 

 // created: 2016-10-25 14:52:38
$dictionary['AOS_Contracts']['fields']['contract_type']['default']='Fixed';
$dictionary['AOS_Contracts']['fields']['contract_type']['options']='contract_type_0';
$dictionary['AOS_Contracts']['fields']['contract_type']['merge_filter']='disabled';

 

 // created: 2016-10-25 15:07:42
$dictionary['AOS_Contracts']['fields']['shipping_tax']['default']='0.0';
$dictionary['AOS_Contracts']['fields']['shipping_tax']['merge_filter']='disabled';

 

// created: 2024-02-28 11:47:09
$dictionary["AOS_Contracts"]["fields"]["ens_payments_aos_contracts"] = array (
  'name' => 'ens_payments_aos_contracts',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_contracts',
  'source' => 'non-db',
  'module' => 'ens_payments',
  'bean_name' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_CONTRACTS_FROM_ENS_PAYMENTS_TITLE',
);


// created: 2024-02-28 11:47:09
$dictionary["AOS_Contracts"]["fields"]["ens_sales_agent_aos_contracts"] = array (
  'name' => 'ens_sales_agent_aos_contracts',
  'type' => 'link',
  'relationship' => 'ens_sales_agent_aos_contracts',
  'source' => 'non-db',
  'module' => 'ens_sales_agent',
  'bean_name' => 'ens_sales_agent',
  'vname' => 'LBL_ENS_SALES_AGENT_AOS_CONTRACTS_FROM_ENS_SALES_AGENT_TITLE',
  'id_name' => 'ens_sales_agent_aos_contractsens_sales_agent_ida',
);
$dictionary["AOS_Contracts"]["fields"]["ens_sales_agent_aos_contracts_name"] = array (
  'name' => 'ens_sales_agent_aos_contracts_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_SALES_AGENT_AOS_CONTRACTS_FROM_ENS_SALES_AGENT_TITLE',
  'save' => true,
  'id_name' => 'ens_sales_agent_aos_contractsens_sales_agent_ida',
  'link' => 'ens_sales_agent_aos_contracts',
  'table' => 'ens_sales_agent',
  'module' => 'ens_sales_agent',
  'rname' => 'name',
);
$dictionary["AOS_Contracts"]["fields"]["ens_sales_agent_aos_contractsens_sales_agent_ida"] = array (
  'name' => 'ens_sales_agent_aos_contractsens_sales_agent_ida',
  'type' => 'link',
  'relationship' => 'ens_sales_agent_aos_contracts',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_SALES_AGENT_AOS_CONTRACTS_FROM_AOS_CONTRACTS_TITLE',
);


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



 // created: 2016-10-25 14:52:38
$dictionary['AOS_Contracts']['fields']['contract_id'] = array (
  'name' => 'contract_id',
  'vname' => 'LBL_CONTRACT_ID',
  'type' => 'varchar',
  'len' => 255,
  'required' => false
);

// created: 2024-01-31 07:27:57
$dictionary["AOS_Contracts"]["fields"]["ens_suppliers_aos_contracts"] = array (
  'name' => 'ens_suppliers_aos_contracts',
  'type' => 'link',
  'relationship' => 'ens_suppliers_aos_contracts',
  'source' => 'non-db',
  'module' => 'ens_suppliers',
  'bean_name' => 'ens_suppliers',
  'vname' => 'LBL_ENS_SUPPLIERS_AOS_CONTRACTS_FROM_ENS_SUPPLIERS_TITLE',
  'id_name' => 'ens_suppliers_aos_contractsens_suppliers_ida',
);
$dictionary["AOS_Contracts"]["fields"]["ens_suppliers_aos_contracts_name"] = array (
  'name' => 'ens_suppliers_aos_contracts_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_SUPPLIERS_AOS_CONTRACTS_FROM_ENS_SUPPLIERS_TITLE',
  'save' => true,
  'id_name' => 'ens_suppliers_aos_contractsens_suppliers_ida',
  'link' => 'ens_suppliers_aos_contracts',
  'table' => 'ens_suppliers',
  'module' => 'ens_suppliers',
  'rname' => 'name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["AOS_Contracts"]["fields"]["ens_suppliers_aos_contractsens_suppliers_ida"] = array (
  'name' => 'ens_suppliers_aos_contractsens_suppliers_ida',
  'type' => 'link',
  'relationship' => 'ens_suppliers_aos_contracts',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_SUPPLIERS_AOS_CONTRACTS_FROM_AOS_CONTRACTS_TITLE',
);


 // created: 2016-10-25 14:41:52
$dictionary['AOS_Contracts']['fields']['contracttype_c']['labelValue']='ContractType';

 

 // created: 2016-10-25 14:52:38
$dictionary['AOS_Contracts']['fields']['sales_agent_commission'] = array (
  'name' => 'sales_agent_commission',
  'vname' => 'LBL_SALES_AGENT_COMMISSION',
  'type' => 'varchar',
  'len' => 255
);
?>