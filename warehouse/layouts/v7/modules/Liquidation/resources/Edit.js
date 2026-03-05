/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("Liquidation_Edit_Js", {

	isApproved: false,

	registerReferenceSelectionEvent: function (container) {
		var self = this;

		jQuery('input[name="invoice_organization"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.invoiceOrganizationReferenceSelectionEventHandler(data, container, $(this));
		});
	},

	/**
	 * Reference Fields Selection Event Handler
	 */
	invoiceOrganizationReferenceSelectionEventHandler: function (data, container, element) {
		var self = this;

		if (data['selectedName']) {

			var invoiceOrganizationId = data['record'];

			element.prev('input[name^="invoice_organization_value"]').val(invoiceOrganizationId);
		}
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
	 * Function to Validate and Save Event 
	 * @returns {undefined}
	 */
	registerValidation: function () {
		var self = this;
		var editViewForm = this.getForm();
		this.formValidatorInstance = editViewForm.vtValidate({
			submitHandler: function () {
				editViewForm.find('.saveButton').attr('disabled', true);

				$("input[name='prepared_by_approve']").prop('disabled', false);
				$("input[name='reviewed_by_approve']").prop('disabled', false);
				$("input[name='recommending_by_approve']").prop('disabled', false);

				return true;
			}
		});
	},

	registerAddItemEvents: function (container) {
		var self = this;

		// Enable sorting for the existing rows
		$("#lineItemTabInvoices tbody").sortable({
			handle: ".drag-handle",
			axis: "y",
			cursor: "grabbing",
			containment: "#lineItemTabInvoices" // Restrict dragging within the table
		});

		// Prevent click on drag handle image from bubbling
		$(".drag-handle").on('click', function (e) {
			e.stopPropagation();
		});

		$('#lineItemTabInvoices tbody').on('click', '.deleteRow', function () {
			$(this).closest('tr').remove();
			$('input[name^="invoice_amount"]').trigger('change');
		});

		$('input[name^="invoice_price"]').on('change', function () {
			var container = $(this).closest('.invoiceRow');
			var invoiceInputVat = parseFloat(container.find('input[name^="invoice_input_vat"]').val().replace(/,/g, "")) || 0;
			var invoicePrice = parseFloat($(this).val().replace(/,/g, "")) || 0;

			var invoiceAmount = (invoicePrice + invoiceInputVat).toFixed(2);
			var invoiceAmountDisplay = 'Php ' + invoiceAmount.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			container.find('span.invoice_amount').text(invoiceAmountDisplay);

			container.find('input[name^="invoice_amount"]').val(invoiceAmount).trigger('change');
		});

		$('input[name^="invoice_input_vat"]').on('change', function () {
			var container = $(this).closest('.invoiceRow');
			var invoiceInputVat = parseFloat($(this).val().replace(/,/g, "")) || 0;
			var invoicePrice = parseFloat(container.find('input[name^="invoice_price"]').val().replace(/,/g, "")) || 0;

			var invoiceAmount = (invoicePrice + invoiceInputVat).toFixed(2);
			var invoiceAmountDisplay = 'Php ' + invoiceAmount.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			container.find('span.invoice_amount').text(invoiceAmountDisplay);

			container.find('input[name^="invoice_amount"]').val(invoiceAmount).trigger('change');
		});

		$('input[name="cashadvance_money_amount"]').on('change', function () {
			var cashadvanceAmount = parseFloat($(this).val().replace(/,/g, "")) || 0;
			cashadvanceAmount = cashadvanceAmount.toFixed(2);
			var cashadvanceAmountDisplay = 'Php ' + cashadvanceAmount.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			$('#cashadvance_money_amount_display').text(cashadvanceAmountDisplay);

			var liquidationAmount = parseFloat($('input[name="liquidation_money_amount"]').val().replace(/,/g, "")) || 0;
			var reimbursementAmount = (liquidationAmount - cashadvanceAmount).toFixed(2);
			var reimbursementAmountDisplay = 'Php ' + reimbursementAmount.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			$('#reimbursement_money_amount_display').text(reimbursementAmountDisplay);

			$('input[name="reimbursement_money_amount"]').val(parseFloat(reimbursementAmount));
		});

		$('input[name^="invoice_amount"]').on('change', function () {
			var liquidationAmount = 0;
			$('input[name^="invoice_amount"]').each(function () {
				var invoiceAmount = parseFloat($(this).val()) || 0;
				liquidationAmount += invoiceAmount;
			});

			liquidationAmount = liquidationAmount.toFixed(2);
			var liquidationAmountDisplay = 'Php ' + liquidationAmount.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
			$('#liquidation_money_amount_display').text(liquidationAmountDisplay);
			$('input[name="liquidation_money_amount"]').val(parseFloat(liquidationAmount));

			$('input[name="cashadvance_money_amount"]').trigger('change');
		});

		$('input[name^="invoice_amount"]').trigger('change');

		self.registerReferenceSelectionEvent(container);
		self.registerClearReferenceSelectionEvent(container);

		$('.addInvoice').on('click', function () {
			var rowTemplate = '';

			rowTemplate = $('#invoiceRowTemplate').html();
			rowTemplate = '<tr class="invoiceRow">' + rowTemplate + '</tr>';
			var $newRow = $(rowTemplate);

			var invoiceRowIndex = parseInt($('#maxInvoiceRowIndex').val()) + 1;

			// Replace [] with [index]
			$newRow.find('[name]').each(function () {
				let name = $(this).attr('name');
				if (name && name.endsWith('[]')) {
					let newName = name.replace('[]', '[' + invoiceRowIndex + ']');
					$(this).attr('name', newName);
				}
			});

			$('#maxInvoiceRowIndex').val(invoiceRowIndex);

			$('#lineItemTabInvoices tbody').append($newRow);

			vtUtils.applyFieldElementsView($('#lineItemTabInvoices'));

			// Enable sorting for the existing rows
			$("#lineItemTabInvoices tbody").sortable({
				handle: ".drag-handle",
				axis: "y",
				cursor: "grabbing",
				containment: "#lineItemTabInvoices" // Restrict dragging within the table
			});

			// Prevent click on drag handle image from bubbling
			$(".drag-handle").on('click', function (e) {
				e.stopPropagation();
			});

			$('#lineItemTabInvoices tbody').on('click', '.deleteRow', function () {
				$(this).closest('tr').remove();
				$('input[name^="invoice_amount"]').trigger('change');
			});

			$('input[name^="invoice_price"]').on('change', function () {
				var container = $(this).closest('.invoiceRow');
				var invoiceInputVat = parseFloat(container.find('input[name^="invoice_input_vat"]').val().replace(/,/g, "")) || 0;
				var invoicePrice = parseFloat($(this).val().replace(/,/g, "")) || 0;

				var invoiceAmount = (invoicePrice + invoiceInputVat).toFixed(2);
				var invoiceAmountDisplay = 'Php ' + invoiceAmount.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				container.find('span.invoice_amount').text(invoiceAmountDisplay);

				container.find('input[name^="invoice_amount"]').val(invoiceAmount).trigger('change');
			});

			$('input[name^="invoice_input_vat"]').on('change', function () {
				var container = $(this).closest('.invoiceRow');
				var invoiceInputVat = parseFloat($(this).val().replace(/,/g, "")) || 0;
				var invoicePrice = parseFloat(container.find('input[name^="invoice_price"]').val().replace(/,/g, "")) || 0;

				var invoiceAmount = (invoicePrice + invoiceInputVat).toFixed(2);
				var invoiceAmountDisplay = 'Php ' + invoiceAmount.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				container.find('span.invoice_amount').text(invoiceAmountDisplay);

				container.find('input[name^="invoice_amount"]').val(invoiceAmount).trigger('change');
			});

			$('input[name^="invoice_amount"]').on('change', function () {
				var liquidationAmount = 0;
				$('input[name^="invoice_amount"]').each(function () {
					var invoiceAmount = parseFloat($(this).val()) || 0;
					liquidationAmount += invoiceAmount;
				});

				liquidationAmount = liquidationAmount.toFixed(2);
				var liquidationAmountDisplay = 'Php ' + liquidationAmount.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
				$('#liquidation_money_amount_display').text(liquidationAmountDisplay);
				$('input[name="liquidation_money_amount"]').val(parseFloat(liquidationAmount));

				$('input[name="cashadvance_money_amount"]').trigger('change');
			});

			$('input[name^="invoice_amount"]').trigger('change');

			self.registerReferenceSelectionEvent(container);
			self.registerClearReferenceSelectionEvent(container);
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
			"input[name='liquidation_date']",
			"select[name='prepared_by_name']",
			"input[name='prepared_by_approved_date']",
			"select[name='reviewed_by_name']",
			"input[name='reviewed_by_approved_date']",
			"select[name='recommending_by_name']",
			"input[name='recommending_by_approved_date']"
		].forEach(applyReadOnlyField);

		if ($("input[name='recommending_by_approve']").is(":checked")) {
			$("input[name='prepared_by_approve']").prop('disabled', true);
			$("input[name='reviewed_by_approve']").prop('disabled', true);
		}
		else if ($("input[name='reviewed_by_approve']").is(":checked")) {
			$("input[name='prepared_by_approve']").prop('disabled', true);
			$("input[name='recommending_by_approve']").prop('disabled', false);
		}
		else if ($("input[name='prepared_by_approve']").is(":checked")) {
			$("input[name='reviewed_by_approve']").prop('disabled', false);
			$("input[name='recommending_by_approve']").prop('disabled', true);
		}
		else {
			$("input[name='prepared_by_approve']").prop('disabled', false);
			$("input[name='reviewed_by_approve']").prop('disabled', true);
			$("input[name='recommending_by_approve']").prop('disabled', true);
		}
	},

	registerDefaultFieldEvents: function () {

		if ($("input[data-fieldname='liquidation_date']").val() == '') {
			$("input[data-fieldname='liquidation_date']").val($('#currentDate').val());
		}

		$("input[type='checkbox'][name='prepared_by_approve'], input[type='checkbox'][name='reviewed_by_approve'], input[type='checkbox'][name='recommending_by_approve']").on("change", function () {

			var approveFieldName = $(this).attr('name');
			var approvedByNameFieldName = '';
			var approvedByDateFieldName = '';

			if (approveFieldName == 'recommending_by_approve') {
				approvedByNameFieldName = 'recommending_by_name';
				approvedByDateFieldName = 'recommending_by_approved_date';

				if ($(this).is(":checked")) {
					$("input[name='prepared_by_approve']").prop('disabled', true);
					$("input[name='reviewed_by_approve']").prop('disabled', true);
					$("input[name='recommending_by_approve']").prop('disabled', false);
				}
				else {
					$("input[name='prepared_by_approve']").prop('disabled', true);
					$("input[name='reviewed_by_approve']").prop('disabled', false);
					$("input[name='recommending_by_approve']").prop('disabled', false);
				}
			}
			else if (approveFieldName == 'reviewed_by_approve') {
				approvedByNameFieldName = 'reviewed_by_name';
				approvedByDateFieldName = 'reviewed_by_approved_date';

				if ($(this).is(":checked")) {
					$("input[name='prepared_by_approve']").prop('disabled', true);
					$("input[name='reviewed_by_approve']").prop('disabled', false);
					$("input[name='recommending_by_approve']").prop('disabled', false);
				}
				else {
					$("input[name='prepared_by_approve']").prop('disabled', false);
					$("input[name='reviewed_by_approve']").prop('disabled', false);
					$("input[name='recommending_by_approve']").prop('disabled', true);
				}
			}
			else if (approveFieldName == 'prepared_by_approve') {
				approvedByNameFieldName = 'prepared_by_name';
				approvedByDateFieldName = 'prepared_by_approved_date';

				if ($(this).is(":checked")) {
					$("input[name='prepared_by_approve']").prop('disabled', false);
					$("input[name='reviewed_by_approve']").prop('disabled', false);
					$("input[name='recommending_by_approve']").prop('disabled', true);
				}
				else {
					$("input[name='prepared_by_approve']").prop('disabled', false);
					$("input[name='reviewed_by_approve']").prop('disabled', true);
					$("input[name='recommending_by_approve']").prop('disabled', true);
				}
			}

			var approvedByFieldValue = 0;
			var approvedByFieldDisplay = '';
			if ($(this).prop('checked')) {
				approvedByFieldValue = $('#currentUserId').val();
				approvedByFieldDisplay = $('#currentUserLabel').val();
				$('input[name="' + approvedByDateFieldName + '"]').val($('#currentDate').val());
			}
			else {
				approvedByFieldValue = 0;
				approvedByFieldDisplay = 'No Assignee';
				$('input[name="' + approvedByDateFieldName + '"]').val('');
			}

			$('select[name="' + approvedByNameFieldName + '"] option').prop('selected', false);
			$('select[name="' + approvedByNameFieldName + '"]').val(approvedByFieldValue);
			$('select[name="' + approvedByNameFieldName + '"]').prev(".select2-container")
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
		this.registerAddItemEvents(container);
	}
})
