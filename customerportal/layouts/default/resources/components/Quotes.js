/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 *************************************************************************************/

function Quotes_DetailView_Component($scope, $api, $webapp, $translatePartialLoader, sharedModalService, $modal, $filter) {
  $scope.acceptQuote = function() {
    var confirmed = window.confirm('Are you sure you want to Accept?');

    if (confirmed) {
      var params = {
          'quotestage': 'Accepted'
      }
      $api.post($scope.module + '/SaveRecord', {record: params,recordId:$scope.id}).success(function(savedRecord) {
        if(savedRecord.record!==undefined){
          $scope.loadRecord();
        }
        else{
          alert("Mandatory fields are missing,"+savedRecord.message+'.');
        }
      });
    }
  }

  $scope.rejectQuote = function() {
    var confirmed = window.confirm('Are you sure you want to Reject?');

    if (confirmed) {
      var params = {
          'quotestage': 'Rejected'
      }
      $api.post($scope.module + '/SaveRecord', {record: params,recordId:$scope.id}).success(function(savedRecord) {
        if(savedRecord.record!==undefined){
          $scope.loadRecord();
        }
        else{
          alert("Mandatory fields are missing,"+savedRecord.message+'.');
        }
      });
    }
  }

  angular.extend($scope, new Portal_DetailView_Component($scope, $api, $webapp));

  $scope.$on('editRecordModalDocuments.Template', function() {
		$modal.open({
		  templateUrl: 'editRecordModalDocuments.template',
		  controller: Documents_EditView_Component,
		  backdrop:'static',
		  keyboard:'false',
		  resolve: {
			record: function() {
			  return {'parentId':$scope.id,'parentModule':$scope.module};
			},
			api: function() {
			  return $api;
			},
			webapp: function() {
			  return $webapp;
			},
			module: function() {
			  return 'Documents';
			}
		  }
		});
	});

	$scope.attachDocument = function(module, action) {
    var actionConfig = {'LBL_ADD_DOCUMENT': 'Documents'};
    if (actionConfig.hasOwnProperty(action)) {
      sharedModalService.prepForModal(actionConfig[action]);
    }
  }

  $scope.exportToPDF = function () {
    var url = 'index.php?module=' + $scope.module + '&api=ExportToPDF&recordId=' + $scope.id;

    // Open in new tab, browser will display or download with the filename from PHP headers
    window.open(url, '_blank');
  };
}
