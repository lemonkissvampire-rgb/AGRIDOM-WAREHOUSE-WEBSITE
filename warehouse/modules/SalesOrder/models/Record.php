<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/**
 * Inventory Record Model Class
 */
class SalesOrder_Record_Model extends Inventory_Record_Model {

	function getCreateInvoiceUrl() {
		$invoiceModuleModel = Vtiger_Module_Model::getInstance('Invoice');

		return "index.php?module=".$invoiceModuleModel->getName()."&view=".$invoiceModuleModel->getEditViewName()."&salesorder_id=".$this->getId();
	}

	function getCreatePurchaseOrderUrl() {
		$purchaseOrderModuleModel = Vtiger_Module_Model::getInstance('PurchaseOrder');
		return "index.php?module=".$purchaseOrderModuleModel->getName()."&view=".$purchaseOrderModuleModel->getEditViewName()."&salesorder_id=".$this->getId();
	}

	/**
	 * Function to get Instance of Sales Order Record Model using Fleet Management Record Model
	 * @param  FleetManagement_Record_Model
	 * @return SalesOrder_Record_Model
	 */
	public static function getInstanceFromFleetManagement($parentRecordModel) {
		$recordModel = Vtiger_Record_Model::getCleanInstance('SalesOrder');
		$fieldMappingList = SalesOrder_Record_Model::getFleetManagementToSalesOrderMappingFields();

		// Load the module model
		$fleetManagementModuleModel = Vtiger_Module_Model::getInstance('FleetManagement');
		// Get the field model for 'vehicle_name'
		$vehicleNameFieldModel = $fleetManagementModuleModel->getField('vehicle_name');

		foreach ($fieldMappingList as $fieldMapping) {
			$fleetmanagementField = $fieldMapping['fleetmanagementField'];
			$salesorderField = $fieldMapping['salesorderField'];
			if ($fleetmanagementField == 'vehicle_name' && $salesorderField == 'subject') {
				$salesorderData[$salesorderField] = strip_tags($vehicleNameFieldModel->getDisplayValue($parentRecordModel->get($fleetmanagementField)));
			}
			else if (!empty ($fleetmanagementField)) {
				$salesorderData[$salesorderField] = $parentRecordModel->get($fleetmanagementField);
			} 
			else {
				$salesorderData[$salesorderField] = $fieldMapping['defaultValue'];
			}
		}

		$recordModel->setData($salesorderData);

		return $recordModel;
	}

	/**
	 * Function get List of Fields which are mapping from Fleet Management to Sales Order
	 * @return <array>
	 */
	public static function getFleetManagementToSalesOrderMappingFields() {
		return array(
			array('fleetmanagementField'=>'title', 'salesorderField'=>'subject', 'defaultValue'=>''),
			array('fleetmanagementField'=>'', 'salesorderField'=>'sostatus', 'defaultValue'=>'Created'),
			array('fleetmanagementField'=>'auto_shop_id', 'salesorderField'=>'account_id', 'defaultValue'=>''),
			array('fleetmanagementField'=>'assigned_user_id', 'salesorderField'=>'assigned_user_id', 'defaultValue'=>''),
			array('fleetmanagementField'=>'vehicle_name', 'salesorderField'=>'asset_name', 'defaultValue'=>''),
			array('fleetmanagementField'=>'plate_no', 'salesorderField'=>'asset_number', 'defaultValue'=>''),
			array('fleetmanagementField'=>'description', 'salesorderField'=>'description', 'defaultValue'=>'')
		);
	}

}