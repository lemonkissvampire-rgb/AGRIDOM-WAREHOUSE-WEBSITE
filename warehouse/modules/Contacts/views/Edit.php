<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class Contacts_Edit_View extends Vtiger_Edit_View {

	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');
		$recordModel = $this->record;
		if(!$recordModel){
			if (!empty($recordId)) {
				$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
			} else {
				$recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
			}
			$this->record = $recordModel;
		}

		$viewer = $this->getViewer($request);

		$salutationFieldModel = Vtiger_Field_Model::getInstance('salutationtype', $recordModel->getModule());
		// Fix for http://trac.vtiger.com/cgi-bin/trac.cgi/ticket/7851
		$salutationType = $request->get('salutationtype');
		if(!empty($salutationType)){
			$salutationFieldModel->set('fieldvalue', $request->get('salutationtype'));
		} else {
			$salutationFieldModel->set('fieldvalue', $recordModel->get('salutationtype')); 
		}
		$viewer->assign('SALUTATION_FIELD_MODEL', $salutationFieldModel);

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

		$sql = "SELECT cf_985 as 'aircraft_type' FROM vtiger_cf_985 ORDER BY sortorderid ASC";
		$params = array();

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$aircraftTypes = array();
		while ($asset = $adb->fetchByAssoc($pquery)) {
			$aircraftTypes[] = $asset;
		}
		
		$viewer->assign('AIRCRAFT_TYPES', $aircraftTypes);

		$sql = "SELECT *, IF(vtiger_customerchemicals.name IN (SELECT operationschemicalnames FROM vtiger_operationschemicalnames), true, false) AS in_picklist
		FROM vtiger_customerchemicals
		WHERE vtiger_customerchemicals.customerid = ?;";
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

		parent::process($request);
	}

}
