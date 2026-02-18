<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class FleetManagement_Record_Model extends Vtiger_Record_Model {

	/**
	 * Function to get the Display Name for the record
	 * @return <String> - Entity Display Name for the record
	 */
	public function getDisplayName() {
		return Vtiger_Util_Helper::getRecordName($this->getId());
	}

	/**
	 * Function to get URL for Convert Service
	 * @return <String>
	 */
	public function getConvertSalesOrderUrl() {
		return "index.php?module=".$this->getModuleName()."&action=ConvertSalesOrder&record=".$this->getId();
	}

	function getCreateServiceContractUrl() {
		$serviceContractsModuleModel = Vtiger_Module_Model::getInstance('ServiceContracts');

		return "index.php?module=".$serviceContractsModuleModel->getName()."&view=".$serviceContractsModuleModel->getEditViewName()."&fleetmanagement_id=".$this->getId().
				"&sourceModule=".$this->getModuleName()."&sourceRecord=".$this->getId()."&relationOperation=true";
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
		$recordModel = Vtiger_Record_Model::getCleanInstance('FleetManagement');
		$fieldMappingList = FleetManagement_Record_Model::getRepairReceivingReportToFleetManagementMappingFields();

		foreach ($fieldMappingList as $fieldMapping) {
			$repairreceivingreportField = $fieldMapping['repairreceivingreportField'];
			$fleetmanagementField = $fieldMapping['fleetmanagementField'];
			if ($repairreceivingreportField == 'asset_repairs') {
				$fleetmanagementData[$fleetmanagementField] = $parentRecordModel->get($repairreceivingreportField) . "\n\n" . $parentRecordModel->get('description');
			}
			else if (!empty ($repairreceivingreportField)) {
				$fleetmanagementData[$fleetmanagementField] = $parentRecordModel->get($repairreceivingreportField);
			} 
			else {
				$fleetmanagementData[$fleetmanagementField] = $fieldMapping['defaultValue'];
			}
		}

		$currentDate = date("Y-m-d");
		$fleetmanagementData['date_started'] = $currentDate;

		$recordModel->setData($fleetmanagementData);

		return $recordModel;
	}

	public static function getRepairReceivingReportToFleetManagementMappingFields() {
		return array(
				array('repairreceivingreportField'=>'asset_name', 'fleetmanagementField'=>'vehicle_name', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'asset_number', 'fleetmanagementField'=>'plate_no', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'asset_assigned_to_name', 'fleetmanagementField'=>'driverid', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'', 'fleetmanagementField'=>'fleetmanagementstatuses', 'defaultValue'=>'Created'),
				array('repairreceivingreportField'=>'repairreceivingreportpriority', 'fleetmanagementField'=>'fleetmanagementpriorities', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'assigned_user_id', 'fleetmanagementField'=>'assigned_user_id', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'asset_repairs', 'fleetmanagementField'=>'description', 'defaultValue'=>'')
		);
	}

	public static function getFleetPORequestToFleetManagementMappingFields() {
		return array(
				array('fleetporequestField'=>'title', 'fleetmanagementField'=>'title', 'defaultValue'=>''),
				array('fleetporequestField'=>'', 'fleetmanagementField'=>'form_date', 'defaultValue'=>date("Y-m-d")),
				array('fleetporequestField'=>'vehicle_name', 'fleetmanagementField'=>'vehicle_name', 'defaultValue'=>''),
				array('fleetporequestField'=>'plate_no', 'fleetmanagementField'=>'plate_no', 'defaultValue'=>''),
				array('fleetporequestField'=>'driverid', 'fleetmanagementField'=>'driverid', 'defaultValue'=>''),
				array('fleetporequestField'=>'cf_933', 'fleetmanagementField'=>'cf_933', 'defaultValue'=>''),
				array('fleetporequestField'=>'cf_925', 'fleetmanagementField'=>'cf_925', 'defaultValue'=>''),
				array('fleetporequestField'=>'fleetporequeststatuses', 'fleetmanagementField'=>'fleetmanagementstatuses', 'defaultValue'=>''),
				array('fleetporequestField'=>'fleetporequestpriorities', 'fleetmanagementField'=>'fleetmanagementpriorities', 'defaultValue'=>''),
				array('fleetporequestField'=>'assigned_user_id', 'fleetmanagementField'=>'assigned_user_id', 'defaultValue'=>''),
				array('fleetporequestField'=>'auto_shop_id', 'fleetmanagementField'=>'auto_shop_id', 'defaultValue'=>''),
				array('fleetporequestField'=>'po_no', 'fleetmanagementField'=>'po_no', 'defaultValue'=>''),
				array('fleetporequestField'=>'description', 'fleetmanagementField'=>'description', 'defaultValue'=>'')
		);
	}

	public static function getInstanceFromFleetPORequest($parentRecordModel) {
		$recordModel = Vtiger_Record_Model::getCleanInstance('FleetManagement');
		$fieldMappingList = FleetManagement_Record_Model::getFleetPORequestToFleetManagementMappingFields();

		foreach ($fieldMappingList as $fieldMapping) {
			$fleetporequestField = $fieldMapping['fleetporequestField'];
			$fleetmanagementField = $fieldMapping['fleetmanagementField'];
			if ($fleetporequestField == 'description') {
				$fleetmanagementData[$fleetmanagementField] = $parentRecordModel->get($fleetporequestField) . "\n\n" . $parentRecordModel->get('remarks');
			}
			else if (!empty ($fleetporequestField)) {
				$fleetmanagementData[$fleetmanagementField] = $parentRecordModel->get($fleetporequestField);
			} 
			else {
				$fleetmanagementData[$fleetmanagementField] = $fieldMapping['defaultValue'];
			}
		}

		$recordModel->setData($fleetmanagementData);

		return $recordModel;
	}

	public static function getServiceContractsInstanceFromFleetManagement($sourceRecordId, $serviceContractsRecordModel) {
		$fieldMappingList = FleetManagement_Record_Model::getFleetManagementToServiceContractsMappingFields();
		$fleetManagementRecordModel	= Vtiger_Record_Model::getInstanceById($sourceRecordId, 'FleetManagement'); 

		foreach ($fieldMappingList as $fieldMapping) {
			$fleetmanagementField = $fieldMapping['fleetmanagementField'];
			$servicecontractsField = $fieldMapping['servicecontractsField'];
			$defaultValue = $fieldMapping['defaultValue'];

			if ($fleetmanagementField == 'vehicle_name') {
				$serviceContractsRecordModel->set($servicecontractsField, strip_tags($fleetManagementRecordModel->getDisplayValue($fleetmanagementField) . ' ' . $fleetManagementRecordModel->get('fleetmanagement_no')));
			}
			else if (!empty($fleetmanagementField)) {
				$serviceContractsRecordModel->set($servicecontractsField, $fleetManagementRecordModel->get($fleetmanagementField));
			} 
			else {
				$serviceContractsRecordModel->set($servicecontractsField, $defaultValue);
			}
		}

		return $serviceContractsRecordModel;
	}

	public static function getFleetManagementToServiceContractsMappingFields() {
		return array(
				array('fleetmanagementField'=>'vehicle_name', 'servicecontractsField'=>'subject', 'defaultValue'=>''),
				array('fleetmanagementField'=>'', 'servicecontractsField'=>'form_date', 'defaultValue'=>date("Y-m-d")),
				array('fleetmanagementField'=>'cf_933', 'servicecontractsField'=>'cf_933', 'defaultValue'=>''),
				array('fleetmanagementField'=>'cf_925', 'servicecontractsField'=>'cf_925', 'defaultValue'=>''),
				array('fleetmanagementField'=>'fleetmanagementstatuses', 'servicecontractsField'=>'contract_status', 'defaultValue'=>''),
				array('fleetmanagementField'=>'fleetmanagementpriorities', 'servicecontractsField'=>'contract_priority', 'defaultValue'=>''),
				array('fleetmanagementField'=>'auto_shop_id', 'servicecontractsField'=>'sc_related_to', 'defaultValue'=>''),
				array('fleetmanagementField'=>'assignment_location', 'servicecontractsField'=>'service_provider_address', 'defaultValue'=>''),
				array('fleetmanagementField'=>'description', 'servicecontractsField'=>'description', 'defaultValue'=>''),
				array('fleetmanagementField'=>'date_started', 'servicecontractsField'=>'start_date', 'defaultValue'=>''),
				array('fleetmanagementField'=>'date_finished', 'servicecontractsField'=>'end_date', 'defaultValue'=>'')
		);
	}

	public function updateRepairReceivingReport() {
		global $adb;

		$recordModel = $this;
		$recordId = $recordModel->getId();

		$sql = "SELECT relcrmid 
				FROM vtiger_crmentityrel
				WHERE module = 'FleetManagement' AND relmodule = 'RepairReceivingReport' AND crmid = ?";
		$params = array($recordId);
		$result = $adb->pquery($sql, $params);

		$relatedRepairReceivingIds = [];
		while($row = $adb->fetchByAssoc($result)) {
			$relatedRepairReceivingIds[] = $row['relcrmid'];
		}

		if(count($relatedRepairReceivingIds) > 0) {
			foreach ($relatedRepairReceivingIds as $id) {
				$repairReceivingReportModel = Vtiger_Record_Model::getInstanceById($id, 'RepairReceivingReport');
				$repairReceivingReportModel->set('repairreceivingreportstatus', 'Close');
				$repairReceivingReportModel->set('mode', 'edit');
				$repairReceivingReportModel->save();
			}
		}
	}
}