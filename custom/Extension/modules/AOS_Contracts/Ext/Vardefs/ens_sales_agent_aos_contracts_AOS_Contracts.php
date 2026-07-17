<?php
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
