<?php
 // created: 2024-03-08 11:25:13
$layout_defs["ens_service_locations"]["subpanel_setup"]['ens_service_locations_ens_payments_1'] = array (
  'order' => 100,
  'module' => 'ens_payments',
  'subpanel_name' => 'default',
  'sort_order' => 'asc',
  'sort_by' => 'id',
  'title_key' => 'LBL_ENS_SERVICE_LOCATIONS_ENS_PAYMENTS_1_FROM_ENS_PAYMENTS_TITLE',
  'get_subpanel_data' => 'ens_service_locations_ens_payments_1',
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
