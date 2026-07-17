<?php 
 //WARNING: The contents of this file are auto-generated


$layout_defs["Accounts"]["subpanel_setup"]['account_ens_service_locations'] = array (
  'order' => 100,
  'module' => 'ens_service_locations',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_ACCOUNT_ENS_SERVICE_LOCATIONS_SUBPANEL',
  'get_subpanel_data' => 'account_ens_service_locations',
  'top_buttons' => 
  array (
    0 => 
    array (
      'widget_class' => 'SubPanelTopButtonQuickCreate',
    ),
    1 => 
    array (
      'widget_class' => 'SubPanelTopSelectButton',
      'mode' => 'MultiSelect',
    ),
  ),
);





$layout_defs["Accounts"]["subpanel_setup"]['account_aos_products'] = array (
  'order' => 100,
  'module' => 'AOS_Products',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_ACCOUNT_AOS_PRODUCTS_SUBPANEL',
  'get_subpanel_data' => 'account_aos_products',
  'top_buttons' => 
  array (
    0 => 
    array (
      'widget_class' => 'SubPanelTopButtonQuickCreate',
    ),
    1 => 
    array (
      'widget_class' => 'SubPanelTopSelectButton',
      'mode' => 'MultiSelect',
    ),
  ),
);





 // created: 2024-02-28 11:47:09
$layout_defs["Accounts"]["subpanel_setup"]['ens_payments_accounts'] = array (
  'order' => 100,
  'module' => 'ens_payments',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_ENS_PAYMENTS_ACCOUNTS_FROM_ENS_PAYMENTS_TITLE',
  'get_subpanel_data' => 'ens_payments_accounts',
  'top_buttons' => 
  array (
    0 => 
    array (
      'widget_class' => 'SubPanelTopButtonQuickCreate',
    ),
    1 => 
    array (
      'widget_class' => 'SubPanelTopSelectButton',
      'mode' => 'MultiSelect',
    ),
  ),
);


//auto-generated file DO NOT EDIT
$layout_defs['Accounts']['subpanel_setup']['account_aos_contracts']['override_subpanel_name'] = 'Account_subpanel_account_aos_contracts';


//auto-generated file DO NOT EDIT
$layout_defs['Accounts']['subpanel_setup']['project']['override_subpanel_name'] = 'Account_subpanel_project';


//auto-generated file DO NOT EDIT
$layout_defs['Accounts']['subpanel_setup']['contacts']['override_subpanel_name'] = 'Account_subpanel_contacts';

?>