<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

require_once 'libraries/phpqrcode/phpqrcode.php';


class FleetPORequest_GenerateQRCode_Action extends Vtiger_Action_Controller {
	
	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');

		global $site_URL;
		global $adb;

		$QRCodeImage = '';
		$result = array();
		$item = '';
		$poDate = '';
		$plateNo = '';
		$quantity = '';
		$description = '';
		$requestedBy = '';
		$approvedBy = '';

		if (!empty ($recordId)) {
			$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);

			$secretKey = "sfgcqrcode29"; // Keep this secure and consistent
			$encryptedToken = base64_encode(openssl_encrypt($recordId, 'AES-256-CBC', $secretKey, 0, substr($secretKey, 0, 16)));

			// URL to the form page
			$formUrl = $site_URL . 'index.php?module=FleetPORequest&view=QRCode&token='. urlencode($encryptedToken);

			// Start output buffering
			ob_start();
			// Generate the QR code, which will be outputted to the buffer
			QRcode::png($formUrl);
			// Get the contents of the output buffer
			$imageData = ob_get_contents();
			// End and clean the buffer
			ob_end_clean();

			// Convert the image data to a base64 string
			$QRCodeImage = 'data:image/png;base64,' . base64_encode($imageData);

			$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
            // Get all fields for the module
            $fields = $moduleModel->getFields();
            // Loop through fields and get display value for each
            foreach ($fields as $fieldName => $fieldModel) {
                if ($fieldModel->isViewable()) { // Check if the field is viewable
                    $value = $recordModel->get($fieldName);
					if ($fieldName == 'po_request_date') {
						$displayValue = $value;
					}
					else {
						$displayValue = strip_tags($fieldModel->getDisplayValue($value, $recordId));
					}

                    // Add field name and display value to the result array
                    $result[$fieldName] = $displayValue;
                }
            }
		}

		$item = $result['fleetporequestitems'] ? $result['fleetporequestitems'] : '';
		$poNo = $result['fleetporequest_no'] ? $result['fleetporequest_no'] : '';
		$poDate = $result['po_request_date'] ? $result['po_request_date'] : '';
		$plateNo = $result['plate_no'] ? $result['plate_no'] : '';
		$quantity = $result['item_request_quantity'] ? $result['item_request_quantity'] . ' ' . $result['fleetporequestitemunittype'] : '';
		$fuelStation = $result['auto_shop_id'] ? $result['auto_shop_id'] : '';
		$description = $result['description'] ? $result['description'] : '';
		$requestedBy = $result['requested_by'] ? $result['requested_by'] : '';
		$approvedBy = $result['approved_by'] ? $result['approved_by'] : '';

		$response = new Vtiger_Response();
        $response->setResult(array('QRCodeImage' => $QRCodeImage,
							       'Item' => $item,
								   'PONo' => $poNo,
								   'PODate' => $poDate,
								   'PlateNo' => $plateNo,
								   'Quantity' => $quantity,
								   'FuelStation' => $fuelStation,
								   'Description' => $description,
								   'RequestedBy' => $requestedBy,
								   'ApprovedBy' => $approvedBy));
        $response->emit();
	}
	
}
