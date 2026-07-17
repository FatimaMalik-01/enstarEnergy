<?php 
 //WARNING: The contents of this file are auto-generated


 // created: 2016-11-03 10:00:08
$dictionary['Task']['fields']['status']['default']='Planned';
$dictionary['Task']['fields']['status']['required']=false;
$dictionary['Task']['fields']['status']['options']='status_0';
$dictionary['Task']['fields']['status']['duplicate_merge']='enabled';
$dictionary['Task']['fields']['status']['duplicate_merge_dom_value']='1';
$dictionary['Task']['fields']['status']['merge_filter']='disabled';

 


$dictionary['Task']['fields']['SecurityGroups'] = array (
  	'name' => 'SecurityGroups',
    'type' => 'link',
	'relationship' => 'securitygroups_tasks',
	'module'=>'SecurityGroups',
	'bean_name'=>'SecurityGroup',
    'source'=>'non-db',
	'vname'=>'LBL_SECURITYGROUPS',
);






 // created: 2018-06-06 12:40:16
$dictionary['Task']['fields']['phone_number_c']['inline_edit']=1;
$dictionary['Task']['fields']['phone_number_c']['labelValue']='phone number';

 

 // created: 2023-07-28 13:18:23
$dictionary['Task']['fields']['date_due']['duplicate_merge']='disabled';
$dictionary['Task']['fields']['date_due']['duplicate_merge_dom_value']='0';

 
?>