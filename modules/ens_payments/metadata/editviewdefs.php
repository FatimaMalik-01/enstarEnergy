<?php
$module_name = 'ens_payments';
$viewdefs [$module_name] = 
array (
  'EditView' => 
  array (
    'templateMeta' => 
    array (
      'maxColumns' => '2',
      'widths' => 
      array (
        0 => 
        array (
          'label' => '10',
          'field' => '30',
        ),
        1 => 
        array (
          'label' => '10',
          'field' => '30',
        ),
      ),
      'useTabs' => false,
      'tabDefs' => 
      array (
        'DEFAULT' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
      ),
    ),
    'panels' => 
    array (
      'default' => 
      array (
        0 => 
        array (
          0 => 'name',
          1 => 'assigned_user_name',
        ),
        1 => 
        array (
          0 => 
          array (
            'name' => 'ens_payments_accounts_name',
          ),
          1 => 
          array (
            'name' => 'ens_payments_aos_contracts_name',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'ens_payments_aos_invoices_name',
          ),
          1 => 
          array (
            'name' => 'ens_payments_ens_suppliers_name',
          ),
        ),
        3 => 
        array (
          0 => 'description',
          1 => 
          array (
            'name' => 'ens_payments_ens_sales_agent_name',
          ),
        ),
        4 => 
        array (
          0 => 
          array (
            'name' => 'ens_payments_aos_products_name',
          ),
          1 => 
          array (
            'name' => 'ens_payments_aos_products_quotes_name',
          ),
        ),
      ),
    ),
  ),
);
;
?>
