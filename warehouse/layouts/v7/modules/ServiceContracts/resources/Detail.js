/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Detail_Js("ServiceContracts_Detail_Js", {}, {

    registerModalEvents : function() {
        var self = this;
        
        // Event listener to generate QR code when the link is clicked
        $('#FleetPORequest_detailView_moreAction_LBL_GENERATE_QR_CODE').on('click', function (event) {
            event.preventDefault(); // Prevent default link behavior

            var recordId = $('input[name="record_id"]').val(); // Set dynamically if necessary
            var moduleName = 'FleetPORequest';

            // Fetch QR code from the server via AJAX
            $.ajax({
                url: `index.php?module=${moduleName}&action=GenerateQRCode&record=${recordId}`,
                method: 'GET',
                dataType: 'json', // Expect JSON response
                success: function (response) {
                    // Check if QR code data is received
                    if (response['result']) {
                        var result = response['result'];
                        // Set the QR code image source to the base64 data
                        $('#qrCodeImage').attr('src', result['QRCodeImage']);
                        // Set display to flex and then fade in
                        $('#qrModal').css('display', 'flex');

                        $('#Item').text('Item: ' + result['Item']);
                        $('#PONo').text('PO No: ' + result['PONo']);
                        $('#PODate').text('Request Date: ' + result['PODate']);
                        $('#PlateNo').text('Plate/Serial No: ' + result['PlateNo']);
                        $('#FuelStation').text('Fuel Station: ' + result['FuelStation']);
                        $('#Quantity').text('Quantity: ' + result['Quantity']);
                        $('#Description').text('Description: ' + result['Description']);
                        $('#RequestedBy').text('Requested By: ' + result['RequestedBy']);
                        $('#ApprovedBy').text('Approved By: ' + result['ApprovedBy']);
                    }
                },
                error: function () {
                    console.error('Error loading QR code.');
                }
            });
        });

        // Close QR Code Modal
        $('#closeModal').on('click', function () {
            $('#qrModal').fadeOut(); // Hide the modal
        });

        // Event listener to generate QR code when the link is clicked
        $('#FleetPORequest_detailView_moreAction_LBL_SUBMIT_ACTUAL_FUELED').on('click', function (event) {
            event.preventDefault(); // Prevent default link behavior

            var recordId = $('input[name="record_id"]').val(); // Set dynamically if necessary
            var moduleName = 'FleetPORequest';

            // Fetch QR code from the server via AJAX
            $.ajax({
                url: `index.php?module=${moduleName}&action=SubmitActualFueled&record=${recordId}`,
                method: 'GET',
                dataType: 'json', // Expect JSON response
                success: function (response) {
                    // Check if QR code data is received
                    if (response['result']) {
                        var result = response['result'];
                        $('#actualFuelModal').css('display', 'flex');
                        var params = {
                            submitHandler: function (form) {
                                var requestedQuantity = parseFloat($('input[name="modal_item_requested_quantity"]').val());
                                var actualQuantity = parseFloat($('input[name="modal_item_actual_quantity"]').val());
                                if (actualQuantity > requestedQuantity) {
                                    app.helper.showErrorNotification({"message": "Actual Quantity Fueled Can't be Greater than the Requested Quantity"});
                                    return false;
                                }
                                var price = $('input[name="modal_price"]').val();
                                if (!(/^\d+(\.\d{1,2})?$/.test(price))) {
                                    app.helper.showErrorNotification({"message": "Price Can't be Greater than 2 Decimal Places since it is a Currency"});
                                    return false;
                                }
                                return true;
                            }
                        };
                        $('#actualFuelForm').vtValidate(params);

                        $('input[name="modal_item_name"]').val(result['ItemName']);
                        $('input[name="modal_invoice_date"]').val(result['InvoiceDate']);
                        $('input[name="modal_invoice_no"]').val(result['InvoiceNo']);
                        $('input[name="modal_item_requested_quantity"]').val(result['RequestedQuantity']);
                        $('input[name="modal_item_actual_quantity"]').val(result['ActualQuantity']);
                        $('input[name="modal_unit_type"]').val(result['UnitType']);
                        $('input[name="modal_price"]').val(result['Price']);
                        $('input[name="modal_amount"]').val(result['Amount']);
                        $('input[name="modal_actual_odometer"]').val(result['ActualOdometer']);

                        $('input[name="modal_item_actual_quantity"], input[name="modal_price"]').on('change', function() {
                            var actualQuantity = parseFloat($('input[name="modal_item_actual_quantity"]').val());
                            var price = parseFloat($('input[name="modal_price"]').val());
                            var amount = Math.ceil(actualQuantity * price * 100) / 100;
                            amount = amount.toFixed(2);
                            $('input[name="modal_amount"]').val(amount);
                        });
                    }
                },
                error: function () {
                    console.error('Error loading QR code.');
                }
            });
        });

        // Close QR Code Modal
        $('#actualFuelCloseModal').on('click', function () {
            $('#actualFuelModal').fadeOut(); // Hide the modal
        });
    },

    /**
	 * Ajax Edit Save Event
	 * @param {type} currentTdElement
	 * @returns {undefined}
	 */
	registerAjaxEditSaveEvent : function(contentHolder){
		var thisInstance = new Vtiger_Detail_Js();
		if(typeof contentHolder === 'undefined') {
			contentHolder = thisInstance.getContentHolder();
		}

		contentHolder.on('click','.inlineAjaxSave',function(e){
			e.preventDefault();
			e.stopPropagation();
			var currentTarget = jQuery(e.currentTarget);
			var currentTdElement = thisInstance.getInlineWrapper(currentTarget); 
			var detailViewValue = jQuery('.value',currentTdElement);
			var editElement = jQuery('.edit',currentTdElement);
			var actionElement = jQuery('.editAction', currentTdElement);
			var fieldBasicData = jQuery('.fieldBasicData', editElement);
			var fieldName = fieldBasicData.data('name');
			var fieldType = fieldBasicData.data("type");
			var previousValue = jQuery.trim(fieldBasicData.data('displayvalue'));

			var fieldElement = jQuery('[name="'+ fieldName +'"]', editElement);
			var ajaxEditNewValue = fieldElement.val();

			if(fieldType === 'multiowner'){
				fieldElement = jQuery('[name="' + fieldName + '[]"]');
				ajaxEditNewValue = fieldElement.map(function() {
					return $(this).val();
				}).get().join(' |##| ');
			}

			 // ajaxEditNewValue should be taken based on field Type
			if(fieldElement.is('input:checkbox')) {
				if(fieldElement.is(':checked')) {
					ajaxEditNewValue = '1';
				} else {
					ajaxEditNewValue = '0';
				}
				fieldElement = fieldElement.filter('[type="checkbox"]');
			} else if(fieldType == 'reference'){
				ajaxEditNewValue = fieldElement.data('value');
			}

			// prev Value should be taken based on field Type
			var customHandlingFields = ['owner','ownergroup','picklist','multipicklist','reference','boolean']; 
			if(jQuery.inArray(fieldType, customHandlingFields) !== -1){
				previousValue = fieldBasicData.data('value');
			}

			// Field Specific custom Handling
			if(fieldType === 'multipicklist'){
				var multiPicklistFieldName = fieldName.split('[]');
				fieldName = multiPicklistFieldName[0];
			} 

			var fieldValue = ajaxEditNewValue;

			//Before saving ajax edit values we need to check if the value is changed then only we have to save
			if(previousValue == ajaxEditNewValue) {
				detailViewValue.css('display', 'inline-block');
				editElement.addClass('hide');
				editElement.removeClass('ajaxEdited');
				jQuery('.editAction').removeClass('hide');
				actionElement.show();
			}else{
				var fieldNameValueMap = {};
				fieldNameValueMap['value'] = fieldValue;
				fieldNameValueMap['field'] = fieldName;
				var form = currentTarget.closest('form');
				var params = {
					'ignore' : 'span.hide .inputElement,input[type="hidden"]',
					submitHandler : function(form){
						var preAjaxSaveEvent = jQuery.Event(Vtiger_Detail_Js.PreAjaxSaveEvent);
						app.event.trigger(preAjaxSaveEvent,{form:jQuery(form),triggeredFieldInfo:fieldNameValueMap});
						if(preAjaxSaveEvent.isDefaultPrevented()) {
							return false;
						}

						jQuery(currentTdElement).find('.input-group-addon').addClass('disabled');
						app.helper.showProgress();
						thisInstance.saveFieldValues(fieldNameValueMap).then(function(err, response) {
							app.helper.hideProgress();
							if (err !== null) {
								app.event.trigger('post.save.failed', err);
								jQuery(currentTdElement).find('.input-group-addon').removeClass('disabled');
								return true;
							}
							jQuery('.vt-notification').remove();
							var postSaveRecordDetails = response;
							if(fieldBasicData.data('type') == 'picklist' && app.getModuleName() != 'Users') {
								var color = postSaveRecordDetails[fieldName].colormap[postSaveRecordDetails[fieldName].value];
								if(color) {
									var contrast = app.helper.getColorContrast(color);
									var textColor = (contrast === 'dark') ? 'white' : 'black';
									var picklistHtml = '<span class="picklist-color" style="background-color: ' + color + '; color: '+ textColor + ';">' +
															postSaveRecordDetails[fieldName].display_value + 
														'</span>';
								} else {
									var picklistHtml = '<span class="picklist-color">' +
															postSaveRecordDetails[fieldName].display_value + 
														'</span>';
								}
								detailViewValue.html(picklistHtml);
							} else if(fieldBasicData.data('type') == 'multipicklist' && app.getModuleName() != 'Users') {
								var picklistHtml = '';
								var rawPicklistValues = postSaveRecordDetails[fieldName].value;
								rawPicklistValues = rawPicklistValues.split('|##|');
								var picklistValues = postSaveRecordDetails[fieldName].display_value;
									picklistValues = picklistValues.split(',');
								for(var i=0; i< rawPicklistValues.length; i++) {
									var color = postSaveRecordDetails[fieldName].colormap[rawPicklistValues[i].trim()];
									if(color) {
										var contrast = app.helper.getColorContrast(color);
										var textColor = (contrast === 'dark') ? 'white' : 'black';
										picklistHtml = picklistHtml +
														'<span class="picklist-color" style="background-color: ' + color + '; color: '+ textColor + ';">' +
															 picklistValues[i] + 
														'</span>';
									} else {
										picklistHtml = picklistHtml +
														'<span class="picklist-color">' + 
															 picklistValues[i] + 
														'</span>';
									}
									if(picklistValues[i+1]!==undefined)
										picklistHtml+=' , ';
								}
								detailViewValue.html(picklistHtml);
							} else if(fieldBasicData.data('type') == 'currency' && app.getModuleName() != 'Users') {
								detailViewValue.find('.currencyValue').html(postSaveRecordDetails[fieldName].display_value);
								contentHolder.closest('.detailViewContainer').find('.detailview-header-block').find('.'+fieldName).html(postSaveRecordDetails[fieldName].display_value);
							}else {
								detailViewValue.html(postSaveRecordDetails[fieldName].display_value);
								//update namefields displayvalue in header
								if(contentHolder.hasClass('overlayDetail')) {
									contentHolder.find('.overlayDetailHeader').find('.'+fieldName)
									.html(postSaveRecordDetails[fieldName].display_value);
								} else {
									contentHolder.closest('.detailViewContainer').find('.detailview-header-block')
									.find('.'+fieldName).html(postSaveRecordDetails[fieldName].display_value);
							}
							}
							//fieldBasicData.data('displayvalue',postSaveRecordDetails[fieldName].display_value);
							//fieldBasicData.data('value',postSaveRecordDetails[fieldName].value);
							$('input[data-name="' + fieldName + '"]').data('value', postSaveRecordDetails[fieldName].value);
							$('input[data-name="' + fieldName + '"]').data('displayvalue', postSaveRecordDetails[fieldName].display_value);

							if (fieldName == 'noted' || fieldName == 'acknowledge' || fieldName == 'approve') {
								var fieldNameBy = '';
								var fieldNameByDate = '';
								if (fieldName == 'noted') {
									fieldNameBy = fieldName + '_by';
									fieldNameByDate = fieldName + '_by_date';
								}
								else {
									fieldNameBy = fieldName + 'd_by';
									fieldNameByDate = fieldName + 'd_by_date';
								}

								$('#ServiceContracts_detailView_fieldValue_' + fieldNameBy).find('span.value').html(postSaveRecordDetails[fieldNameBy].display_value);
								$('#ServiceContracts_detailView_fieldValue_' + fieldNameByDate).find('span.value').html(postSaveRecordDetails[fieldNameByDate].display_value);
							}
							else if (fieldName == 'sc_related_to') {
								$('#ServiceContracts_detailView_fieldValue_service_provider_address').find('span.value').html(postSaveRecordDetails['service_provider_address'].display_value);
							}

							jQuery(currentTdElement).find('.input-group-addon').removeClass("disabled");
							detailViewValue.css('display', 'inline-block');
							editElement.addClass('hide');
							editElement.removeClass('ajaxEdited');
							jQuery('.editAction').removeClass('hide');
							actionElement.show();
							var postAjaxSaveEvent = jQuery.Event(Vtiger_Detail_Js.PostAjaxSaveEvent);
							app.event.trigger(postAjaxSaveEvent, fieldBasicData, postSaveRecordDetails, contentHolder);
							//After saving source field value, If Target field value need to change by user, show the edit view of target field.
							if(thisInstance.targetPicklistChange) {
								var sourcePicklistname = thisInstance.sourcePicklistname;
								thisInstance.targetPicklist.find('.editAction').trigger('click');
								thisInstance.targetPicklistChange = false;
								thisInstance.targetPicklist = false;
								thisInstance.handlePickListDependencyMap(sourcePicklistname);
								thisInstance.sourcePicklistname = false;
							}
						});
					}
				};
				validateAndSubmitForm(form,params);
			}
		});
	},

	registerDefaultFieldEvents : function() {
		if ($('input[data-name="reject"]').data('value') == '1') {
			$('#FleetPORequest_detailView_fieldLabel_approved_by').find('span').text('Rejected By');
		}
	},

    registerEvents : function() {
        this._super();
		this.registerAjaxEditSaveEvent();
    }
});