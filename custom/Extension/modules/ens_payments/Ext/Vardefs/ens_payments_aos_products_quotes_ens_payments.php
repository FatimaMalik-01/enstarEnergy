<?php
// created: 2024-02-28 11:47:09
$dictionary["ens_payments"]["fields"]["ens_payments_aos_products_quotes"] = array (
  'name' => 'ens_payments_aos_products_quotes',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products_quotes',
  'source' => 'non-db',
  'module' => 'AOS_Products_Quotes',
  'bean_name' => 'AOS_Products_Quotes',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_AOS_PRODUCTS_QUOTES_TITLE',
  'id_name' => 'ens_payments_aos_products_quotesaos_products_quotes_idb',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_products_quotes_name"] = array (
  'name' => 'ens_payments_aos_products_quotes_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_AOS_PRODUCTS_QUOTES_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_aos_products_quotesaos_products_quotes_idb',
  'link' => 'ens_payments_aos_products_quotes',
  'table' => 'aos_products_quotes',
  'module' => 'AOS_Products_Quotes',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_payments_aos_products_quotesaos_products_quotes_idb"] = array (
  'name' => 'ens_payments_aos_products_quotesaos_products_quotes_idb',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products_quotes',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'left',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_AOS_PRODUCTS_QUOTES_TITLE',
);
