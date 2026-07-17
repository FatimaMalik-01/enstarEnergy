<?php
class RTLeadConvertService
{
    private $accountid;
    private $response = [];
    
    /**Convert leads to account,contact,opportunity */
    public function ConvertLead($attrtbiutes)
    {
        foreach ($attrtbiutes['data'] as $key => $fields) {
            if ($key != 'Leads') {
                $bean = $this->CreateRecord($key,$fields);
                $this->CreateRelationShip($bean, $attrtbiutes['data']['Leads']);
            }
        }
        $leads = BeanFactory::getBean('Leads');
        $leads->retrieve($attrtbiutes['data']['Leads']);
        $leads->status = 'Converted';
        $leads->save();
		return $this->response;
    }
    /**Create Records and link them to accounts  */
    private function CreateRecord($module, $fields)
    {
        $bean = BeanFactory::newBean($module);
        foreach ($fields as $name => $value) {
            $bean->$name = $value;
        }
        $bean->save();
        if ($module == 'Accounts') {

            $this->accountid = $bean->id;
        } else {
            $this->CreateRelationShip($bean, $this->accountid, 'accounts');
        }
        $this->response[$module] = ["id" => $bean->id, "name" => $bean->name];
        return $bean;
    }
    /**Create relationship of given module to the passed Id */
    private function CreateRelationShip($bean, $Id, $relationship = 'leads')
    {
        if ($bean->load_relationship($relationship)) {
            $bean->$relationship->add($Id);
        }
    }
}
