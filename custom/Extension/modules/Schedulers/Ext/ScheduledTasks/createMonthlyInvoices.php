<?php

$job_strings[] = 'createMonthlyInvoices';

require_once "custom/include/helpers/contractHelper.php";
/**
 * createMonthlyInvoices function
 *
 * @return void
 */
function createMonthlyInvoices()
{
    $ContractHelper = new ContractHelper();
    $ContractHelper->getContractsCreateInvoice();
    return true;
}

