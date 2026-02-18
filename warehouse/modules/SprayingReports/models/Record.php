<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class SprayingReports_Record_Model extends Vtiger_Record_Model {

	/**
	 * Function to get the Display Name for the record
	 * @return <String> - Entity Display Name for the record
	 */
	public function getDisplayName() {
		return Vtiger_Util_Helper::getRecordName($this->getId());
	}

	/**
	 * Function to get Comments List of this Record
	 * @return <String>
	 */
	public function getCommentsList() {
		$db = PearDatabase::getInstance();
		$commentsList = array();

		$result = $db->pquery("SELECT commentcontent AS comments FROM vtiger_modcomments WHERE related_to = ?", array($this->getId()));
		$numOfRows = $db->num_rows($result);

		for ($i=0; $i<$numOfRows; $i++) {
			array_push($commentsList, $db->query_result($result, $i, 'comments'));
		}

		return $commentsList;
	}

	public function updateDroneTotalFlightHours() {
		global $adb;

		if ($this->get('aircraft_rpu_no') != '') {
			$sql = "UPDATE vtiger_assets
					INNER JOIN vtiger_assetscf ON vtiger_assets.assetsid = vtiger_assetscf.assetsid
					SET vtiger_assets.total_flight_hours = (
					SELECT ROUND(
						SUM(
						CASE 
							WHEN time_started IS NULL OR time_ended IS NULL THEN 0
							ELSE ABS(TIMESTAMPDIFF(MINUTE, time_started, time_ended))
						END
						) / 60.0,
						2
					)
					FROM vtiger_sprayingreports
					WHERE aircraft_rpu_no = ?
					)
					WHERE vtiger_assetscf.cf_963 = 'Drones'
					AND vtiger_assetscf.cf_957 = ?";
			$params = array($this->get('aircraft_rpu_no'), $this->get('aircraft_rpu_no'));
			$adb->pquery($sql, $params);
		}
	}
}