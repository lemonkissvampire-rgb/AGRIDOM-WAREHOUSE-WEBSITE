<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class FleetPORequest_Edit_View extends Vtiger_Edit_View {

	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');
		$recordModel = $this->record;
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

		global $current_user;
		$currentUserDateFormat = $current_user->date_format;
		$currentDate = new DateTime();

		switch ($currentUserDateFormat) {
			case "dd-mm-yyyy":
				$currentDate = $currentDate->format('d-m-Y');
				break;
			case "mm-dd-yyyy":
				$currentDate = $currentDate->format('m-d-Y');
				break;
			case "yyyy-mm-dd":
				$currentDate = $currentDate->format('Y-m-d');
				break;
			case "dd.mm.yyyy":
				$currentDate = $currentDate->format('d.m.Y');
				break;
			case "dd/mm/yyyy":
				$currentDate = $currentDate->format('d/m/Y');
				break;
			default:
				$currentDate = "";
		}

		$viewer = $this->getViewer($request);
		$viewer->assign('CURRENT_USER_ID', $current_user->id);
		$viewer->assign('CURRENT_USER_LABEL', $current_user->userlabel);
		$viewer->assign('CURRENT_DATE', $currentDate);
		$viewer->assign('VIEW', 'Edit');

		if(!$recordModel) {
			if (!empty($recordId)) {
				$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
				if ($request->get('isDuplicate')) {
					$currentDate = new DateTime();
					$currentDate = $currentDate->format('Y-m-d');
					$recordModel->set('po_request_date', $currentDate);
				}
			} else {
				$recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
			}
			$this->record = $recordModel;
		}

		$exceedsEditHours = $recordModel->exceedsEditHours();
		$viewer->assign('EXCEEDS_EDIT_HOURS', $exceedsEditHours);

		parent::process($request);
	}

	/**
	 * Function to get the list of Script models to be included
	 * @param Vtiger_Request $request
	 * @return <Array> - List of Vtiger_JsScript_Model instances
	 */
	function getHeaderScripts(Vtiger_Request $request) {
		$headerScriptInstances = parent::getHeaderScripts($request);

		$moduleName = $request->getModule();
		$modulePopUpFile = 'modules.'.$moduleName.'.resources.Popup';
		$moduleEditFile = 'modules.'.$moduleName.'.resources.Edit';
		unset($headerScriptInstances[$modulePopUpFile]);
		unset($headerScriptInstances[$moduleEditFile]);

		$jsFileNames = array(
				'modules.FleetPORequest.resources.Edit',
				'modules.FleetPORequest.resources.Popup',
		);
		$jsFileNames[] = $moduleEditFile;
		$jsFileNames[] = $modulePopUpFile;
		$jsScriptInstances = $this->checkAndConvertJsScripts($jsFileNames);
		$headerScriptInstances = array_merge($headerScriptInstances, $jsScriptInstances);
		return $headerScriptInstances;
	}

	public function getOverlayHeaderScripts(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$modulePopUpFile = 'modules.'.$moduleName.'.resources.Popup';
		$moduleEditFile = 'modules.'.$moduleName.'.resources.Edit';

		$jsFileNames = array(
			'modules.FleetPORequest.resources.Popup',
		);
		$jsFileNames[] = $moduleEditFile;
		$jsFileNames[] = $modulePopUpFile;
		$jsScriptInstances = $this->checkAndConvertJsScripts($jsFileNames);
		return $jsScriptInstances;
	}
}
