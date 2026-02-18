<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class StockTransfer_Record_Model extends Vtiger_Record_Model {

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

	public function getItemsToTransfer() {
		global $adb;

		$recordId = $this->getId();

		$stockTransferItems = [];
		
		$sql = "SELECT 
					si.stocktransferid,
					si.item_crmid,
					si.item_module,
					si.item_transfer_quantity,
					CASE 
						WHEN si.item_module = 'Products' THEN p.product_no
						WHEN si.item_module = 'Assets'  THEN a.asset_no
					END AS item_module_no,
					CASE 
						WHEN si.item_module = 'Products' THEN p.productcode
						WHEN si.item_module = 'Assets' AND acf.cf_957 != '' THEN acf.cf_957
						WHEN si.item_module = 'Assets' THEN acf.cf_955
					END AS item_product_code,
					CASE
						WHEN si.item_module = 'Products' THEN p.productname
						WHEN si.item_module = 'Assets'  THEN a.assetname
					END AS item_name_display
				FROM vtiger_stocktransfer_items si
				LEFT JOIN vtiger_products p 
					ON si.item_module = 'Products' AND p.productid = si.item_crmid
				LEFT JOIN vtiger_productcf pcf 
					ON p.productid = pcf.productid
				LEFT JOIN vtiger_assets a 
					ON si.item_module = 'Assets' AND a.assetsid = si.item_crmid
				LEFT JOIN vtiger_assetscf acf 
					ON a.assetsid = acf.assetsid
				WHERE si.stocktransferid = ?";
		$params = array($recordId);
		$result = $adb->pquery($sql, $params);
		
		if ($adb->num_rows($result) > 0) {
			for ($i = 0; $i < $adb->num_rows($result); $i++) {
				$stockTransferItems[$i]['stocktransferid']      = $adb->query_result($result, $i, 'stocktransferid');
				$stockTransferItems[$i]['item_crmid']           = $adb->query_result($result, $i, 'item_crmid');
				$stockTransferItems[$i]['item_module']          = $adb->query_result($result, $i, 'item_module');
				$stockTransferItems[$i]['item_transfer_quantity']= $adb->query_result($result, $i, 'item_transfer_quantity');
				$stockTransferItems[$i]['item_module_no']       = $adb->query_result($result, $i, 'item_module_no');
				$stockTransferItems[$i]['item_product_code']    = $adb->query_result($result, $i, 'item_product_code');
				$stockTransferItems[$i]['item_name_display']    = $adb->query_result($result, $i, 'item_name_display');
			}
		}

		return $stockTransferItems;
	}

	public function saveItemsToTransfer(Vtiger_Request $request) {
		global $adb;

		$recordId = $this->getId() ? $this->getId() : 0;
		$item_name_values = $request->get('item_name_value') ? $request->get('item_name_value') : [];
		$item_module_values = $request->get('item_module_value') ? $request->get('item_module_value') : [];
		$item_transfer_quantity_values = $request->get('item_transfer_quantity_value') ? $request->get('item_transfer_quantity_value') : [];

		array_pop($item_name_values);
		array_pop($item_name_values);
		array_pop($item_module_values);
		array_pop($item_module_values);
		array_pop($item_transfer_quantity_values);

		$itemsToSave = [];
		for ($i = 0; $i < count($item_name_values); $i++) {
			if ($item_name_values[$i] > 0) {
				$itemsToSave[$i]['stocktransferid'] = $recordId ? $recordId : 0;
				$itemsToSave[$i]['item_crmid'] = $item_name_values[$i] ? $item_name_values[$i] : 0;
				$itemsToSave[$i]['item_module'] = $item_module_values[$i] ? $item_module_values[$i] : '';

				if ($itemsToSave[$i]['item_module'] == 'Assets') {
					$itemsToSave[$i]['item_transfer_quantity'] = 1;
				}
				else {
					$itemsToSave[$i]['item_transfer_quantity'] = $item_transfer_quantity_values[$i] ? $item_transfer_quantity_values[$i] : 0;
				}
			}
		}

		$sql = "DELETE FROM vtiger_stocktransfer_items
				WHERE stocktransferid = ?";
		$params = array($recordId);
		$adb->pquery($sql, $params);

		if (count($itemsToSave) > 0) {
			foreach ($itemsToSave as $item) {
				$sql = "INSERT INTO vtiger_stocktransfer_items
						(stocktransferid, item_crmid, item_module, item_transfer_quantity)
						VALUES (?, ?, ?, ?)";
				$params = array($item['stocktransferid'], $item['item_crmid'], $item['item_module'], $item['item_transfer_quantity']);
				$adb->pquery($sql, $params);
			}
		}
	}

	public function transferStocks() {
		global $adb;

		$recordId = $this->getId();

		$stockTransferType = $this->get('stock_transfer_type');
		$oldStorageLocation = $this->get('old_storage_location');
		$newStorageLocation = $this->get('new_storage_location');

		$stockTransferItems = $this->getItemsToTransfer();

		if ($oldStorageLocation != '' && $newStorageLocation != '') {
			if ($stockTransferType == 'Products') {
				foreach ($stockTransferItems as $item) {
					$itemCrmId = $item['item_crmid'];
					$itemModule = $item['item_module'];
					$itemTransferQuantity = $item['item_transfer_quantity'];
					
					$sql = "UPDATE vtiger_products_locations_quantities pls
							SET pls.qtyinstock = pls.qtyinstock - ?
							WHERE pls.productid = ? AND pls.cf_859 = ?";
					$params = array($itemTransferQuantity, $itemCrmId, $oldStorageLocation);
					$adb->pquery($sql, $params);

					$sql = "SELECT pls.cf_859
							FROM vtiger_products_locations_quantities pls
							WHERE pls.productid = ? AND pls.cf_859 = ?";
					$params = array($itemCrmId, $newStorageLocation);
					$result = $adb->pquery($sql, $params);

					$rowCount = $adb->num_rows($result);
					if ($rowCount > 0) {
						$sql = "UPDATE vtiger_products_locations_quantities pls
								SET pls.qtyinstock = pls.qtyinstock + ?
								WHERE pls.productid = ? AND pls.cf_859 = ?";
						$params = array($itemTransferQuantity, $itemCrmId, $newStorageLocation);
						$adb->pquery($sql, $params);
					}
					else {
						$sql = "INSERT INTO vtiger_products_locations_quantities
								(productid, cf_859, qtyinstock)
								VALUES (?, ?, ?)";
						$params = array($itemCrmId, $newStorageLocation, $itemTransferQuantity);
						$adb->pquery($sql, $params);
					}

					$sql = "UPDATE vtiger_products p
							SET p.total_qtyinstock = (
								SELECT SUM(plq.qtyinstock)
								FROM vtiger_products_locations_quantities plq
								WHERE plq.productid = p.productid
							)
							WHERE p.productid = ?";
					$params = array($itemCrmId);
					$adb->pquery($sql, $params);
				}
			}
			else if ($stockTransferType == 'Assets') {
				foreach ($stockTransferItems as $item) {
					$itemCrmId = $item['item_crmid'];
					$itemModule = $item['item_module'];

					$assetsRecordModel = Vtiger_Record_Model::getInstanceById($itemCrmId, 'Assets');
					$assetsRecordModel->set('cf_965', $newStorageLocation);
					$assetsRecordModel->set('mode', 'edit');
					$assetsRecordModel->save();
				}
			}

			$sql = "UPDATE vtiger_stocktransfer
					SET is_transferred = '1'
					WHERE stocktransferid = ?";
			$params = array($recordId);
			$adb->pquery($sql, $params);
		}
	}
}