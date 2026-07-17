<?php
$dashletData['AOS_ContractsDashlet']['searchFields'] = array (
  'status' => 
  array (
    'default' => '',
  ),
  'end_date' => 
  array (
    'default' => '',
  ),
  'assigned_user_id' => 
  array (
    'type' => 'assigned_user_name',
    'default' => 'Admin Admin',
  ),
);
$dashletData['AOS_ContractsDashlet']['columns'] = array (
  'name' => 
  array (
    'width' => '25%',
    'label' => 'LBL_LIST_NAME',
    'link' => true,
    'default' => true,
    'name' => 'name',
  ),
  'status' => 
  array (
    'width' => '12%',
    'label' => 'LBL_STATUS',
    'default' => true,
    'name' => 'status',
  ),
  'end_date' => 
  array (
    'width' => '12%',
    'label' => 'LBL_END_DATE',
    'default' => true,
    'name' => 'end_date',
  ),
  'start_date' => 
  array (
    'width' => '12%',
    'label' => 'LBL_START_DATE',
    'name' => 'start_date',
    'default' => false,
  ),
  'renewal_reminder_date' => 
  array (
    'width' => '15%',
    'label' => 'LBL_RENEWAL_REMINDER_DATE',
    'name' => 'renewal_reminder_date',
    'default' => false,
  ),
  'assigned_user_name' => 
  array (
    'width' => '12%',
    'label' => 'LBL_ASSIGNED_TO_NAME',
    'name' => 'assigned_user_name',
    'default' => false,
  ),
  'date_entered' => 
  array (
    'width' => '15%',
    'label' => 'LBL_DATE_ENTERED',
    'name' => 'date_entered',
    'default' => false,
  ),
  'date_modified' => 
  array (
    'width' => '15%',
    'label' => 'LBL_DATE_MODIFIED',
    'name' => 'date_modified',
    'default' => false,
  ),
  'contract_account' => 
  array (
    'type' => 'relate',
    'studio' => 'visible',
    'label' => 'LBL_CONTRACT_ACCOUNT',
    'id' => 'CONTRACT_ACCOUNT_ID',
    'link' => true,
    'width' => '10%',
    'default' => false,
  ),
);
