/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Edit_Js("FleetPORequest_Edit_Js", {
	
    zeroDiscountType : 'zero' ,
	percentageDiscountType : 'percentage',
	directAmountDiscountType : 'amount',

	individualTaxType : 'individual',
	groupTaxType :  'group',
    
    lineItemPopOverTemplate : '<div class="popover lineItemPopover" role="tooltip"><div class="arrow"></div>\n\
                                <h3 class="popover-title"></h3>\n\
								<div class="popover-content"></div>\n\
									<div class="modal-footer lineItemPopupModalFooter">\n\
										<center>\n\
										<button class="btn btn-success popoverButton" type="button"><strong>'+app.vtranslate('JS_LBL_SAVE')+'</strong></button>\n\
										<a href="#" class="popoverCancel" type="reset">'+app.vtranslate('JS_LBL_CANCEL')+'</a>\n\
										</center>\n\
									</div>\n\
                                </div>'
    
}, {
    
    //Will have the mapping of address fields based on the modules
	addressFieldsMapping : {
								'Contacts' : {
									'bill_street' :  'mailingstreet',
									'ship_street' : 'otherstreet',
									'bill_pobox' : 'mailingpobox',
									'ship_pobox' : 'otherpobox',
									'bill_city' : 'mailingcity',
									'ship_city'  : 'othercity',
									'bill_state' : 'mailingstate',
									'ship_state' : 'otherstate',
									'bill_code' : 'mailingzip',
									'ship_code' : 'otherzip',
									'bill_country' : 'mailingcountry',
									'ship_country' : 'othercountry'
								} ,

								'Accounts' : {
									'bill_street' :  'bill_street',
									'ship_street' : 'ship_street',
									'bill_pobox' : 'bill_pobox',
									'ship_pobox' : 'ship_pobox',
									'bill_city' : 'bill_city',
									'ship_city'  : 'ship_city',
									'bill_state' : 'bill_state',
									'ship_state' : 'ship_state',
									'bill_code' : 'bill_code',
									'ship_code' : 'ship_code',
									'bill_country' : 'bill_country',
									'ship_country' : 'ship_country'
								},

								'Vendors' : {
									'bill_street' : 'street',
									'ship_street' : 'street',
									'bill_pobox' : 'pobox',
									'ship_pobox' : 'pobox',
									'bill_city' : 'city',
									'ship_city'  : 'city',
									'bill_state' : 'state',
									'ship_state' : 'state',
									'bill_code' : 'postalcode',
									'ship_code' : 'postalcode',
									'bill_country' : 'country',
									'ship_country' : 'country'
								},
								'Leads' : {
									'bill_street' :  'lane',
									'ship_street' : 'lane',
									'bill_pobox' : 'pobox',
									'ship_pobox' : 'pobox',
									'bill_city' : 'city',
									'ship_city'  : 'city',
									'bill_state' : 'state',
									'ship_state' : 'state',
									'bill_code' : 'code',
									'ship_code' : 'code',
									'bill_country' : 'country',
									'ship_country' : 'country'
								} 
							},

	//Address field mapping between modules specific for billing and shipping
	addressFieldsMappingBetweenModules:{
								'AccountsBillMap' : {
									'bill_street' :  'bill_street',
									'bill_pobox' : 'bill_pobox',
									'bill_city' : 'bill_city',
									'bill_state' : 'bill_state',
									'bill_code' : 'bill_code',
									'bill_country' : 'bill_country'
									},
								'AccountsShipMap' : {
									'ship_street' : 'ship_street',
									'ship_pobox' : 'ship_pobox',
									'ship_city'  : 'ship_city',
									'ship_state' : 'ship_state',
									'ship_code' : 'ship_code',
									'ship_country' : 'ship_country'
									},
								'ContactsBillMap' : {
									'bill_street' :  'mailingstreet',
									'bill_pobox' : 'mailingpobox',
									'bill_city' : 'mailingcity',
									'bill_state' : 'mailingstate',
									'bill_code' : 'mailingzip',
									'bill_country' : 'mailingcountry'
									},
								'ContactsShipMap' : {
									'ship_street' : 'otherstreet',
									'ship_pobox' : 'otherpobox',
									'ship_city'  : 'othercity',
									'ship_state' : 'otherstate',
									'ship_code' : 'otherzip',
									'ship_country' : 'othercountry'
								},
								'LeadsBillMap' : {
									'bill_street' :  'lane',
									'bill_pobox' : 'pobox',
									'bill_city' : 'city',
									'bill_state' : 'state',
									'bill_code' : 'code',
									'bill_country' : 'country'
									},
								'LeadsShipMap' : {
									'ship_street' : 'lane',
									'ship_pobox' : 'pobox',
									'ship_city'  : 'city',
									'ship_state' : 'state',
									'ship_code' : 'code',
									'ship_country' : 'country'
								}

	},

	//Address field mapping within module
	addressFieldsMappingInModule : {
										'bill_street':'ship_street',
										'bill_pobox':'ship_pobox',
										'bill_city'	:'ship_city',
										'bill_state':'ship_state',
										'bill_code'	:'ship_code',
										'bill_country':'ship_country'
								},
    
    dummyLineItemRow : false,
    lineItemsHolder : false,
    numOfLineItems : false,
    customLineItemFields : false,
    customFieldsDefaultValues : false,
    numOfCurrencyDecimals : false,
    taxTypeElement : false,
    regionElement : false,
    currencyElement : false,
    finalDiscountUIEle : false,
    conversionRateEle : false,
    overAllDiscountEle : false,
    preTaxTotalEle : false,
    
    //final calculation elements
    netTotalEle : false,
    finalDiscountTotalEle : false,
    finalTaxEle : false,
    finalDiscountEle : false,
    
    chargesTotalEle : false,
    chargesContainer : false, 
    chargeTaxesContainer : false,
    chargesTotalDisplay : false,
    chargeTaxesTotal : false,
    deductTaxesTotal : false,
    adjustmentEle : false,
    adjustmentTypeEles : false,
    grandTotal : false,
    groupTaxContainer : false,
    dedutTaxesContainer : false,
    
	popupPageContentsContainer : false,
	sourceField : false,
    
    lineItemDetectingClass : 'lineItemRow',

	/**
	 * Function which will register event for Reference Fields Selection
	 */
	registerReferenceSelectionEvent: function (container) {
		var self = this;

		jQuery('input[name="vehicle_name"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.vehicleReferenceSelectionEventHandler(data, container);
		});

	},

	/**
	 * Reference Fields Selection Event Handler
	 */
	vehicleReferenceSelectionEventHandler: function (data, container) {
		var self = this;

		if (data['selectedName']) {

			var vehicleId = data['record'];

			var dataUrl = "index.php?module=FleetPORequest&action=getVehicleDetails&vehicleNameId=" + vehicleId;
			app.request.get({ 'url': dataUrl }).then(
				function (error, data) {
					if (error == null) {
						$('#FleetPORequest_editView_fieldName_plate_no').val(data.plateNo);

						$('#vehicleGreatestOdometer').val(data.greatestOdometer);

						$('select[data-fieldname="driverid"] option').prop('selected', false);
						$('select[data-fieldname="driverid"]').val(data.driverNameId);
						$('select[data-fieldname="driverid"]').prev(".select2-container")
							.find(".select2-choice")
							.find(".select2-chosen")
							.text(data.driverName);

						if (data.companyValue != '') {
							$('select[data-fieldname="company"] option').prop('selected', false);
							$('select[data-fieldname="company"]').val(data.companyValue);
							$('select[data-fieldname="company"]').prev(".select2-container")
								.find(".select2-choice")
								.find(".select2-chosen")
								.text(data.companyDisplay);
						}

						if (data.department == '') {
							$('select[data-fieldname="cf_925"] option').prop('selected', false);
							$('select[data-fieldname="cf_925"]').val('');
							$('select[data-fieldname="cf_925"]').prev(".select2-container")
								.find(".select2-choice")
								.find(".select2-chosen")
								.text('Select an Option');
						} else {
							$('select[data-fieldname="cf_925"] option').prop('selected', false);
							$('select[data-fieldname="cf_925"]').val(data.department);
							$('select[data-fieldname="cf_925"]').prev(".select2-container")
								.find(".select2-choice")
								.find(".select2-chosen")
								.text(data.department);
						}

						if (data.assetType == '') {
							$('select[data-fieldname="cf_963"] option').prop('selected', false);
							$('select[data-fieldname="cf_963"]').val('');
							$('select[data-fieldname="cf_963"]').prev(".select2-container")
								.find(".select2-choice")
								.find(".select2-chosen")
								.text('Select an Option');
						} else {
							$('select[data-fieldname="cf_963"] option').prop('selected', false);
							$('select[data-fieldname="cf_963"]').val(data.assetType);
							$('select[data-fieldname="cf_963"]').prev(".select2-container")
								.find(".select2-choice")
								.find(".select2-chosen")
								.text(data.assetType);
						}
					}
				},
				function (error, err) {

				}
			);

		}
	},

	/**
	 * Dynamically Create Select Chemical Options
	 */
	getSelectOptions: function (selectOptions, selectedValue) {
		var options = '';
		var in_picklist = false;

		for (var j = 0; j < selectOptions.length; j++) {
			var option = '<option>' + selectOptions[j].name + '</option>';
			if (selectOptions[j].name === selectedValue) {
				option = '<option selected>' + selectOptions[j].name + '</option>';
				in_picklist = true;
			}
			options += option;
		}

		if (!in_picklist) {
			options += '<option selected>' + selectedValue + '</option>';
		}

		return options;
	},

	/**
     * Function to Validate and Save Event 
     * @returns {undefined}
     */
    registerValidation : function () {
        var editViewForm = this.getForm();
        this.formValidatorInstance = editViewForm.vtValidate({
            submitHandler : function() {
                $('.saveButton').attr('disabled', true);

				return true;
            }
        });
    },

	 /**
	 * Function that is used to get the line item container
	 * @return : jQuery object
	 */
	 getLineItemContentsContainer : function() {
		if(this.lineItemContentsContainer == false) {
			this.setLineItemContainer(jQuery('#lineItemTabProducts'));
		}
		return this.lineItemContentsContainer;
	},

	mapResultsToFields: function(parentRow,responseData){
		var lineItemNameElment = jQuery('input.productName',parentRow);
        var referenceModule = this.getLineItemSetype(parentRow);
        var lineItemRowNumber = parentRow.data('rowNum');
		for(var id in responseData){
			var recordId = id;
			var recordData = responseData[id];
			var selectedName = recordData.productname;
			var productId = recordData.productid;
			var productNo = recordData.product_no ? recordData.product_no : '';
			var productCode = recordData.productcode ? recordData.productcode : '';
			var productCategory = recordData.productcategory ? recordData.productcategory : '';
			var productUnitPrice = recordData.product_unit_price ? parseFloat(recordData.product_unit_price) : '';

			jQuery('input.selectedModuleId',parentRow).val(recordId);
			jQuery('input.lineItemType',parentRow).val(referenceModule);
			parentRow.find('input[name^="productname"]:not([name^="productname_id"])').val(selectedName);
			parentRow.find('input[name^="productname_id"]').val(productId);
			parentRow.find('input[name^="product_no"]').val(productNo);
			parentRow.find('span[name^="product_no"]').text(productNo);
			parentRow.find('input[name^="productcode"]').val(productCode);
			parentRow.find('input[name^="productcategory"]').val(productCategory);
			parentRow.find('span[name^="productcategory"]').text(productCategory);
			parentRow.find('input[name^="product_unit_price"]').val(productUnitPrice);
			parentRow.find('input[name^="product_unit_price"]').trigger("change");
			lineItemNameElment.attr('disabled', 'disabled');
		}
    },

	showLineItemPopup : function(callerParams) {

        var params = {
            'module' : this.getModuleName(),
			'src_field' : $('#sourceField').val(),
            'multi_select' : true
        };
        
        params = jQuery.extend(params, callerParams);
        var popupInstance = FleetPORequest_Popup_Js.getInstance();
        popupInstance.showPopup(params, 'post.LineItemPopupSelection.click');

    },

	getLineItemSetype : function(row) {
        return row.find('.lineItemType').val();
    },  

	postLineItemSelectionActions : function(itemRow, selectedLineItemsData, lineItemSelectedModuleName) {
        for(var index in selectedLineItemsData) {
            if(index != 0) {
                if(lineItemSelectedModuleName == 'Products') {
                    jQuery('#addProduct').trigger('click', selectedLineItemsData[index]);
                } else if(lineItemSelectedModuleName == 'Services') {
					jQuery('#addService').trigger('click', selectedLineItemsData[index]);
                }
            }else{
                itemRow.find('.lineItemType').val(lineItemSelectedModuleName);
                this.mapResultsToFields(itemRow, selectedLineItemsData[index]);
            }
        }
    },

	registerProductAndServiceSelector : function() {
        var self = this;
        
        this.lineItemsHolder.on('click','.lineItemPopup', function(e){
            var triggerer = jQuery(e.currentTarget);
            self.showLineItemPopup({'view': triggerer.data('popup')});
            var popupReferenceModule = triggerer.data('moduleName');
            var postPopupHandler = function(e, data){
                data = JSON.parse(data);
                if(!$.isArray(data)){
                    data = [data];
                }
                self.postLineItemSelectionActions(triggerer.closest('tr'), data, popupReferenceModule);
            }
            app.event.off('post.LineItemPopupSelection.click');
            app.event.one('post.LineItemPopupSelection.click', postPopupHandler);
        });
    },

	clearLineItemDetails : function(parentElem) {
		var lineItemRow = $(parentElem).closest('tr');

		lineItemRow.find('input[name^="product_no"]').val('');
		lineItemRow.find('span[name^="product_no"]').text('');
		lineItemRow.find('input[name^="productcode"]').val('');
		lineItemRow.find('input[name^="productcategory"]').val('');
		lineItemRow.find('span[name^="productcategory"]').text('');
		lineItemRow.find('input[name^="product_quantity"]').val('');
		lineItemRow.find('input[name^="product_unit_price"]').val('');
		lineItemRow.find('input[name^="product_amount"]').val('');
		lineItemRow.find('input[name^="product_amount"]').trigger('change');
	},

	registerClearLineItemSelection : function() {
		var self = this;
		
		this.lineItemsHolder.on('click','.clearLineItem', function(e){
		   var elem = jQuery(e.currentTarget);
		   var parentElem = elem.closest('td');
		   self.clearLineItemDetails(parentElem);
		   parentElem.find('input.productName').removeAttr('disabled').val('');
		   e.preventDefault();
		});
   },

    registerLineItemsOnChange : function() {

		var self = this;

		$('input[name^="product_quantity"]').change(function() {

			var productQuantityElement = $(this);
    		var productUnitPriceElement = productQuantityElement.closest('tr').find('input[name^="product_unit_price"]');
			var productAmountElement = productQuantityElement.closest('tr').find('input[name^="product_amount"]');
			
			var productQuantityValue = productQuantityElement.val() ? parseFloat(productQuantityElement.val()) : 0;
			var productUnitPriceValue = productUnitPriceElement.val() ? parseFloat(productUnitPriceElement.val()) : 0;
			var productAmountValue = productQuantityValue * productUnitPriceValue;
			productAmountValue = productAmountValue;

			productAmountElement.val(productAmountValue);
			productAmountElement.trigger('change');
		});

		$('input[name^="product_unit_price"]').change(function() {

			var productUnitPriceElement = $(this);
    		var productQuantityElement = productUnitPriceElement.closest('tr').find('input[name^="product_quantity"]');
			var productAmountElement = productUnitPriceElement.closest('tr').find('input[name^="product_amount"]');
			
			var productQuantityValue = productQuantityElement.val() ? parseFloat(productQuantityElement.val()) : 0;
			var productUnitPriceValue = productUnitPriceElement.val() ? parseFloat(productUnitPriceElement.val()) : 0;
			var productAmountValue = productQuantityValue * productUnitPriceValue;
			productAmountValue = productAmountValue;

			productAmountElement.val(productAmountValue);
			productAmountElement.trigger('change');
		});

		$('input[name^="product_amount"]').change(function() {

			var total = 0;

			$('tr.lineItemRow').each(function() {
				var amount = $(this).find('input[name^="product_amount"]').val();
				amount = amount ? parseFloat(amount) : 0;
				total = total + amount;
			});

			total = total;

			$('input[name="products_total"]').val(total);

		});
	},

   	registerAddLineItems : function() {

		var self = this;
		
		$("#addProduct").click(function() {

			var rowNumber = 1;

			$('tr.lineItemRow').each(function() {
				rowNumber += 1;
			});

			var productToolsTemplate = $('#productToolsTemplate').clone().html();

			var productNameTemplate = $('#productNameTemplate').clone();
			productNameTemplate.find('input[name="productname"]').attr('name', 'productname' + rowNumber);
			productNameTemplate.find('input[name="productname_id"]').attr('name', 'productname_id' + rowNumber);
			var productNameRow = productNameTemplate.html();

			var productNoTemplate = $('#productNoTemplate').clone();
			productNoTemplate.find('input[name="product_no"]').attr('name', 'product_no' + rowNumber);
			productNoTemplate.find('span[name="product_no"]').attr('name', 'product_no' + rowNumber);
			var productNoRow = productNoTemplate.html();

			var productCodeTemplate = $('#productCodeTemplate').clone();
			productCodeTemplate.find('input[name="productcode"]').attr('name', 'productcode' + rowNumber);
			var productCodeRow = productCodeTemplate.html();

			var productCategoryTemplate = $('#productCategoryTemplate').clone();
			productCategoryTemplate.find('input[name="productcategory"]').attr('name', 'productcategory' + rowNumber);
			productCategoryTemplate.find('span[name="productcategory"]').attr('name', 'productcategory' + rowNumber);
			var productCategoryRow = productCategoryTemplate.html();

			var productQuantityTemplate = $('#productQuantityTemplate').clone();
			productQuantityTemplate.find('input[name="product_quantity"]').attr('name', 'product_quantity' + rowNumber);
			var productQuantityRow = productQuantityTemplate.html();

			var productUnitPriceTemplate = $('#productUnitPriceTemplate').clone();
			productUnitPriceTemplate.find('input[name="product_unit_price"]').attr('name', 'product_unit_price' + rowNumber);
			var productUnitPriceRow = productUnitPriceTemplate.html();

			var productAmountTemplate = $('#productAmountTemplate').clone();
			productAmountTemplate.find('input[name="product_amount"]').attr('name', 'product_amount' + rowNumber);
			var productAmountRow = productAmountTemplate.html();

			var newRow = '<tr class="lineItemRow">' +
					'<td style="text-align:center;">' +
						productToolsTemplate +
					'</td>' +
					'<td>' +
						productNameRow +
					'</td>' + 
					'<td style="text-align:center;">' +
						productNoRow +
					'</td>' + 
					'<td>' +
						productCodeRow +
					'</td>' + 
					'<td style="text-align:center;">' +
						productCategoryRow +
					'</td>' + 
					'<td>' +
						productQuantityRow +
					'</td>' + 
					'<td>' +
						productUnitPriceRow +
					'</td>' + 
					'<td>' +
						productAmountRow +
					'</td>' + 
				'</tr>';

			// Append the new row before the last row (totals row)
			$('#lineItemTabProducts tbody tr:last').before(newRow);

			self.registerLineItemEvents();
		});
	},

   	registerLineItemEvents : function() {
		this.registerLineItemsOnChange();
		this.registerProductAndServiceSelector();
		this.registerLineItemAutoComplete();
		this.registerPopoverCancelEvent();
		this.registerClearLineItemSelection();
	},

	registerLineItemAutoComplete : function(container) {
		var self = this;
		if(typeof container == 'undefined') {
			container = this.lineItemsHolder;
		}
		container.find('input.autoComplete').autocomplete({
			'minLength' : '3',
			'source' : function(request, response){
				//element will be array of dom elements
				//here this refers to auto complete instance
				var inputElement = jQuery(this.element[0]);
				var tdElement = inputElement.closest('td');
				var searchValue = request.term;
				var params = {};
				var searchModule = tdElement.find('.lineItemPopup').data('moduleName');
				params.search_module = searchModule
				params.search_value = searchValue;
				self.searchModuleNames(params).then(function(data){
					var reponseDataList = new Array();
					var serverDataFormat = data;
					if(serverDataFormat.length <= 0) {
						serverDataFormat = new Array({
							'label' : app.vtranslate('JS_NO_RESULTS_FOUND'),
							'type'  : 'no results'
						});
					}
					for(var id in serverDataFormat){
						var responseData = serverDataFormat[id];
						reponseDataList.push(responseData);
					}
					response(reponseDataList);
				});
			},
			'select' : function(event, ui ){

				var selectedItemData = ui.item;

				//To stop selection if no results is selected
				if(typeof selectedItemData.type != 'undefined' && selectedItemData.type=="no results"){
					return false;
				}

				var element = jQuery(this);
				element.attr('disabled','disabled');

				var dataUrl = 'index.php?module=FleetPORequest&action=GetProductDetails&record=' + selectedItemData.id;
				
				app.request.post({"url":dataUrl}).then(
					function(err,data){
									for(var id in data){
							if(typeof data[id] == "object"){
								var recordData = data[id];
							}
							self.mapResultsToFields(element.closest('tr'), recordData);
						}
					});
			},
			'change' : function(event, ui) {
				var element = jQuery(this);
				//if you dont have disabled attribute means the user didnt select the item
				if(element.attr('disabled')== undefined) {
					element.closest('td').find('.clearLineItem').trigger('click');
				}
			}
		});
	},

	registerPopoverCancelEvent : function() {
        this.getForm().on('click','.popover .popoverCancel', function(e){
            e.preventDefault();
            var element = jQuery(e.currentTarget);
            var popOverEle = element.closest('.popover');
			var popOverInput = popOverEle.find('input');
			if (popOverInput.length) {
				var validate = popOverInput.valid();
				if (!validate) {
					popOverEle.find('.input-error').val(0).valid();
				}
			}
			popOverEle.css('opacity',0).css('z-index','-1');

        });
    },

	initializeVariables : function() {
        this.lineItemsHolder = jQuery('#lineItemTabProducts');
    },

	registerLineItemTools : function() {
		// Event listener for the "Delete" icon
		$(document).on('click', '.deleteRow', function() {
			$(this).closest('tr').remove();
			$('input[name^="product_amount"]').trigger('change');

			var rowNumber = 0;
			$('tr.lineItemRow').each(function() {
				rowNumber += 1;

				$(this).find('input[name^="productname"]:not([name^="productname_id"])').attr('name', 'productname' + rowNumber);
				$(this).find('input[name^="productname_id"]').attr('name', 'productname_id' + rowNumber);
				$(this).find('input[name^="product_no"]').attr('name', 'product_no' + rowNumber);
				$(this).find('span[name^="product_no"]').attr('name', 'product_no' + rowNumber);
				$(this).find('input[name^="productcode"]').attr('name', 'productcode' + rowNumber);
				$(this).find('input[name^="productcategory"]').attr('name', 'productcategory' + rowNumber);
				$(this).find('span[name^="productcategory"]').attr('name', 'productcategory' + rowNumber);
				$(this).find('input[name^="product_quantity"]').attr('name', 'product_quantity' + rowNumber);
				$(this).find('input[name^="product_unit_price"]').attr('name', 'product_unit_price' + rowNumber);
				$(this).find('input[name^="product_amount"]').attr('name', 'product_amount' + rowNumber);
			});
		});

		// Enable sorting for the existing rows
		$("#lineItemTabProducts tbody").sortable({
			handle: ".drag-handle",
			axis: "y",
			cursor: "grabbing",
			containment: "#lineItemTabProducts", // Restrict dragging within the table
			update: function(event, ui) {
				var rowNumber = 0;
				$('tr.lineItemRow').each(function() {
					rowNumber += 1;

					$(this).find('input[name^="productname"]:not([name^="productname_id"])').attr('name', 'productname' + rowNumber);
					$(this).find('input[name^="productname_id"]').attr('name', 'productname_id' + rowNumber);
					$(this).find('input[name^="product_no"]').attr('name', 'product_no' + rowNumber);
					$(this).find('span[name^="product_no"]').attr('name', 'product_no' + rowNumber);
					$(this).find('input[name^="productcode"]').attr('name', 'productcode' + rowNumber);
					$(this).find('input[name^="productcategory"]').attr('name', 'productcategory' + rowNumber);
					$(this).find('span[name^="productcategory"]').attr('name', 'productcategory' + rowNumber);
					$(this).find('input[name^="product_quantity"]').attr('name', 'product_quantity' + rowNumber);
					$(this).find('input[name^="product_unit_price"]').attr('name', 'product_unit_price' + rowNumber);
					$(this).find('input[name^="product_amount"]').attr('name', 'product_amount' + rowNumber);
				});
			}
		});

		$(document).on("click", ".drag-handle img", function(e) {
			e.stopPropagation();
		});
    },

	registerMoneyCalculationEvents: function () {

		$("input[name='item_actual_quantity']").on("change", function() {
			var itemActualQuantity = parseFloat($("input[name='item_actual_quantity']").val());
			if (itemActualQuantity >= 0) {
				if (parseFloat($("input[name='item_amount']").val()) >= 0) {
					var itemUnitPrice = parseFloat($("input[name='item_amount']").val()) / itemActualQuantity;
					$("input[name='item_unit_price']").val(itemUnitPrice);
				}
				else if (parseFloat($("input[name='item_unit_price']").val()) >= 0) {
					var itemAmount = itemActualQuantity * parseFloat($("input[name='item_unit_price']").val());
					$("input[name='item_amount']").val(itemAmount);
				}
			}
		});

		$("input[name='item_amount']").on("change", function() {
			var itemAmount = parseFloat($("input[name='item_amount']").val());
			if (itemAmount >= 0) {
				if (parseFloat($("input[name='item_actual_quantity']").val()) >= 0) {
					var itemUnitPrice = itemAmount / parseFloat($("input[name='item_actual_quantity']").val());
					$("input[name='item_unit_price']").val(itemUnitPrice);
				}
			}
		});

		$("input[name='item_unit_price']").on("change", function() {
			var itemUnitPrice = parseFloat($("input[name='item_unit_price']").val());
			if (itemUnitPrice >= 0) {
				if (parseFloat($("input[name='item_actual_quantity']").val()) >= 0) {
					var itemAmount = parseFloat($("input[name='item_actual_quantity']").val()) * itemUnitPrice;
					$("input[name='item_amount']").val(itemAmount);
				}
			}
		});
	},

	registerDefaultDisableFields: function () {
		$("input[name='invoice_date']").css({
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

		$("input[name='invoice_no']").css({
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

		$("input[name='item_actual_quantity']").css({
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

		$("input[name='item_unit_price']").css({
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

		$("input[name='item_amount']").css({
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

		$("input[name='actual_odometer']").css({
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
		var editViewForm = this.getForm();

		var invoiceCopyDeleteButton = editViewForm.find('input[name="invoice_copy[]"]').closest('.fieldValue').find('.imageDelete');
		invoiceCopyDeleteButton.on('click', function() {
			$('input[name="invoiceCopyIsDeleted"]').val(1);
		});

		var editViewInvoiceCopyInput = editViewForm.find('input[name="invoice_copy[]"]');
		editViewInvoiceCopyInput.on('change', function() {
			$('input[name="invoiceCopyIsDeleted"]').val(0);
			$('div.MultiFile-list').remove();
		});

		$("input[data-fieldname='po_request_date']")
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

		if ($("input[data-fieldname='po_request_date']").val() == '') {
			$("input[data-fieldname='po_request_date']").val($('#currentDate').val());
		}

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

		$("input[type='checkbox'][name='approve'], input[type='checkbox'][name='reject']").on("change", function() {
			if ($(this).attr('name') == 'approve') {
				if ($(this).prop('checked')) {
					$("input[type='checkbox'][name='reject']").prop('checked', false);
					$('select[name="approved_by"]').closest('td').prev('td').text('Approved By');
				}
			}
			else if ($(this).attr('name') == 'reject') {
				if ($(this).prop('checked')) {
					$("input[type='checkbox'][name='approve']").prop('checked', false);
					$('select[name="approved_by"]').closest('td').prev('td').text('Rejected By');
				}
			}

			if ($("input[type='checkbox'][name='approve']").prop('checked') || $("input[type='checkbox'][name='reject']").prop('checked')) {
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

				$('select[name="approved_by"]').closest('td').prev('td').text('Approved By');
			}
		});

		if (!($("input[type='checkbox'][name='approve']").prop('checked') || $("input[type='checkbox'][name='reject']").prop('checked'))) {
			$('select[name="approved_by"] option').prop('selected', false);
			$('select[name="approved_by"]').val(0);
			$('select[name="approved_by"]').prev(".select2-container")
				.find(".select2-choice")
				.find(".select2-chosen")
				.text('Not Yet Approved');

			$('select[name="approved_by"]').closest('td').prev('td').text('Approved By');
		}
	},

	registerBasicEvents: function (container) {
		this._super(container);
		this.registerReferenceSelectionEvent(this.getForm());
		if ($('#viewMode').val() != 'Edit' && $('#isSelfApprove').val() == 0) {
			$("input[name='item_amount']").prop('readonly', false);
		}
		else if (!($('#exceedsEditHours').val())) {
			this.registerDefaultDisableFields();
		}
		this.registerDefaultFieldEvents();
		this.registerMoneyCalculationEvents();

		var self = this;
	}
})