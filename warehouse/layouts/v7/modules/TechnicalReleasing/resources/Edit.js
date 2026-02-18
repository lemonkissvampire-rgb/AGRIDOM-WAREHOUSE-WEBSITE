/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("TechnicalReleasing_Edit_Js", {}, {

	/**
	 * Function which will register event for Reference Fields Selection
	 */
	registerReferenceSelectionEvent : function(container) {
		var self = this;

		jQuery('input[name="contact_id"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function(e, data){
			self.referenceSelectionEventHandler(data, container);
		});
	},

	/**
	 * Reference Fields Selection Event Handler
	 */
	referenceSelectionEventHandler : function(data,container){
		var self = this;
		
		if (data['selectedName']) {
			
			var customerId = data['record'];

			var dataUrl = "index.php?module=TechnicalReleasing&action=getCustomerContactDetails&contactNameId="+customerId;
			app.request.get({'url':dataUrl}).then(
				function(error, data){
					if(error == null) {
						$("#TechnicalReleasing_editView_fieldName_contact_email_address").val(data.customerEmail);
						$("#TechnicalReleasing_editView_fieldName_contact_contact_no").val(data.customerMobile);
					}
				},
				function(error,err){

				}
			);
			
		}
	},

	registerBasicEvents: function (container) {
		this._super(container);
		this.registerReferenceSelectionEvent(this.getForm());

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
		if ($("input[name='releasedate']").val().trim() === "") {
			// Set the formatted date as the value of the "formdate" input
			$("input[name='releasedate']").val(formattedDate);
		}

		// Use event delegation to listen for changes on all input fields with the name "contact_id"
		$(document).on('change', 'input[name="contact_id"]', function() {
			var hi = 1;
		  });


		$(document).on('change', 'select[name="pilot_name"]', function(e) {

			var pilotNameId = $('select[name="pilot_name"]').val();

			var dataUrl = "index.php?module=TechnicalReleasing&action=getPilotRPASDetails&pilotNameId="+pilotNameId;
			app.request.get({'url':dataUrl}).then(
				function(error, data){
					if(error == null) {
						$("#TechnicalReleasing_editView_fieldName_pilot_rpas_no").val(data.pilotRPASNo);
						$("#TechnicalReleasing_editView_fieldName_pilot_rpas_no_exp_date").val(data.pilotRPASNoExpDate);

					}
				},
				function(error,err){

				}
			);
			
		});

	}
})