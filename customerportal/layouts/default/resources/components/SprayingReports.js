/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 *************************************************************************************/

function SprayingReports_DetailView_Component($scope, $api, $webapp, $translatePartialLoader, sharedModalService, $modal, $filter) {

	angular.extend(this, new Portal_DetailView_Component($scope, $api, $webapp));

	$scope.loadRecord = function () {
		$scope.recordLoaded = false;
		var language = $scope.$parent.language;
		$webapp.busy();
		$scope.parentId = 0;

		$api.get($scope.module + '/FetchRecord', {
			id: $scope.id,
			parentId: $scope.parentId,
			language: language
		}).success(function (result) {
			$webapp.busy(false);
			if (result.recordData === undefined && result.message !== undefined) {
				if (result.message === 'Record not Accessible') {
					alert("Record is not accessible.");
					var moduleLabel = $scope.module;
					if ($scope.module === 'ProjectTask' || $scope.module === 'ProjectMilestone')
						moduleLabel = 'Project'
					window.location.href = "index.php?module="+moduleLabel;
				} else if (result.message === 'Contacts module is disabled') {
					alert("Contacts module has been disabled.")
					window.location.href = "index.php?view=Logout";
				}
			}
			$scope.pageInitialized = true;

			var chunkedData = [];
			for (var i = 0; i < result.recordData.length; i += 2) {
				chunkedData.push(result.recordData.slice(i, i+2));
			}

			$scope.recordData = chunkedData;

			if ($scope.module == "SprayingReports") {
				$scope.sprayReportAircrafts = result.sprayReportAircrafts;
				$scope.sprayReportChemicals = result.sprayReportChemicals;
				$scope.sprayReportTables = result.sprayReportTables;
				$scope.sprayReportTablesTotals = result.sprayReportTablesTotals;
			}

			$scope.recordLoaded = true;
		});
	}

	$scope.loadRecord();
}
