<?php
 // created: 2024-01-29 15:07:19
$layout_defs["ens_suppliers"]["subpanel_setup"]['ens_suppliers_aos_contracts'] = array (
  'order' => 100,
  'module' => 'AOS_Contracts',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_ENS_SUPPLIERS_AOS_CONTRACTS_FROM_AOS_CONTRACTS_TITLE',
  'get_subpanel_data' => 'ens_suppliers_aos_contracts',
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
