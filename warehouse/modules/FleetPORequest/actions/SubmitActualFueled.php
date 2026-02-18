<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/


class FleetPORequest_SubmitActualFueled_Action extends Vtiger_Action_Controller {
	
	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');

		global $site_URL;
		global $adb;
		global $current_user;

		$currentUserDateFormat = $current_user->date_format;

		$actualQuantity = '';
		$price = '';
		$odometer = '';
		$result = array();

		if (!empty ($recordId)) {
			$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
			$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		}

		$itemName = $recordModel->get('fleetporequestitems') !== null ? $recordModel->get('fleetporequestitems') : '';

		$invoiceDate = $recordModel->get('invoice_date') !== null ? $recordModel->get('invoice_date') : '';
		if (!empty($invoiceDate)) {
			switch ($currentUserDateFormat) {
				case "dd-mm-yyyy":
				case "dd.mm.yyyy":
				case "dd/mm/yyyy":
					// Extract year, month, and day from yyyy-mm-dd
					list($year, $month, $day) = explode('-', $invoiceDate);
					$separator = substr($currentUserDateFormat, 2, 1); // Extract separator (-, ., or /)
					$formattedDateValue = "$day$separator$month$separator$year";
					break;
			
				case "mm-dd-yyyy":
					// Extract year, month, and day from yyyy-mm-dd
					list($year, $month, $day) = explode('-', $invoiceDate);
					$formattedDateValue = "$month-$day-$year";
					break;
			
				case "yyyy-mm-dd":
					$formattedDateValue = $invoiceDate; // Already in correct format
					break;
			
				default:
					$formattedDateValue = null; // Invalid format
					break;
			}
			$invoiceDate = $formattedDateValue;
		}

		$invoiceNo = $recordModel->get('invoice_no') !== null ? $recordModel->get('invoice_no') : '';
		$requestedQuantity = $recordModel->get('item_request_quantity') !== null ? rtrim(rtrim($recordModel->get('item_request_quantity'), '0'), '.') : '';
		$actualQuantity = $recordModel->get('item_actual_quantity') !== null ? rtrim(rtrim($recordModel->get('item_actual_quantity'), '0'), '.') : '';
		$unitType = $recordModel->get('fleetporequestitemunittype') !== null ? $recordModel->get('fleetporequestitemunittype') : '';
		$price = $recordModel->get('item_unit_price') !== null ? rtrim(rtrim($recordModel->get('item_unit_price'), '0'), '.') : '';
		$amount = $recordModel->get('item_amount') !== null ? rtrim(rtrim($recordModel->get('item_amount'), '0'), '.') : '';
		$actualOdometer = $recordModel->get('actual_odometer') !== null ? $recordModel->get('actual_odometer') : '';

		$sql = "SELECT name
				FROM vtiger_attachments
				WHERE attachmentsid = ?";
		$params = array($recordModel->get('invoice_copy'));
		$result = $adb->pquery($sql, $params);
		$invoiceCopyFileName = $result->fields['name'] ? $result->fields['name'] : '';

		$sql = "SELECT MAX(actual_odometer) as greatestOdometer
                FROM vtiger_fleetporequest
				INNER JOIN vtiger_crmentity ON vtiger_fleetporequest.fleetporequestid = vtiger_crmentity.crmid
				WHERE vtiger_crmentity.deleted = 0
                AND vehicle_name = ? AND fleetporequestid != ?";
        $params = array($recordModel->get('vehicle_name'), $recordId);
        $result = $adb->pquery($sql, $params);
        $greatestOdometer = $result->fields['greatestOdometer'] ? $result->fields['greatestOdometer'] : 0;

		$response = new Vtiger_Response();
        $response->setResult(array('ItemName' => $itemName,
								   'InvoiceDate' => $invoiceDate,
								   'InvoiceNo' => $invoiceNo,
								   'RequestedQuantity' => $requestedQuantity,
							       'ActualQuantity' => $actualQuantity,
								   'UnitType' => $unitType,
								   'Price' => $price,
								   'Amount' => $amount,
								   'ActualOdometer' => $actualOdometer,
								   'InvoiceCopyFileId' => $recordModel->get('invoice_copy'),
								   'InvoiceCopyFileName' => $invoiceCopyFileName,
								   'VehicleGreatestOdometer' => 0));
        $response->emit();
	}
	
}
