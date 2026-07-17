<?php
// created: 2024-03-05 12:10:08
$dictionary["ens_service_locations_aos_products_quotes_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'ens_service_locations_aos_products_quotes_1' => 
    array (
      'lhs_module' => 'ens_service_locations',
      'lhs_table' => 'ens_service_locations',
      'lhs_key' => 'id',
      'rhs_module' => 'AOS_Products_Quotes',
      'rhs_table' => 'aos_products_quotes',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'ens_service_locations_aos_products_quotes_1_c',
      'join_key_lhs' => 'ens_servic80bfcations_ida',
      'join_key_rhs' => 'ens_servic5470_quotes_idb',
    ),
  ),
  'table' => 'ens_service_locations_aos_products_quotes_1_c',
  'fields' => 
  array (
    0 => 
    array (
      'name' => 'id',
      'type' => 'varchar',
      'len' => 36,
    ),
    1 => 
    array (
      'name' => 'date_modified',
      'type' => 'datetime',
    ),
    2 => 
    array (
      'name' => 'deleted',
      'type' => 'bool',
      'len' => '1',
      'default' => '0',
      'required' => true,
    ),
    3 => 
    array (
      'name' => 'ens_servic80bfcations_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'ens_servic5470_quotes_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'ens_service_locations_aos_products_quotes_1spk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'ens_service_locations_aos_products_quotes_1_ida1',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'ens_servic80bfcations_ida',
      ),
    ),
    2 => 
    array (
      'name' => 'ens_service_locations_aos_products_quotes_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'ens_servic5470_quotes_idb',
      ),
    ),
  ),
);