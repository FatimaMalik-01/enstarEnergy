$(document).ready(function() {
    // In Editview of the Contract make the Account & Utility disable
    readOnlyAccountUtility();
    
    // Open group on the first time load Add Group button is hide by default
    if($('#group0name').length === 0) { 
        $('#addGroup').trigger('click');
    }
    // Checks if contract id auto checkbox is checked then disable the contract id field otherwise enable
    if ($('#contract_id_auto').prop('checked')) {
        $('#contract_id').prop('disabled', true).addClass('disabled-input');
        removeFromValidate('EditView','contract_id');
    } else {
        $('#contract_id').prop('disabled', false).removeClass('disabled-input');
    }

    $('#contract_id_auto').change(function() {
        if ($(this).prop('checked')) {
            $('#contract_id').prop('disabled', true).addClass('disabled-input');
            // Removes the Contract ID field from the required validation
            removeFromValidate('EditView','contract_id');
        } else {
            $('#contract_id').prop('disabled', false).removeClass('disabled-input');
            addToValidate('EditView', 'contract_id', 'varchar', true,'Contract ID' );
        }
    });

    // disable contract id field && Auto genertae checkbox in the edit mode 
    var record_id = $('[name="record"]').val();
    if(record_id && $('#contract_id').val() != '') {
        $('[data-label="LBL_CONTRACT_ID_AUTO"]').hide();
        $('#contract_id_auto').hide();
        $('#contract_id').prop('disabled', true);
        // Removes the Contract ID field from the required validation
        removeFromValidate('EditView','contract_id');
    }
});

/**
 * readOnlyAccountUtility disables the Account & Utility field in the EditView
 * 
 * @return void
*/
function readOnlyAccountUtility() {
    if ($('input[name=record]').val() != '') {
        $('#contract_account, #aos_product_categories_name').prop('readonly', true);
        $('#btn_contract_account, #btn_clr_contract_account, #btn_aos_product_categories_name, #btn_clr_aos_product_categories_name').hide();
        $('#contract_account, #aos_product_categories_name').css('background-color', '#f0f0f0');
    }
}
/**
 * onAccountUtilityRelateFieldSelect function to concatnate the Group Name on the basis of the Account name and Utility Relate fields
*
* @return void
*/
function onAccountUtilityRelateFieldSelect() {
    if ($('input[name=record]').val() == '') {
        var name = $('#aos_product_categories_name').val() + ' - ' + $('#contract_account').val();
        $('input[name="group_name[]"]').val(name);
    
        if ($('#aos_product_categories_id').val() && $('#contract_account_id').val()) {
            populateLineItems();
        }
    }
}

/**
* onAccountUtilityRelateFieldClear function clears Group Name on the basis of the Account name and Utility Relate fields cross icon button click
*
*  @return void
*/
function onAccountUtilityRelateFieldClear() {
    if ($('input[name=record]').val() == '') {
        deleteExistingLineItems();
        $('input[name="group_name[]"]').val('');
    }
}

/**
 * deleteExistingLineItems deletes the existing lineitems in the group0
 * 
 * @return void 
*/
function deleteExistingLineItems() {
     // Delete the existing lineitems before populating new one
     if ($("#group0 tbody[id^='product_body']").length > 0) {
        $("#group0 tbody[id^='product_body']").each(function(index) {
            // Get the ID of each tbody
            var tbodyId = $(this).attr("id");
            // Remove "product_body" from tbodyId to get Lineitem Number
            var lineItemNumber = tbodyId.replace("product_body", "");
            markLineDeleted(lineItemNumber, 'product_');
        });
    }
}

/**
 * populateLineItems function populates lineitems from the Utility Account Numbers on the basis of the Account name and Utility Relate fields
 *
 * @return void
 */
function populateLineItems () {
    $.ajax({
		url: 'index.php?module=AOS_Contracts&action=getLineitems&account_id='+$('#contract_account_id').val()+'&aos_product_category_id='+$('#aos_product_categories_id').val(),
		type: 'POST',						
		async: false,			
		success : function (result){
            var jsonObject = $.parseJSON(result);
            deleteExistingLineItems();
            jsonObject.forEach(function(obj) {
                ln = insertProductLine('product_group0', 0);
                $('#product_name'+ln).val(obj.utility_account_number_name);
                $('#product_product_id'+ln).val(obj.utility_account_number_id);
                $('#product_meter_no'+ln).val(obj.meter_no);
                $('#product_ens_service_locations_aos_products_quotes_1_name'+ln).val(obj.service_location_name);
                $('#product_ens_servic80bfcations_ida'+ln).val(obj.service_location_id);
            });
		}
	});
}
