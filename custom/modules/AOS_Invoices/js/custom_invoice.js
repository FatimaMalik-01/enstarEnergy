class customInvoice {

    constructor() {
        this.processTypeFields();
        this.disableFields();
    }

    processTypeFields (){
        let invoiceTypeMapping = {
            'supplier' : 'processSupplierFields',
            'sales_agent' : 'processSalesAgentFields',
        };
        let invoiceTypeval = $("#invoice_type").val();
        removeFromValidate('EditView','ens_suppliers_aos_invoices_1_name');
        removeFromValidate('EditView','ens_sales_agent_aos_invoices_1_name');
        $("#btn_ens_suppliers_aos_invoices_1_name, #btn_clr_ens_suppliers_aos_invoices_1_name").hide();
        $("#btn_ens_sales_agent_aos_invoices_1_name, #btn_clr_ens_sales_agent_aos_invoices_1_name").hide();
        $("#ens_suppliers_aos_invoices_1_name, #ens_sales_agent_aos_invoices_1_name").attr('readonly',true);
        if(invoiceTypeMapping[invoiceTypeval]){
            this[invoiceTypeMapping[invoiceTypeval]]();
        }
    }

    processSupplierFields(){
        $("#ens_sales_agent_aos_invoices_1_name").val('');
        $("#btn_ens_suppliers_aos_invoices_1_name, #btn_clr_ens_suppliers_aos_invoices_1_name").show();
        $("#ens_suppliers_aos_invoices_1_name").attr('readonly',false);
        addToValidate('EditView', 'ens_suppliers_aos_invoices_1_name', 'varchar', true,'Supplier' );
    }
    
    processSalesAgentFields(){
        $("#ens_suppliers_aos_invoices_1_name").val('');
        $("#btn_ens_sales_agent_aos_invoices_1_name, #btn_clr_ens_sales_agent_aos_invoices_1_name").show();
        $("#ens_sales_agent_aos_invoices_1_name").attr('readonly',false);
        addToValidate('EditView', 'ens_sales_agent_aos_invoices_1_name', 'varchar', true,'Sales Agent' );
    }  
    
    disableFields(){
        $("#status").prop("disabled", true);
    }

}

invoiceObj = false;
$(document).ready(function(){
    if (invoiceObj == false) {
        invoiceObj = new customInvoice;
    }
});
