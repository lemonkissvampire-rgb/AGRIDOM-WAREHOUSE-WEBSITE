/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Detail_Js("FleetManagement_Detail_Js", {}, {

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

            relatedModuleInstance.initializePaginationEvents();
            //prevent detail view ajax form submissions
            jQuery('form#detailView').on('submit', function(e) {
                e.preventDefault();
            });

            self.registerShowDriverDetailsEvents();
        });
    },

    registerShowDriverDetailsEvents : function() {
        // First, attach the change event handler
        $('input[data-name="driverid"]').on('change', function() {
            var driverid = $(this).attr('data-value');
            var dataUrl = "index.php?module=FleetManagement&action=getDriverDetails&driverNameId=" + driverid;
            
            app.request.get({ 'url': dataUrl }).then(
                function (error, data) {
                    if (error == null) {
                        if (data['driverImageUrl'] == '') {
                            $('#driverPicture').css('display', 'none');
                            $('#noDriverPicture').css('display', 'block');
                        } 
                        else {
                            $('#noDriverPicture').css('display', 'none');
                            $('#driverPicture').css('display', 'block');
                            $('#driverPicture').attr('src', data['driverImageUrl']);
                        }
                        $('#driverName').text(data['driverName']);
                        $('#driverRole').text(data['driverRole']);
                        $('#driverRPASNo').text(data['driverRPASNo']);
                        $('#driverRPASNoExpDate').text(data['driverRPASNoExpDate']);
                        $('#driverLicenseNo').text(data['driverLicenseNo']);
                        $('#driverLicenseNoExpDate').text(data['driverLicenseNoExpDate']);
                    }
                },
                function (error, err) {

                }
            );
        });
        // Trigger the change event (if you need it to be triggered initially)
        $('input[data-name="driverid"]').trigger('change');
    },

    registerBasicFieldsEvents : function() {
        // Toggle button click event
        $('#toggleButton').on('click', function() {
            const $slidePanel = $('#slidePanel');
            if ($slidePanel.css('right') === '0px') {
                // Slide out to hide
                $slidePanel.css('right', '-240px');
            } else {
                // Slide in to show
                $slidePanel.css('right', '0px');
            }
        });

        // Close button click event
        $('#closeButton').on('click', function() {
            $('#slidePanel').css('right', '-240px'); // Slide out to hide
        });
    },
    
    registerEvents : function() {
        this._super();
        this.registerBasicFieldsEvents();
        this.registerShowDriverDetailsEvents();
    }
});