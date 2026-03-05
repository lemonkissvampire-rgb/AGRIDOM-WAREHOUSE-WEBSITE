<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Liquidation_Record_Model extends Vtiger_Record_Model {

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

	public function getLiquidationInvoices() {
		global $adb;

		$recordId = $this->getId();

		$liquidationInvoiceItems = [];
		
		$sql = "SELECT 
					li.invoice_date as 'invoice_date',
					li.invoice_no as 'invoice_no',
					li.organization as 'invoice_organization_value',
					a.accountname as 'invoice_organization_display',
					li.address as 'invoice_address',
					li.description as 'invoice_description',
					li.price as 'invoice_price',
					li.input_vat as 'invoice_input_vat',
					li.amount as 'invoice_amount_value',
					FORMAT(li.amount, 2) as 'invoice_amount_display'
				FROM vtiger_liquidation l
				LEFT JOIN vtiger_liquidationcf lcf 
					ON l.liquidationid = lcf.liquidationid
				LEFT JOIN vtiger_liquidation_invoices li 
					ON l.liquidationid = li.liquidationid
				LEFT JOIN vtiger_account a
					ON li.organization = a.accountid
				LEFT JOIN vtiger_accountscf acf 
					ON a.accountid = acf.accountid
				WHERE li.liquidationid = ?";
		$params = array($recordId);
		$result = $adb->pquery($sql, $params);
		
		if ($adb->num_rows($result) > 0) {
			for ($i = 0; $i < $adb->num_rows($result); $i++) {
				$liquidationInvoiceItems[$i]['invoice_date']      = $adb->query_result($result, $i, 'invoice_date');
				$liquidationInvoiceItems[$i]['invoice_no']           = $adb->query_result($result, $i, 'invoice_no');
				$liquidationInvoiceItems[$i]['invoice_organization_value']           = $adb->query_result($result, $i, 'invoice_organization_value');
				$liquidationInvoiceItems[$i]['invoice_organization_display']           = $adb->query_result($result, $i, 'invoice_organization_display');
				$liquidationInvoiceItems[$i]['invoice_address']           = $adb->query_result($result, $i, 'invoice_address');
				$liquidationInvoiceItems[$i]['invoice_description']           = $adb->query_result($result, $i, 'invoice_description');
				$liquidationInvoiceItems[$i]['invoice_price']           = $adb->query_result($result, $i, 'invoice_price');
				$liquidationInvoiceItems[$i]['invoice_input_vat']           = $adb->query_result($result, $i, 'invoice_input_vat');
				$liquidationInvoiceItems[$i]['invoice_amount_value']           = $adb->query_result($result, $i, 'invoice_amount_value');
				$liquidationInvoiceItems[$i]['invoice_amount_display']           = $adb->query_result($result, $i, 'invoice_amount_display');
			}
		}

		return $liquidationInvoiceItems;
	}

	public function saveLiquidationInvoices(Vtiger_Request $request) {
		global $adb;

		$recordId = $this->getId() ? $this->getId() : 0;
		$invoiceDates = $request->get('invoice_date', []);
		$invoiceNos = $request->get('invoice_no', []); 
		$invoiceOrganizations= $request->get('invoice_organization_value', []); 
		$invoiceAddresses = $request->get('invoice_address', []); 
		$invoiceDescriptions = $request->get('invoice_description', []); 
		$invoicePrices = $request->get('invoice_price', []); 
		$invoiceInputVats = $request->get('invoice_input_vat', []); 
		$invoiceAmounts = $request->get('invoice_amount', []);

		array_pop($invoiceDates);
		array_pop($invoiceNos);
		array_pop($invoiceOrganizations);
		array_pop($invoiceAddresses);
		array_pop($invoiceDescriptions);
		array_pop($invoicePrices);
		array_pop($invoiceInputVats);
		array_pop($invoiceAmounts);

		$itemsToSave = []; 
		
		foreach ($invoiceNos as $key => $invoiceNo) { 
			$itemsToSave[] = [ 
			'liquidationid' => $recordId > 0 ? $recordId : 0, 
			'invoice_date' => $invoiceDates[$key] ? $invoiceDates[$key] : '', 
			'invoice_no' => $invoiceNos[$key] ? $invoiceNos[$key] : '', 
			'invoice_organization'=> $invoiceOrganizations[$key] ? $invoiceOrganizations[$key] : '', 
			'invoice_address' => $invoiceAddresses[$key] ? $invoiceAddresses[$key] : '', 
			'invoice_description' => $invoiceDescriptions[$key] ? $invoiceDescriptions[$key] : '',
			'invoice_price' => $invoicePrices[$key] ? $invoicePrices[$key] : 0, 
			'invoice_input_vat' => $invoiceInputVats[$key] ? $invoiceInputVats[$key] : 0, 
			'invoice_amount' => $invoiceAmounts[$key] ? $invoiceAmounts[$key] : 0, 
			]; 
		}

		$sql = "DELETE FROM vtiger_liquidation_invoices
				WHERE liquidationid = ?";
		$params = array($recordId);
		$adb->pquery($sql, $params);

		if (count($itemsToSave) > 0) {
			foreach ($itemsToSave as $item) {
				$sql = "INSERT INTO vtiger_liquidation_invoices
						(liquidationid, invoice_date, invoice_no, organization, address, description, price, input_vat, amount)
						VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
				$params = array($item['liquidationid'], $item['invoice_date'], $item['invoice_no'], $item['invoice_organization'], $item['invoice_address'], $item['invoice_description'], $item['invoice_price'], $item['invoice_input_vat'], $item['invoice_amount']);
				$adb->pquery($sql, $params);
			}
		}

		$liquidationMoneyAmount = $request->get('liquidation_money_amount');
		$reimbursementMoneyAmount = $request->get('reimbursement_money_amount');

		$sql = "UPDATE vtiger_liquidation
				SET liquidation_money_amount = ?, reimbursement_money_amount = ?
				WHERE liquidationid = ?";
		$params = array($liquidationMoneyAmount, $reimbursementMoneyAmount, $recordId);
		$adb->pquery($sql, $params);
	}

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
}