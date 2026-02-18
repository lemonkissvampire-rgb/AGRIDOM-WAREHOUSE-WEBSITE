<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class TechnicalReceiving_ConvertTechnicalReleasing_Action extends Vtiger_Action_Controller {
	
	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');

		global $adb;

		$result = array();
		if (!empty ($recordId)) {
			$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);

			$technicalReleasingRecordModel = TechnicalReleasing_Record_Model::getInstanceFromTechnicalReceiving($recordModel);

			try {
				$technicalReleasingRecordModel->save();
				$technicalReleasingId = $technicalReleasingRecordModel->get('id');

				$sql = 'UPDATE vtiger_technicalreleasing SET technicalreceivingid = ? WHERE technicalreleasingid = ?';
				$adb->pquery($sql, array($recordId,$technicalReleasingId));

				$sql = "UPDATE vtiger_technicalreceiving
						SET status = 'In Process'
						WHERE technicalreceivingid = (
							SELECT technicalreceivingid
							FROM vtiger_technicalreleasing
							WHERE technicalreleasingid = ?)";
				$params = array($technicalReleasingId);
				$adb->pquery($sql, $params);

				header("Location: ".$technicalReleasingRecordModel->getDetailViewUrl());
			} catch (DuplicateException $e) {
			} catch (Exception $e) {
			}
		}
	}
	
}
