<?php
if (!defined('sugarEntry') || !sugarEntry) {
    die('Not A Valid Entry Point');
}
/**
 * AOS_InvoicesLogicHooks class
*/
class AOS_InvoicesLogicHooks
{
    /**
     * setInvoiceStatus function
     * @param object $bean
     * @param object $event
     * @param object $arguments
     * @return void
     * 
     * set Invoice status based on the status in the line items status if any status is not paid then status will be not paid
     */
    public function setInvoiceStatus($bean, $event, $arguments)
    {
        if (!empty($bean->from_scheduler)) {
            return;
        }
        $paid = true;
        foreach ($_REQUEST['product_commission_status'] as $status) {
            if ($status == 'unpaid') {
                $paid = false;
            }
        }

        if ($paid) {
            $bean->status = 'Paid';
        } else {
            $bean->status = 'Unpaid';
        }
    }
}