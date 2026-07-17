<?php
// created: 2024-02-28 11:47:09
$dictionary["ens_payments_ens_sales_agent"] = array (
  'true_relationship_type' => 'one-to-many',
  'relationships' => 
  array (
    'ens_payments_ens_sales_agent' => 
    array (
      'lhs_module' => 'ens_sales_agent',
      'lhs_table' => 'ens_sales_agent',
      'lhs_key' => 'id',
      'rhs_module' => 'ens_payments',
      'rhs_table' => 'ens_payments',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'ens_payments_ens_sales_agent_c',
      'join_key_lhs' => 'ens_payments_ens_sales_agentens_sales_agent_ida',
      'join_key_rhs' => 'ens_payments_ens_sales_agentens_payments_idb',
    ),
  ),
  'table' => 'ens_payments_ens_sales_agent_c',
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
      'name' => 'ens_payments_ens_sales_agentens_sales_agent_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'ens_payments_ens_sales_agentens_payments_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'ens_payments_ens_sales_agentspk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'ens_payments_ens_sales_agent_ida1',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'ens_payments_ens_sales_agentens_sales_agent_ida',
      ),
    ),
    2 => 
    array (
      'name' => 'ens_payments_ens_sales_agent_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'ens_payments_ens_sales_agentens_payments_idb',
      ),
    ),
  ),
);