<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/


class FleetPORequest_SaveActualFueled_Action extends Vtiger_Action_Controller {
	
	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');

		global $adb;
		global $current_user;

		$currentUserDateFormat = $current_user->date_format;
		$invoiceDate = $request->get('modal_invoice_date');
		switch ($currentUserDateFormat) {
			case "dd-mm-yyyy":
			case "dd.mm.yyyy":
			case "dd/mm/yyyy":
				$day = substr($invoiceDate, 0, 2);
				$month = substr($invoiceDate, 3, 2);
				$year = substr($invoiceDate, 6, 4);
				$formattedDateValue = "$year-$month-$day";
				break;
		
			case "mm-dd-yyyy":
				$month = substr($invoiceDate, 0, 2);
				$day = substr($invoiceDate, 3, 2);
				$year = substr($invoiceDate, 6, 4);
				$formattedDateValue = "$year-$month-$day";
				break;
		
			case "yyyy-mm-dd":
				$formattedDateValue = $invoiceDate; // Already in correct format
				break;
		
			default:
				$formattedDateValue = null;
				break;
		}
		$invoiceDate = $formattedDateValue;

		$invoiceNo = $request->get('modal_invoice_no');
		$actualOdometer = $request->get('modal_actual_odometer');
		$actualQuantity = $request->get('modal_item_actual_quantity');
		$price = $request->get('modal_price');
		$amount = $request->get('modal_amount');

		if (!empty ($recordId)) {
			$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
			$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

			$recordModel->set('item_actual_quantity', $actualQuantity);
			$recordModel->set('item_unit_price', $price);
			$recordModel->set('item_amount', $amount);
			$recordModel->set('invoice_date', $invoiceDate);
			$recordModel->set('invoice_no', $invoiceNo);
			$recordModel->set('actual_odometer', $actualOdometer);

			if ($request->get('invoiceCopyIsDeleted') == 1) {
				$recordModel->deleteImage($recordModel->get('invoice_copy'));
				$recordModel->set('invoice_copy', '');
			}

			$recordModel->set('mode', 'edit');
			$recordModel->save();

			if ($recordModel->get('vehicle_name') > 0 && $recordModel->get('actual_odometer') > 0) {
				$assetRecordModel = Vtiger_Record_Model::getInstanceById($recordModel->get('vehicle_name'), 'Assets');
				$assetRecordModel->set('cf_1726', $recordModel->get('actual_odometer'));
				$assetRecordModel->set('mode', 'edit');
				$assetRecordModel->save();

				$sql = "UPDATE vtiger_assets
						SET total_odometer = (
							SELECT MAX(actual_odometer) - MIN(actual_odometer)
							FROM vtiger_fleetporequest
							WHERE vehicle_name = ?
							AND actual_odometer IS NOT NULL
							AND actual_odometer != 0
						)
						WHERE assetsid = ?";
				$params = array($recordModel->get('vehicle_name'), $recordModel->get('vehicle_name'));
				$adb->pquery($sql, $params);
			}

			header("Location: ". $recordModel->getDetailViewUrl());
		}
	}
	
}
