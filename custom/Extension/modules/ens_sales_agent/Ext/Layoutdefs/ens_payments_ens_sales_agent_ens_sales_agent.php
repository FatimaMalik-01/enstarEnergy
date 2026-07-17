<?php
 // created: 2024-02-28 11:47:09
$layout_defs["ens_sales_agent"]["subpanel_setup"]['ens_payments_ens_sales_agent'] = array (
  'order' => 100,
  'module' => 'ens_payments',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_ENS_PAYMENTS_ENS_SALES_AGENT_FROM_ENS_PAYMENTS_TITLE',
  'get_subpanel_data' => 'ens_payments_ens_sales_agent',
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
