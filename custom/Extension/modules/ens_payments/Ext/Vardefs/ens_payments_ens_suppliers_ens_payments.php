<?php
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
