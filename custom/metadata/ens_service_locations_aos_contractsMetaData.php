<?php
// created: 2024-01-31 07:27:57
$dictionary["ens_service_locations_aos_contracts"] = array (
  'true_relationship_type' => 'one-to-many',
  'relationships' => 
  array (
    'ens_service_locations_aos_contracts' => 
    array (
      'lhs_module' => 'ens_service_locations',
      'lhs_table' => 'ens_service_locations',
      'lhs_key' => 'id',
      'rhs_module' => 'AOS_Contracts',
      'rhs_table' => 'aos_contracts',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'ens_service_locations_aos_contracts_c',
      'join_key_lhs' => 'ens_service_locations_aos_contractsens_service_locations_ida',
      'join_key_rhs' => 'ens_service_locations_aos_contractsaos_contracts_idb',
    ),
  ),
  'table' => 'ens_service_locations_aos_contracts_c',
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
      'name' => 'ens_service_locations_aos_contractsens_service_locations_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'ens_service_locations_aos_contractsaos_contracts_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'ens_service_locations_aos_contractsspk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'ens_service_locations_aos_contracts_ida1',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'ens_service_locations_aos_contractsens_service_locations_ida',
      ),
    ),
    2 => 
    array (
      'name' => 'ens_service_locations_aos_contracts_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'ens_service_locations_aos_contractsaos_contracts_idb',
      ),
    ),
  ),
);