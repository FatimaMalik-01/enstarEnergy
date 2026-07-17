<?php
// created: 2024-03-05 12:10:08
$dictionary["AOS_Products_Quotes"]["fields"]["ens_service_locations_aos_products_quotes_1"] = array (
  'name' => 'ens_service_locations_aos_products_quotes_1',
  'type' => 'link',
  'relationship' => 'ens_service_locations_aos_products_quotes_1',
  'source' => 'non-db',
  'module' => 'ens_service_locations',
  'bean_name' => 'ens_service_locations',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_AOS_PRODUCTS_QUOTES_1_FROM_ENS_SERVICE_LOCATIONS_TITLE',
  'id_name' => 'ens_servic80bfcations_ida',
);
$dictionary["AOS_Products_Quotes"]["fields"]["ens_service_locations_aos_products_quotes_1_name"] = array (
  'name' => 'ens_service_locations_aos_products_quotes_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_AOS_PRODUCTS_QUOTES_1_FROM_ENS_SERVICE_LOCATIONS_TITLE',
  'save' => true,
  'id_name' => 'ens_servic80bfcations_ida',
  'link' => 'ens_service_locations_aos_products_quotes_1',
  'table' => 'ens_service_locations',
  'module' => 'ens_service_locations',
  'rname' => 'name',
);
$dictionary["AOS_Products_Quotes"]["fields"]["ens_servic80bfcations_ida"] = array (
  'name' => 'ens_servic80bfcations_ida',
  'type' => 'link',
  'relationship' => 'ens_service_locations_aos_products_quotes_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_AOS_PRODUCTS_QUOTES_1_FROM_AOS_PRODUCTS_QUOTES_TITLE',
);
