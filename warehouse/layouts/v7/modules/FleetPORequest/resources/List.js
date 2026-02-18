/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_List_Js("FleetPORequest_List_Js", {
	listInstance: false,
	filterClick: false,
	getInstance: function () {
		if (Vtiger_List_Js.listInstance == false) {
			var module = app.getModuleName();
			var parentModule = app.getParentModuleName();
			if (parentModule == 'Settings') {
				var moduleClassName = parentModule + "_" + module + "_List_Js";
				if (typeof window[moduleClassName] == 'undefined') {
					moduleClassName = module + "_List_Js";
				}
				var fallbackClassName = parentModule + "_Vtiger_List_Js";
				if (typeof window[fallbackClassName] == 'undefined') {
					fallbackClassName = "Vtiger_List_Js";
				}
			} else {
				moduleClassName = module + "_List_Js";
				fallbackClassName = "Vtiger_List_Js";
			}
			if (typeof window[moduleClassName] != 'undefined') {
				var instance = new window[moduleClassName]();
			} else {
				var instance = new window[fallbackClassName]();
			}
			Vtiger_List_Js.listInstance = instance;
			return instance;
		}
		return Vtiger_List_Js.listInstance;
	},

    triggerConvertToPOAction: function (convertToPOActionUrl) {
		var listInstance = window.app.controller();
		listInstance.performConvertToPOAction(convertToPOActionUrl);
	},

    performConvertToPOAction: function (url) {
		var listInstance = this;
		var listViewContainer = this.getListViewContainer();
		var pageNumber = listViewContainer.find('#pageNumber').val();
		var postData = listInstance.getDefaultParams();
        var selectedIds = [];

		var params = app.convertUrlToDataParams(url);
		postData = jQuery.extend(postData, params);
		var listSelectAllParams = listInstance.getListSelectAllParams(true);
		listSelectAllParams['search_params'] = JSON.stringify(listInstance.getListSearchParams());

        if (typeof listSelectAllParams['selected_ids'] === "string") {
            listSelectAllParams['selected_ids'] = listSelectAllParams['selected_ids']
                .replace(/[\[\]]/g, "") // Remove square brackets
                .split(",")             // Split by comma
                .map(Number);           // Convert to numbers
        }

        var pageRecordIds = [];
        $('.listViewEntries').each(function() {
            var recordId = $(this).data('id'); // Get data-id attribute
            if (recordId !== undefined) {
                pageRecordIds.push(recordId);
            }
        });

        var hasPurchaseOrderSelected = false;
        var fleetPORequestWithPOListSelected = '';
        var hasNotApprovedSelected = false;
        var fleetPORequestWithNotApprovedSelected = '';
        var hasNoRequestItemSelected = false;
        var fleetPORequestWithNoRequestItemSelected = '';
        if (Array.isArray(listSelectAllParams['selected_ids']) && listSelectAllParams['selected_ids'].length > 0) {
            listSelectAllParams['selected_ids'].forEach(function(selectedId) {
                if ($('.listViewEntries[data-id="' + selectedId + '"]').find('.has_purchase_order').val() == 'Yes') {
                    hasPurchaseOrderSelected = true;
                    fleetPORequestWithPOListSelected = fleetPORequestWithPOListSelected ? fleetPORequestWithPOListSelected + ', ' + $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val() : $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val();
                }
                else if ($('.listViewEntries[data-id="' + selectedId + '"]').find('.is_approved').val() == 'No') {
                    hasNotApprovedSelected = true;
                    fleetPORequestWithNotApprovedSelected = fleetPORequestWithNotApprovedSelected ? fleetPORequestWithNotApprovedSelected + ', ' + $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val() : $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val();
                }
                else if ($('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequestitems').val() == '') {
                    hasNoRequestItemSelected = true;
                    fleetPORequestWithNoRequestItemSelected = fleetPORequestWithNoRequestItemSelected ? fleetPORequestWithNoRequestItemSelected + ', ' + $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val() : $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val();
                }
            });
        }
    
        var hasPurchaseOrderPage = false;
        var fleetPORequestWithPOListPage = '';
        var hasNotApprovedPage = false;
        var fleetPORequestWithNotApprovedPage = '';
        var hasNoRequestItemPage = false;
        var fleetPORequestWithNoRequestItemPage = '';
        if (Array.isArray(pageRecordIds) && pageRecordIds.length > 0) {
            pageRecordIds.forEach(function(selectedId) {
                if ($('.listViewEntries[data-id="' + selectedId + '"]').find('.has_purchase_order').val() == 'Yes') {
                    hasPurchaseOrderPage = true;
                    fleetPORequestWithPOListPage = fleetPORequestWithPOListPage ? fleetPORequestWithPOListPage + ', ' + $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val() : $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val();
                }
                else if ($('.listViewEntries[data-id="' + selectedId + '"]').find('.is_approved').val() == 'No') {
                    hasNotApprovedPage = true;
                    fleetPORequestWithNotApprovedPage = fleetPORequestWithNotApprovedPage ? fleetPORequestWithNotApprovedPage + ', ' + $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val() : $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val();
                }
                else if ($('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequestitems').val() == '') {
                    hasNoRequestItemPage = true;
                    fleetPORequestWithNoRequestItemPage = fleetPORequestWithNoRequestItemPage ? fleetPORequestWithNoRequestItemPage + ', ' + $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val() : $('.listViewEntries[data-id="' + selectedId + '"]').find('.fleetporequest_number').val();
                }
            });
        }
        
        if (!listSelectAllParams || typeof listSelectAllParams !== "object") {
            listSelectAllParams = []; // Ensure it's an object
        }
        listSelectAllParams['page_record_ids'] = pageRecordIds;
		postData = jQuery.extend(postData, listSelectAllParams);

		app.helper.showProgress();
		app.request.get({data: postData}).then(function (error, data) {
			app.helper.loadPageContentOverlay(data).then(function (container) {
                var params = {
                    submitHandler: function (form) {
                        container.find('form#convertToPOForm').find('button[type="submit"]').attr('disabled', 'disabled');
                        if (!(jQuery('#group1').is(':checked')) && !(jQuery('#group2').is(':checked'))) {
                            container.find('form#convertToPOForm').find('button[type="submit"]').removeAttr('disabled');
                            app.helper.showErrorNotification({"message": "Please Select an Option First"});
                            return false;
                        }
                        else if (jQuery('#group1').is(':checked')) {
                            if (hasPurchaseOrderSelected) {
                                container.find('form#convertToPOForm').find('button[type="submit"]').removeAttr('disabled');
                                app.helper.showErrorNotification({"message": fleetPORequestWithPOListSelected + " Already has a Purchase Order"});
                                return false;
                            }
                            else if (hasNotApprovedSelected) {
                                container.find('form#convertToPOForm').find('button[type="submit"]').removeAttr('disabled');
                                app.helper.showErrorNotification({"message": fleetPORequestWithNotApprovedSelected + " is Not Yet Approved"});
                                return false;
                            }
                            else if (hasNoRequestItemSelected) {
                                container.find('form#convertToPOForm').find('button[type="submit"]').removeAttr('disabled');
                                app.helper.showErrorNotification({"message": fleetPORequestWithNoRequestItemSelected + " has no Request Item"});
                                return false;
                            }
                        }
                        else if (jQuery('#group2').is(':checked')) {
                            if (hasPurchaseOrderPage) {
                                container.find('form#convertToPOForm').find('button[type="submit"]').removeAttr('disabled');
                                app.helper.showErrorNotification({"message": fleetPORequestWithPOListPage + " Already has a Purchase Order"});
                                return false;
                            }
                            else if (hasNotApprovedPage) {
                                container.find('form#convertToPOForm').find('button[type="submit"]').removeAttr('disabled');
                                app.helper.showErrorNotification({"message": fleetPORequestWithNotApprovedPage + " is Not Yet Approved"});
                                return false;
                            }
                            else if (hasNoRequestItemPage) {
                                container.find('form#convertToPOForm').find('button[type="submit"]').removeAttr('disabled');
                                app.helper.showErrorNotification({"message": fleetPORequestWithNoRequestItemPage + " has no Request Item"});
                                return false;
                            }
                        }
                        app.helper.hidePageContentOverlay();
                        return true;
                    }
                };
                $('form#convertToPOForm').vtValidate(params);
                /*
				container.find('form#convertToPOForm').on('submit', function () {
					jQuery(this).find('button[type="submit"]').attr('disabled', 'disabled');
				});
                */
			});
			app.helper.hideProgress();
		});
	},

	/**
	 * Function to register Quick Create Event
	 * @returns {undefined}
	 */
	registerQuickCreateEvent : function (){
		var thisInstance = new Vtiger_Index_Js();

        jQuery("#FleetPORequest_editView_fieldName_vehicle_name_create").on("click", function(e) {
            var quickCreateUrl = "index.php?module=Vtiger&view=QuickCreateAjax";
            var quickCreateModuleName = "Assets";

            if (typeof params === 'undefined') {
                params = {};
            }
            if (typeof params.callbackFunction === 'undefined') {
                params.callbackFunction = function(data, err) {
                    //fix for Refresh list view after Quick create
                    var parentModule=app.getModuleName();
                    var viewname=app.view();
                    if(((quickCreateModuleName == parentModule) || (quickCreateModuleName == 'Events' && parentModule == 'Calendar')) && (viewname=="List")){
                        var listinstance = app.controller();
                        listinstance.loadListViewRecords();
                    }
                };
            }
            app.helper.showProgress();
            thisInstance.getQuickCreateForm(quickCreateUrl,quickCreateModuleName,params).then(function(data){
                app.helper.hideProgress();
                var callbackparams = {
                    'cb' : function (container){
                        thisInstance.registerPostReferenceEvent(container);
                        app.event.trigger('post.QuickCreateForm.show',form);
                        app.helper.registerLeavePageWithoutSubmit(form);
                        app.helper.registerModalDismissWithoutSubmit(form);
                    },
                    backdrop : 'static',
                    keyboard : false
                }

                app.helper.showModal(data, callbackparams);
                var form = jQuery('form[name="QuickCreate"]');
                var moduleName = form.find('[name="module"]').val();
                var Options= {
                    scrollInertia: 200,
                    autoHideScrollbar: true,
                    setHeight:(jQuery(window).height() - jQuery('form[name="QuickCreate"] .modal-body').find('.modal-header').height() - jQuery('form[name="QuickCreate"] .modal-body').find('.modal-footer').height()- 135),
                }
                app.helper.showVerticalScroll(jQuery('form[name="QuickCreate"] .modal-body'), Options);

                var targetInstance = thisInstance;
                var moduleInstance = Vtiger_Edit_Js.getInstanceByModuleName(moduleName);
                if(typeof(moduleInstance.quickCreateSave) === 'function'){
                    targetInstance = moduleInstance;
                    targetInstance.registerBasicEvents(form);
                }

                vtUtils.applyFieldElementsView(form);

                targetInstance.quickCreateSave(form,params);
            });
        });
	},

    validateFuelPORequest: function () {
		var editViewForm = $('#EditView');

		var params = {
			module : 'FleetPORequest',
			action : 'validateFuelPORequest',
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

    registerCreateFPRModalEvents : function() {
        var self = this;

        $('#createFleetPORequest').on('click', function (event) {
            event.preventDefault(); // Prevent default link behavior

            var moduleName = 'FleetPORequest';

            $('#createFuelPORequestModal').css('display', 'flex');
            var FleetPORequestEditInstance = new FleetPORequest_Edit_Js();
            FleetPORequestEditInstance.registerBasicEvents($("#EditView"));
            $("#EditView").vtValidate({
                submitHandler : function() {
                    $('.saveButton').attr('disabled', true);

                    var editViewForm = $('#EditView');

                    if (parseInt($('input[name="actual_odometer"]').val()) <= parseInt($('#vehicleGreatestOdometer').val())) {
                        app.helper.showErrorNotification({"message": "Actual Odometer must be Greater than Vehicle's Latest Odometer: " + $('#vehicleGreatestOdometer').val()});
                        $('.saveButton').attr('disabled', false);
                    }
                    else {
                        self.validateFuelPORequest().then(function(errorMessage) {
                            if (errorMessage) {
                                app.helper.showErrorNotification({message: errorMessage});
                                editViewForm.find('.saveButton').attr('disabled', false);
                            } 
                            else {
                                editViewForm.off('submit').submit()
                            }
                        });
                    }
                }
            });
        });

        // Close QR Code Modal
        $('#createFuelPORequestCloseModal').on('click', function () {
            $('#createFuelPORequestModal').fadeOut(); // Hide the modal
        });
    },
	
	registerEvents: function () {
		this._super();
        this.registerCreateFPRModalEvents();
	}
});
