<?php 
 //WARNING: The contents of this file are auto-generated


// created: 2023-07-20 11:55:11
$dictionary["Document"]["fields"]["project_documents_1"] = array (
  'name' => 'project_documents_1',
  'type' => 'link',
  'relationship' => 'project_documents_1',
  'source' => 'non-db',
  'module' => 'Project',
  'bean_name' => 'Project',
  'vname' => 'LBL_PROJECT_DOCUMENTS_1_FROM_PROJECT_TITLE',
);



$dictionary['Document']['fields']['SecurityGroups'] = array (
  	'name' => 'SecurityGroups',
    'type' => 'link',
	'relationship' => 'securitygroups_documents',
	'module'=>'SecurityGroups',
	'bean_name'=>'SecurityGroup',
    'source'=>'non-db',
	'vname'=>'LBL_SECURITYGROUPS',
);






$dictionary["Document"]["fields"]["aos_contracts"] = array (
  'name' => 'aos_contracts',
  'type' => 'link',
  'relationship' => 'aos_contracts_documents',
  'source' => 'non-db',
  'module' => 'AOS_Contracts',
);

?>