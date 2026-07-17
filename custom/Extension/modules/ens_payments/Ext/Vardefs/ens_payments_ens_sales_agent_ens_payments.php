<?php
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
