<?php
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
