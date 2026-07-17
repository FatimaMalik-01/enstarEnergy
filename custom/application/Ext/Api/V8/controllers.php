<?php
require('custom/application/Ext/Api/V8/Controller/CRMAssistantController.php');
use Api\V8\Controller;
use Api\V8\Service\UserService;
use Psr\Container\ContainerInterface as Container;
use League\OAuth2\Server\ResourceServer;
use Api\V8\BeanDecorator\BeanManager;
use Api\V8\JsonApi\Helper\AttributeObjectHelper;
use Api\V8\JsonApi\Helper\PaginationObjectHelper;

return [Controller\CRMAssistantController::class => function(Container $container) {
    return new Controller\CRMAssistantController(
             $container->get(UserService::class),
             $container->get(BeanManager::class),
             $container->get(AttributeObjectHelper::class),
             $container->get(PaginationObjectHelper::class)
            );
},basename(__FILE__)];