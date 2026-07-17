<?php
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
