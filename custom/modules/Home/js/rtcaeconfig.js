$(document).ready(function () {
	/**
	 * Open only one accordion at a time.
	 */
	$(".accordion-heading").click(function (e) {
		let id = e.currentTarget.getAttribute("id");
		let bodyId = id.replace("head","body");
		if ($("#" + bodyId).hasClass("in")) {
			hideAccordions(e,"#" + bodyId);
		} else {
			showAccordion(e,id);
		}
	});
	/**open user configuration tab if license key is set */
	if (document.getElementById("outfitters_license_key").value != '') {
		hideAllAccordions();
		setUsertabWidth()
		$("#" + 'User_body').addClass("in");
	}
});
/**close alltab on click */
function hideAllAccordions() {
	$('.accordion-body').removeClass("in");
	$('.accordion-body').addClass("collapse");
}
/**close tab on click */
function hideAccordions(e,id) {
	$(id).removeClass("in");
	$(id).addClass("collapse");
}
/**open Accordion */
function showAccordion(e,id) {
	hideAllAccordions();
	$(e.currentTarget.getElementsByClassName("accordion-toggle")).removeClass(
		"collapsed"
	);
	let bodyId = id.replace("head","body");
	if (bodyId == 'User_body') {
		setUsertabWidth()
	}
	$("#" + bodyId).addClass("in");
}
/**Validate the enter Key */
function validateKey() {
	if (document.getElementById("outfitters_license_key").value == '') {
		alert(SUGAR.language.get("Home","LBL_ENTER_KEY"));
	}
	else {
		$("#validate").hide();
		$("#outfitters_validating_license").show();
		var param = {
			url: "index.php?entryPoint=crm_assistant_validate",
			dataType: "text",
			data: {
				method: "validateKey",
				"key": document.getElementById("outfitters_license_key").value,
			},
			success: function (response) {
				$("#outfitters_validating_license").hide();
				$("#validate").show();
				$("#outfitters_validation_success").show();
				location.reload();
			},
			error: function (response) {
				$("#outfitters_validating_license").hide();
				$("#validate").show();
				alert(response["responseText"]);
			}
		}
		handleAjaxCall(param);
	}

}
/**save user */
function saveUser(param) {
	if (SUGAR.AJAXINPROGRESS && SUGAR.AJAXINPROGRESS === true) {
		alert("Ajax inprogress.");
	}
	var users = [];
	var enabled = SUGAR.enabledTabsTable.getRecordSet().getLength();
	for (var i = 0; i < enabled; i++) {
		var data = SUGAR.enabledTabsTable.getRecord(i).getData();
		if (data.user && data.user != '')
			users[i] = data.user;
	}
	YAHOO.util.Dom.get('enabled_tabs').value = YAHOO.lang.JSON.stringify(users);
	var users = [];
	for (var i = 0; i < SUGAR.disabledTabsTable.getRecordSet().getLength(); i++) {
		var data = SUGAR.disabledTabsTable.getRecord(i).getData();
		if (data.user && data.user != '')
			users[i] = data.user;
	}
	YAHOO.util.Dom.get('disabled_tabs').value = YAHOO.lang.JSON.stringify(users);
	if (licensed_users != 'unlimited' && (enabled - 1) > licensed_users) {
		alert(SUGAR.language.get("Home","LBL_CURRENT_SUBSCRIPTION_ERROR") + licensed_users + ' user(s)');
	} else {
		var param = {
			url: "index.php?entryPoint=crm_assistant_validate",
			dataType: "text",
			data: {
				method: "saveUser",
				enableUser: document.getElementById("enabled_tabs").value,
				disableUser: document.getElementById("disabled_tabs").value,
				user_count: parseInt($("#enabled_users_count").html()),
				"key": document.getElementById("outfitters_license_key").value,
			},
			success: function (response) {
				location.reload();

			},
		}
	}
	handleAjaxCall(param);
}

/** Handle Ajax call */
function handleAjaxCall(param) {
	$.ajax(param.url,{
		type: "POST",
		dataType: param.dataType,
		data: param.data,
		success: param.success,
		error: param.error
	});
}
/**set User tab width when page get renders*/
function setUsertabWidth() {
	$('#enabled_subpanels_div').width("200px");
	$('#disabled_subpanels_div').width("200px");
}