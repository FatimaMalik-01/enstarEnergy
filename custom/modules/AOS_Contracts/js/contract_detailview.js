function contractExpire(contractId) {
    $.ajax({
        type: "POST",
        url: "index.php?module=AOS_Contracts&action=updateStatus",
        data: {
            contractId: contractId,
        },
        success: function(response){

            if (response.success) {
                window.location.href = "index.php?module=AOS_Contracts&action=DetailView&record=" + contractId;
            } else {
                popUpMessage('Something went wrong!', 'Error');
            }
        },
        error: function() {
            popUpMessage('Something went wrong!', 'Error');
        }
    });
}
    