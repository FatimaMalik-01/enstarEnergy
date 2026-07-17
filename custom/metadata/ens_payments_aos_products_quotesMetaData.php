<?php
// created: 2024-02-28 11:47:09
$dictionary["ens_payments_aos_products_quotes"] = array (
  'true_relationship_type' => 'one-to-one',
  'relationships' => 
  array (
    'ens_payments_aos_products_quotes' => 
    array (
      'lhs_module' => 'ens_payments',
      'lhs_table' => 'ens_payments',
      'lhs_key' => 'id',
      'rhs_module' => 'AOS_Products_Quotes',
      'rhs_table' => 'aos_products_quotes',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'ens_payments_aos_products_quotes_c',
      'join_key_lhs' => 'ens_payments_aos_products_quotesens_payments_ida',
      'join_key_rhs' => 'ens_payments_aos_products_quotesaos_products_quotes_idb',
    ),
  ),
  'table' => 'ens_payments_aos_products_quotes_c',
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
      'name' => 'ens_payments_aos_products_quotesens_payments_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'ens_payments_aos_products_quotesaos_products_quotes_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'ens_payments_aos_products_quotesspk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'ens_payments_aos_products_quotes_ida1',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'ens_payments_aos_products_quotesens_payments_ida',
      ),
    ),
    2 => 
    array (
      'name' => 'ens_payments_aos_products_quotes_idb2',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'ens_payments_aos_products_quotesaos_products_quotes_idb',
      ),
    ),
  ),
);