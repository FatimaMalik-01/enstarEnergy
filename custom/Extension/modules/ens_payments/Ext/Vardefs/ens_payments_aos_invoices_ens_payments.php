<?php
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
