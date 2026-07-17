<?php
 // created: 2024-02-28 11:47:09
$layout_defs["AOS_Contracts"]["subpanel_setup"]['ens_payments_aos_contracts'] = array (
  'order' => 100,
  'module' => 'ens_payments',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_ENS_PAYMENTS_AOS_CONTRACTS_FROM_ENS_PAYMENTS_TITLE',
  'get_subpanel_data' => 'ens_payments_aos_contracts',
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
