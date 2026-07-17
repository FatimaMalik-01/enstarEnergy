<?php
namespace Api\V8\Controller;
use Api\V8\BeanDecorator\BeanManager;
use Api\V8\JsonApi\Helper\AttributeObjectHelper;
use Api\V8\JsonApi\Helper\PaginationObjectHelper;
use Api\V8\Service\UserService;
use Slim\Http\Request;
use Slim\Http\Response;
use SuiteCRM\Search\SearchQuery;


class CRMAssistantController extends BaseController
{
    protected $userService;
    protected $beanManager;
    protected $attributeHelper;
    public function __construct(UserService $userService, BeanManager $beanManager, AttributeObjectHelper $attributeHelper, PaginationObjectHelper $paginationHelper)
    {
        $this->userService = $userService;
        $this->beanManager = $beanManager;
        $this->attributeHelper = $attributeHelper;
        $this->paginationHelper = $paginationHelper;
    }
    
    /**check if Current User is enable for CRM Assistant */
    public function checkUserEnable(Request $request, Response $response, array $args)
    {
        require  'custom/application/Ext/Api/V8/service/RTUserService.php';
        $user = $this->userService->getCurrentUser($request, $response, $args);
        return $this->generateResponse($response, ['enable' => \RTUserService::checkUserEnable($user)], 200);
    }
    
    /** Search records globbaly in SuiteCRM */
    public function GlobalSearch(Request $request, Response $response, array $args)
    {
        $query = SearchQuery::fromGetRequest();
        require 'custom/application/Ext/Api/V8/service/RTGlobalSearchService.php';
        $globalsearch=new \RTGlobalSearchService($this->beanManager,$this->attributeHelper,$this->paginationHelper);
        $jsonResponse = $globalsearch->getSearchResult($query, $request);
        return $this->generateResponse($response, $jsonResponse, 200);
    }
    
    /**Converts leads to accounts,contact,opportunity*/
    public function convertLeads(Request $request, Response $response, array $args)
    {
        $attrtbiutes = $request->getParsedBody();
        require 'custom/application/Ext/Api/V8/service/RTLeadConvertService.php';
        $convertlead= new \RTLeadConvertService();
        return $this->generateResponse($response, $convertlead->ConvertLead($attrtbiutes), 200);
    }
    /**Update Email Address */
    public function updateEmailAddress(Request $request, Response $response, array $args)
    {
        $attrtbiutes = $request->getParsedBody();
        require 'custom/application/Ext/Api/V8/service/RTUpdateEmailAddress.php';
        $update=\RTUpdateEmailAddress::updateEmailAddress($attrtbiutes);
        if($update!=false)
            return $this->generateResponse($response, ['Updated' => true], 200);
        else 
            return $this->generateResponse($response, ['Updated' => $update], 500);
    }

    /**Fetch Customized Dropdown Values */
    public function fetchDropdownOptions(Request $request, Response $response, array $args)
    {
        $attrtbiutes = $request->getParsedBody();
        require "custom/application/Ext/Api/V8/service/RTFetchDropdownOptions.php";
        $dropdowns = \RTFetchDropdownOptions::fetchDropdownOptions($attrtbiutes);
        return $this->generateResponse($response, $dropdowns, 200);
    }
}
