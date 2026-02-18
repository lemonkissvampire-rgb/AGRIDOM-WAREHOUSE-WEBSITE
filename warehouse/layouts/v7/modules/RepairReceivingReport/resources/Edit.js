/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("RepairReceivingReport_Edit_Js", {}, {

	/**
	 * Function which will register event for Reference Fields Selection
	 */
	registerReferenceSelectionEvent: function (container) {
		var self = this;

		jQuery('input[name="asset_name"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.assetReferenceSelectionEventHandler(data, container);
		});

		// Target .clearReferenceSelection that is a sibling of input[name="asset_name"]
		jQuery('input[name="asset_name"]', container).siblings('a.clearReferenceSelection').on('click', function () {
			self.clearAssetReferenceSelectionEventHandler(container);
		});
	},

	/**
	 * Clear Reference Fields Selection Event Handler
	 */
	clearAssetReferenceSelectionEventHandler: function (container) {
		var self = this;

		$('input[name="asset_number"]').val('');

		jQuery('input[name="product_name"]', container).val('');
		jQuery('input[name="product_name_display"]', container).val('');

		$('input[name="asset_assigned_to_email_address"]').val('');
		$('input[name="asset_assigned_to_contact_no"]').val('');

		$('select[name="cf_963"]').prop('selected', false);
			$('select[name="cf_963"]').val('');
			$('select[name="cf_963"]')
				.closest('td')
				.find('.select2-container')
				.find('.select2-chosen').text('Select an Option');
	},

	/**
	 * Reference Fields Selection Event Handler
	 */
	assetReferenceSelectionEventHandler: function (data, container) {
		var self = this;

		if (data['selectedName']) {

			var assetNameId = data['record'];

			var dataUrl = "index.php?module=RepairReceivingReport&action=getAssetDetails&assetNameId=" + assetNameId;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {

						if (data.assetCategory != "") {
							$('select[name="cf_963"]').prop('selected', false);
							$('select[name="cf_963"]').val(data.assetCategory);
							$('select[name="cf_963"]')
								.closest('td')
								.find('.select2-container')
								.find('.select2-chosen').text(data.assetCategory);
						}
						else {
							$('select[name="cf_963"]').prop('selected', false);
							$('select[name="cf_963"]').val('');
							$('select[name="cf_963"]')
								.closest('td')
								.find('.select2-container')
								.find('.select2-chosen').text('Select an Option');
						}

						$('input[name="asset_number"]').val(data.assetNumber);

						jQuery('input[name="product_name"]', container).val(data.productId);
						jQuery('input[name="product_name_display"]', container).val(data.productName);

						$('select[name="asset_assigned_to_name"] option').prop('selected', false);
						$('select[name="asset_assigned_to_name"]').val(data.assetOwnerId);
						$('select[name="asset_assigned_to_name"]').prev(".select2-container")
							.closest('td')
							.find(".select2-choice")
							.find(".select2-chosen").text(data.assetOwnerName);

						$('input[name="asset_assigned_to_email_address"]').val(data.assetOwnerEmail);
						$('input[name="asset_assigned_to_contact_no"]').val(data.assetOwnerContactNo);
					}
				},
				function (error, err) {

				}
			);

		}
	},

	registerInputFieldEvents: function (container) {
		var self = this;

		//Set Product Name Reference Input Field as Read Only
		jQuery('input[name="product_name_display"]', container).prop('readonly', true);
		jQuery('input[name="product_name"]', container).nextAll('.clearReferenceSelection').hide();
		jQuery('input[name="product_name"]', container).nextAll('.input-group-addon').slice(0, 2).hide();

		$(document).on('change', 'select[name="asset_assigned_to_name"]', function(e) {

			var assetOwnerId = $('select[name="asset_assigned_to_name"]').val();

			var dataUrl = "index.php?module=RepairReceivingReport&action=getAssetOwnerDetails&assetOwnerId="+assetOwnerId;
			app.request.get({'url':dataUrl}).then(
				function(error, data){
					if(error == null) {
						$('input[name="asset_assigned_to_email_address"]').val(data.assetOwnerEmail);
						$('input[name="asset_assigned_to_contact_no"]').val(data.assetOwnerContactNo);
					}
				},
				function(error,err){

				}
			);
			
		});
		
	},

	registerBasicEvents: function (container) {
		this._super(container);
		this.registerReferenceSelectionEvent(this.getForm());
		this.registerInputFieldEvents(container);

		var self = this;
	}
})