/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("CashAdvance_Edit_Js", {

	isApproved: false,

	/**
	 * Function which will register event for Reference Fields Selection
	 */
	registerReferenceSelectionEvent: function (container) {
		var self = this;

		jQuery('input[name="drone_name"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.droneReferenceSelectionEventHandler(data, container);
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

						$('select[name="dronelicenserenewaldronemodel"]').html(self.getSelectOptions(droneModels, data.productName)).trigger('change');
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

	registerDefaultDisableFields: function () {
		$("input[name='request_date']").css({
            'background-color': '#e9ecef', // Light gray background
            'color': '#6c757d', // Muted text color
            'cursor': 'not-allowed', // Show "not allowed" cursor
            'border': '1px solid #d6d8db', // Lighter border
        })
        .prop('readonly', true)  // Make the input readonly to prevent typing
        .prop('disabled', false) // Explicitly set disabled to false (needed for jQuery datepicker)
        .datepicker('destroy') // Destroy the datepicker to disable it
        .off('focus') // Disable focus event to prevent calendar popup
        .off('click'); // Disable click event to prevent calendar popup

		$('select[name="requestor_name"]').css({
            'background-color': '#e9ecef', // Light gray background
            'color': '#6c757d', // Muted text color
            'cursor': 'not-allowed', // Show "not allowed" cursor
            'border': '1px solid #d6d8db', // Lighter border
        })
        .prop('readonly', true)  // Make the input readonly to prevent typing
        .prop('disabled', false) // Explicitly set disabled to false (needed for jQuery datepicker)
        .datepicker('destroy') // Destroy the datepicker to disable it
        .off('focus') // Disable focus event to prevent calendar popup
        .off('click'); // Disable click event to prevent calendar popup

		$("input[name='requestor_approved_date']").css({
            'background-color': '#e9ecef', // Light gray background
            'color': '#6c757d', // Muted text color
            'cursor': 'not-allowed', // Show "not allowed" cursor
            'border': '1px solid #d6d8db', // Lighter border
        })
        .prop('readonly', true)  // Make the input readonly to prevent typing
        .prop('disabled', false) // Explicitly set disabled to false (needed for jQuery datepicker)
        .datepicker('destroy') // Destroy the datepicker to disable it
        .off('focus') // Disable focus event to prevent calendar popup
        .off('click'); // Disable click event to prevent calendar popup

		$('select[name="supervisor_name"]').css({
            'background-color': '#e9ecef', // Light gray background
            'color': '#6c757d', // Muted text color
            'cursor': 'not-allowed', // Show "not allowed" cursor
            'border': '1px solid #d6d8db', // Lighter border
        })
        .prop('readonly', true)  // Make the input readonly to prevent typing
        .prop('disabled', false) // Explicitly set disabled to false (needed for jQuery datepicker)
        .datepicker('destroy') // Destroy the datepicker to disable it
        .off('focus') // Disable focus event to prevent calendar popup
        .off('click'); // Disable click event to prevent calendar popup

		$("input[name='supervisor_approved_date']").css({
            'background-color': '#e9ecef', // Light gray background
            'color': '#6c757d', // Muted text color
            'cursor': 'not-allowed', // Show "not allowed" cursor
            'border': '1px solid #d6d8db', // Lighter border
        })
        .prop('readonly', true)  // Make the input readonly to prevent typing
        .prop('disabled', false) // Explicitly set disabled to false (needed for jQuery datepicker)
        .datepicker('destroy') // Destroy the datepicker to disable it
        .off('focus') // Disable focus event to prevent calendar popup
        .off('click'); // Disable click event to prevent calendar popup

		$('select[name="manager_name"]').css({
            'background-color': '#e9ecef', // Light gray background
            'color': '#6c757d', // Muted text color
            'cursor': 'not-allowed', // Show "not allowed" cursor
            'border': '1px solid #d6d8db', // Lighter border
        })
        .prop('readonly', true)  // Make the input readonly to prevent typing
        .prop('disabled', false) // Explicitly set disabled to false (needed for jQuery datepicker)
        .datepicker('destroy') // Destroy the datepicker to disable it
        .off('focus') // Disable focus event to prevent calendar popup
        .off('click'); // Disable click event to prevent calendar popup

		$("input[name='manager_approved_date']").css({
            'background-color': '#e9ecef', // Light gray background
            'color': '#6c757d', // Muted text color
            'cursor': 'not-allowed', // Show "not allowed" cursor
            'border': '1px solid #d6d8db', // Lighter border
        })
        .prop('readonly', true)  // Make the input readonly to prevent typing
        .prop('disabled', false) // Explicitly set disabled to false (needed for jQuery datepicker)
        .datepicker('destroy') // Destroy the datepicker to disable it
        .off('focus') // Disable focus event to prevent calendar popup
        .off('click'); // Disable click event to prevent calendar popup
	},

	registerDefaultFieldEvents: function () {

		if ($("input[data-fieldname='request_date']").val() == '') {
			$("input[data-fieldname='request_date']").val($('#currentDate').val());
		}

		$('select[name="employee_name"]').on('change', function (event) {

			var employeeNameId = $(this).val();

			var dataUrl = "index.php?module=CashAdvance&action=getEmployeeDetails&employeeNameId=" + employeeNameId;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {
						
						$('input[name="employee_role"]').val(data.employeeRole);
					}
				}
			);
		});

		$("input[type='checkbox'][name='requestor_approve'], input[type='checkbox'][name='supervisor_approve'], input[type='checkbox'][name='manager_approve']").on("change", function() {
			
			var approveFieldName = $(this).attr('name');
			var approvedByNameFieldName = '';
			var approvedByRoleFieldName = '';
			var approvedByDateFieldName = '';
			if (approveFieldName == 'requestor_approve') {
				approvedByNameFieldName = 'requestor_name';
				approvedByRoleFieldName = 'requestor_role';
				approvedByDateFieldName = 'requestor_approved_date';
			}
			else if (approveFieldName == 'supervisor_approve') {
				approvedByNameFieldName = 'supervisor_name';
				approvedByRoleFieldName = 'supervisor_role';
				approvedByDateFieldName = 'supervisor_approved_date';
			}
			else if (approveFieldName == 'manager_approve') {
				approvedByNameFieldName = 'manager_name';
				approvedByRoleFieldName = 'manager_role';
				approvedByDateFieldName = 'manager_approved_date';
			}

			var approvedByFieldValue = 0;
			var approvedByFieldDisplay = '';
			if ($(this).prop('checked')) {
				approvedByFieldValue = $('#currentUserId').val();
				approvedByFieldDisplay = $('#currentUserLabel').val();
				approvedByRoleFieldDisplay = $('#currentUserRole').val();
				$('input[name="' + approvedByDateFieldName + '"]').val($('#currentDate').val());
			}
			else {
				approvedByFieldValue = 0;
				approvedByFieldDisplay = 'No Assignee';
				approvedByRoleFieldDisplay = '';
				$('input[name="' + approvedByDateFieldName + '"]').val('');
			}

			$("input[name='" + approvedByRoleFieldName + "']").val(approvedByRoleFieldDisplay);

			$('select[name="' + approvedByNameFieldName +'"] option').prop('selected', false);
			$('select[name="' + approvedByNameFieldName +'"]').val(approvedByFieldValue);
			$('select[name="' + approvedByNameFieldName +'"]').prev(".select2-container")
				.find(".select2-choice")
				.find(".select2-chosen")
				.text(approvedByFieldDisplay);
		});
	},

	registerBasicEvents: function (container) {
		this._super(container);
		var self = this;
		this.registerDefaultDisableFields();
		this.registerDefaultFieldEvents();
	}
})