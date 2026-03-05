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
		var readOnlyFieldStyle = {
			'background-color': '#f8f9fa',
			'color': '#495057',
			'cursor': 'not-allowed',
			'border': '1px solid #ced4da',
			'box-shadow': 'inset 0 1px 1px rgba(0, 0, 0, 0.03)'
		};

		var applyReadOnlyField = function (selector) {
			var $field = $(selector);
			if ($field.length === 0) {
				return;
			}

			$field.css(readOnlyFieldStyle)
				.prop('readonly', true)
				.prop('disabled', false)
				.attr('aria-readonly', 'true')
				.off('focus click keydown mousedown');

			if ($field.is('input') && $field.hasClass('hasDatepicker')) {
				$field.datepicker('destroy');
			}

			var $select2Choice = $field.prev('.select2-container').find('.select2-choice');
			if ($select2Choice.length) {
				$select2Choice.css(readOnlyFieldStyle);
				$select2Choice.find('.select2-arrow').css({
					'background': '#f1f3f5',
					'border-left': '1px solid #ced4da'
				});
				$select2Choice.find('.select2-chosen').css({
					'color': '#495057'
				});
			}
		};

		[
			"select[name='acknowledged_by']",
			"input[name='acknowledged_by_date']",
			"select[name='noted_by']",
			"input[name='noted_by_date']",
			"select[name='approved_by']",
			"input[name='approved_by_date']"
		].forEach(applyReadOnlyField);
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
