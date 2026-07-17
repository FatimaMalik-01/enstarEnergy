<?php
// created: 2024-02-28 11:47:09
$dictionary["ens_payments"]["fields"]["ens_payments_accounts"] = array (
  'name' => 'ens_payments_accounts',
  'type' => 'link',
  'relationship' => 'ens_payments_accounts',
  'source' => 'non-db',
  'module' => 'Accounts',
  'bean_name' => 'Account',
  'vname' => 'LBL_ENS_PAYMENTS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
  'id_name' => 'ens_payments_accountsaccounts_ida',
);
$dictionary["ens_payments"]["fields"]["ens_payments_accounts_name"] = array (
  'name' => 'ens_payments_accounts_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_PAYMENTS_ACCOUNTS_FROM_ACCOUNTS_TITLE',
  'save' => true,
  'id_name' => 'ens_payments_accountsaccounts_ida',
  'link' => 'ens_payments_accounts',
  'table' => 'accounts',
  'module' => 'Accounts',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_payments_accountsaccounts_ida"] = array (
  'name' => 'ens_payments_accountsaccounts_ida',
  'type' => 'link',
  'relationship' => 'ens_payments_accounts',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_PAYMENTS_ACCOUNTS_FROM_ENS_PAYMENTS_TITLE',
);
