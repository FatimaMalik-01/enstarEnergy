<?php
$app->get('/rt_ca_enable','Api\V8\Controller\CRMAssistantController:checkUserEnable');
$app->get('/rt_ca_search','Api\V8\Controller\CRMAssistantController:GlobalSearch');
$app->post('/rt_ca_convertLeads','Api\V8\Controller\CRMAssistantController:convertLeads');
$app->post('/rt_ca_updateEmailAddress','Api\V8\Controller\CRMAssistantController:updateEmailAddress');
$app->post('/rt_ca_fetchDropdownOptions','Api\V8\Controller\CRMAssistantController:fetchDropdownOptions');
