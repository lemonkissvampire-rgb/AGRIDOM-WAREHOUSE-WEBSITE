<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class FleetPORequest_ConvertFleetManagement_Action extends Vtiger_Action_Controller {
	
	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');

		global $adb;

		$result = array();
		if (!empty ($recordId)) {
			$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);

			$fleetManagementRecordModel = FleetManagement_Record_Model::getInstanceFromFleetPORequest($recordModel);

			try {
				$fleetManagementRecordModel->save();
				$fleetManagementId = $fleetManagementRecordModel->get('id');

				$sql = 'UPDATE vtiger_fleetmanagement SET fleetporequestid = ? WHERE fleetmanagementid = ?';
				$adb->pquery($sql, array($recordId,$fleetManagementId));

				header("Location: ".$fleetManagementRecordModel->getDetailViewUrl());
			} catch (DuplicateException $e) {
				/*
				$requestData = $request->getAll();
				unset($requestData['__vtrftk']);
				unset($requestData['action']);
				unset($requestData['record']);
				$requestData['view'] = 'Edit';
				$requestData['module'] = 'HelpDesk';
				$requestData['duplicateRecords'] = $e->getDuplicateRecordIds();

				global $vtiger_current_version;
				$viewer = new Vtiger_Viewer();
				$viewer->assign('REQUEST_DATA', $requestData);
				$viewer->assign('REQUEST_URL', $servicesRecordModel->getEditViewUrl()."&parentId=$recordId&parentModule=$moduleName");
				$viewer->view('RedirectToEditView.tpl', 'Vtiger');
				*/
			} catch (Exception $e) {
			}
		}
	}
	
}
