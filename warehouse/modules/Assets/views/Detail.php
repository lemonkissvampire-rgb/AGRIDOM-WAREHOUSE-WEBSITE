<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Assets_Detail_View extends Vtiger_Detail_View {

	function preProcess(Vtiger_Request $request, $display=true) {
		$viewer = $this->getViewer($request);
		$viewer->assign('NO_SUMMARY', true);
		global $adb;
		$recordId = (int) $request->get('record');
		/*
		if ($recordId > 0) {
			$sql = "SELECT assigned_to_exp_date FROM vtiger_assets WHERE assetsid = ?";
			$params = array($recordId);
			$result = $adb->pquery($sql, $params);
			$assignedToExpDate = $result->fields[0] ? $result->fields[0] : '';
			if (!empty($assignedToExpDate)) {
				$currentDate = new DateTime();
				$assignedToExpDate = DateTime::createFromFormat('Y-m-d', $assignedToExpDate);
			
				// Set time to 00:00:00 for both dates
				$currentDate->setTime(0, 0, 0);
				if ($assignedToExpDate) {
					$assignedToExpDate->setTime(0, 0, 0);
				}

				// Check if the current date is more than 48 hours
				if ($assignedToExpDate < $currentDate) {
					$sql = "UPDATE vtiger_crmentity SET smownerid = 0 WHERE crmid = ?";
					$params = array($recordId);
					$result = $adb->pquery($sql, $params);
				}
			}
		}
		*/
		parent::preProcess($request);
	}
}
