<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class RepairReceivingReport_ConvertService_Action extends Vtiger_Action_Controller {
	
	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');

		global $adb;

		$result = array();
		if (!empty ($recordId)) {
			$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);

			$servicesRecordModel = Services_Record_Model::getInstanceFromRepairReceivingReport($recordModel);

			try {
				$servicesRecordModel->save();
				$serviceId = $servicesRecordModel->get('id');

				$sql = 'UPDATE vtiger_service SET repairreceivingreportid = ? WHERE serviceid = ?';
				$adb->pquery($sql, array($recordId,$serviceId));

				header("Location: ".$servicesRecordModel->getDetailViewUrl());
				
			} catch (DuplicateException $e) {

			} catch (Exception $e) {

			}
		}
	}
	
}
