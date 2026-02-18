<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/


class FleetPORequest_CreateFleetPORequest_Action extends Vtiger_Action_Controller {
	
	public function process(Vtiger_Request $request) {
		global $adb;
		global $current_user;
		$moduleName = $request->getModule();
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		$recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
		
		if ($moduleModel) {
			// Get all field models of the module
			$fieldModels = $moduleModel->getFields();
			// Initialize an array to store fields with displaytype = 2
			$visibleFields = [];
			// Iterate through the field models
			foreach ($fieldModels as $fieldName => $fieldModel) {
				if (array_key_exists($fieldName, $request->valuemap)) {
					$recordModel->set($fieldName, $request->get($fieldName));
				}
			}
			$utilityPermissions = Vtiger_Module_Model::getModuleProfileUtilityPermissions('FleetPORequest');
			if ($utilityPermissions[16] == 0) {
				$recordModel->set('item_request_quantity', $request->get('item_actual_quantity'));
				$recordModel->set('approve', '1');
				$recordModel->set('requested_by', $current_user->id);
				$recordModel->set('approved_by', $current_user->id);
			}
		}

		$recordModel->save();

		if ($recordModel->get('vehicle_name') > 0 && $recordModel->get('actual_odometer') > 0) {
			$assetRecordModel = Vtiger_Record_Model::getInstanceById($recordModel->get('vehicle_name'), 'Assets');
			$assetRecordModel->set('cf_1726', $recordModel->get('actual_odometer'));
			$assetRecordModel->set('mode', 'edit');
			$assetRecordModel->save();

			$sql = "UPDATE vtiger_assets
					SET total_odometer = (
						SELECT MAX(actual_odometer) - MIN(actual_odometer)
						FROM vtiger_fleetporequest
						WHERE vehicle_name = ?
						AND actual_odometer IS NOT NULL
						AND actual_odometer != 0
					)
					WHERE assetsid = ?";
			$params = array($recordModel->get('vehicle_name'), $recordModel->get('vehicle_name'));
			$adb->pquery($sql, $params);
		}

		header("Location: ". $recordModel->getDetailViewUrl());
	}
}
