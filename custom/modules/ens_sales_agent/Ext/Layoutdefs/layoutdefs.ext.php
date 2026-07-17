<?php 
 //WARNING: The contents of this file are auto-generated


 // created: 2024-03-01 09:46:00
$layout_defs["ens_sales_agent"]["subpanel_setup"]['ens_sales_agent_aos_invoices_1'] = array (
  'order' => 100,
  'module' => 'AOS_Invoices',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_ENS_SALES_AGENT_AOS_INVOICES_1_FROM_AOS_INVOICES_TITLE',
  'get_subpanel_data' => 'ens_sales_agent_aos_invoices_1',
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


 // created: 2024-02-27 13:34:17
$layout_defs["ens_sales_agent"]["subpanel_setup"]['ens_sales_agent_aos_contracts'] = array (
  'order' => 100,
  'module' => 'AOS_Contracts',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_ENS_SALES_AGENT_AOS_CONTRACTS_FROM_AOS_CONTRACTS_TITLE',
  'get_subpanel_data' => 'ens_sales_agent_aos_contracts',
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

?>