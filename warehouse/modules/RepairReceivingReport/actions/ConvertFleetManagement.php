<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class RepairReceivingReport_ConvertFleetManagement_Action extends Vtiger_Action_Controller {
	
	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');

		global $adb;

		$result = array();
		if (!empty($recordId)) {
			$repairreceivingRecordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
			$fleetmanagementRecordModel = Vtiger_Record_Model::getCleanInstance('FleetManagement');

			$fleetmanagementRecordModel->set('vehicle_name', $repairreceivingRecordModel->get('asset_name'));
			$fleetmanagementRecordModel->set('plate_no', $repairreceivingRecordModel->get('asset_number'));
			$fleetmanagementRecordModel->set('driverid', $repairreceivingRecordModel->get('asset_assigned_to_name'));
			$fleetmanagementRecordModel->set('cf_933', $repairreceivingRecordModel->get('company'));
			$fleetmanagementRecordModel->set('cf_925', $repairreceivingRecordModel->get('cf_925'));
			$fleetmanagementRecordModel->set('date_started', $repairreceivingRecordModel->get('form_date'));
			$fleetmanagementRecordModel->set('date_finished', $repairreceivingRecordModel->get('repair_date'));

			$fleetmanagementDescription = $repairreceivingRecordModel->get('asset_repairs');
			if ($repairreceivingRecordModel->get('description')) {
				if ($fleetmanagementDescription) {
					$fleetmanagementDescription .= "\n\n" . $repairreceivingRecordModel->get('description');
				}
				else {
					$fleetmanagementDescription = $repairreceivingRecordModel->get('description');
				}
			}

			$fleetmanagementRecordModel->set('description', $fleetmanagementDescription);

			$fleetmanagementRecordModel->save();

			$relatedRecordId = $fleetmanagementRecordModel->getId();

			$parentModuleModel = Vtiger_Module_Model::getInstance($moduleName);
			$relatedModule = $fleetmanagementRecordModel->getModule();

			$relationModel = Vtiger_Relation_Model::getInstance($parentModuleModel, $relatedModule);
            $relationModel->addRelation($recordId, $relatedRecordId);

			$repairreceivingRecordModel->set('repairreceivingreportstatus', 'Proceed to repair');
			$repairreceivingRecordModel->set('mode', 'edit');
			$repairreceivingRecordModel->save();

			header("Location: index.php?module=FleetManagement&view=Detail&record=".$relatedRecordId);
		}
	}
}
