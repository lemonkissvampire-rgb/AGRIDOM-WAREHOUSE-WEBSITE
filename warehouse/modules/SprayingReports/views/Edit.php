<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class SprayingReports_Edit_View extends Vtiger_Edit_View {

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

		global $adb;

		$sql = "SELECT vtiger_sprayreportaircrafts.aircraft_type, vtiger_sprayreportaircrafts.rpu_no, vtiger_sprayreportaircrafts.total_area_treated
				FROM vtiger_sprayreportaircrafts
				WHERE vtiger_sprayreportaircrafts.sprayingreportsid = ?";
		$params = array($recordId);

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$sprayReportAircrafts = array();
		while ($aircraft = $adb->fetchByAssoc($pquery)) {
			$sprayReportAircrafts[] = $aircraft;
		}

		$viewer->assign('SPRAYREPORT_AIRCRAFTS', $sprayReportAircrafts);

		$sql = "SELECT vtiger_sprayreportchemicals.name, vtiger_sprayreportchemicals.rate_per_hectare, vtiger_sprayreportchemicals.quantity,
		IF(vtiger_sprayreportchemicals.name IN (
			SELECT name FROM vtiger_customerchemicals 
			INNER JOIN vtiger_sprayingreports ON vtiger_customerchemicals.customerid = vtiger_sprayingreports.contactid
			WHERE vtiger_sprayingreports.sprayingreportsid = vtiger_sprayreportchemicals.sprayingreportsid), true, false) AS in_picklist
		FROM vtiger_sprayreportchemicals
		WHERE vtiger_sprayreportchemicals.sprayingreportsid = ?;";
		$params = array($recordId);

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$sprayReportChemicals = array();
		while ($chemical = $adb->fetchByAssoc($pquery)) {
			$sprayReportChemicals[] = $chemical;
		}

		$viewer->assign('SPRAYREPORT_CHEMICALS', $sprayReportChemicals);

		$sql = "SELECT vtiger_customerchemicals.name
		FROM vtiger_sprayingreports
		INNER JOIN vtiger_customerchemicals ON vtiger_sprayingreports.contactid = vtiger_customerchemicals.customerid
		WHERE sprayingreportsid = ?";
		$params = array($recordId);

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$chemicalNames = array();
		while ($chemical = $adb->fetchByAssoc($pquery)) {
			$chemicalNames[] = $chemical;
		}

		$viewer->assign('CHEMICAL_NAMES', $chemicalNames);

		$sql = "SELECT *
		FROM vtiger_sprayreporttable
		WHERE sprayingreportsid = ?
		ORDER BY load_no ASC";
		$params = array($recordId);

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$sprayReportTable = array();
		while ($row = $adb->fetchByAssoc($pquery)) {
			$sprayReportTable[] = $row;
		}

		$viewer->assign('SPRAYREPORT_TABLE', $sprayReportTable);

		$sql = "SELECT *
		FROM vtiger_sprayreporttable_totals
		WHERE sprayingreportsid = ?";
		$params = array($recordId);

		$pquery = $adb->pquery($sql, $params);
		// Fetch all rows from the result set
		$sprayReportTableTotals = array();
		$sprayReportTableTotals[] = $adb->fetchByAssoc($pquery);

		$viewer->assign('SPRAYREPORT_TABLE_TOTALS', $sprayReportTableTotals);

		parent::process($request);
	}
}
