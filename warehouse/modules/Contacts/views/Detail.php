<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class Contacts_Detail_View extends Accounts_Detail_View {

	function __construct() {
		parent::__construct();
	}

	public function showModuleDetailView(Vtiger_Request $request) {
		$recordId = $request->get('record');
		$moduleName = $request->getModule();

		// Getting model to reuse it in parent 
		if (!$this->record) {
			$this->record = Vtiger_DetailView_Model::getInstance($moduleName, $recordId);
		}
		$recordModel = $this->record->getRecord();
		$viewer = $this->getViewer($request);
		$viewer->assign('IMAGE_DETAILS', $recordModel->getImageDetails());

		global $adb;

		$sql = "SELECT * FROM vtiger_customerassets WHERE customerid = ?";
		$params = array($recordId);

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$customerAssets = array();
		while ($asset = $adb->fetchByAssoc($pquery)) {
			$customerAssets[] = $asset;
		}
		
		$viewer->assign('CUSTOMER_ASSETS', $customerAssets);

		$sql = "SELECT cf_985 as 'aircraft_type' FROM vtiger_cf_985";
		$params = array();

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$aircraftTypes = array();
		while ($asset = $adb->fetchByAssoc($pquery)) {
			$aircraftTypes[] = $asset;
		}
		
		$viewer->assign('AIRCRAFT_TYPES', $aircraftTypes);

		$sql = "SELECT * FROM vtiger_customerchemicals WHERE customerid = ?";
		$params = array($recordId);

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$customerChemicals = array();
		while ($chemical = $adb->fetchByAssoc($pquery)) {
			$customerChemicals[] = $chemical;
		}

		$viewer->assign('CUSTOMER_CHEMICALS', $customerChemicals);

		$sql = "SELECT operationschemicalnames as 'chemical_name' FROM vtiger_operationschemicalnames";
		$params = array();

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$chemicalNames = array();
		while ($chemical = $adb->fetchByAssoc($pquery)) {
			$chemicalNames[] = $chemical;
		}

		$viewer->assign('CHEMICAL_NAMES', $chemicalNames);

		return parent::showModuleDetailView($request);
	}
}
