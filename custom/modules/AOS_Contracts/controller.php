<?php

require_once('modules/AOS_Contracts/controller.php');

/**
 * CustomAOS_ContractsController class extends the core controller file for AOS_Contracts module
*/
class CustomAOS_ContractsController extends AOS_ContractsController
{
    /**
     * getLineitems function get the Lineitems based on the Account and Utility relate fields and returns the data to the javascript function
     *
     * @return array
    */
    public function action_getLineitems()
    {
        $this->view = '';
        $data = array();
        $AOS_ProductsBean = BeanFactory::newBean('AOS_Products');
        $lineItems = $AOS_ProductsBean->get_full_list(
                        //Order by
                        '',
                        "aos_products.account_id = '{$_REQUEST['account_id']}' and aos_products.aos_product_category_id = '{$_REQUEST['aos_product_category_id']}'"
                        );
        
        foreach($lineItems as $id => $line){
            $data[] = array('utility_account_number_id' => $line->id, 'utility_account_number_name' => $line->name, 'meter_no' => $line->part_number, 'service_location_id' => $line->ens_service_locations_id, 'service_location_name' => $line->ens_service_locations_name);	
        }
        echo json_encode($data);die;
    }

    public function action_updateStatus() {
        global $db;

        $contractId = $_POST['contractId'];

        $query = "UPDATE aos_contracts SET status = 'Expired' WHERE id = {$db->quoted($contractId)}";
        $result = $db->query($query);

        $response = array('success' => $result ? true : false);

        header('Content-Type: application/json');
        echo json_encode($response);
    
        // Exit to ensure no additional output
        exit;
    }
}
