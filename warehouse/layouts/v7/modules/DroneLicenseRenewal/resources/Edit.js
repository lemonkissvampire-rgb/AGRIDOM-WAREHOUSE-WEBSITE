/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("DroneLicenseRenewal_Edit_Js", {

	isApproved: false,

	/**
	 * Function which will register event for Reference Fields Selection
	 */
	registerReferenceSelectionEvent: function (container) {
		var self = this;

		jQuery('input[name="drone_name"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.droneReferenceSelectionEventHandler(data, container);
		});

		jQuery('input[name="drone_manufacturer"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.droneManufacturerReferenceSelectionEventHandler(data, container);
		});
	},

	/**
	 * Dynamically Create Select Chemical Options
	 */
	getSelectOptions: function (selectOptions, selectedValue) {
		var options = '';

		if (selectedValue == '') {
			options += '<option value="" selected>Select an Option</option>';
		}
		else {
			options += '<option value="">Select an Option</option>';
			options += '<option value="' + selectedValue + '" selected>' + selectedValue + '</option>';
		}
		
		for (var j = 0; j < selectOptions.length; j++) {
			if (selectOptions[j] != selectedValue && selectOptions[j] != '') {
				options += '<option value="' + selectOptions[j] + '">' + selectOptions[j] + '</option>';
			}
		}

		return options;
	},

	/**
	 * Reference Fields Selection Event Handler
	 */
	droneReferenceSelectionEventHandler: function (data, container) {
		var self = this;

		if (data['selectedName']) {

			var droneId = data['record'];

			var dataUrl = "index.php?module=DroneLicenseRenewal&action=getDroneDetails&droneId=" + droneId;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {
						$('input[name="drone_rpu_no"]').val(data.rpuNumber);
						$('input[name="drone_serial_number"]').val(data.serialNumber);

						$('select[data-fieldname="operator_name"] option').prop('selected', false);
						$('select[data-fieldname="operator_name"]').val(data.operatorNameValue);
						$('select[data-fieldname="operator_name"]').prev(".select2-container")
							.find(".select2-choice")
							.find(".select2-chosen")
							.text(data.operatorNameDisplay);

						$('textarea[name="operator_address"]').val(data.operatorAddress);

						var droneModels = $('select[name="dronelicenserenewaldronemodel"] option').map(function() {
							return $(this).val();
						}).get();

						$('select[name="dronelicenserenewaldronemodel"]').html(self.getSelectOptions(droneModels, data.productName)).trigger('change');
					}
				},
				function (error, err) {

				}
			);
		}
	},

	/**
	 * Reference Fields Selection Event Handler
	 */
	droneManufacturerReferenceSelectionEventHandler: function (data, container) {
		var self = this;

		if (data['selectedName']) {

			var droneManufacturerId = data['record'];

			var dataUrl = "index.php?module=DroneLicenseRenewal&action=getDroneManufacturerDetails&droneManufacturerId=" + droneManufacturerId;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {
						$('textarea[name="manufacturer_address"]').val(data.address);
					}
				},
				function (error, err) {

				}
			);
		}
	},

	/**
     * Function to Validate and Save Event 
     * @returns {undefined}
     */
    registerValidation : function () {
		var self = this;
        var editViewForm = this.getForm();
        this.formValidatorInstance = editViewForm.vtValidate({
            submitHandler : function() {
                editViewForm.find('.saveButton').attr('disabled',true);
				return true;
            }
        });
    },

	registerDefaultFieldEvents: function () {
		var self = this;
	},

	registerBasicEvents: function (container) {
		this._super(container);
		var self = this;
		this.registerDefaultFieldEvents();
		this.registerReferenceSelectionEvent(container);
	}
})