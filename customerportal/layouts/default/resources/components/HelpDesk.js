/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 *************************************************************************************/

function HelpDesk_IndexView_Component($scope, $filter, $api, $webapp, sharedModalService, $translatePartialLoader, $modal, $http) {
	var url = purl();
	$scope.module = url.param('module');
	$scope.pageInitialized = false;

	$scope.completeRecords = [];
	$scope.selectKeyword = "";
	$scope.searchKeyword = "";
	$scope.filteredRecordsTotal = 0;
	$scope.orderedRecords = [];

	$('#daterange').daterangepicker({
		startDate: moment().subtract(3, 'months'),
		endDate: moment(),
		linkedCalendars: false
	});

	$scope.filteredCompleteRecords = function () {
		var filteredRecords = $filter('filter')($scope.completeRecords, $scope.selectKeyword);
		if ($scope.searchKeyword != '') {
			$filter('filter')($scope.completeRecords, $scope.searchKeyword);
		}

		$scope.orderedRecords = $filter('orderBy')(filteredRecords, '-Date');
		return $scope.orderedRecords;
	};

	var searchParams = new URLSearchParams(window.location.search);
    var filter = searchParams.get("filter");

    if (filter) {
        $scope.selectKeyword = filter;
        $scope.filteredCompleteRecords();
    }

	$scope.triggerFilterOpen = function () {
		window.location.href = "index.php?module=HelpDesk&filter=Open";
	};

	$scope.ticketStatuses = [];
	$scope.loadValues = function () {
		var language = $scope.$parent.language;
		if ($scope.module === 'HelpDesk') {
			$api.get($scope.module + '/DescribeModule', {
				language: language,
				id: false
			})
			.success(function (structure) {
				var describeStructure = structure.describe.fields;
				angular.forEach(describeStructure, function (field) {
					if (field.name === 'ticketstatus') {
						$scope.ticketStatuses = field.type.picklistValues.map(function (p) {
							return p.value;
						});
					}
				});		
			})
		}
	}
	$scope.loadValues();

	$scope.getPaginatedRecords = function () {
		var startIndex = ($scope.currentPage - 1) * $scope.itemsPerPage;
		return $scope.filteredCompleteRecords().slice(startIndex, startIndex + $scope.itemsPerPage);
	};

	$scope.searchQ = {
		onlymine: false
	}

	$scope.pageNo = 0;
	$scope.headers = null;
	$scope.records = null;
	$scope.extheaders = null;
	$scope.extrecords = null;
	$scope.currentPage = 1;
	$scope.pageSize = 10;
	var availableModules = JSON.parse(localStorage.getItem('modules'));

	if ($translatePartialLoader !== undefined) {
		$translatePartialLoader.addPart('home');
		$translatePartialLoader.addPart('HelpDesk');
	}

	$scope.$watch('searchQ.onlymine', function (nvalue, ovalue) {
		if (nvalue != ovalue) {
			$scope.loadRecords($scope.pageNo);
			$scope.currentPage = 1;
		}
	});

	$scope.loadRecords = function (pageNo) {
		var params = {};
		$scope.pageInitialized = false;
		$webapp.busy(false);
		$scope.itemsPerPage = 10;
		if ($scope.module !== undefined)
			var label = availableModules[ $scope.module ].label;
		if ($scope.searchQ.onlymine) {
			$scope.searchQ.mode = 'mine';
		} else {
			$scope.searchQ.mode = 'all';
		}
		
		params = {
			'mode': 'all',
			'page': pageNo,
			'startDate' : $('#daterange').data('daterangepicker').startDate,
			'endDate' : $('#daterange').data('daterangepicker').endDate
		}

		$api.get($scope.module+'/FetchRecords', {
			label: label,
			q: params
		}).success(function (result) {
			$webapp.busy(false);

			if (result.count === undefined && $scope.module !== undefined && $scope.module !== 'HelpDesk') {
				alert(result.message);
				window.location.href = "index.php?view=Logout";
			}
			$scope.headers = result.headers;
			$scope.records = result.records;
			$scope.completeRecords = result.records;
			$scope.getPaginatedRecords();
			$scope.edits = result.editLabels;
			$scope.totalPages = result.count;

			$scope.pageInitialized = true;
		});
	}

	if ($scope.module !== undefined) {
		$scope.loadRecords();
	}

	$scope.ChangeLocation = function (record) {
		var url = "index.php?module="+$scope.module+"&view=Detail&id="+record.id;
		window.location = url;
	}

	$scope.hoverIn = function () {
		$scope.hoverEdit = true;
	};

	$scope.hoverOut = function () {
		$scope.hoverEdit = false;
	};

	$scope.setSortOrder = function (header) {
		var order = 'ASC';
		if (header == $scope.OrderBy) {
			$scope.reverse = !$scope.reverse;
		}
		if ($scope.reverse && $scope.OrderBy !== undefined) {
			order = 'DESC';
		}
		$scope.OrderBy = header;
		var params = {
			'page': $scope.currentPage - 1,
			'mode': $scope.searchQ.mode,
			'order': order,
			'orderBy': $scope.edits[ header ]
		}
		if ($scope.loadPage !== undefined) {
			params.page = $scope.loadPage;
		}
		$scope.sortParams = params;
		$scope.loadRecords();
	}

	$scope.pageChanged = function (pageNo) {
		$scope.loadPage = pageNo - 1;
		if ($scope.sortParams !== undefined) {
			$scope.sortParams.page = pageNo - 1;
			$scope.loadRecords();
		} else {
			$scope.loadRecords(pageNo - 1);
		}
	}

	$scope.$watch('searchQ.ticketstatus', function (nvalue, ovalue) {
		if (nvalue !== ovalue) {
			localStorage.setItem('currentStatus', JSON.stringify($scope.searchQ.ticketstatus));
			$scope.loadRecords();
			$scope.currentPage = 1;
		}
	});

	$scope.createTicket = function () {
		var modalInstance = $modal.open( {
			templateUrl: 'layouts/default/templates/HelpDesk/Edit.tpl',
			controller: HelpDesk_EditView_Component,
			backdrop: 'static',
			keyboard: 'false',
			size: 'lg',
			resolve: {
				recordId: function () {
					return '';
				},
				api: function () {
					return $api;
				},
				webapp: function () {
					return $webapp;
				},
				module: function () {
					return 'HelpDesk';
				},
				language: function () {
					return 'English';
				}
			}
		} );
	};
}

function Portal_DetailView_Component($scope, $api, $webapp, $translatePartialLoader, sharedModalService, $modal, $filter) {
	var url = purl();
	$scope.module = url.param('module');
	$scope.id = url.param('id');
	$scope.pageInitialized = false;
	$scope.splitContentView = false;

	$scope.record = null;
	$scope.blocks = [];
	$scope.fields = [];

	$scope.isEditable = false;
	$scope.isCommentCreateable = true;
	$scope.updatesEnabled = false;
	$scope.commentsEnabled = false;
	$scope.comments = [];
	$scope.newcomment = {};
	$scope.isClosed = false;
	$scope.loadingRecord = true;

	var parentModules = {
		"ProjectTask": "Project",
		"ProjectMilestone": "Project"
	};
	var availableModules = JSON.parse(localStorage.getItem('modules'));
	$scope.ptitle = availableModules[ $scope.module ].uiLabel;
	// Checks and logic added to provide bread crumb navigation.
	if (parentModules.hasOwnProperty($scope.module)) {
		$scope.ptitle = availableModules[ parentModules[ $scope.module ] ].uiLabel;
		$scope.childModuleUiLabel = availableModules[ $scope.module ].uiLabel;
	}

	//Set editable true
	$scope.isEditable = availableModules[ $scope.module ].edit;

	$scope.updates = [];
	if ($translatePartialLoader !== undefined) {
		$translatePartialLoader.addPart('home');
		$translatePartialLoader.addPart($scope.module);
	}

	$scope.loadUpdates = function (pageNo, createdStatus) {
		var language = $scope.$parent.language;
		if ($scope.module == 'ProjectTask' || $scope.module == 'ProjectMilestone') {
			var parentId = $scope.parentId;
		}
		if (pageNo === undefined) {
			$scope.historyPageNo = 0;
		} else {
			$scope.historyPageNo = pageNo
		}
		$api.get($scope.module+'/FetchHistory', {
			id: $scope.id,
			page: $scope.historyPageNo,
			language: language,
			parentId: parentId
		}).success(function (updates) {
			$webapp.busy(false);
			$scope.updatesLoaded = false;
			if (createdStatus === undefined) {
				$scope.created = true;
				$scope.noUpdates = false;
			}
			var recordUpdates = updates.records;
			if (recordUpdates === undefined) {
				$scope.noUpdates = true;
				$scope.updatesLoaded = false;
			}
			if (updates.records !== undefined)
				$scope.updateCount = recordUpdates.count;
			if (recordUpdates !== null) {
				if ($scope.historyPageNo == 0) {
					var updateList = [];
					angular.forEach(recordUpdates, function (recUpdate) {
						if (recUpdate.created === undefined) {
							$scope.createdUndefined = true;
							updateList.push(recUpdate);
						} else if (recUpdate.created !== undefined && $scope.created) {
							if ($scope.created) {
								updateList.push(recUpdate)
								$scope.created = false;
								$scope.noUpdates = false;
							}
						}
					});
					$scope.updates = angular.copy(updateList);
				} else {
					if (recordUpdates === undefined)
						$scope.updatesLoaded = true;
					angular.forEach(recordUpdates, function (update) {
						if (angular.isObject(update)) {
							if (update.created === undefined) {
								$scope.updates.push(update);
							} else if (update.created !== undefined && $scope.created) {
								$scope.updates.push(update);
								$scope.created = false;
								$scope.updatesLoaded = true;
							}
						}
					});
				}
			} else
				$scope.updates = '';
		});
	};

	$scope.loadRecord = function () {
		var language = $scope.$parent.language;
		$api.get($scope.module+'/FetchRelatedModules').success(function (modules) {
			var relatedModules = modules;
			angular.forEach(relatedModules, function (relModule, i) {
				if (relModule.name === 'History') {
					$scope.updatesEnabled = (relModule.value === 1) ? true : false;
					relatedModules[ i ].uiLabel = 'Updates';
				}
				if (relModule.name === 'ModComments') {
					$scope.commentsEnabled = (relModule.value === 1) ? true : false;
					relatedModules[ i ].uiLabel = 'Comments';
				}
				if (relModule.name === 'ProjectTask') {
					$scope.projectTaskEnabled = (relModule.value === 1) ? true : false;
					relatedModules[ i ].uiLabel = availableModules.ProjectTask.uiLabel;
				}
				if (relModule.name === 'ProjectMilestone') {
					$scope.projectMilestoneEnabled = (relModule.value === 1) ? true : false;
					relatedModules[ i ].uiLabel = availableModules.ProjectMilestone.uiLabel;
				}
				if (relModule.name === 'Documents') {
					$scope.documentsEnabled = (relModule.value === 1) ? true : false;

					relatedModules[ i ].uiLabel = availableModules.Documents.uiLabel;
				}
			});
			$scope.relatedModules = relatedModules;
			if ($scope.updatesEnabled || $scope.commentsEnabled || $scope.projectTaskEnabled || $scope.projectMilestoneEnabled) {
				$scope.splitContentView = true;
			}

			$webapp.busy();
			$scope.parentId = url.param('parentId');
			$api.get($scope.module+'/FetchRecord', {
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

				$scope.recordData = result.recordData;
				
				$scope.isClosed = result.isClosed;
				
				$scope.edits = result.editLabels;
				$scope.documentExists = true;
				if (result[ $scope.module ] !== undefined) {
					$scope.record.referenceFields = result[ $scope.module ].referenceFields;
				}

				$scope.loadComments();				
				$scope.loadUpdates();				
				$scope.loadDocuments();

				$scope.loadingRecord = false;
			});
		});
	}

	$scope.loadRecord();

	$scope.closeTicket = function () {
		if (confirm("Do you want to Close the Ticket?\nYou can No Longer Edit the Ticket once Closed")) {
			var params = {
				record: {isClosed: true},
				recordId: $scope.id
			};

			$api.post('HelpDesk/SaveRecord', params)
				.success(function (result) {
					window.location.href = "index.php?module=HelpDesk&view=Detail&id=17x" + result['recordId'];
				});
		}
	}

	$scope.selectedTab = function (selected) {
		$scope.selection = selected;
	}

	$scope.attachDocument = function(module, action) {
		var actionConfig = {'LBL_ADD_DOCUMENT': 'Documents'};
		if (actionConfig.hasOwnProperty(action)) {
			sharedModalService.prepForModal(actionConfig[action]);
		}
    }

	$scope.loadComments = function (pageNo) {
		$scope.commentsLoaded = false;
		$scope.noComments = false;
		if (pageNo === undefined)
			$scope.commentPageNo = 0;
		else
			$scope.commentPageNo = pageNo

		$scope.parentId = url.param('parentId');
		var params = {
			'relatedModule': 'ModComments',
			'id': $scope.id,
			'parentId': $scope.parentId,
			'page': $scope.commentPageNo
		}
		$api.get($scope.module+'/FetchRelatedRecords', params).success(function (comments) {
			var comments = comments.comments;
			if (comments === null) {
				$scope.noComments = true;
				$scope.commentsLoaded = false;
			}
			if (comments !== null)
				var commentCount = comments.length;
			var commentList = [];
			if ($scope.commentPageNo == 0) {
				angular.forEach(comments, function (comment) {
					commentList.push(comment);
				});
				var scopeComments = angular.copy(commentList);
				$scope.comments = scopeComments;
				if (commentCount < 10) {
					$scope.commentsLoaded = true;
				}
			} else {
				if (comments === null)
					$scope.commentsLoaded = true;
				var newCommentList = [];
				angular.forEach(comments, function (comment) {
					if (angular.isObject(comment))
						$scope.comments.push(comment);
				});
				if (commentCount < 10) {
					$scope.commentsLoaded = true;
				}
			}
		});
	}

	$scope.addComment = function (validity) {
		$scope.parentId = url.param('parentId') !== undefined ? url.param('parentId') : '';
		$scope.newcomment.parentId = $scope.parentId;
		$scope.comments = $scope.comments || {};
		$scope.newcomment.related_to = $scope.id;
		if (validity) {
			$scope.commentValidate = false;
			$scope.savingComment = true;
			$webapp.busy();
			$api.post('ModComments/AddComment', {comment: $scope.newcomment}).success(function (comment) {
				$webapp.busy(false);
				if ($scope.comments !== null) {
					$scope.comments = $scope.comments || [];
					$scope.loadComments($scope.commentsPageNo)
					$scope.comments.unshift(comment);
				} else {
					$scope.comments.push(comment);
				}
				$scope.savingComment = false;
				$scope.newcomment = {};
			});
		} else {
			$scope.commentValidate = true;
			return false;
		}
	};

	$scope.loadDocuments = function (pageNo) {
		if (pageNo === undefined) {
			$scope.documentsPageNo = 0;
		} else {
			$scope.documentsPageNo = pageNo
		}
		var params = {
			'relatedModule': 'Documents',
			'id': $scope.id,
			'relatedModuleLabel': 'Documents',
			'page': $scope.documentsPageNo
		}
		$api.get($scope.module+'/FetchRelatedRecords', params).success(function (result) {
			// $webapp.busy(false);
			$scope.documentsLoaded = false;
			$scope.noDocuments = false;
			var documentsCount = result.records.length;
			if (documentsCount === 0) {
				$scope.noDcouments = true;
				$scope.documentsLoaded = false;
			}
			if ($scope.documentsPageNo === 0) {
				$scope.documentsrecords = result.records;
				$scope.documentsheaders = result.headers;
				if (documentsCount < 10) {
					$scope.documentsLoaded = true;
				}
			} else {
				if (documentsCount === 0)
					$scope.documentsLoaded = true;
				var documentsRecords = angular.copy(result.records)
				angular.forEach(documentsRecords, function (documentRecord) {
					$scope.documentsrecords.push(documentRecord)
				});
				if (documentsCount < 10) {
					$scope.documentsLoaded = true;
				}
			}
		});
	}

	$scope.downloadFile = function (module, recordId, parentId) {
        window.location.href = 'index.php?module=' + module + '&api=DownloadFile&recordId=' + recordId + "&parentId=" + parentId + '&parentModule=HelpDesk';
    };

	$scope.isLanguage = function (val) {
		if (angular.isObject(val))
			return true;
		else
			return false;
	};

	$scope.loadHistoryPage = function (pageNo) {
		$scope.loadUpdates(pageNo+1, $scope.created);
		$webapp.busy(false);
	}

	$scope.loadCommentsPage = function (pageNo) {
		$scope.loadComments(pageNo+1);
		$webapp.busy(false);
	}

	$scope.loadDocumentsPage = function (pageNo) {
		$scope.loadDocuments(pageNo+1);
		$webapp.busy(false);
	}

	$scope.ChangeLocation = function (module, id) {
		var url = "index.php?module="+module+"&view=Detail&id="+id+"&parentId="+$scope.id;
		window.location.href = url;
	}

	//Bread crumb navigation method.
	$scope.navigateBack = function (module) {
		var parentModules = {
			"ProjectMilestone": "Project",
			"ProjectTask": "Project"
		};
		var url = "index.php?module="+module;
		if (parentModules.hasOwnProperty(module)) {
			module = parentModules[ module ];
			url = "index.php?module="+module+"&view=Detail&id="+$scope.parentId;
		}
		window.location.href = url;
	}
}

function HelpDesk_DetailView_Component($scope, $api, $webapp, $translatePartialLoader, sharedModalService, $modal) {
	$scope.module = 'HelpDesk';
	if ($translatePartialLoader !== undefined) {
		$translatePartialLoader.addPart('home');
		$translatePartialLoader.addPart('HelpDesk');
		$translatePartialLoader.addPart('Documents');
	}

	angular.extend(this, new Portal_DetailView_Component($scope, $api, $webapp));

	$scope.record = [];
	$scope.record['parentModule'] = 'HelpDesk';
	$scope.record['parentId'] = $scope.id;

	$scope.createTicket = function () {
		$modal.open( {
			templateUrl: 'layouts/default/templates/HelpDesk/Edit.tpl',
			controller: HelpDesk_EditView_Component,
			backdrop: 'static',
			keyboard: 'false',
			size: 'lg',
			resolve: {
				recordId: function () {
					return $scope.id;
				},
				api: function () {
					return $api;
				},
				webapp: function () {
					return $webapp;
				},
				module: function () {
					return 'HelpDesk';
				},
				language: function () {
					return 'English';
				}
			}
		} );
	};

	$scope.close = function () {
		var params = {
			'ticketstatus': 'Closed'
		}
		$api.post($scope.module + '/SaveRecord', {
			record: params,
			recordId: $scope.id
		})
				.success(function (savedRecord) {
					if (savedRecord.record !== undefined) {
						$webapp.busy();
						// Update client data-structure to reflect Closed status.
						var recordStatus = savedRecord.record.ticketstatus;
						$scope.HelpDeskStatus = recordStatus;
						var statusField = $scope.edits[ 'ticketstatus' ];
						$scope.record[ statusField ] = $scope.HelpDeskCloseLabel;
						$scope.closeButtonDisabled = false;
						$webapp.busy(false)
						$scope.isCommentCreateable = (recordStatus.toUpperCase() != 'CLOSED');
					} else {
						alert("Mandatory fields are missing," + savedRecord.message + '.');
					}
				});
	}

	$scope.selectedTab = function (selected) {
		$scope.selection = selected;
	}

	$scope.attachDocument = function () {
		$modal.open({
			templateUrl: 'editRecordModalDocuments.template',
			controller: Documents_EditView_Component,
			backdrop: 'static',
			keyboard: 'false',
			resolve: {
				record: function () {
					return $scope.record;
				},
				api: function () {
					return $api;
				},
				webapp: function () {
					return $webapp;
				},
				module: function () {
					return 'Documents';
				}
			}
		});
	}
}

function HelpDesk_EditView_Component($scope, $webapp, $api, module, recordId, $modalInstance) {
	$scope.ticketCategories = {};
	$scope.ticketPriorities = {};
	$scope.data = {};
	$scope.module = 'HelpDesk';
	$scope.loadingTicket = true;

	$scope.loadValues = function () {
		var language = $scope.$parent.language;
		if ($scope.module === 'HelpDesk') {
			$api.get($scope.module + '/DescribeModule', {
				language: language,
				id: recordId
			})
			.success(function (structure) {
				if (structure['recordModel']) {
					let recordModel = structure['recordModel'];
					$scope.data.ticketSubject = recordModel['ticket_title'];
					$scope.data.ticketPriority = recordModel['ticketpriorities'];
					$scope.data.ticketCategory = recordModel['ticketcategories'];
					$scope.data.ticketDescription = recordModel['description'];
				}
				else {
					$scope.data.ticketSubject = '';
					$scope.data.ticketPriority = '';
					$scope.data.ticketCategory = '';
					$scope.data.ticketDescription = '';
				}
				var describeStructure = structure.describe.fields;
				angular.forEach(describeStructure, function (field) {
					if (field.name == 'ticketcategories') {
						$scope.ticketCategories = field.type.picklistValues.map(p => p.value);
					}
					else if (field.name == 'ticketpriorities') {
						$scope.ticketPriorities = field.type.picklistValues.map(p => p.value);
					}
				});
				$scope.loadingTicket = false;
			})
		}
	}
	$scope.loadValues();

	$scope.saveTicket = function (data) {
		var params = {
			record: data,
			recordId: recordId,
			isClosed: false
		}
		$api.post('HelpDesk/SaveRecord', params)
		.success(function (result) {
			window.location.href = "index.php?module=HelpDesk&view=Detail&id=17x"+result['recordId'];
		});
	}

	$scope.cancel = function () {
		$modalInstance.dismiss('cancel');
	}
}
