<?php
// created: 2024-02-28 11:47:09
$dictionary["ens_payments"]["fields"]["ens_payments_aos_products"] = array (
  'name' => 'ens_payments_aos_products',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products',
  'source' => 'non-db',
  'module' => 'AOS_Products',
  'bean_name' => 'AOS_Products',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_FROM_AOS_PRODUCTS_TITLE',
  'id_name' => 'ens_payments_aos_productsaos_products_ida',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_products_name"] = array (
  'name' => 'ens_payments_aos_products_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_FROM_AOS_PRODUCTS_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_aos_productsaos_products_ida',
  'link' => 'ens_payments_aos_products',
  'table' => 'aos_products',
  'module' => 'AOS_Products',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_productsaos_products_ida"] = array (
  'name' => 'ens_payments_aos_productsaos_products_ida',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_FROM_ENS_PAYMENTS_TITLE',
);
