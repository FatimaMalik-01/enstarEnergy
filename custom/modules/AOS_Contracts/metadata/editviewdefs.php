<?php
$module_name = 'AOS_Contracts';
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
      'syncDetailEditViews' => true,
      'tabDefs' => 
      array (
        'DEFAULT' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
        'LBL_LINE_ITEMS' => 
        array (
          'newTab' => false,
          'panelDefault' => 'expanded',
        ),
      ),
      'includes' => 
      array (
        0 => 
        array (
          'file' => 'custom/modules/AOS_Contracts/js/contract_editview.js',
        ),
      ),
    ),
    'panels' => 
    array (
      'default' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'contract_id',
            'label' => 'LBL_CONTRACT_ID',
          ),
          1 => 'contract_id_auto',
        ),
        1 => 
        array (
          0 => 'name',
          1 => 
          array (
            'name' => 'status',
            'studio' => 'visible',
            'label' => 'LBL_STATUS',
          ),
        ),
        2 => 
        array (
          0 => 
          array (
            'name' => 'contractrate_c',
            'label' => 'LBL_CONTRACTRATE',
          ),
          1 => 
          array (
            'name' => 'assigned_user_name',
            'label' => 'LBL_ASSIGNED_TO_NAME',
          ),
        ),
        3 => 
        array (
          0 => 
          array (
            'name' => 'start_date',
            'label' => 'LBL_START_DATE',
          ),
          1 => 
          array (
            'name' => 'contract_account',
            'label' => 'LBL_CONTRACT_ACCOUNT',
            'displayParams' => 
            array (
              'field' => 
              array (
                'onblur' => 'onAccountUtilityRelateFieldSelect()',
              ),
              'javascript' => 
              array (
                'btn' => ' onblur="onAccountUtilityRelateFieldSelect()" ',
                'btn_clear' => ' onblur="onAccountUtilityRelateFieldClear()" ',
              ),
            ),
          ),
        ),
        4 => 
        array (
          0 => 
          array (
            'name' => 'end_date',
            'label' => 'LBL_END_DATE',
          ),
          1 => 
          array (
            'name' => 'aos_product_categories_name',
            'label' => 'LBL_AOS_PRODUCT_CATEGORIES',
            'displayParams' => 
            array (
              'field' => 
              array (
                'onblur' => 'onAccountUtilityRelateFieldSelect()',
              ),
              'javascript' => 
              array (
                'btn' => ' onblur="onAccountUtilityRelateFieldSelect()" ',
                'btn_clear' => ' onblur="onAccountUtilityRelateFieldClear()" ',
              ),
            ),
          ),
        ),
        5 => 
        array (
          0 => 
          array (
            'name' => 'contract_type',
            'studio' => 'visible',
            'label' => 'LBL_CONTRACT_TYPE',
          ),
          1 => 
          array (
            'name' => 'renewal_reminder_date',
            'label' => 'LBL_RENEWAL_REMINDER_DATE',
            'type' => 'datetimecombo',
          ),
        ),
        6 => 
        array (
          0 => 
          array (
            'name' => 'product_c',
            'studio' => 'visible',
            'label' => 'LBL_PRODUCT',
          ),
        ),
        7 => 
        array (
          0 => 
          array (
            'name' => 'ens_sales_agent_aos_contracts_name',
            'label' => 'LBL_ENS_SALES_AGENT_AOS_CONTRACTS_FROM_ENS_SALES_AGENT_TITLE',
          ),
          1 => 
          array (
            'name' => 'ens_suppliers_aos_contracts_name',
            'label' => 'LBL_ENS_SUPPLIERS_AOS_CONTRACTS_FROM_ENS_SUPPLIERS_TITLE',
          ),
        ),
        8 => 
        array (
          0 => 
          array (
            'name' => 'sales_agent_commission',
            'label' => 'LBL_SALES_AGENT_COMMISSION',
          ),
          1 => 
          array (
            'name' => 'supplier_commission',
            'label' => 'LBL_SUPPLIER_COMMISSION',
          ),
        ),
        9 => 
        array (
          0 => 'description',
          1 => '',
        ),  
        10 => 
        array (
          0 => 'ens_payments_aos_contracts_name',
          1 => 
          array (
            'name' => 'contact',
            'studio' => 'visible',
            'label' => 'LBL_CONTACT',
          ),
        ),
      ),
      'lbl_line_items' => 
      array (
        0 => 
        array (
          0 => 
          array (
            'name' => 'line_items',
            'label' => 'LBL_LINE_ITEMS',
          ),
        ),
      ),
    ),
  ),
);
;
?>
