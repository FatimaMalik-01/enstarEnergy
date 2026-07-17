<?php
use Api\V8\JsonApi\Response\DataResponse;
use Api\V8\JsonApi\Response\DocumentResponse;
use SuiteCRM\Search\SearchWrapper;
use \SugarBean;
use Api\V8\BeanDecorator\BeanManager;
use Api\V8\JsonApi\Helper\AttributeObjectHelper;
use Api\V8\JsonApi\Helper\PaginationObjectHelper;
use SuiteCRM\Search\SearchQuery;
use Slim\Http\Request;

class  RTGlobalSearchService
{
	public function __construct(BeanManager $beanManager, AttributeObjectHelper $attributeHelper, PaginationObjectHelper $paginationHelper)
    {
        $this->beanManager = $beanManager;
        $this->attributeHelper = $attributeHelper;
        $this->paginationHelper = $paginationHelper;
    }
/**Search the Query in the SuiteCRM */
	public function getSearchResult(SearchQuery $query, Request $request)
    {
        $engine = $query->getEngine() ?: SearchWrapper::getDefaultEngine();
        $result = SearchWrapper::search($engine, $query);
        $hits = $this->getHitsbyOffsets($result->getHits(), $query->getFrom(), $query->getSize());
        foreach ($hits as $id) {
            $id = explode(",", $id);
            $bean = $this->beanManager->getBeanSafe(
                $id[1],
                $id[0]
            );
            $dataResponse = $this->getDataResponse(
                $bean,
                $this->getfields($id[1]),
                $request->getUri()->getPath() . '/' . $bean->id
            );
            $data[] = $dataResponse;
        }
        $Jsonresponse = new DocumentResponse();
        $Jsonresponse->setData($data);
        if ($data && $query->getSize()) {
            $totalPages = ceil($result->getTotal() / $query->getSize());
            $paginationMeta = $this->paginationHelper->getPaginationMeta($totalPages, count($data));
            $paginationLinks = $this->paginationHelper->getPaginationLinks($request, $totalPages, $query->getFrom() / $query->getSize() + 1);
            $Jsonresponse->setMeta($paginationMeta);
            $Jsonresponse->setLinks($paginationLinks);
        }
        return $Jsonresponse;
    }
    /**Create DataResponse accoriding bean and fields paased*/
    private function getDataResponse(SugarBean $bean, $fields = null, $path = null)
    {
        $dataResponse = new DataResponse($bean->getObjectName(), $bean->id);
        $dataResponse->setAttributes($this->attributeHelper->getAttributes($bean, $fields));
        return $dataResponse;
    }
    /** Return hits/records id according to the offeset and limit set in request */
    private function getHitsbyOffsets($hits, $offset, $limit)
    {
        $allhit = $this->getSingleArray($hits);
        return array_slice($allhit, $offset, $limit);
    }
    /**Change Associate array of results to the single array*/
    private function getSingleArray($hits)
    {
        $allhit = [];
        foreach ($hits as $module => $idList) {
            $allhit = array_merge($allhit, $this->appendIdModule($idList, $module));
        }
        return $allhit;
    }
    /** Append Id and module */
    private function appendIdModule($idList, $module)
    {
        for ($i = 0; $i < sizeof($idList); $i++) {
            $idList[$i] .= ",$module";
        }
        return $idList;
    }
    /**Set fields that will be return in response */
    private function getfields($module)
    {
        $fields = [
            "Contacts" => ['id', 'name', 'email1'],
            "Leads" => ['id', 'name', 'email1', 'status'],
            "Tasks" => ['id', 'name', 'status'],
            "Meetings" => ['id', 'name', 'status'],
            "Calls" => ['id', 'name', 'status'],
            "Accounts" => ['id', 'name', 'email1'],
            "Opportunities" => ['id', 'name', 'sales_stage'],
            "Cases" => ['id', 'name', 'status'],
            "Quotes" => ['id', 'name', 'stage'],
        ];
        return $fields[$module];
    }
}
