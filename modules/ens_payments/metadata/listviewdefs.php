<?php
$module_name = 'ens_payments';
$listViewDefs [$module_name] = 
array (
  'NAME' => 
  array (
    'width' => '32%',
    'label' => 'LBL_NAME',
    'default' => true,
    'link' => true,
  ),
  'AMOUNT' => 
  array (
    'type' => 'decimal',
    'label' => 'LBL_AMOUNT',
    'width' => '10%',
    'default' => true,
  ),
  'PAYMENT_TYPE' => 
  array (
    'type' => 'enum',
    'studio' => 'visible',
    'label' => 'LBL_PAYMENT_TYPE',
    'width' => '10%',
    'default' => true,
  ),
  'PAYMENT_DATE' => 
  array (
    'type' => 'date',
    'label' => 'LBL_PAYMENT_DATE',
    'width' => '10%',
    'default' => true,
  ),
  'ENS_PAYMENTS_AOS_INVOICES_NAME' => 
  array (
    'type' => 'relate',
    'link' => true,
    'label' => 'LBL_ENS_PAYMENTS_AOS_INVOICES_FROM_AOS_INVOICES_TITLE',
    'id' => 'ENS_PAYMENTS_AOS_INVOICESAOS_INVOICES_IDA',
    'width' => '10%',
    'default' => true,
  ),
  'ENS_PAYMENTS_ACCOUNTS_NAME' => 
  array (
    'type' => 'relate',
    'link' => true,
    'label' => 'LBL_ENS_PAYMENTS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
    'id' => 'ENS_PAYMENTS_ACCOUNTSACCOUNTS_IDA',
    'width' => '10%',
    'default' => true,
  ),
  'ENS_PAYMENTS_AOS_CONTRACTS_NAME' => 
  array (
    'type' => 'relate',
    'link' => true,
    'label' => 'LBL_ENS_PAYMENTS_AOS_CONTRACTS_FROM_AOS_CONTRACTS_TITLE',
    'id' => 'ENS_PAYMENTS_AOS_CONTRACTSAOS_CONTRACTS_IDA',
    'width' => '10%',
    'default' => true,
  ),
  'ENS_PAYMENTS_ENS_SUPPLIERS_NAME' => 
  array (
    'type' => 'relate',
    'link' => true,
    'label' => 'LBL_ENS_PAYMENTS_ENS_SUPPLIERS_FROM_ENS_SUPPLIERS_TITLE',
    'id' => 'ENS_PAYMENTS_ENS_SUPPLIERSENS_SUPPLIERS_IDA',
    'width' => '10%',
    'default' => true,
  ),
  'ENS_PAYMENTS_ENS_SALES_AGENT_NAME' => 
  array (
    'type' => 'relate',
    'link' => true,
    'label' => 'LBL_ENS_PAYMENTS_ENS_SALES_AGENT_FROM_ENS_SALES_AGENT_TITLE',
    'id' => 'ENS_PAYMENTS_ENS_SALES_AGENTENS_SALES_AGENT_IDA',
    'width' => '10%',
    'default' => true,
  ),
  'DATE_ENTERED' => 
  array (
    'type' => 'datetime',
    'label' => 'LBL_DATE_ENTERED',
    'width' => '10%',
    'default' => true,
  ),
  'ASSIGNED_USER_NAME' => 
  array (
    'width' => '9%',
    'label' => 'LBL_ASSIGNED_TO_NAME',
    'module' => 'Employees',
    'id' => 'ASSIGNED_USER_ID',
    'default' => true,
  ),
);
;
?>
