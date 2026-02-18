/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("ServiceContracts_Edit_Js", {
	/**
	 * Function which will register event for Reference Fields Selection
	 */
	registerReferenceSelectionEvent: function (container) {
		var self = this;

		jQuery('input[name="sc_related_to"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.serviceProviderReferenceSelectionEventHandler(data, container);
		});
	},

	/**
	 * Reference Fields Selection Event Handler
	 */
	serviceProviderReferenceSelectionEventHandler: function (data, container) {
		var self = this;

		var selectedRecordId = data['record'];
		var selectedName = data['selectedName'];
		var source_module = data['source_module'];

		if (selectedRecordId) {

			var dataUrl = "index.php?module=ServiceContracts&action=getServiceProviderDetails&selectedRecordId=" + selectedRecordId + "&selectedName=" + selectedName + "&source_module=" + source_module;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {
						var serviceProviderAddress = data['serviceProviderAddress'];

						$('textarea[name="service_provider_address"]').val(serviceProviderAddress);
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
        var editViewForm = this.getForm();
        this.formValidatorInstance = editViewForm.vtValidate({
            submitHandler : function() {
                editViewForm.find('.saveButton').attr('disabled',true);

				$('tr.lineItemRow').each(function() {
					$(this).find('input[name^="productname"]:not([name^="productname_id"])').prop('disabled', false);
				});

                return true;
            }
        });
    },

	registerDefaultDisableFields: function () {
		$('select[name="acknowledged_by"]').css({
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

		$("input[name='acknowledged_by_date']").css({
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

		$('select[name="noted_by"]').css({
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

		$("input[name='noted_by_date']").css({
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

		$('select[name="approved_by"]').css({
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

		$("input[name='approved_by_date']").css({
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
		$("input[type='checkbox'][name='acknowledge'], input[type='checkbox'][name='noted'], input[type='checkbox'][name='approve']").on("change", function() {
			var approveFieldName = $(this).attr('name');
			if (approveFieldName != 'noted') {
				approveFieldName = approveFieldName + 'd';
			}
			var approvedByFieldName = approveFieldName + '_by';
			var approvedByDateFieldName = approveFieldName + '_by_date';

			var approvedByFieldValue = 0;
			var approvedByFieldDisplay = '';
			if ($(this).prop('checked')) {
				approvedByFieldValue = $('#currentUserId').val();
				approvedByFieldDisplay = $('#currentUserLabel').val();
				$('input[name="' + approvedByDateFieldName + '"]').val($('#currentDate').val());
			}
			else {
				approvedByFieldValue = 0;
				if (approvedByFieldName == 'acknowledged_by') {
					approvedByFieldDisplay = 'Not Yet Acknowledged';
				}
				else if (approvedByFieldName == 'noted_by') {
					approvedByFieldDisplay = 'Not Yet Noted';
				}
				else if (approvedByFieldName == 'approved_by') {
					approvedByFieldDisplay = 'Not Yet Approved';
				}
				$('input[name="' + approvedByDateFieldName + '"]').val('');
			}

			$('select[name="' + approvedByFieldName +'"] option').prop('selected', false);
			$('select[name="' + approvedByFieldName +'"]').val(approvedByFieldValue);
			$('select[name="' + approvedByFieldName +'"]').prev(".select2-container")
				.find(".select2-choice")
				.find(".select2-chosen")
				.text(approvedByFieldDisplay);
		});
		if (!($("input[name='record']").val() > 0)) {
			$("input[type='checkbox'][name='acknowledge']").trigger('change');
			$("input[type='checkbox'][name='noted']").trigger('change');
			$("input[type='checkbox'][name='approve']").trigger('change');
		}
	},

	registerBasicEvents: function (container) {
		this._super(container);
		//this.registerReferenceSelectionEvent(this.getForm());
		this.registerDefaultDisableFields();
		this.registerDefaultFieldEvents();
		this.registerReferenceSelectionEvent();

		var self = this;
	}
})