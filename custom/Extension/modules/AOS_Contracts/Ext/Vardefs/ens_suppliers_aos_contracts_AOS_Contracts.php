<?php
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
