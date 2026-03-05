/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Detail_Js("CashAdvance_Detail_Js", {}, {

	registerAjaxEditSaveEvent: function (contentHolder) {
		var thisInstance = new Vtiger_Detail_Js();
		if (typeof contentHolder === 'undefined') {
			contentHolder = thisInstance.getContentHolder();
		}

		contentHolder.on('click', '.inlineAjaxSave', function (e) {
			e.preventDefault();
			e.stopPropagation();
			var currentTarget = jQuery(e.currentTarget);
			var currentTdElement = thisInstance.getInlineWrapper(currentTarget);
			var detailViewValue = jQuery('.value', currentTdElement);
			var editElement = jQuery('.edit', currentTdElement);
			var actionElement = jQuery('.editAction', currentTdElement);
			var fieldBasicData = jQuery('.fieldBasicData', editElement);
			var fieldName = fieldBasicData.data('name');
			var fieldType = fieldBasicData.data("type");
			var previousValue = jQuery.trim(fieldBasicData.data('displayvalue'));

			var fieldElement = jQuery('[name="' + fieldName + '"]', editElement);
			var ajaxEditNewValue = fieldElement.val();

			if (fieldType === 'multiowner') {
				fieldElement = jQuery('[name="' + fieldName + '[]"]');
				ajaxEditNewValue = fieldElement.map(function () {
					return $(this).val();
				}).get().join(' |##| ');
			}

			// ajaxEditNewValue should be taken based on field Type
			if (fieldElement.is('input:checkbox')) {
				if (fieldElement.is(':checked')) {
					ajaxEditNewValue = '1';
				} else {
					ajaxEditNewValue = '0';
				}
				fieldElement = fieldElement.filter('[type="checkbox"]');
			} else if (fieldType == 'reference') {
				ajaxEditNewValue = fieldElement.data('value');
			}

			// prev Value should be taken based on field Type
			var customHandlingFields = ['owner', 'ownergroup', 'picklist', 'multipicklist', 'reference', 'boolean'];
			if (jQuery.inArray(fieldType, customHandlingFields) !== -1) {
				previousValue = fieldBasicData.data('value');
			}

			// Field Specific custom Handling
			if (fieldType === 'multipicklist') {
				var multiPicklistFieldName = fieldName.split('[]');
				fieldName = multiPicklistFieldName[0];
			}

			var fieldValue = ajaxEditNewValue;

			//Before saving ajax edit values we need to check if the value is changed then only we have to save
			if (previousValue == ajaxEditNewValue) {
				detailViewValue.css('display', 'inline-block');
				editElement.addClass('hide');
				editElement.removeClass('ajaxEdited');
				jQuery('.editAction').removeClass('hide');
				actionElement.show();
			} else {
				var fieldNameValueMap = {};
				fieldNameValueMap['value'] = fieldValue;
				fieldNameValueMap['field'] = fieldName;
				var form = currentTarget.closest('form');
				var params = {
					'ignore': 'span.hide .inputElement,input[type="hidden"]',
					submitHandler: function (form) {
						var preAjaxSaveEvent = jQuery.Event(Vtiger_Detail_Js.PreAjaxSaveEvent);
						app.event.trigger(preAjaxSaveEvent, { form: jQuery(form), triggeredFieldInfo: fieldNameValueMap });
						if (preAjaxSaveEvent.isDefaultPrevented()) {
							return false;
						}

						jQuery(currentTdElement).find('.input-group-addon').addClass('disabled');
						app.helper.showProgress();
						thisInstance.saveFieldValues(fieldNameValueMap).then(function (err, response) {
							app.helper.hideProgress();
							if (err !== null) {
								app.event.trigger('post.save.failed', err);
								jQuery(currentTdElement).find('.input-group-addon').removeClass('disabled');
								return true;
							}
							jQuery('.vt-notification').remove();
							var postSaveRecordDetails = response;
							if (fieldBasicData.data('type') == 'picklist' && app.getModuleName() != 'Users') {
								var color = postSaveRecordDetails[fieldName].colormap[postSaveRecordDetails[fieldName].value];
								if (color) {
									var contrast = app.helper.getColorContrast(color);
									var textColor = (contrast === 'dark') ? 'white' : 'black';
									var picklistHtml = '<span class="picklist-color" style="background-color: ' + color + '; color: ' + textColor + ';">' +
										postSaveRecordDetails[fieldName].display_value +
										'</span>';
								} else {
									var picklistHtml = '<span class="picklist-color">' +
										postSaveRecordDetails[fieldName].display_value +
										'</span>';
								}
								detailViewValue.html(picklistHtml);
							} else if (fieldBasicData.data('type') == 'multipicklist' && app.getModuleName() != 'Users') {
								var picklistHtml = '';
								var rawPicklistValues = postSaveRecordDetails[fieldName].value;
								rawPicklistValues = rawPicklistValues.split('|##|');
								var picklistValues = postSaveRecordDetails[fieldName].display_value;
								picklistValues = picklistValues.split(',');
								for (var i = 0; i < rawPicklistValues.length; i++) {
									var color = postSaveRecordDetails[fieldName].colormap[rawPicklistValues[i].trim()];
									if (color) {
										var contrast = app.helper.getColorContrast(color);
										var textColor = (contrast === 'dark') ? 'white' : 'black';
										picklistHtml = picklistHtml +
											'<span class="picklist-color" style="background-color: ' + color + '; color: ' + textColor + ';">' +
											picklistValues[i] +
											'</span>';
									} else {
										picklistHtml = picklistHtml +
											'<span class="picklist-color">' +
											picklistValues[i] +
											'</span>';
									}
									if (picklistValues[i + 1] !== undefined)
										picklistHtml += ' , ';
								}
								detailViewValue.html(picklistHtml);
							} else if (fieldBasicData.data('type') == 'currency' && app.getModuleName() != 'Users') {
								detailViewValue.find('.currencyValue').html(postSaveRecordDetails[fieldName].display_value);
								contentHolder.closest('.detailViewContainer').find('.detailview-header-block').find('.' + fieldName).html(postSaveRecordDetails[fieldName].display_value);
							} else {
								detailViewValue.html(postSaveRecordDetails[fieldName].display_value);
								//update namefields displayvalue in header
								if (contentHolder.hasClass('overlayDetail')) {
									contentHolder.find('.overlayDetailHeader').find('.' + fieldName)
										.html(postSaveRecordDetails[fieldName].display_value);
								} else {
									contentHolder.closest('.detailViewContainer').find('.detailview-header-block')
										.find('.' + fieldName).html(postSaveRecordDetails[fieldName].display_value);
								}
							}
							//fieldBasicData.data('displayvalue',postSaveRecordDetails[fieldName].display_value);
							//fieldBasicData.data('value',postSaveRecordDetails[fieldName].value);

							$('input[data-name="' + fieldName + '"]').data('value', postSaveRecordDetails[fieldName].value);
							$('input[data-name="' + fieldName + '"]').data('displayvalue', postSaveRecordDetails[fieldName].display_value);

							if (fieldName == 'employee_name') {
								$('#CashAdvance_detailView_fieldValue_employee_role').find('.value').html(postSaveRecordDetails['employee_role'].display_value);
							}
							else if (fieldName == 'requestor_approve' || fieldName == 'supervisor_approve' || fieldName == 'manager_approve') {
								if (fieldName == 'requestor_approve') {
									$('#CashAdvance_detailView_fieldValue_requestor_approve').find('.value').text(postSaveRecordDetails['requestor_approve'].display_value);
									$('#CashAdvance_detailView_fieldValue_requestor_name').find('.value').html(postSaveRecordDetails['requestor_name'].display_value);
									$('#CashAdvance_detailView_fieldValue_requestor_role').find('.value').html(postSaveRecordDetails['requestor_role'].display_value);
									$('#CashAdvance_detailView_fieldValue_requestor_approved_date').find('.value').html(postSaveRecordDetails['requestor_approved_date'].display_value);

									if (postSaveRecordDetails['requestor_approve'].value == '1') {
										$('#CashAdvance_detailView_fieldValue_supervisor_approve').find('span.action').removeClass('hide');
										$('#CashAdvance_detailView_fieldValue_manager_approve').find('span.action').addClass('hide');
									}
									else {
										$('#CashAdvance_detailView_fieldValue_supervisor_approve').find('span.action').addClass('hide');
										$('#CashAdvance_detailView_fieldValue_manager_approve').find('span.action').addClass('hide');
									}
								}
								else if (fieldName == 'supervisor_approve') {
									$('#CashAdvance_detailView_fieldValue_supervisor_approve').find('.value').text(postSaveRecordDetails['supervisor_approve'].display_value);
									$('#CashAdvance_detailView_fieldValue_supervisor_name').find('.value').html(postSaveRecordDetails['supervisor_name'].display_value);
									$('#CashAdvance_detailView_fieldValue_supervisor_role').find('.value').html(postSaveRecordDetails['supervisor_role'].display_value);
									$('#CashAdvance_detailView_fieldValue_supervisor_approved_date').find('.value').html(postSaveRecordDetails['supervisor_approved_date'].display_value);

									if (postSaveRecordDetails['supervisor_approve'].value == '1') {
										$('#CashAdvance_detailView_fieldValue_requestor_approve').find('span.action').addClass('hide');
										$('#CashAdvance_detailView_fieldValue_manager_approve').find('span.action').removeClass('hide');
									}
									else {
										$('#CashAdvance_detailView_fieldValue_requestor_approve').find('span.action').removeClass('hide');
										$('#CashAdvance_detailView_fieldValue_manager_approve').find('span.action').addClass('hide');
									}
								}
								else if (fieldName == 'manager_approve') {
									$('#CashAdvance_detailView_fieldValue_manager_approve').find('.value').text(postSaveRecordDetails['manager_approve'].display_value);
									$('#CashAdvance_detailView_fieldValue_manager_name').find('.value').html(postSaveRecordDetails['manager_name'].display_value);
									$('#CashAdvance_detailView_fieldValue_manager_role').find('.value').html(postSaveRecordDetails['manager_role'].display_value);
									$('#CashAdvance_detailView_fieldValue_manager_approved_date').find('.value').html(postSaveRecordDetails['manager_approved_date'].display_value);

									if (postSaveRecordDetails['manager_approve'].value == '1') {
										$('#CashAdvance_detailView_fieldValue_requestor_approve').find('span.action').addClass('hide');
										$('#CashAdvance_detailView_fieldValue_supervisor_approve').find('span.action').addClass('hide');
									}
									else {
										$('#CashAdvance_detailView_fieldValue_requestor_approve').find('span.action').addClass('hide');
										$('#CashAdvance_detailView_fieldValue_supervisor_approve').find('span.action').removeClass('hide');
									}
								}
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
							if (thisInstance.targetPicklistChange) {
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
				validateAndSubmitForm(form, params);
			}
		});
	},

	registerDefaultDisableFields: function () {
		if ($('#CashAdvance_detailView_fieldValue_manager_approve').find('.fieldBasicData').data('value') == '1') {
			$('#CashAdvance_detailView_fieldValue_requestor_approve').find('span.action').addClass('hide');
			$('#CashAdvance_detailView_fieldValue_supervisor_approve').find('span.action').addClass('hide');
			$('#CashAdvance_detailView_fieldValue_manager_approve').find('span.action').removeClass('hide');
		}
		else if ($('#CashAdvance_detailView_fieldValue_supervisor_approve').find('.fieldBasicData').data('value') == '1') {
			$('#CashAdvance_detailView_fieldValue_requestor_approve').find('span.action').addClass('hide');
			$('#CashAdvance_detailView_fieldValue_supervisor_approve').find('span.action').removeClass('hide');
			$('#CashAdvance_detailView_fieldValue_manager_approve').find('span.action').removeClass('hide');
		}
		else if ($('#CashAdvance_detailView_fieldValue_requestor_approve').find('.fieldBasicData').data('value') == '1') {
			$('#CashAdvance_detailView_fieldValue_requestor_approve').find('span.action').removeClass('hide');
			$('#CashAdvance_detailView_fieldValue_supervisor_approve').find('span.action').removeClass('hide');
			$('#CashAdvance_detailView_fieldValue_manager_approve').find('span.action').addClass('hide');
		}
		else {
			$('#CashAdvance_detailView_fieldValue_requestor_approve').find('span.action').removeClass('hide');
			$('#CashAdvance_detailView_fieldValue_supervisor_approve').find('span.action').addClass('hide');
			$('#CashAdvance_detailView_fieldValue_manager_approve').find('span.action').addClass('hide');
		}
	},

	loadSelectedTabContents: function(tabElement, urlAttributes){
		var self = this;
		var detailViewContainer = this.getDetailViewContainer();
		var url = tabElement.data('url');
		self.loadContents(url,urlAttributes).then(function(data){
			self.deSelectAllrelatedTabs();
			self.markRelatedTabAsSelected(tabElement);
			var container = jQuery('.relatedContainer');
			app.event.trigger("post.relatedListLoad.click",container.find(".searchRow"));
			// Added this to register pagination events in related list
			var relatedModuleInstance = self.getRelatedController();
			//Summary tab is clicked
			if(tabElement.data('linkKey') == self.detailViewSummaryTabLabel) {
				self.registerSummaryViewContainerEvents(detailViewContainer);
				self.registerEventForPicklistDependencySetup(self.getForm());
			}

			//Detail tab is clicked
			if(tabElement.data('linkKey') == self.detailViewDetailTabLabel) {
				self.registerEventForPicklistDependencySetup(self.getForm());
			}

			// Registering engagement events if clicked tab is History
			if(tabElement.data('labelKey') == self.detailViewHistoryTabLabel){
				var engagementsContainer = jQuery(".engagementsContainer");
				if(engagementsContainer.length > 0){
					app.event.trigger("post.engagements.load");
				}
			}

			self.registerDefaultDisableFields();

			relatedModuleInstance.initializePaginationEvents();
			//prevent detail view ajax form submissions
			jQuery('form#detailView').on('submit', function(e) {
				e.preventDefault();
			});
		});
	},

	registerEvents: function () {
		this._super();
		this.registerDefaultDisableFields();
		this.registerAjaxEditSaveEvent();
	}
});