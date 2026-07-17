<?php
// created: 2024-03-08 11:25:13
$dictionary["ens_service_locations_ens_payments_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'ens_service_locations_ens_payments_1' => 
    array (
      'lhs_module' => 'ens_service_locations',
      'lhs_table' => 'ens_service_locations',
      'lhs_key' => 'id',
      'rhs_module' => 'ens_payments',
      'rhs_table' => 'ens_payments',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'ens_service_locations_ens_payments_1_c',
      'join_key_lhs' => 'ens_service_locations_ens_payments_1ens_service_locations_ida',
      'join_key_rhs' => 'ens_service_locations_ens_payments_1ens_payments_idb',
    ),
  ),
  'table' => 'ens_service_locations_ens_payments_1_c',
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
      'name' => 'ens_service_locations_ens_payments_1ens_service_locations_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'ens_service_locations_ens_payments_1ens_payments_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'ens_service_locations_ens_payments_1spk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'ens_service_locations_ens_payments_1_ida1',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'ens_service_locations_ens_payments_1ens_service_locations_ida',
      ),
    ),
    2 => 
    array (
      'name' => 'ens_service_locations_ens_payments_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'ens_service_locations_ens_payments_1ens_payments_idb',
      ),
    ),
  ),
);