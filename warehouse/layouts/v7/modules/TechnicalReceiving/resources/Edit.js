/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("TechnicalReceiving_Edit_Js", {}, {
	registerBasicEvents: function (container) {

		// Get the current date
		var currentDate = new Date();

		// Format the date as "dd-mm-yyyy"
		var day = currentDate.getDate();
		var month = currentDate.getMonth() + 1; // Months are 0-based, so add 1
		var year = currentDate.getFullYear();

		// Pad single-digit day and month values with leading zeros
		if (day < 10) {
			day = "0" + day;
		}
		if (month < 10) {
			month = "0" + month;
		}

		// Combine the formatted date components
		var formattedDate = day + "-" + month + "-" + year;

		// Check if the "formdate" input is empty
		if ($("input[name='formdate']").val().trim() === "") {
			// Set the formatted date as the value of the "formdate" input
			$("input[name='formdate']").val(formattedDate);
		}

		$(document).on('change', 'select[name="asc_pilot_name"]', function(e) {

			var ascPilotNameId = $('select[name="asc_pilot_name"]').val();

			var dataUrl = "index.php?module=TechnicalReceiving&action=getASCPilotContactDetails&ascPilotNameId="+ascPilotNameId;
			app.request.get({'url':dataUrl}).then(
				function(error, data){
					if(error == null) {
						$("#TechnicalReceiving_editView_fieldName_asc_pilot_email_address").val(data.ascPilotEmailAddress);
						$("#TechnicalReceiving_editView_fieldName_asc_pilot_contact_no").val(data.ascPilotContactNo);
					}
				},
				function(error,err){

				}
			);
			
		});
	}
})