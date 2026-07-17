<?php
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
