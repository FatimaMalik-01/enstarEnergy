<?php
$module_name = 'ens_payments';
$searchdefs [$module_name] = 
array (
  'layout' => 
  array (
    'basic_search' => 
    array (
      'name' => 
      array (
        'name' => 'name',
        'default' => true,
        'width' => '10%',
      ),
      'payment_date' => 
      array (
        'type' => 'date',
        'label' => 'LBL_PAYMENT_DATE',
        'width' => '10%',
        'default' => true,
        'name' => 'payment_date',
      ),
      'payment_type' => 
      array (
        'type' => 'enum',
        'studio' => 'visible',
        'label' => 'LBL_PAYMENT_TYPE',
        'width' => '10%',
        'default' => true,
        'name' => 'payment_type',
      ),
      'date_entered' => 
      array (
        'type' => 'datetime',
        'label' => 'LBL_DATE_ENTERED',
        'width' => '10%',
        'default' => true,
        'name' => 'date_entered',
      ),
      'current_user_only' => 
      array (
        'name' => 'current_user_only',
        'label' => 'LBL_CURRENT_USER_FILTER',
        'type' => 'bool',
        'default' => true,
        'width' => '10%',
      ),
    ),
    'advanced_search' => 
    array (
      'name' => 
      array (
        'name' => 'name',
        'default' => true,
        'width' => '10%',
      ),
      'payment_type' => 
      array (
        'type' => 'enum',
        'studio' => 'visible',
        'label' => 'LBL_PAYMENT_TYPE',
        'width' => '10%',
        'default' => true,
        'name' => 'payment_type',
      ),
      'payment_date' => 
      array (
        'type' => 'date',
        'label' => 'LBL_PAYMENT_DATE',
        'width' => '10%',
        'default' => true,
        'name' => 'payment_date',
      ),
      'ens_payments_aos_invoices_name' => 
      array (
        'type' => 'relate',
        'link' => true,
        'label' => 'LBL_ENS_PAYMENTS_AOS_INVOICES_FROM_AOS_INVOICES_TITLE',
        'id' => 'ENS_PAYMENTS_AOS_INVOICESAOS_INVOICES_IDA',
        'width' => '10%',
        'default' => true,
        'name' => 'ens_payments_aos_invoices_name',
      ),
      'ens_payments_accounts_name' => 
      array (
        'type' => 'relate',
        'link' => true,
        'label' => 'LBL_ENS_PAYMENTS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
        'id' => 'ENS_PAYMENTS_ACCOUNTSACCOUNTS_IDA',
        'width' => '10%',
        'default' => true,
        'name' => 'ens_payments_accounts_name',
      ),
      'ens_payments_aos_contracts_name' => 
      array (
        'type' => 'relate',
        'link' => true,
        'label' => 'LBL_ENS_PAYMENTS_AOS_CONTRACTS_FROM_AOS_CONTRACTS_TITLE',
        'id' => 'ENS_PAYMENTS_AOS_CONTRACTSAOS_CONTRACTS_IDA',
        'width' => '10%',
        'default' => true,
        'name' => 'ens_payments_aos_contracts_name',
      ),
      'ens_payments_ens_suppliers_name' => 
      array (
        'type' => 'relate',
        'link' => true,
        'label' => 'LBL_ENS_PAYMENTS_ENS_SUPPLIERS_FROM_ENS_SUPPLIERS_TITLE',
        'id' => 'ENS_PAYMENTS_ENS_SUPPLIERSENS_SUPPLIERS_IDA',
        'width' => '10%',
        'default' => true,
        'name' => 'ens_payments_ens_suppliers_name',
      ),
      'ens_payments_ens_sales_agent_name' => 
      array (
        'type' => 'relate',
        'link' => true,
        'label' => 'LBL_ENS_PAYMENTS_ENS_SALES_AGENT_FROM_ENS_SALES_AGENT_TITLE',
        'id' => 'ENS_PAYMENTS_ENS_SALES_AGENTENS_SALES_AGENT_IDA',
        'width' => '10%',
        'default' => true,
        'name' => 'ens_payments_ens_sales_agent_name',
      ),
      'amount' => 
      array (
        'type' => 'decimal',
        'label' => 'LBL_AMOUNT',
        'width' => '10%',
        'default' => true,
        'name' => 'amount',
      ),
      'date_entered' => 
      array (
        'type' => 'datetime',
        'label' => 'LBL_DATE_ENTERED',
        'width' => '10%',
        'default' => true,
        'name' => 'date_entered',
      ),
      'assigned_user_id' => 
      array (
        'name' => 'assigned_user_id',
        'label' => 'LBL_ASSIGNED_TO',
        'type' => 'enum',
        'function' => 
        array (
          'name' => 'get_user_array',
          'params' => 
          array (
            0 => false,
          ),
        ),
        'default' => true,
        'width' => '10%',
      ),
    ),
  ),
  'templateMeta' => 
  array (
    'maxColumns' => '3',
    'maxColumnsBasic' => '4',
    'widths' => 
    array (
      'label' => '10',
      'field' => '30',
    ),
  ),
);
;
?>
