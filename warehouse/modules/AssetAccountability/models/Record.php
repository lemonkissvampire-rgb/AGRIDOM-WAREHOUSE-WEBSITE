<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class AssetAccountability_Record_Model extends Vtiger_Record_Model {

	/**
	 * Function to get URL for Export the record as PDF
	 * @return <type>
	 */
	public function getExportPDFUrl() {
		return "index.php?module=".$this->getModuleName()."&action=ExportPDF&record=".$this->getId();
	}

	/**
	 * Function to get this record and details as PDF
	 */
	public function getPDF() {
		$recordId = $this->getId();
		$moduleName = $this->getModuleName();

		$controllerClassName = "Vtiger_". $moduleName ."PDFController";

		$controller = new $controllerClassName($moduleName);
		$controller->loadRecord($recordId);

		$fileName = $moduleName.'_'.getModuleSequenceNumber($moduleName, $recordId);
		$controller->Output($fileName.'.pdf', 'D');
	}

	/**
	 * Function to get the Display Name for the record
	 * @return <String> - Entity Display Name for the record
	 */
	public function getDisplayName() {
		return Vtiger_Util_Helper::getRecordName($this->getId());
	}

	/**
	 * Function to get URL
	 * @return <String>
	 */
	public function getSubmitActualFuelUrl() {
		return "index.php?module=".$this->getModuleName()."&action=SubmitActualFueled&record=".$this->getId();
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

	/**
	 * Static Function to get the list of records matching the search key
	 * @param <String> $searchKey
	 * @return <Array> - List of Vtiger_Record_Model or Module Specific Record Model instances
	 */
	public static function getSearchResult($searchKey, $module=false) {
		$db = PearDatabase::getInstance();

		if ($module == 'Products') {
			$query = 'SELECT label, crmid, setype, createdtime
			FROM vtiger_crmentity
			INNER JOIN vtiger_products ON vtiger_crmentity.crmid = vtiger_products.productid
			WHERE label LIKE ? AND vtiger_crmentity.deleted = 0 AND vtiger_products.productcategory="Vehicle Parts"';
		}
		else if ($module == 'Assets') {
			$query = 'SELECT label, crmid, setype, createdtime
			FROM vtiger_crmentity
			INNER JOIN vtiger_assets ON vtiger_crmentity.crmid = vtiger_assets.assetsid
			LEFT JOIN vtiger_assetscf ON vtiger_assets.assetsid = vtiger_assetscf.assetsid
			WHERE label LIKE ? AND vtiger_crmentity.deleted = 0 AND vtiger_assetscf.cf_963 = "Service Vehicles"';
		}
		else {
			$query = 'SELECT label, crmid, setype, createdtime FROM vtiger_crmentity WHERE label LIKE ? AND vtiger_crmentity.deleted = 0';
		}

		$params = array("%$searchKey%");

		if($module !== false) {
			if (is_array($module)) {
				$query .= ' AND setype IN (' . trim(str_repeat("?,", php7_count($module)), ',') .  ')';
				$params = array_merge($params, $module);
			} else {
				$query .= ' AND setype = ?';
				$params[] = $module;
			}
		}
		//Remove the ordering for now to improve the speed
		//$query .= ' ORDER BY createdtime DESC';

		$result = $db->pquery($query, $params);
		$noOfRows = $db->num_rows($result);

		$moduleModels = $matchingRecords = $leadIdsList = array();
		for($i=0; $i<$noOfRows; ++$i) {
			$row = $db->query_result_rowdata($result, $i);
			if ($row['setype'] === 'Leads') {
				$leadIdsList[] = $row['crmid'];
			}
		}
		$convertedInfo = Leads_Module_Model::getConvertedInfo($leadIdsList);

		for($i=0, $recordsCount = 0; $i<$noOfRows && $recordsCount<100; ++$i) {
			$row = $db->query_result_rowdata($result, $i);
			if ($row['setype'] === 'Leads' && $convertedInfo[$row['crmid']]) {
				continue;
			}
			if(Users_Privileges_Model::isPermitted($row['setype'], 'DetailView', $row['crmid'])) {
				$row['id'] = $row['crmid'];
				$moduleName = $row['setype'];
				if(!array_key_exists($moduleName, $moduleModels)) {
					$moduleModels[$moduleName] = Vtiger_Module_Model::getInstance($moduleName);
				}
				$moduleModel = $moduleModels[$moduleName];
				$modelClassName = Vtiger_Loader::getComponentClassName('Model', 'Record', $moduleName);
				$recordInstance = new $modelClassName();
				$matchingRecords[$moduleName][$row['id']] = $recordInstance->setData($row)->setModuleFromInstance($moduleModel);
				$recordsCount++;
			}
		}
		return $matchingRecords;
	}

	public static function getInstanceFromRepairReceivingReport($parentRecordModel) {
		$recordModel = Vtiger_Record_Model::getCleanInstance('FleetPORequest');
		$fieldMappingList = FleetPORequest_Record_Model::getRepairReceivingReportToFleetPORequestMappingFields();

		foreach ($fieldMappingList as $fieldMapping) {
			$repairreceivingreportField = $fieldMapping['repairreceivingreportField'];
			$FleetPORequestField = $fieldMapping['FleetPORequestField'];
			if ($repairreceivingreportField == 'asset_repairs') {
				$FleetPORequestData[$FleetPORequestField] = $parentRecordModel->get($repairreceivingreportField) . "\n\n" . $parentRecordModel->get('description');
			}
			else if (!empty ($repairreceivingreportField)) {
				$FleetPORequestData[$FleetPORequestField] = $parentRecordModel->get($repairreceivingreportField);
			} 
			else {
				$FleetPORequestData[$FleetPORequestField] = $fieldMapping['defaultValue'];
			}
		}

		$currentDate = date("Y-m-d");
		$FleetPORequestData['date_started'] = $currentDate;

		$recordModel->setData($FleetPORequestData);

		return $recordModel;
	}

	public static function getRepairReceivingReportToFleetPORequestMappingFields() {
		return array(
				array('repairreceivingreportField'=>'asset_name', 'FleetPORequestField'=>'vehicle_name', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'asset_number', 'FleetPORequestField'=>'plate_no', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'asset_assigned_to_name', 'FleetPORequestField'=>'driverid', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'', 'FleetPORequestField'=>'FleetPORequeststatuses', 'defaultValue'=>'Created'),
				array('repairreceivingreportField'=>'repairreceivingreportpriority', 'FleetPORequestField'=>'FleetPORequestpriorities', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'assigned_user_id', 'FleetPORequestField'=>'assigned_user_id', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'asset_repairs', 'FleetPORequestField'=>'description', 'defaultValue'=>'')
		);
	}

	public function updateAssetCurrentDetails() {
		$assetRecordModel = Vtiger_Record_Model::getInstanceById($this->get('asset_name'), 'Assets');
		
		if ($this->get('asset_new_company') > 0) {
			$assetRecordModel->set('company', $this->get('asset_new_company'));
		}

		if ($this->get('assetaccountabilitydepartment')) {
			$assetRecordModel->set('cf_925', $this->get('assetaccountabilitydepartment'));
		}

		if ($this->get('assetaccountabilitylocation')) {
			$assetRecordModel->set('cf_965', $this->get('assetaccountabilitylocation'));
		}

		if ($this->get('issued_to_employee_name') > 0) {
			$assetRecordModel->set('assigned_user_id', $this->get('issued_to_employee_name'));
		}

		if ($this->get('assetaccountabilityassetcondition')) {
			$assetRecordModel->set('assetaccountabilityassetcondition', $this->get('assetaccountabilityassetcondition'));
		}

		$assetRecordModel->set('mode', 'edit');
		$assetRecordModel->save();
	}
}