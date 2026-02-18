<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class SprayingReports_Detail_View extends Vtiger_Detail_View {

	function __construct() {
		parent::__construct();
		// Set isAjaxEnabled to false
        $this->isAjaxEnabled = false;
		$this->exposeMethod('showRelatedRecords');
	}

	public function showModuleDetailView(Vtiger_Request $request) {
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

		$sql = "SELECT *, 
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

		$sql = "SELECT *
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

		return parent::showModuleDetailView($request);
	}

	/**
	 * Function to get activities
	 * @param Vtiger_Request $request
	 * @return <List of activity models>
	 */
	public function getActivities(Vtiger_Request $request) {
		$moduleName = 'Calendar';
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

		$currentUserPriviligesModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
		if($currentUserPriviligesModel->hasModulePermission($moduleModel->getId())) {
			$moduleName = $request->getModule();
			$recordId = $request->get('record');

			$pageNumber = $request->get('page');
			if(empty ($pageNumber)) {
				$pageNumber = 1;
			}
			$pagingModel = new Vtiger_Paging_Model();
			$pagingModel->set('page', $pageNumber);
			$pagingModel->set('limit', 10);

			if(!$this->record) {
				$this->record = Vtiger_DetailView_Model::getInstance($moduleName, $recordId);
			}
			$recordModel = $this->record->getRecord();
			$moduleModel = $recordModel->getModule();

			$relatedActivities = $moduleModel->getCalendarActivities('', $pagingModel, 'all', $recordId);

			$viewer = $this->getViewer($request);
			$viewer->assign('RECORD', $recordModel);
			$viewer->assign('MODULE_NAME', $moduleName);
			$viewer->assign('PAGING_MODEL', $pagingModel);
			$viewer->assign('PAGE_NUMBER', $pageNumber);
			$viewer->assign('ACTIVITIES', $relatedActivities);

			return $viewer->view('RelatedActivities.tpl', $moduleName, true);
		}
	}
}
