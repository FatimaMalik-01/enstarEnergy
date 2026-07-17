<?php
$module_name = 'ens_payments';
$viewdefs [$module_name] = 
array (
  'DetailView' => 
  array (
    'templateMeta' => 
    array (
      'form' => 
      array (
        'buttons' => 
        array (
          0 => 'EDIT',
          1 => 'DUPLICATE',
          2 => 'DELETE',
          3 => 'FIND_DUPLICATES',
        ),
      ),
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
      'syncDetailEditViews' => true,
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
            'name' => 'payment_type',
            'studio' => 'visible',
            'label' => 'LBL_PAYMENT_TYPE',
          ),
          1 => 
          array (
            'name' => 'payment_date',
            'label' => 'LBL_PAYMENT_DATE',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'ens_payments_aos_products_name',
          ),
          1 => 
          array (
            'name' => 'amount',
            'label' => 'LBL_AMOUNT',
          ),
        ),
        3 => 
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
        4 => 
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
        5 => 
        array (
          0 => 
          array (
            'name' => 'ens_payments_aos_products_quotes_name',
          ),
          1 => 
          array (
            'name' => 'ens_payments_ens_sales_agent_name',
          ),
        ),
        6 => 
        array (
          0 => 'description',
          1 => '',
        ),
        7 => 
        array (
          0 => 
          array (
            'name' => 'ens_service_locations_ens_payments_1_name',
          ),
        ),
      ),
    ),
  ),
);
;
?>
