<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class FleetPORequest_QRCode_View extends Vtiger_Footer_View {

	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$secretKey = "sfgcqrcode29";
		$encryptedToken = $request->get('token');
   		$recordId = openssl_decrypt(base64_decode($encryptedToken), 'AES-256-CBC', $secretKey, 0, substr($secretKey, 0, 16));
		// Retrieve the record model by ID and module name
		$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);

		$result = array();
		$item = '';
		$poDate = '';
		$plateNo = '';
		$quantity = '';
		$description = '';
		$requestedBy = '';
		$approvedBy = '';

        if (!empty($recordId)) {
            // Retrieve the record model by ID and module name
            $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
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

		$poRequestDetails = ['item' => $item, 'poNo' => $poNo, 'poDate' => $poDate,
							 'plateNo' => $plateNo, 'fuelStation' => $fuelStation, 'quantity' => $quantity,
							 'description' => $description, 'requestedBy' => $requestedBy,
							 'approvedBy' => $approvedBy];

		$viewer = $this->getViewer($request);

		$viewer->assign('PO_REQUEST_DETAILS', $poRequestDetails);
		$viewer->view('QRCode.tpl', $moduleName);
	}

	function getHeaderScripts(Vtiger_Request $request) {
		$headerScriptInstances = parent::getHeaderScripts($request);

		$moduleName = $request->getModule();

		//Added to remove the module specific js, as they depend on inventory files
		$modulePopUpFile = 'modules.'.$moduleName.'.resources.Popup';
		$moduleEditFile = 'modules.'.$moduleName.'.resources.Edit';
		$moduleDetailFile = 'modules.'.$moduleName.'.resources.Detail';
		unset($headerScriptInstances[$modulePopUpFile]);
		unset($headerScriptInstances[$moduleEditFile]);
		unset($headerScriptInstances[$moduleDetailFile]);

		$jsFileNames = array(
			'modules.FleetPORequest.resources.Popup',
			'modules.FleetPORequest.resources.Detail',
			'modules.FleetPORequest.resources.Edit',
			"modules.$moduleName.resources.Detail",
		);
		$jsFileNames[] = $moduleEditFile;
		$jsFileNames[] = $modulePopUpFile;
		$jsScriptInstances = $this->checkAndConvertJsScripts($jsFileNames);
		$headerScriptInstances = array_merge($headerScriptInstances, $jsScriptInstances);
		return $headerScriptInstances;
	}
}
