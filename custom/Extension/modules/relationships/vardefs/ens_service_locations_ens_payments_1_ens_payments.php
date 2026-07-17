<?php
// created: 2024-03-08 11:25:13
$dictionary["ens_payments"]["fields"]["ens_service_locations_ens_payments_1"] = array (
  'name' => 'ens_service_locations_ens_payments_1',
  'type' => 'link',
  'relationship' => 'ens_service_locations_ens_payments_1',
  'source' => 'non-db',
  'module' => 'ens_service_locations',
  'bean_name' => 'ens_service_locations',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_ENS_PAYMENTS_1_FROM_ENS_SERVICE_LOCATIONS_TITLE',
  'id_name' => 'ens_service_locations_ens_payments_1ens_service_locations_ida',
);
$dictionary["ens_payments"]["fields"]["ens_service_locations_ens_payments_1_name"] = array (
  'name' => 'ens_service_locations_ens_payments_1_name',
  'type' => 'relate',
  'source' => 'non-db',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_ENS_PAYMENTS_1_FROM_ENS_SERVICE_LOCATIONS_TITLE',
  'save' => true,
  'id_name' => 'ens_service_locations_ens_payments_1ens_service_locations_ida',
  'link' => 'ens_service_locations_ens_payments_1',
  'table' => 'ens_service_locations',
  'module' => 'ens_service_locations',
  'rname' => 'name',
);
$dictionary["ens_payments"]["fields"]["ens_service_locations_ens_payments_1ens_service_locations_ida"] = array (
  'name' => 'ens_service_locations_ens_payments_1ens_service_locations_ida',
  'type' => 'link',
  'relationship' => 'ens_service_locations_ens_payments_1',
  'source' => 'non-db',
  'reportable' => false,
  'side' => 'right',
  'vname' => 'LBL_ENS_SERVICE_LOCATIONS_ENS_PAYMENTS_1_FROM_ENS_PAYMENTS_TITLE',
);
