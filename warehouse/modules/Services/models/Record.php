<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Services_Record_Model extends Products_Record_Model {

	function getCreateQuoteUrl() {
		$quotesModuleModel = Vtiger_Module_Model::getInstance('Quotes');

		return "index.php?module=".$quotesModuleModel->getName()."&view=".$quotesModuleModel->getEditViewName()."&service_id=".$this->getId().
				"&sourceModule=".$this->getModuleName()."&sourceRecord=".$this->getId()."&relationOperation=true";
	}

	function getCreateInvoiceUrl() {
		$invoiceModuleModel = Vtiger_Module_Model::getInstance('Invoice');

		return "index.php?module=".$invoiceModuleModel->getName()."&view=".$invoiceModuleModel->getEditViewName()."&service_id=".$this->getId().
				"&sourceModule=".$this->getModuleName()."&sourceRecord=".$this->getId()."&relationOperation=true";
	}

	function getCreatePurchaseOrderUrl() {
		$purchaseOrderModuleModel = Vtiger_Module_Model::getInstance('PurchaseOrder');

		return "index.php?module=".$purchaseOrderModuleModel->getName()."&view=".$purchaseOrderModuleModel->getEditViewName()."&service_id=".$this->getId().
				"&sourceModule=".$this->getModuleName()."&sourceRecord=".$this->getId()."&relationOperation=true";
	}

	function getCreateSalesOrderUrl() {
		$salesOrderModuleModel = Vtiger_Module_Model::getInstance('SalesOrder');

		return "index.php?module=".$salesOrderModuleModel->getName()."&view=".$salesOrderModuleModel->getEditViewName()."&service_id=".$this->getId().
				"&sourceModule=".$this->getModuleName()."&sourceRecord=".$this->getId()."&relationOperation=true";
	}
	
	/**
	 * Function to get acive status of record
	 */
	public function getActiveStatusOfRecord(){
		$activeStatus = $this->get('discontinued');
		if($activeStatus){
			return $activeStatus;
		}
		$recordId = $this->getId();
		$db = PearDatabase::getInstance();
		$result = $db->pquery('SELECT discontinued FROM vtiger_service WHERE serviceid = ?',array($recordId));
		$activeStatus = $db->query_result($result, 'discontinued');
		return $activeStatus;
	}

	/**
	 * Function to get Instance of Service Record Model using Technical Receiving RecordModel
	 * @param  Technical_Record_Model
	 * @return Services_Record_Model
	 */
	public static function getInstanceFromTechnicalReceiving($parentRecordModel) {
		$recordModel = Vtiger_Record_Model::getCleanInstance('Services');
		$fieldMappingList = Services_Record_Model::getTechnicalReceivingToServiceMappingFields();

		foreach ($fieldMappingList as $fieldMapping) {
			$technicalreceivingField = $fieldMapping['technicalreceivingField'];
			$serviceField = $fieldMapping['serviceField'];
			if (!empty ($technicalreceivingField)) {
				$serviceData[$serviceField] = $parentRecordModel->get($technicalreceivingField);
			} else {
				$serviceData[$serviceField] = $fieldMapping['defaultValue'];
			}
		}

		$currentDate = date("Y-m-d");
		$serviceData['start_date'] = $currentDate;

		$currentTimeInManila = (new DateTime('now', new DateTimeZone('Asia/Manila')))->format('H:i');
		$serviceData['cf_919'] = $currentTimeInManila;

		$recordModel->setData($serviceData);

		return $recordModel;
	}

	/**
	 * Function get List of Fields which are mapping from Technical Receiving to Service
	 * @return <array>
	 */
	public static function getTechnicalReceivingToServiceMappingFields() {
		return array(
				array('technicalreceivingField'=>'title', 'serviceField'=>'servicename', 'defaultValue'=>''),
				array('technicalreceivingField'=>'', 'serviceField'=>'discontinued', 'defaultValue'=>'1'),
				array('technicalreceivingField'=>'technician_name', 'serviceField'=>'assigned_user_id', 'defaultValue'=>''),
				array('technicalreceivingField'=>'cf_897', 'serviceField'=>'cf_861', 'defaultValue'=>''),
				array('technicalreceivingField'=>'incident_investigation_no', 'serviceField'=>'cf_941', 'defaultValue'=>''),
				array('technicalreceivingField'=>'description', 'serviceField'=>'description', 'defaultValue'=>'')
		);
	}

	public static function getInstanceFromRepairReceivingReport($parentRecordModel) {
		$recordModel = Vtiger_Record_Model::getCleanInstance('Services');
		$fieldMappingList = Services_Record_Model::getRepairReceivingReportToServiceMappingFields();

		foreach ($fieldMappingList as $fieldMapping) {
			$repairreceivingreportField = $fieldMapping['repairreceivingreportField'];
			$serviceField = $fieldMapping['serviceField'];
			if (!empty ($repairreceivingreportField)) {
				$serviceData[$serviceField] = $parentRecordModel->get($repairreceivingreportField);
			} else {
				$serviceData[$serviceField] = $fieldMapping['defaultValue'];
			}
		}

		$currentDate = date("Y-m-d");
		$serviceData['start_date'] = $currentDate;

		$currentTimeInManila = (new DateTime('now', new DateTimeZone('Asia/Manila')))->format('H:i');
		$serviceData['cf_919'] = $currentTimeInManila;

		$recordModel->setData($serviceData);

		return $recordModel;
	}

	public static function getRepairReceivingReportToServiceMappingFields() {
		return array(
				array('repairreceivingreportField'=>'subject', 'serviceField'=>'servicename', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'', 'serviceField'=>'discontinued', 'defaultValue'=>'1'),
				array('repairreceivingreportField'=>'assigned_user_id', 'serviceField'=>'assigned_user_id', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'incident_investigation_no', 'serviceField'=>'cf_941', 'defaultValue'=>''),
				array('repairreceivingreportField'=>'description', 'serviceField'=>'description', 'defaultValue'=>'')
		);
	}
	
}
