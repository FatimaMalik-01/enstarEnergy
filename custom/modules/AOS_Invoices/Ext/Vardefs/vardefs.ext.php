<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2024-03-01 09:46:00
$dictionary["AOS_Invoices"]["fields"]["ens_sales_agent_aos_invoices_1"] = array (
  'name' => 'ens_sales_agent_aos_invoices_1',
  'type' => 'link',
  'relationship' => 'ens_sales_agent_aos_invoices_1',
  'source' => 'non-db',
  'module' => 'ens_sales_agent',
  'bean_name' => 'ens_sales_agent',
  'vname' => 'LBL_ENS_SALES_AGENT_AOS_INVOICES_1_FROM_ENS_SALES_AGENT_TITLE',
  'id_name' => 'ens_sales_agent_aos_invoices_1ens_sales_agent_ida',
);
$dictionary["AOS_Invoices"]["fields"]["ens_sales_agent_aos_invoices_1_name"] = array (
  'name' => 'ens_sales_agent_aos_invoices_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_SALES_AGENT_AOS_INVOICES_1_FROM_ENS_SALES_AGENT_TITLE',
  'save' => true,
  'id_name' => 'ens_sales_agent_aos_invoices_1ens_sales_agent_ida',
  'link' => 'ens_sales_agent_aos_invoices_1',
  'table' => 'ens_sales_agent',
  'module' => 'ens_sales_agent',
  'rname' => 'name',
);
$dictionary["AOS_Invoices"]["fields"]["ens_sales_agent_aos_invoices_1ens_sales_agent_ida"] = array (
  'name' => 'ens_sales_agent_aos_invoices_1ens_sales_agent_ida',
  'type' => 'link',
  'relationship' => 'ens_sales_agent_aos_invoices_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_SALES_AGENT_AOS_INVOICES_1_FROM_AOS_INVOICES_TITLE',
);


// created: 2024-02-28 11:47:09
$dictionary["AOS_Invoices"]["fields"]["ens_payments_aos_invoices"] = array (
  'name' => 'ens_payments_aos_invoices',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_invoices',
  'source' => 'non-db',
  'module' => 'ens_payments',
  'bean_name' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_INVOICES_FROM_ENS_PAYMENTS_TITLE',
);


// created: 2024-03-01 09:35:29
$dictionary["AOS_Invoices"]["fields"]["ens_suppliers_aos_invoices_1"] = array (
  'name' => 'ens_suppliers_aos_invoices_1',
  'type' => 'link',
  'relationship' => 'ens_suppliers_aos_invoices_1',
  'source' => 'non-db',
  'module' => 'ens_suppliers',
  'bean_name' => 'ens_suppliers',
  'vname' => 'LBL_ENS_SUPPLIERS_AOS_INVOICES_1_FROM_ENS_SUPPLIERS_TITLE',
  'id_name' => 'ens_suppliers_aos_invoices_1ens_suppliers_ida',
);
$dictionary["AOS_Invoices"]["fields"]["ens_suppliers_aos_invoices_1_name"] = array (
  'name' => 'ens_suppliers_aos_invoices_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_SUPPLIERS_AOS_INVOICES_1_FROM_ENS_SUPPLIERS_TITLE',
  'save' => true,
  'id_name' => 'ens_suppliers_aos_invoices_1ens_suppliers_ida',
  'link' => 'ens_suppliers_aos_invoices_1',
  'table' => 'ens_suppliers',
  'module' => 'ens_suppliers',
  'rname' => 'name',
  'db_concat_fields' => 
  array (
    0 => 'first_name',
    1 => 'last_name',
  ),
);
$dictionary["AOS_Invoices"]["fields"]["ens_suppliers_aos_invoices_1ens_suppliers_ida"] = array (
  'name' => 'ens_suppliers_aos_invoices_1ens_suppliers_ida',
  'type' => 'link',
  'relationship' => 'ens_suppliers_aos_invoices_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_SUPPLIERS_AOS_INVOICES_1_FROM_AOS_INVOICES_TITLE',
);



$dictionary['AOS_Invoices']['fields']['invoice_type'] = array(
    'required' => true,
    'name' => 'invoice_type',
    'vname' => 'LBL_INVOICE_TYPE',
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
    'options' => 'invoice_type_list',
    'studio' => 'visible',
    'dependency' => false,
);


// created: 2024-03-01 09:53:41
$dictionary["AOS_Invoices"]["fields"]["aos_contracts_aos_invoices_1"] = array (
  'name' => 'aos_contracts_aos_invoices_1',
  'type' => 'link',
  'relationship' => 'aos_contracts_aos_invoices_1',
  'source' => 'non-db',
  'module' => 'AOS_Contracts',
  'bean_name' => 'AOS_Contracts',
  'vname' => 'LBL_AOS_CONTRACTS_AOS_INVOICES_1_FROM_AOS_CONTRACTS_TITLE',
  'id_name' => 'aos_contracts_aos_invoices_1aos_contracts_ida',
);
$dictionary["AOS_Invoices"]["fields"]["aos_contracts_aos_invoices_1_name"] = array (
  'name' => 'aos_contracts_aos_invoices_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_AOS_CONTRACTS_AOS_INVOICES_1_FROM_AOS_CONTRACTS_TITLE',
  'save' => true,
  'id_name' => 'aos_contracts_aos_invoices_1aos_contracts_ida',
  'link' => 'aos_contracts_aos_invoices_1',
  'table' => 'aos_contracts',
  'module' => 'AOS_Contracts',
  'rname' => 'name',
);
$dictionary["AOS_Invoices"]["fields"]["aos_contracts_aos_invoices_1aos_contracts_ida"] = array (
  'name' => 'aos_contracts_aos_invoices_1aos_contracts_ida',
  'type' => 'link',
  'relationship' => 'aos_contracts_aos_invoices_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_AOS_CONTRACTS_AOS_INVOICES_1_FROM_AOS_INVOICES_TITLE',
);


 // created: 2016-10-25 14:52:38
$dictionary['AOS_Invoices']['fields']['line_items']['function'] = array(
    'name' => 'custom_display_lines',
    'returns' => 'html',
    'include' => 'custom/modules/AOS_Products_Quotes/Line_Items.php'
);

 // created: 2024-03-14 11:27:27
$dictionary['AOS_Invoices']['fields']['status']['default']='Unpaid';
$dictionary['AOS_Invoices']['fields']['status']['inline_edit']=true;
$dictionary['AOS_Invoices']['fields']['status']['merge_filter']='disabled';

 
?>