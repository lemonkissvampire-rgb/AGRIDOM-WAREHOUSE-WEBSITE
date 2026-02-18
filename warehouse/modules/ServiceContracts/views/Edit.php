<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class ServiceContracts_Edit_View extends Vtiger_Edit_View {

	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');
		$recordModel = $this->record;
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

		global $current_user;
		$currentDate = new DateTime();
		$currentDate = Vtiger_Module_Model::convertDateToCurrentUserDateFormat($currentDate);

		$viewer = $this->getViewer($request);
		$viewer->assign('CURRENT_USER_ID', $current_user->id);
		$viewer->assign('CURRENT_USER_LABEL', $current_user->userlabel);
		$viewer->assign('CURRENT_DATE', $currentDate);
		$viewer->assign('VIEW', 'Edit');

		parent::process($request);
	}

	function getHeaderScripts(Vtiger_Request $request) {
		$headerScriptInstances = parent::getHeaderScripts($request);

		$moduleName = $request->getModule();

		$moduleEditFile = 'modules.'.$moduleName.'.resources.Edit';
		unset($headerScriptInstances[$moduleEditFile]);

		$jsFileNames = [];
		$jsFileNames[] = $moduleEditFile;

		$jsScriptInstances = $this->checkAndConvertJsScripts($jsFileNames);
		$headerScriptInstances = array_merge($headerScriptInstances, $jsScriptInstances);
		return $headerScriptInstances;
	}

	public function getOverlayHeaderScripts(Vtiger_Request $request) {
		$headerScriptInstances = parent::getHeaderScripts($request);

		$moduleName = $request->getModule();

		$moduleEditFile = 'modules.'.$moduleName.'.resources.Edit';
		unset($headerScriptInstances[$moduleEditFile]);

		$jsFileNames = [];
		$jsFileNames[] = $moduleEditFile;
		$jsScriptInstances = $this->checkAndConvertJsScripts($jsFileNames);
		return $jsScriptInstances;
	}
}
