<?php

/**
 * ContractHelper class
*/

class ContractHelper {
    /**
     * getContractsCreateInvoice function to get the Contact and generate invoices
     *
     * @param array $contracts
     * @return void
     */
    public function getContractsCreateInvoice($contractId = '')
    {
        $query = "SELECT 
        distinct
        c.id AS contractId,
        c.contact_id AS contact_id,
        c.contract_id AS contract_id,
        apq.id AS c_lineitem_id,
        c.contract_account_id,
        supplier.ens_suppliers_aos_contractsens_suppliers_ida AS supplier_id,
        sales_agent.ens_sales_agent_aos_contractsens_sales_agent_ida AS sales_agent_id
    FROM
        aos_contracts c
            INNER JOIN
        aos_products_quotes apq ON apq.parent_id = c.id
            AND apq.parent_type = 'AOS_Contracts'
            INNER JOIN
        ens_suppliers_aos_contracts_c supplier ON supplier.ens_suppliers_aos_contractsaos_contracts_idb = c.id
            AND supplier.deleted = '0'
            INNER JOIN
        ens_sales_agent_aos_contracts_c sales_agent ON sales_agent.ens_sales_agent_aos_contractsaos_contracts_idb = c.id
            AND sales_agent.deleted = '0'
            LEFT JOIN
        aos_contracts_aos_invoices_1_c cinv ON cinv.aos_contracts_aos_invoices_1aos_contracts_ida = c.id
            AND cinv.deleted = '0'
            LEFT JOIN
        aos_invoices i ON i.id = cinv.aos_contracts_aos_invoices_1aos_invoices_idb
            AND MONTH(i.date_entered) = MONTH(CURRENT_DATE())
            AND YEAR(i.date_entered) = YEAR(CURRENT_DATE())
            AND i.deleted = '0'
    WHERE
        c.deleted = '0'
            AND c.status IN ('Signed' , 'In Progress')
            AND i.id IS NULL";

        if (!empty($contractId)) {
            $query = $query. " AND c.id = '{$contractId}'";
        }
        $data = getQueryData($query);
    
        $contracts = [];
        foreach ($data as $d) {
            $contracts[$d['contractId']]['id'] = $d['contractId'];
            $contracts[$d['contractId']]['contract_id'] = $d['contract_id'];
            $contracts[$d['contractId']]['contact_id'] = $d['contact_id'];
            $contracts[$d['contractId']]['contract_account_id'] = $d['contract_account_id'];
            $contracts[$d['contractId']]['supplier_id'] = $d['supplier_id'];
            $contracts[$d['contractId']]['sales_agent_id'] = $d['sales_agent_id'];
            $contracts[$d['contractId']]['line_items'][] = $d['c_lineitem_id'];
        }
    
        $this->createInvoices($contracts);
    }

    /**
     * createInvoices function
     *
     * @param array $contracts
     * @return void
     */
    function createInvoices($contracts)
    {
        foreach ($contracts as $contract) {
            $this->createInvoice($contract, 'supplier');
            $this->createInvoice($contract, 'sales_agent');
        }
    }

    /**
     * createInvoice function
     *
     * @param array $contract
     * @param string $type
     * @return void
     */
    function createInvoice($contract, $type = 'supplier')
    {
        $invoice = BeanFactory::newBean('AOS_Invoices');
        $nameType = ($type == 'supplier') ? ' Supplier ' : ' Sales Agent ';
        $name = $contract['contract_id'] . $nameType . gmdate('F Y');
        $invoice->name = $name;
        $invoice->invoice_date = gmdate('Y-m-d');
        $invoice->status = 'Unpaid';
        $invoice->from_scheduler = true;
        $invoice->deleted = '0';
        $invoice->invoice_type = $type;
        $invoice->assigned_user_id = '1';
        $invoice->billing_account_id = $contract['contract_account_id'];
        $invoice->ens_suppliers_aos_invoices_1ens_suppliers_ida = $contract['supplier_id'];
        $invoice->ens_sales_agent_aos_invoices_1ens_sales_agent_ida = $contract['sales_agent_id'];
        $invoice->aos_contracts_aos_invoices_1aos_contracts_ida = $contract['id'];
        $invoice->billing_contact_id = $contract['contact_id'];
        $invoice->save();
        $this->createLineItems($invoice, $contract);
    }

    /**
     * createLineItems function
     *
     * @param object $invoice
     * @param array $contract
     * @return void
     */
    function createLineItems($invoice, $contract)
    {
        $productQuoteGroup = BeanFactory::newBean('AOS_Line_Item_Groups');
        $productQuoteGroup->name = "Utility Accounts";
        $productQuoteGroup->parent_id = $invoice->id;
        $productQuoteGroup->parent_type = "AOS_Invoices";
        $productQuoteGroup->number = "1";
        $productQuoteGroup->assigned_user_id = "1";
        $productQuoteGroup->save();
        foreach ($contract['line_items'] as $lineitem) {
            $contractLineItem = BeanFactory::getBean('AOS_Products_Quotes', $lineitem);
            $getID=false;
            if($contractLineItem->load_relationship('ens_service_locations_aos_products_quotes_1')){
                $serviceLocation=$contractLineItem->ens_service_locations_aos_products_quotes_1->rows;
                $getID = reset(array_keys($serviceLocation));
            }
            $invoiceLineItem = clone $contractLineItem;
            $invoiceLineItem->id = create_guid();
            $invoiceLineItem->new_with_id = true;
            $invoiceLineItem->group_id = $productQuoteGroup->id;
            $invoiceLineItem->parent_id = $invoice->id;
            $invoiceLineItem->parent_type = 'AOS_Invoices';
            $invoiceLineItem->date_entered = gmdate('Y-m-d H:i:s');
            $invoiceLineItem->date_modified = gmdate('Y-m-d H:i:s');
            $invoiceLineItem->assigned_user_id = "1";
            $invoiceLineItem->ens_servic80bfcations_ida = $getID;
            $invoiceLineItem->commission_status = 'unpaid';
            $invoiceLineItem->product_list_price = '0.00';
            $invoiceLineItem->product_cost_price = '0.00';
            $invoiceLineItem->save();
        }
    }

}