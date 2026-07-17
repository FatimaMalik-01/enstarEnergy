<?php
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
