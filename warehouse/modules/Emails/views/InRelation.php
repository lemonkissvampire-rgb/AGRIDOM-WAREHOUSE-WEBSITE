<?php

/*+***********************************************************************************

 * The contents of this file are subject to the vtiger CRM Public License Version 1.0

 * ("License"); You may not use this file except in compliance with the License

 * The Original Code is:  vtiger CRM Open Source

 * The Initial Developer of the Original Code is vtiger.

 * Portions created by vtiger are Copyright (C) vtiger.

 * All Rights Reserved.

 *************************************************************************************/



class Emails_InRelation_View extends Vtiger_RelatedList_View {

	function process(Vtiger_Request $request) {

		$moduleName = $request->getModule();

		$relatedModuleName = $request->get('relatedModule');

		$parentId = $request->get('record');

		$label = $request->get('tab_label');

		$requestedPage = $request->get('page');

		if(empty ($requestedPage)) {

			$requestedPage = 1;

		}



		$pagingModel = new Vtiger_Paging_Model();

		$pagingModel->set('page',$requestedPage);



		$parentRecordModel = Vtiger_Record_Model::getInstanceById($parentId, $moduleName);

		$relationListView = Vtiger_RelationListView_Model::getInstance($parentRecordModel, $relatedModuleName, $label);

		$orderBy = $request->get('orderby');

		$sortOrder = $request->get('sortorder');

		if($sortOrder == "ASC") {

			$nextSortOrder = "DESC";

			$sortImage = "icon-chevron-down";

            $faSortImage = "fa-sort-desc";

		} else {

			$nextSortOrder = "ASC";

			$sortImage = "icon-chevron-up";

            $faSortImage = "fa-sort-asc";

		}

		if(!empty($orderBy)) {

			$relationListView->set('orderby', $orderBy);

			$relationListView->set('sortorder',$sortOrder);

		} else {

			$relationListView->set('orderby', 'date_start');

			$relationListView->set('sortorder', 'DESC');

		}

		$models = $relationListView->getEntries($pagingModel);

		$modelIds = array();

		foreach ($models as $model) {

			$modelIds[] = $model->getId();

		}

		global $adb;

		foreach ($models as $key => $value) {

			$newAssigneeSubString = "new assignee";
			$ticketSubject = $value->valueMap["subject"];
			$newAssigneeSubStringPosition = stripos($ticketSubject, $newAssigneeSubString);

			if ($newAssigneeSubStringPosition !== false) {
				$emailAssigneeUserLabel = substr($ticketSubject, $newAssigneeSubStringPosition + strlen($newAssigneeSubString) + 2);
			}
			else {
				$query="SELECT vtiger_crmentity.description 
				FROM vtiger_activity, vtiger_seactivityrel, vtiger_troubletickets, vtiger_users, vtiger_crmentity 
				LEFT JOIN vtiger_groups ON vtiger_groups.groupid = vtiger_crmentity.smownerid  
				WHERE vtiger_seactivityrel.activityid = vtiger_activity.activityid 
				AND vtiger_troubletickets.ticketid = vtiger_seactivityrel.crmid 
				AND vtiger_users.id = vtiger_crmentity.smownerid 
				AND vtiger_crmentity.crmid = vtiger_activity.activityid 
				AND vtiger_activity.activitytype = 'Emails' 
				AND vtiger_crmentity.deleted = 0 and vtiger_activity.activityid = ?";

				$emailDescription = $adb->pquery($query, array($key))->fields["description"];

				$start = strpos($emailDescription, "Dear") + strlen("Dear") + 1;
				$end = strpos($emailDescription, ",", $start);

				$jumbledAssigneeName = substr($emailDescription, $start, $end - $start);
				
				// Split the string into words
				$words = explode(' ', $jumbledAssigneeName);

				if (count($words) > 1) {
					// Move the first word to the end
					$firstWord = array_shift($words);
					array_push($words, $firstWord);
				}

				// Join the words back into a string with spaces
				$emailAssigneeUserLabel = implode(' ', $words);
			}
			
			$query="SELECT id FROM vtiger_users WHERE userlabel = ?";
			$emailAssigneeId = $adb->pquery($query, array($emailAssigneeUserLabel))->fields["id"];
			$models[$key]->valueMap["assigned_user_id"] = $emailAssigneeId;
		}

		$trackingInfo = null;

		if(!empty($modelIds)){

			$trackingInfo = Emails_Record_Model::getTrackingInfo($modelIds, $parentId);

		}

		$links = $relationListView->getLinks();

		$header = $relationListView->getHeaders();

		$noOfEntries = php7_count($models);



		$relationModel = $relationListView->getRelationModel();

		$relatedModuleModel = $relationModel->getRelationModuleModel();

		$relationField = $relationModel->getRelationField();



		$viewer = $this->getViewer($request);

		$viewer->assign('RELATED_RECORDS' , $models);

		$viewer->assign('PARENT_RECORD', $parentRecordModel);

		$viewer->assign('RELATED_LIST_LINKS', $links);

		$viewer->assign('RELATED_HEADERS', $header);

		$viewer->assign('RELATED_MODULE', $relatedModuleModel);

		$viewer->assign('RELATED_ENTIRES_COUNT', $noOfEntries);

		$viewer->assign('RELATION_FIELD', $relationField);

		$viewer->assign('TRACKING_INFO' , $trackingInfo);



		if (PerformancePrefs::getBoolean('LISTVIEW_COMPUTE_PAGE_COUNT', false)) {

			$totalCount = $relationListView->getRelatedEntriesCount();

			$pageLimit = $pagingModel->getPageLimit();

			$pageCount = ceil((int) $totalCount / (int) $pageLimit);



			if($pageCount == 0){

				$pageCount = 1;

			}

			$viewer->assign('PAGE_COUNT', $pageCount);

			$viewer->assign('TOTAL_ENTRIES', $totalCount);

			$viewer->assign('PERFORMANCE', true);

		}



		$viewer->assign('MODULE', $moduleName);

		$viewer->assign('PAGING', $pagingModel);



		$viewer->assign('ORDER_BY',$orderBy);

        $viewer->assign('FASORT_IMAGE',$faSortImage);

		$viewer->assign('SORT_ORDER',$sortOrder);

		$viewer->assign('NEXT_SORT_ORDER',$nextSortOrder);

		$viewer->assign('SORT_IMAGE',$sortImage);

		$viewer->assign('COLUMN_NAME',$orderBy);

		$viewer->assign('USER_MODEL', Users_Record_Model::getCurrentUserModel());

		$viewer->assign('IS_EDITABLE', $relationModel->isEditable());

		$viewer->assign('IS_DELETABLE', $relationModel->isDeletable());

        $viewer->assign('USER_MODEL', Users_Record_Model::getCurrentUserModel());

		$viewer->assign('VIEW', $request->get('view'));



		return $viewer->view('EmailRelatedList.tpl', $moduleName, 'true');

	}

}