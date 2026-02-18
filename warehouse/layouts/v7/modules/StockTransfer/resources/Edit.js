/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("StockTransfer_Edit_Js", {

	isApproved: false,

	/**
	 * Function which will register event for Reference Fields Selection
	 */
	registerReferenceSelectionEvent: function (container) {
		var self = this;

		jQuery('input[name="item_name"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.itemReferenceSelectionEventHandler(data, container, $(this));
		});
	},

	/**
	 * Reference Fields Selection Event Handler
	 */
	itemReferenceSelectionEventHandler: function (data, container, element) {
		var self = this;

		if (data['selectedName']) {

			var itemId = data['record'];
			var refModule = data['source_module'];

			element.next('input[name="item_name_value[]"]').val(itemId)
				   .next('input[name="item_module_value[]"]').val(refModule)
				   .next('input[name="item_name_display"]').attr('disabled', true);

			var dataUrl = "index.php?module=StockTransfer&action=getItemDetails&itemId=" + itemId + "&refModule=" + refModule;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {
						// go up to the row <tr>
						var row = $(element).closest('tr');

						var itemModuleNo = '<a href="index.php?module=' + refModule + '&view=Detail&record=' + itemId + '" target="_blank">' + data['itemModuleNo'] + '</a>';

						// set text in the 2nd td's <b class="item_module_no">
						row.find('b.item_module_no').html(itemModuleNo);
						// set text in the 3rd td's <b class="item_code">
						row.find('b.item_code').text(data['itemProductCode']);

						if (refModule == 'Assets') {
							$('select[name="old_storage_location"] option').prop('selected', false);
							$('select[name="old_storage_location"]').val(data['oldStorageLocation']);
							$('select[name="old_storage_location"]').prev(".select2-container")
								.find(".select2-choice")
								.find(".select2-chosen")
								.text(data['oldStorageLocation']);
						}
					}
				},
				function (error, err) {

				}
			);
		}
	},

	registerClearReferenceSelectionEvent : function(container) {
		container.off('click', '.clearReferenceSelection');
		container.on('click', '.clearReferenceSelection',function(e){
			e.preventDefault();
			var element = jQuery(e.currentTarget);
			var parentTdElement = element.closest('td');
			if(parentTdElement.length == 0){
				parentTdElement = element.closest('.fieldValue');
			}
			var inputElement = parentTdElement.find('.inputElement');
			var fieldName = parentTdElement.find('.sourceField').attr("name");

			parentTdElement.find('.referencefield-wrapper').removeClass('selected');
			inputElement.removeAttr("disabled").removeAttr('readonly');
			inputElement.attr("value","");
			inputElement.data('value','');
			inputElement.val("");
			parentTdElement.find('input[name="'+fieldName+'"]').val("");
			parentTdElement.find('input[name="item_name_value[]"]').val("");
			parentTdElement.next('td').find('b.item_module_no').text("");
			parentTdElement.next('td').next('td').find('b.item_code').text("");
			element.addClass('hide');
			element.trigger(Vtiger_Edit_Js.referenceDeSelectionEvent);
		});
	},

	validateStockTransfer: function () {
		var editViewForm = this.getForm();

		var params = {
			module : 'StockTransfer',
			action : 'validateStockTransfer',
			data   : editViewForm.serialize()
		};

		// return the promise so caller can chain .then()
		return app.request.get({data:params}).then(function(error, result) {
			if (error == null) {
				return result['errorMessage'] || '';
			} else {
				return "Validation request failed";
			}
		});
	},

	/**
     * Function to Validate and Save Event 
     * @returns {undefined}
     */
	registerValidation : function () {
		var self = this;
		var editViewForm = this.getForm();

		editViewForm.vtValidate({
		submitHandler : function(form) {
			editViewForm.find('.saveButton').attr('disabled', true);

			// synchronous check first
			if ($('select[name="old_storage_location"]').val() == $('select[name="new_storage_location"]').val()) {
				app.helper.showErrorNotification({message: "Old Storage Location Cannot be the Same as the New Storage Location"});
				editViewForm.find('.saveButton').attr('disabled', false);
				return false;
			}

			if ($('input[type="checkbox"][name="approve"]').prop('checked')) {
				var message = 'Are you Sure you Want to Transfer the Items? The Stock Transfer Form can No Longer be Edited Afterwards';
				app.helper.showConfirmationBox({ message: message }).then(function(e) {
					// async validation
					self.validateStockTransfer().then(function(errorMessage) {
						if (errorMessage) {
							app.helper.showErrorNotification({message: errorMessage});
							editViewForm.find('.saveButton').attr('disabled', false);
						} 
						else {
							form.submit(); // manually submit when validation passes
						}
					});
				});
			}
			else {
				// async validation
				self.validateStockTransfer().then(function(errorMessage) {
					if (errorMessage) {
						app.helper.showErrorNotification({message: errorMessage});
						editViewForm.find('.saveButton').attr('disabled', false);
					} 
					else {
						form.submit(); // manually submit when validation passes
					}
				});
			}

			return false; // always block until async finishes
		} });
	},

	registerDefaultFieldEvents: function () {
		var self = this;

		$('select[name="approved_by"]').attr('readonly', true);
		$('select[name="approved_by"]').css({
			'pointer-events': 'none',  // Disable interaction
		});

		$("input[data-fieldname='approved_by_date']")
        .css({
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

		$("input[type='checkbox'][name='approve']").on("change", function() {
			if ($("input[type='checkbox'][name='approve']").prop('checked')) {
				$('select[name="approved_by"] option').prop('selected', false);
				$('select[name="approved_by"]').val($('#currentUserId').val());
				$('select[name="approved_by"]').prev(".select2-container")
					.find(".select2-choice")
					.find(".select2-chosen")
					.text($('#currentUserLabel').val());

				$("input[data-fieldname='approved_by_date']").val($('#currentDate').val());
			}
			else {
				$('select[name="approved_by"] option').prop('selected', false);
				$('select[name="approved_by"]').val(0);
				$('select[name="approved_by"]').prev(".select2-container")
					.find(".select2-choice")
					.find(".select2-chosen")
					.text('Not Yet Approved');

				$("input[data-fieldname='approved_by_date']").val('');
			}
		});
		$("input[type='checkbox'][name='approve']").trigger('change');

		if ($("input[type='checkbox'][name='approve']").prop('checked')) {
			self.isApproved = true;
		}
		else {
			self.isApproved = false;
		}
	},

	registerAddItemEvents: function () {
		var self = this;

		// Enable sorting for the existing rows
		$("#lineItemTabProductsAssets tbody").sortable({
			handle: ".drag-handle",
			axis: "y",
			cursor: "grabbing",
			containment: "#lineItemTabProductsAssets" // Restrict dragging within the table
		});

		// Prevent click on drag handle image from bubbling
		$(".drag-handle").on('click', function (e) {
			e.stopPropagation();
		});

		$('#lineItemTabProductsAssets tbody').on('click', '.deleteRow', function() {
			$(this).closest('tr').remove();
		});

		$('input[name="item_transfer_quantity"]').on('change', function() {
			var transferQuantity = $(this).val();
			$(this).prev('input[name="item_transfer_quantity_value[]"]').val(transferQuantity);
		});

		$('.addReferenceItem').on('click', function () {
			var new_tab = '';

			if ($(this).siblings('input[name="item_module_value[]"]').val() == 'Products') {
				new_tab = "index.php?module=Products&view=Edit";
				window.open(new_tab, '_blank');
			}
			else if ($(this).siblings('input[name="item_module_value[]"]').val() == 'Assets') {
				new_tab = "index.php?module=Assets&view=Edit";
				window.open(new_tab, '_blank');
			}
		});

		$('.addProductItem, .addAssetItem').on('click', function () {
			var rowTemplate = '';
			var refModule = '';
			if ($(this).hasClass('addProductItem')) {
				rowTemplate = $('#productRowTemplate').html();
				refModule = 'Products';
			} 
			else {
				rowTemplate = $('#assetRowTemplate').html();
				refModule = 'Assets';
			}
			 
			rowTemplate = '<tr>' + rowTemplate + '</tr>';
			var $newRow = $(rowTemplate);

			$newRow.find('input[name="item_module_value[]"]').val(refModule);

			$('#lineItemTabProductsAssets tbody').append($newRow);

			vtUtils.applyFieldElementsView($('#lineItemTabProductsAssets'));

			self.registerReferenceSelectionEvent(self.getForm());

			// Enable sorting for the existing rows
			$("#lineItemTabProductsAssets tbody").sortable({
				handle: ".drag-handle",
				axis: "y",
				cursor: "grabbing",
				containment: "#lineItemTabProductsAssets" // Restrict dragging within the table
			});

			// Prevent click on drag handle image from bubbling
			$(".drag-handle").on('click', function (e) {
				e.stopPropagation();
			});

			$('#lineItemTabProductsAssets tbody').on('click', '.deleteRow', function() {
				$(this).closest('tr').remove();
			});

			$('input[name="item_transfer_quantity"]').on('change', function() {
				var transferQuantity = $(this).val();
				$(this).prev('input[name="item_transfer_quantity_value[]"]').val(transferQuantity);
			});

			$('.addReferenceItem').on('click', function () {
				var new_tab = '';

				if ($(this).siblings('input[name="item_module_value[]"]').val() == 'Products') {
					new_tab = "index.php?module=Products&view=Edit";
					window.open(new_tab, '_blank');
				}
				else if ($(this).siblings('input[name="item_module_value[]"]').val() == 'Assets') {
					new_tab = "index.php?module=Assets&view=Edit";
					window.open(new_tab, '_blank');
				}
			});
		});
	},

	registerBasicEvents: function (container) {
		this._super(container);
		var self = this;
		this.registerDefaultFieldEvents();
		this.registerReferenceSelectionEvent(container);
		this.registerClearReferenceSelectionEvent(container);
		this.registerAddItemEvents();
	}
})