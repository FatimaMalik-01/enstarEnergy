<?php
if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}
/**
 * ContractLogicHooks class
*/
class ContractLogicHooks
{
    /**
     * autoGenerateContractID function
     * @param object $bean
     * @param object $event
     * @param object $arguments
     * @return void
     * 
     * Auto Generate Contract ID on the basis of the Contract Auto checkbox
     * Sets the contract id to auto incremented number
     */
    public function autoGenerateContractID($bean, $event, $arguments)
    {
        
        // Check if the bean is a Contract module and the contract_id_auto checkbox is checked
        if (empty($bean->fetched_row['id']) && !empty($bean->contract_id_auto)) {
            // Generate auto-incremented ID
            $nextID = $this->getNextContractID();
            $formattedID = 'EN-' . sprintf('%06d', $nextID);
            /* echo 'contract check formattedID: '.$formattedID;die; */
            // Set the auto-generated ID field
            $bean->contract_id = $formattedID;
        } 
    }

    /**
     * getNextContractID function
     *
     * @return 'Last Incremented Contract ID'
     * 
     * Function to get the next maximum contract id number
     */
    private function getNextContractID()
    {
        // Logic to get the next auto-incremented ID from the database
        $query = "SELECT MAX(contract_id) AS max_id FROM aos_contracts";
        $result = $GLOBALS['db']->query($query);
        $row = $GLOBALS['db']->fetchByAssoc($result);
        $lastID = !empty($row['max_id']) ? (int)substr($row['max_id'], 3) : 0;
        return $lastID + 1;
    }
}