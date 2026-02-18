/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger.Class("Settings_Vtiger_CompanyDetails_Js",{},{
    
    init : function() {
       this.addComponents();
    },
   
    addComponents : function (){
      this.addModuleSpecificComponent('Index', app.module, app.getParentModuleName());
    },
    
	registerUpdateDetailsClickEvent : function() {

		var isSystemLogo = $('#editIsSystemLogo').is(':checked') ? 1 : 0;
		$('#updateCompanyDetailsForm').find('input[name="is_system_logo"]').val(isSystemLogo);

		$('#editIsSystemLogo').on('change', function() {
			isSystemLogo = $('#editIsSystemLogo').is(':checked') ? 1 : 0;
			$('#updateCompanyDetailsForm').find('input[name="is_system_logo"]').val(isSystemLogo);
		});

		jQuery('#updateCompanyDetails').on('click',function(e){
			jQuery('#CompanyDetailsContainer').addClass('hide');
			jQuery('#updateCompanyDetailsForm').removeClass('hide');
            jQuery('#updateCompanyDetails').addClass('hide');
			jQuery('#createCompanyDetails').addClass('hide');
			jQuery('#selectedCompany').addClass('hide');
		});
	},
	
	registerSaveCompanyDetailsEvent : function() {
		var thisInstance = this;
		$('input[name="companyid"]').val($('#selectedCompany').val());

		var isSystemLogo = 0;
		isSystemLogo = $('#editIsSystemLogo').is(':checked') ? 1 : 0;
		$('#updateCompanyDetailsForm').find('input[name="is_system_logo"]').val(isSystemLogo);
		isSystemLogo = $('#createIsSystemLogo').is(':checked') ? 1 : 0;
		$('#createCompanyDetailsForm').find('input[name="is_system_logo"]').val(isSystemLogo);
		
		var form = jQuery('#updateCompanyDetailsForm');
		var params = {
			submitHandler : function(form) {
				var form = jQuery(form);
				var result = thisInstance.checkValidation();
				if(result === false){
					return result;
				}else {
					return true;
				}
			}
		};
		form.vtValidate(params);

		var createForm = jQuery('#createCompanyDetailsForm');
		var createParams = {
			submitHandler : function(createForm) {
				var createForm = jQuery(createForm);
				var result = thisInstance.checkValidation();
				if(result === false){
					return result;
				}else {
					return true;
				}
			}
		};
		createForm.vtValidate(createParams);
	},
	
	registerCancelClickEvent : function () {
		jQuery('.cancelLink').on('click',function() {
			jQuery('#CompanyDetailsContainer').removeClass('hide');
			jQuery('#updateCompanyDetailsForm').addClass('hide');
			jQuery('#createCompanyDetailsForm').addClass('hide');
            jQuery('#updateCompanyDetails').removeClass('hide');
			jQuery('#createCompanyDetails').removeClass('hide');
			jQuery('#selectedCompany').removeClass('hide');
		});
	},
	
	checkValidation : function() {
		var imageObj = jQuery('#logoFile');
		var imageName = imageObj.val();
		if(imageName != '') {
			var image_arr = new Array();
			image_arr = imageName.split(".");
			var image_arr_last_index = image_arr.length - 1;
			if(image_arr_last_index < 0) {
				app.helper.showErrorNotification({'message' : app.vtranslate('LBL_WRONG_IMAGE_TYPE')});
				imageObj.val('');
				return false;
			}
			var image_extensions = JSON.parse(jQuery('#supportedImageFormats').val());
			var image_ext = image_arr[image_arr_last_index].toLowerCase();
			if(image_extensions.indexOf(image_ext) != '-1') {
				var size = imageObj[0].files[0].size;
				if (size < 1024000) {
					return true;
				} else {
					app.helper.showErrorNotification({'message' : app.vtranslate('LBL_MAXIMUM_SIZE_EXCEEDS')});
					return false;
				}
			} else {
				app.helper.showErrorNotification({'message' : app.vtranslate('LBL_WRONG_IMAGE_TYPE')});
				imageObj.val('');
				return false;
			}
	
		}
	},
    
    registerCompanyLogoDimensionsValidation : function() {
        //150*40 logo with padding would be nice
        var allowedDimensions = {
            'width' : 150,
            'height' : 40
        };
        var updateCompanyDetailsForm = jQuery('form#updateCompanyDetailsForm');
        var logoFile = updateCompanyDetailsForm.find('#logoFile');
        logoFile.on('change', function() {
            //http://stackoverflow.com/a/13572209
            var _URL = window.URL || window.webkitURL;
            var image, file = this.files[0];
            if(file && typeof Image === 'function') {
                image = new Image();
                image.onload = function() {
                    var width = this.width;
                    var height = this.height;
                    if(width > allowedDimensions.width || height > allowedDimensions.height ) {
                        app.helper.showErrorNotification({
                            'message' : app.vtranslate('JS_LOGO_IMAGE_DIMENSIONS_WRONG')
                        });
                        logoFile.val(null); //this will empty file input
                    }
                };
                image.src = _URL.createObjectURL(file);
            }
        });

		var createCompanyDetailsForm = jQuery('form#createCompanyDetailsForm');
        var logoFileCreate = createCompanyDetailsForm.find('#logoFile');
        logoFileCreate.on('change', function() {
            //http://stackoverflow.com/a/13572209
            var _URL = window.URL || window.webkitURL;
            var image, file = this.files[0];
            if(file && typeof Image === 'function') {
                image = new Image();
                image.onload = function() {
                    var width = this.width;
                    var height = this.height;
                    if(width > allowedDimensions.width || height > allowedDimensions.height ) {
                        app.helper.showErrorNotification({
                            'message' : app.vtranslate('JS_LOGO_IMAGE_DIMENSIONS_WRONG')
                        });
                        logoFileCreate.val(null); //this will empty file input
                    }
                };
                image.src = _URL.createObjectURL(file);
            }
        });
    },

	registerCompanyChangeEvent : function() {
		var self = this;
		var block = 8;
		var fieldid = 14;
		var companyid = 1;

		jQuery('#selectedCompany').on('change',function(e){
			companyid = $(this).val();
			var url = 'index.php?module=Vtiger&parent=Settings&action=GetSelectedCompanyDetails&block=' + block + '&fieldid=' + fieldid + '&companyid=' + companyid;
			app.request.post({url:url}).then(
				function (err, data) {
					jQuery('#SelectedCompanyContainer').replaceWith(data);
					vtUtils.showSelect2ElementView(jQuery('#SelectedCompanyContainer').find('select.select2'));
					self.registerEvents();
				}
			);
		})
    },

	registerCreateDetailsClickEvent : function() {

		var isSystemLogo = $('#createIsSystemLogo').is(':checked') ? 1 : 0;
		$('#createCompanyDetailsForm').find('input[name="is_system_logo"]').val(isSystemLogo);

		$('#createIsSystemLogo').on('change', function() {
			isSystemLogo = $('#createIsSystemLogo').is(':checked') ? 1 : 0;
			$('#createCompanyDetailsForm').find('input[name="is_system_logo"]').val(isSystemLogo);
		});

		jQuery('#createCompanyDetails').on('click',function(e){
			jQuery('#CompanyDetailsContainer').addClass('hide');
			jQuery('#createCompanyDetailsForm').removeClass('hide');
            jQuery('#createCompanyDetails').addClass('hide');
			jQuery('#updateCompanyDetails').addClass('hide');
			jQuery('#selectedCompany').addClass('hide');
		});
	},

	registerDeleteCompany : function() {
		var aDeferred = jQuery.Deferred();

		var isSystemLogo = $('#editIsSystemLogo').is(':checked') ? 1 : 0;
		$('#updateCompanyDetailsForm').find('input[name="is_system_logo"]').val(isSystemLogo);

		jQuery('#DeleteCompany').on('click',function(e) {
			var companyid = $('#selectedCompany').val();

			isSystemLogo = $('#editIsSystemLogo').is(':checked') ? 1 : 0;
			$('#updateCompanyDetailsForm').find('input[name="is_system_logo"]').val(isSystemLogo);

			if(parseInt(companyid) == 1) {
				app.helper.showErrorNotification({
					'message' : 'Can\'t Delete the First Company'
				});
				return false;
			}
			else if (parseInt($('#updateCompanyDetailsForm').find('input[name="is_system_logo"]').val()) == 1) {
				app.helper.showErrorNotification({
					'message' : 'This Company is being Used as the System Logo'
				});
				return false;
			}
			else {
				e.preventDefault();
				var message = "Are you sure you want to Delete this Company?";
				app.helper.showConfirmationBox({ 'message': message }).then(
					function () {
						// User clicked "Yes"
						var url = 'index.php?module=Vtiger&parent=Settings&action=DeleteCompany&companyid=' + companyid;
						app.request.post({ url: url }).then(
							function (data) {
								// Handle success
								aDeferred.resolve(data);  // Resolve deferred
								window.location.reload();
								return aDeferred.promise();
							},
							function (error) {
								// Handle failure
								aDeferred.reject(error);  // Reject deferred
								return aDeferred.promise();
							}
						);
					},
				);			
				
			}
		});
	},
	
	registerEvents: function() {
		this.registerUpdateDetailsClickEvent();
		this.registerSaveCompanyDetailsEvent();
		this.registerCancelClickEvent();
		this.registerCompanyLogoDimensionsValidation();
		this.registerCompanyChangeEvent();
		this.registerCreateDetailsClickEvent();
		this.registerDeleteCompany();
	}

});
