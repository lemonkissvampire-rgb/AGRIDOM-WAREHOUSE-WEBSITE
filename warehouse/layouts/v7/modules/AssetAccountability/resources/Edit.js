/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("AssetAccountability_Edit_Js", {

	isApproved: false,

	/**
	 * Function which will register event for Reference Fields Selection
	 */
	registerReferenceSelectionEvent: function (container) {
		var self = this;

		jQuery('input[name="asset_name"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.assetReferenceSelectionEventHandler(data, container);
		});
	},

	/**
	 * Reference Fields Selection Event Handler
	 */
	assetReferenceSelectionEventHandler: function (data, container) {
		var self = this;

		if (data['selectedName']) {

			var assetId = data['record'];

			var dataUrl = "index.php?module=AssetAccountability&action=getAssetDetails&assetId=" + assetId;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {
						$('select[data-fieldname="cf_963"] option').prop('selected', false);
						$('select[data-fieldname="cf_963"]').val(data.assetType);
						$('select[data-fieldname="cf_963"]').prev(".select2-container")
							.find(".select2-choice")
							.find(".select2-chosen")
							.text(data.assetType);

						$('input[name="asset_number"]').val(data.assetNumber);

						$('select[data-fieldname="asset_current_company"] option').prop('selected', false);
						$('select[data-fieldname="asset_current_company"]').val(data.assetCompanyId);
						$('select[data-fieldname="asset_current_company"]').prev(".select2-container")
							.find(".select2-choice")
							.find(".select2-chosen")
							.text(data.assetCompanyName);

						$('select[data-fieldname="cf_925"] option').prop('selected', false);
						$('select[data-fieldname="cf_925"]').val(data.assetDepartment);
						$('select[data-fieldname="cf_925"]').prev(".select2-container")
							.find(".select2-choice")
							.find(".select2-chosen")
							.text(data.assetDepartment);

						$('select[data-fieldname="cf_965"] option').prop('selected', false);
						$('select[data-fieldname="cf_965"]').val(data.assetStorageLocation);
						$('select[data-fieldname="cf_965"]').prev(".select2-container")
							.find(".select2-choice")
							.find(".select2-chosen")
							.text(data.assetStorageLocation);

						$('select[data-fieldname="cf_965"] option').prop('selected', false);
						$('select[data-fieldname="cf_965"]').val(data.assetStorageLocation);
						$('select[data-fieldname="cf_965"]').prev(".select2-container")
							.find(".select2-choice")
							.find(".select2-chosen")
							.text(data.assetStorageLocation);

						$('select[data-fieldname="assetaccountabilityassetcondition"] option').prop('selected', false);
						$('select[data-fieldname="assetaccountabilityassetcondition"]').val(data.assetCondition);
						$('select[data-fieldname="assetaccountabilityassetcondition"]').prev(".select2-container")
							.find(".select2-choice")
							.find(".select2-chosen")
							.text(data.assetCondition);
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

				if (self.isApproved == true) {
					$('input[name="recentlyApproved"]').val(false);
				}
				else {
					if ($("input[type='checkbox'][name='approve']").prop('checked')) {
						$('input[name="recentlyApproved"]').val(true);
					}
					else {
						$('input[name="recentlyApproved"]').val(false);
					}
				}

                return true;
            }
        });
    },

	registerDefaultFieldEvents: function () {
		var self = this;

		$('select[name="approved_by"]').attr('readonly', true);
		$('select[name="approved_by"]').css({
			'pointer-events': 'none',  // Disable interaction
		});

		$("input[type='checkbox'][name='approve']").on("change", function() {
			if ($("input[type='checkbox'][name='approve']").prop('checked')) {
				$('select[name="approved_by"] option').prop('selected', false);
				$('select[name="approved_by"]').val($('#currentUserId').val());
				$('select[name="approved_by"]').prev(".select2-container")
					.find(".select2-choice")
					.find(".select2-chosen")
					.text($('#currentUserLabel').val());
			}
			else {
				$('select[name="approved_by"] option').prop('selected', false);
				$('select[name="approved_by"]').val(0);
				$('select[name="approved_by"]').prev(".select2-container")
					.find(".select2-choice")
					.find(".select2-chosen")
					.text('Not Yet Approved');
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

	registerBasicEvents: function (container) {
		this._super(container);
		this.registerReferenceSelectionEvent(this.getForm());
		this.registerDefaultFieldEvents();

		var self = this;
	}
})