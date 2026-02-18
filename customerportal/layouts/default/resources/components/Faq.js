/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 ************************************************************************************/

function Faq_IndexView_Component($scope, $api, $webapp, $translatePartialLoader, $filter, $http, $modal, $translate) {

    let url = purl();
    $scope.recordId = url.param('record');

    // ---------------- STATE ----------------
    $scope.faqRecords = [];
    $scope.faqPageNo = 0;
    $scope.searchQ = { keyword: '', onlymine: false };
    $scope.noFaq = false;
    $scope.moreRecords = false;
    $scope.loadingFaqs = true;
    $scope.previousMode = 'Load';
    let params = {page: 0};

    // ---------------- LOAD RECORDS ----------------
    $scope.loadRecords = function (params) {
        $webapp.busy();
        $scope.previousMode = 'Load';
        $scope.documentsModuleLabel = 'Documents';

        $scope.faqPageNo = parseInt($scope.faqPageNo) + 1;
        let pageNo = $scope.faqPageNo;

        if (params === undefined) {
            params = {page: 0};
        }
        else {
            params = {page: $scope.faqPageNo};
        }

        $scope.loadingFaqs = true;

        $api.get('Faq/FetchRecords', {
            q: params,
            label: 'Faq',
            language: $scope.$parent.language
        }).success(function (result) {
            $webapp.busy(false);

            let data = result.records;
            let lastIndex = 0;
            
            $scope.noFaq = true;
            $scope.faqsCount = 0;
            if (data.length > 0) {
                lastIndex = data.length - 1;
                $scope.noFaq = false;
                $scope.faqsCount = data.length;
            }

            if (pageNo == 1) {
                $scope.faqRecords = [];
                if (lastIndex > 9) {
                    for (let $index = 0; $index <= 9; $index++) {
                        $scope.faqRecords.push(data[$index]);
                    }
                    $scope.moreRecords = true;
                }
                else {
                    for (let $index = 0; $index <= lastIndex; $index++) {
                        $scope.faqRecords.push(data[$index]);
                    }
                    $scope.moreRecords = false;
                }
            }
            else {
                let nextPageIndexes = 0;
                nextPageIndexes = (pageNo * 9) + 1;
                
                if (lastIndex > nextPageIndexes) {
                    for (let $index = nextPageIndexes - 9; $index <= nextPageIndexes; $index++) {
                        $scope.faqRecords.push(data[$index]);
                    }
                    $scope.moreRecords = true;
                }
                else {
                    for (let $index = nextPageIndexes - 9; $index <= lastIndex; $index++) {
                        $scope.faqRecords.push(data[$index]);
                    }
                    $scope.moreRecords = false;
                }
            }

            $scope.loadingFaqs = false;
        })
    };

    // ---------------- SEARCH ----------------
    $scope.$watch('searchQ.keyword', function (newValue, oldValue) {
        if (newValue !== oldValue && newValue.length >= 3) {
            setTimeout(function () {
                $scope.faqPageNo = 0;
                $scope.searchFaqs(newValue);
            }, 30);
        } else if (newValue === '' && oldValue !== '') {
            if ($scope.loadingFaqs == false) {
                $scope.faqPageNo = 0;
                $scope.loadRecords(params);
            }
        }
    });

    $scope.searchFaqs = function (query) {
        $scope.previousMode = 'Search';
        $scope.loadingFaqs = true;
        $scope.faqPageNo = parseInt($scope.faqPageNo) + 1;
        let pageNo = $scope.faqPageNo;

        if (query !== '') {
            let url = new URL(window.location.href);

            if (url.searchParams.has('record')) {   // ✅ only if record param exists
                $scope.recordId = null;
                url.searchParams.delete('record');
                window.history.replaceState({}, document.title, url);
            }
        }

        return $http.get("index.php", {
            params: {
                module: 'Faq',
                searchKey: query,
                api: 'SearchFaqs',
                record: $scope.recordId,
                page: pageNo
            }
        }).then(function (response) {
            $webapp.busy(false);

            let data = response.data.result ? response.data.result : [];
            let lastIndex = 0;
            
            if (data.length > 0) {
                lastIndex = data.length - 1;
            }

            if (pageNo == 1) {
                $scope.faqRecords = [];
                if (lastIndex > 9) {
                    for (let $index = 0; $index <= 9; $index++) {
                        $scope.faqRecords.push(data[$index]);
                    }
                    $scope.moreRecords = true;
                }
                else {
                    for (let $index = 0; $index <= lastIndex; $index++) {
                        $scope.faqRecords.push(data[$index]);
                    }
                    $scope.moreRecords = false;
                }
            }
            else {
                let nextPageIndexes = 0;
                nextPageIndexes = (pageNo * 9) + 1;
                
                if (lastIndex > nextPageIndexes) {
                    for (let $index = nextPageIndexes - 9; $index <= nextPageIndexes; $index++) {
                        $scope.faqRecords.push(data[$index]);
                    }
                    $scope.moreRecords = true;
                }
                else {
                    for (let $index = nextPageIndexes - 9; $index <= lastIndex; $index++) {
                        $scope.faqRecords.push(data[$index]);
                    }
                    $scope.moreRecords = false;
                }
            }

            if ($scope.recordId !== undefined && $scope.faqRecords.length > 0) {
                $scope.faqRecords[0].isOpen = true;
            }

            $scope.loadingFaqs = false;

        }, function () {
            $webapp.busy(false);
            $scope.loadingFaqs = false;
            $scope.noFaq = true;
        });
    };

    // ---------------- PAGINATION ----------------
    $scope.loadFaqPage = function (pageNo) {
        if ($scope.searchQ.keyword != '') {
            if ($scope.previousMode == 'Load') {
                $scope.faqRecords = [];
                $scope.faqPageNo = 0;
            }
            $scope.searchFaqs($scope.searchQ.keyword);
        }
        else {
            if ($scope.previousMode == 'Search') {
                $scope.faqRecords = [];
                $scope.faqPageNo = 0;
            }
            let params = {page: pageNo};
            $scope.loadRecords(params);
        }
    };

    if ($scope.recordId !== undefined) {
        $scope.faqPageNo = 0;
        $scope.searchFaqs('');
    }
    else {
        $scope.faqPageNo = 0;
        $scope.loadRecords(params);
    }

    $scope.refreshFaqs = function () {
        $scope.faqPageNo = 0;
        $scope.loadingFaqs = true;
        $scope.recordId = null;

        let url = new URL(window.location.href);
        if (url.searchParams.has('record')) { 
            url.searchParams.delete('record');
            window.history.replaceState({}, document.title, url);
        }

        $scope.searchQ.keyword = '';
        $scope.loadRecords(params);
    };

    $scope.fetchDocuments = function ( id ) {
		var faqRecordId = id;
        faqRecordId = faqRecordId.split('x')[1]; // splits at 'x' and takes second part

		$modal.open( {
			templateUrl: 'layouts/default/templates/Faq/partials/FaqRelatedDocuments.tpl',
			controller: Faq_Documents_Controller,
			backdrop: 'static',
			keyboard: 'false',
			size: 'lg',
			resolve: {
				recordId: function () {
					return faqRecordId;
				},
				api: function () {
					return $api;
				},
				webapp: function () {
					return $webapp;
				},
				module: function () {
					return $scope.module;
				},
				language: function () {
					return $scope.$parent.language;
				}
			}
		} );
	};
}

// ---------------- COMMENTS ----------------
function Faq_Comments_Controller($scope, $webapp, $api, module, recordId, $modalInstance) {
    $scope.comments = [];
    $scope.newcomment = {};
    $scope.faqRecordId = recordId;

}

// ---------------- DOCUMENTS ----------------
function Faq_Documents_Controller($scope, $webapp, $api, module, recordId, $modalInstance) {
    $scope.faqRecordId = recordId;
    let availableModules = JSON.parse(localStorage.getItem('modules') || '{}');
    $scope.documentsModuleLabel = availableModules.Documents ? availableModules.Documents.uiLabel : 'Documents';

    $scope.loadDocuments = function (pageNo) {
        $scope.documentsPageNo = pageNo || 0;

        let params = {
            relatedModule: 'Documents',
            id: recordId,
            relatedModuleLabel: 'Documents',
            page: $scope.documentsPageNo,
            parentModule: 'Faq'
        };

        $scope.documentsLoading = true;

        $api.get('Faq/FetchRelatedRecords', params).success(function (result) {
            let documentsCount = result.records.length;
            $scope.documentsLoaded = (documentsCount < 10);
            $scope.noDocuments = (documentsCount === 0);
            $scope.documentsLoading = false;

            $scope.documentsrecords = result.records;
        });
    };

    $scope.loadDocuments();

    $scope.loadDocumentsPage = function (pageNo) {
        $scope.loadDocuments(pageNo + 1);
        $webapp.busy(false);
    };

    $scope.downloadFile = function (module, recordId, parentId) {
        window.location.href = 'index.php?module=' + module + '&api=DownloadFile&recordId=' + recordId + "&parentId=" + parentId + '&parentModule=Faq';
    };

    $scope.cancel = function () {
        $modalInstance.dismiss('cancel');
    };
}
