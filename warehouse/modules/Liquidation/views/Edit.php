<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class Liquidation_Edit_View extends Vtiger_Edit_View {

	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');
		$recordModel = $this->record;
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		if(!$recordModel){
			if (!empty($recordId)) {
				$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
			} else {
				$recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
			}
			$this->record = $recordModel;
		}

		global $current_user;
		$currentDate = new DateTime();
		$currentDate = Vtiger_Module_Model::convertDateToCurrentUserDateFormat($currentDate);

		$userRecordModel = Vtiger_Record_Model::getInstanceById($current_user->id, 'Users');
		$currentUserRole = $userRecordModel->getUserRoleName();

		$viewer = $this->getViewer($request);

		$viewer->assign('CURRENT_USER_ID', $current_user->id);
		$viewer->assign('CURRENT_USER_LABEL', $current_user->userlabel);
		$viewer->assign('CURRENT_DATE', $currentDate);
		$viewer->assign('CURRENT_USER_ROLE', $currentUserRole);

		$liquidationInvoices = $recordModel->getLiquidationInvoices();
		$maxInvoiceRowIndex = count($liquidationInvoices) - 1 >= 0 ? count($liquidationInvoices) - 1 : 0;
		$viewer->assign('LIQUIDATION_INVOICES', $liquidationInvoices);
		$viewer->assign('MAX_INVOICE_ROW_INDEX', $maxInvoiceRowIndex);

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
			$modulePopUpFile,
			$moduleEditFile
		);
		$jsScriptInstances = $this->checkAndConvertJsScripts($jsFileNames);
		$headerScriptInstances = array_merge($headerScriptInstances, $jsScriptInstances);
		return $headerScriptInstances;
	}

	public function getOverlayHeaderScripts(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$modulePopUpFile = 'modules.'.$moduleName.'.resources.Popup';
		$moduleEditFile = 'modules.'.$moduleName.'.resources.Edit';

		$jsFileNames = array(
			$modulePopUpFile,
			$moduleEditFile
		);
		$jsScriptInstances = $this->checkAndConvertJsScripts($jsFileNames);
		return $jsScriptInstances;
	}
}
