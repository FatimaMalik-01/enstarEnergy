<?php
// created: 2024-02-28 11:47:09
$dictionary["AOS_Products_Quotes"]["fields"]["ens_payments_aos_products_quotes"] = array (
  'name' => 'ens_payments_aos_products_quotes',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products_quotes',
  'source' => 'non-db',
  'module' => 'ens_payments',
  'bean_name' => false,
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_ENS_PAYMENTS_TITLE',
  'id_name' => 'ens_payments_aos_products_quotesens_payments_ida',
);
$dictionary["AOS_Products_Quotes"]["fields"]["ens_payments_aos_products_quotes_name"] = array (
  'name' => 'ens_payments_aos_products_quotes_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_ENS_PAYMENTS_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_aos_products_quotesens_payments_ida',
  'link' => 'ens_payments_aos_products_quotes',
  'table' => 'ens_payments',
  'module' => 'ens_payments',
  'rname' => 'name',
);
$dictionary["AOS_Products_Quotes"]["fields"]["ens_payments_aos_products_quotesens_payments_ida"] = array (
  'name' => 'ens_payments_aos_products_quotesens_payments_ida',
  'type' => 'link',
  'relationship' => 'ens_payments_aos_products_quotes',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'left',
  'vname' => 'LBL_ENS_PAYMENTS_AOS_PRODUCTS_QUOTES_FROM_ENS_PAYMENTS_TITLE',
);
