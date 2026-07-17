<?php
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



?>