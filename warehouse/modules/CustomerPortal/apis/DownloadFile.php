<?php
/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ***********************************************************************************/

class CustomerPortal_DownloadFile extends CustomerPortal_API_Abstract {

	function process(CustomerPortal_API_Request $request) {
		global $adb, $current_user;
		$response = new CustomerPortal_API_Response();

		$parentId = $request->get('parentId');
		
		$recordId = $request->get('recordId');
		if (strpos($recordId, 'x') !== false) {
			if (preg_match('/x(\d+)/', $recordId, $matches)) {
				$recordId = $matches[1];
			}
		}

		$module = $request->get('module');
		$parentModule = $request->get('parentModule');

		$documentRecordModel = Vtiger_Record_Model::getInstanceById($recordId, $module);
		$fileContent = $documentRecordModel->portalDownloadFile();

		$response->setResult(array(
			'filetype' => $documentRecordModel->get('filetype'),
			'filename' => $documentRecordModel->get('filename'),
			'filesize' => $documentRecordModel->get('filesize'),
			'filecontent' => base64_encode($fileContent) // Encode binary data
		));
		
		return $response;
	}
}
