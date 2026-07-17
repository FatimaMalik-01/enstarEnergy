<?php
// created: 2024-03-01 09:46:00
$dictionary["ens_sales_agent_aos_invoices_1"] = array (
  'true_relationship_type' => 'one-to-many',
  'from_studio' => true,
  'relationships' => 
  array (
    'ens_sales_agent_aos_invoices_1' => 
    array (
      'lhs_module' => 'ens_sales_agent',
      'lhs_table' => 'ens_sales_agent',
      'lhs_key' => 'id',
      'rhs_module' => 'AOS_Invoices',
      'rhs_table' => 'aos_invoices',
      'rhs_key' => 'id',
      'relationship_type' => 'many-to-many',
      'join_table' => 'ens_sales_agent_aos_invoices_1_c',
      'join_key_lhs' => 'ens_sales_agent_aos_invoices_1ens_sales_agent_ida',
      'join_key_rhs' => 'ens_sales_agent_aos_invoices_1aos_invoices_idb',
    ),
  ),
  'table' => 'ens_sales_agent_aos_invoices_1_c',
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
      'name' => 'ens_sales_agent_aos_invoices_1ens_sales_agent_ida',
      'type' => 'varchar',
      'len' => 36,
    ),
    4 => 
    array (
      'name' => 'ens_sales_agent_aos_invoices_1aos_invoices_idb',
      'type' => 'varchar',
      'len' => 36,
    ),
  ),
  'indices' => 
  array (
    0 => 
    array (
      'name' => 'ens_sales_agent_aos_invoices_1spk',
      'type' => 'primary',
      'fields' => 
      array (
        0 => 'id',
      ),
    ),
    1 => 
    array (
      'name' => 'ens_sales_agent_aos_invoices_1_ida1',
      'type' => 'index',
      'fields' => 
      array (
        0 => 'ens_sales_agent_aos_invoices_1ens_sales_agent_ida',
      ),
    ),
    2 => 
    array (
      'name' => 'ens_sales_agent_aos_invoices_1_alt',
      'type' => 'alternate_key',
      'fields' => 
      array (
        0 => 'ens_sales_agent_aos_invoices_1aos_invoices_idb',
      ),
    ),
  ),
);