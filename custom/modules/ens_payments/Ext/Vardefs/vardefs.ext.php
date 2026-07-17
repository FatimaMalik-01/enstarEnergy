<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2024-03-08 11:25:13
$dictionary["ens_payments"]["fields"]["ens_service_locations_ens_payments_1"] = array (
  'name' => 'ens_service_locations_ens_payments_1',
  'type' => 'link',
  'relationship' => 'ens_service_locations_ens_payments_1',
  'source' => 'non-db',
  'module' => 'ens_service_locations',
  'bean_name' => 'ens_service_locations',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_ENS_PAYMENTS_1_FROM_ENS_SERVICE_LOCATIONS_TITLE',
  'id_name' => 'ens_service_locations_ens_payments_1ens_service_locations_ida',
);
$dictionary["ens_payments"]["fields"]["ens_service_locations_ens_payments_1_name"] = array (
  'name' => 'ens_service_locations_ens_payments_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_ENS_PAYMENTS_1_FROM_ENS_SERVICE_LOCATIONS_TITLE',
  'save' => true,
  'id_name' => 'ens_service_locations_ens_payments_1ens_service_locations_ida',
  'link' => 'ens_service_locations_ens_payments_1',
  'table' => 'ens_service_locations',
  'module' => 'ens_service_locations',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_service_locations_ens_payments_1ens_service_locations_ida"] = array (
  'name' => 'ens_service_locations_ens_payments_1ens_service_locations_ida',
  'type' => 'link',
  'relationship' => 'ens_service_locations_ens_payments_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_ENS_PAYMENTS_1_FROM_ENS_PAYMENTS_TITLE',
);


// created: 2024-02-28 11:47:09
$dictionary["ens_payments"]["fields"]["ens_payments_aos_invoices"] = array (
  'name' => 'ens_payments_aos_invoices',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_invoices',
  'source' => 'non-db',
  'module' => 'AOS_Invoices',
  'bean_name' => 'AOS_Invoices',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_INVOICES_FROM_AOS_INVOICES_TITLE',
  'id_name' => 'ens_payments_aos_invoicesaos_invoices_ida',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_invoices_name"] = array (
  'name' => 'ens_payments_aos_invoices_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_INVOICES_FROM_AOS_INVOICES_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_aos_invoicesaos_invoices_ida',
  'link' => 'ens_payments_aos_invoices',
  'table' => 'aos_invoices',
  'module' => 'AOS_Invoices',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_invoicesaos_invoices_ida"] = array (
  'name' => 'ens_payments_aos_invoicesaos_invoices_ida',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_invoices',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_INVOICES_FROM_ENS_PAYMENTS_TITLE',
);


// created: 2024-02-28 11:47:09
$dictionary["ens_payments"]["fields"]["ens_payments_aos_contracts"] = array (
  'name' => 'ens_payments_aos_contracts',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_contracts',
  'source' => 'non-db',
  'module' => 'AOS_Contracts',
  'bean_name' => 'AOS_Contracts',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_CONTRACTS_FROM_AOS_CONTRACTS_TITLE',
  'id_name' => 'ens_payments_aos_contractsaos_contracts_ida',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_contracts_name"] = array (
  'name' => 'ens_payments_aos_contracts_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_CONTRACTS_FROM_AOS_CONTRACTS_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_aos_contractsaos_contracts_ida',
  'link' => 'ens_payments_aos_contracts',
  'table' => 'aos_contracts',
  'module' => 'AOS_Contracts',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_contractsaos_contracts_ida"] = array (
  'name' => 'ens_payments_aos_contractsaos_contracts_ida',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_contracts',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_CONTRACTS_FROM_ENS_PAYMENTS_TITLE',
);


// created: 2024-02-28 11:47:09
$dictionary["ens_payments"]["fields"]["ens_payments_accounts"] = array (
  'name' => 'ens_payments_accounts',
  'type' => 'link',
  'relationship' => 'ens_payments_accounts',
  'source' => 'non-db',
  'module' => 'Accounts',
  'bean_name' => 'Account',
  'vname' => 'LBL_ENS_PAYMENTS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
  'id_name' => 'ens_payments_accountsaccounts_ida',
);
$dictionary["ens_payments"]["fields"]["ens_payments_accounts_name"] = array (
  'name' => 'ens_payments_accounts_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_accountsaccounts_ida',
  'link' => 'ens_payments_accounts',
  'table' => 'accounts',
  'module' => 'Accounts',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_payments_accountsaccounts_ida"] = array (
  'name' => 'ens_payments_accountsaccounts_ida',
  'type' => 'link',
  'relationship' => 'ens_payments_accounts',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_ACCOUNTS_FROM_ENS_PAYMENTS_TITLE',
);


// created: 2024-02-28 11:47:09
$dictionary["ens_payments"]["fields"]["ens_payments_ens_suppliers"] = array (
  'name' => 'ens_payments_ens_suppliers',
  'type' => 'link',
  'relationship' => 'ens_payments_ens_suppliers',
  'source' => 'non-db',
  'module' => 'ens_suppliers',
  'bean_name' => 'ens_suppliers',
  'vname' => 'LBL_ENS_PAYMENTS_ENS_SUPPLIERS_FROM_ENS_SUPPLIERS_TITLE',
  'id_name' => 'ens_payments_ens_suppliersens_suppliers_ida',
);
$dictionary["ens_payments"]["fields"]["ens_payments_ens_suppliers_name"] = array (
  'name' => 'ens_payments_ens_suppliers_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_ENS_SUPPLIERS_FROM_ENS_SUPPLIERS_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_ens_suppliersens_suppliers_ida',
  'link' => 'ens_payments_ens_suppliers',
  'table' => 'ens_suppliers',
  'module' => 'ens_suppliers',
  'rname' => 'name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["ens_payments"]["fields"]["ens_payments_ens_suppliersens_suppliers_ida"] = array (
  'name' => 'ens_payments_ens_suppliersens_suppliers_ida',
  'type' => 'link',
  'relationship' => 'ens_payments_ens_suppliers',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_ENS_SUPPLIERS_FROM_ENS_PAYMENTS_TITLE',
);


// created: 2024-02-28 11:47:09
$dictionary["ens_payments"]["fields"]["ens_payments_aos_products_quotes"] = array (
  'name' => 'ens_payments_aos_products_quotes',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products_quotes',
  'source' => 'non-db',
  'module' => 'AOS_Products_Quotes',
  'bean_name' => 'AOS_Products_Quotes',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_AOS_PRODUCTS_QUOTES_TITLE',
  'id_name' => 'ens_payments_aos_products_quotesaos_products_quotes_idb',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_products_quotes_name"] = array (
  'name' => 'ens_payments_aos_products_quotes_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_AOS_PRODUCTS_QUOTES_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_aos_products_quotesaos_products_quotes_idb',
  'link' => 'ens_payments_aos_products_quotes',
  'table' => 'aos_products_quotes',
  'module' => 'AOS_Products_Quotes',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_products_quotesaos_products_quotes_idb"] = array (
  'name' => 'ens_payments_aos_products_quotesaos_products_quotes_idb',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products_quotes',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'left',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_AOS_PRODUCTS_QUOTES_TITLE',
);


// created: 2024-02-28 11:47:09
$dictionary["ens_payments"]["fields"]["ens_payments_ens_sales_agent"] = array (
  'name' => 'ens_payments_ens_sales_agent',
  'type' => 'link',
  'relationship' => 'ens_payments_ens_sales_agent',
  'source' => 'non-db',
  'module' => 'ens_sales_agent',
  'bean_name' => 'ens_sales_agent',
  'vname' => 'LBL_ENS_PAYMENTS_ENS_SALES_AGENT_FROM_ENS_SALES_AGENT_TITLE',
  'id_name' => 'ens_payments_ens_sales_agentens_sales_agent_ida',
);
$dictionary["ens_payments"]["fields"]["ens_payments_ens_sales_agent_name"] = array (
  'name' => 'ens_payments_ens_sales_agent_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_ENS_SALES_AGENT_FROM_ENS_SALES_AGENT_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_ens_sales_agentens_sales_agent_ida',
  'link' => 'ens_payments_ens_sales_agent',
  'table' => 'ens_sales_agent',
  'module' => 'ens_sales_agent',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_payments_ens_sales_agentens_sales_agent_ida"] = array (
  'name' => 'ens_payments_ens_sales_agentens_sales_agent_ida',
  'type' => 'link',
  'relationship' => 'ens_payments_ens_sales_agent',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_ENS_SALES_AGENT_FROM_ENS_PAYMENTS_TITLE',
);


// created: 2024-02-28 11:47:09
$dictionary["ens_payments"]["fields"]["ens_payments_aos_products"] = array (
  'name' => 'ens_payments_aos_products',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products',
  'source' => 'non-db',
  'module' => 'AOS_Products',
  'bean_name' => 'AOS_Products',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_FROM_AOS_PRODUCTS_TITLE',
  'id_name' => 'ens_payments_aos_productsaos_products_ida',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_products_name"] = array (
  'name' => 'ens_payments_aos_products_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_FROM_AOS_PRODUCTS_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_aos_productsaos_products_ida',
  'link' => 'ens_payments_aos_products',
  'table' => 'aos_products',
  'module' => 'AOS_Products',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_productsaos_products_ida"] = array (
  'name' => 'ens_payments_aos_productsaos_products_ida',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_FROM_ENS_PAYMENTS_TITLE',
);


 // created: 2024-02-28 11:53:19
$dictionary['ens_payments']['fields']['amount']['precision']='4';

 
?>