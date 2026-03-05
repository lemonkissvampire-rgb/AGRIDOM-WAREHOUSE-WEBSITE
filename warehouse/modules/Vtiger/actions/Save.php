<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

require_once('include/utils/utils.php');

class Vtiger_Save_Action extends Vtiger_Action_Controller {

	public function requiresPermission(\Vtiger_Request $request) {
		$permissions = parent::requiresPermission($request);
		$moduleParameter = $request->get('source_module');
		if (!$moduleParameter) {
			$moduleParameter = 'module';
		}else{
			$moduleParameter = 'source_module';
		}
		$record = $request->get('record');
		$recordId = $request->get('id');
		if (!$record) {
			$recordParameter = '';
		}else{
			$recordParameter = 'record';
		}
		$actionName = ($record || $recordId) ? 'EditView' : 'CreateView';
        $permissions[] = array('module_parameter' => $moduleParameter, 'action' => 'DetailView', 'record_parameter' => $recordParameter);
		$permissions[] = array('module_parameter' => $moduleParameter, 'action' => $actionName, 'record_parameter' => $recordParameter);
		return $permissions;
	}
	
	public function checkPermission(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$record = $request->get('record');

		$nonEntityModules = array('Users', 'Events', 'Calendar', 'Portal', 'Reports', 'Rss', 'EmailTemplates');
		if ($record && !in_array($moduleName, $nonEntityModules)) {
			$recordEntityName = getSalesEntityType($record);
			if ($recordEntityName !== $moduleName) {
				throw new AppException(vtranslate('LBL_PERMISSION_DENIED'));
			}
		}
		return parent::checkPermission($request);
	}
	
	public function validateRequest(Vtiger_Request $request) {
		return $request->validateWriteAccess();
	}

	public function process(Vtiger_Request $request) {
		try {
			$recordModel = $this->saveRecord($request);
			if ($request->get('returntab_label')){
				$loadUrl = 'index.php?'.$request->getReturnURL();
			} else if($request->get('relationOperation')) {
				$parentModuleName = $request->get('sourceModule');
				$parentRecordId = $request->get('sourceRecord');
				$parentRecordModel = Vtiger_Record_Model::getInstanceById($parentRecordId, $parentModuleName);
				//TODO : Url should load the related list instead of detail view of record
				$loadUrl = $parentRecordModel->getDetailViewUrl();
			} else if ($request->get('returnToList')) {
				$loadUrl = $recordModel->getModule()->getListViewUrl();
			} else if ($request->get('returnmodule') && $request->get('returnview')) {
				$loadUrl = 'index.php?'.$request->getReturnURL();
			} else {
				$loadUrl = $recordModel->getDetailViewUrl();
			}
			//append App name to callback url
			//Special handling for vtiger7.
			$appName = $request->get('appName');
			if(strlen($appName) > 0){
				$loadUrl = $loadUrl.$appName;
			}
			header("Location: $loadUrl");
		} catch (DuplicateException $e) {
			$requestData = $request->getAll();
			$moduleName = $request->getModule();
			unset($requestData['action']);
			unset($requestData['__vtrftk']);

			if ($request->isAjax()) {
				$response = new Vtiger_Response();
				$response->setError($e->getMessage(), $e->getDuplicationMessage(), $e->getMessage());
				$response->emit();
			} else {
				$requestData['view'] = 'Edit';
				$requestData['duplicateRecords'] = $e->getDuplicateRecordIds();
				$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

				global $vtiger_current_version;
				$viewer = new Vtiger_Viewer();

				$viewer->assign('REQUEST_DATA', $requestData);
				$viewer->assign('REQUEST_URL', $moduleModel->getCreateRecordUrl().'&record='.$request->get('record'));
				$viewer->view('RedirectToEditView.tpl', 'Vtiger');
			}
		} catch (Exception $e) {
			throw new Exception($e->getMessage());
		}
	}

	/**
	 * Function to save record
	 * @param <Vtiger_Request> $request - values of the record
	 * @return <RecordModel> - record Model of saved record
	 */
	public function saveRecord($request) {
		global $adb;

		$recordModel = $this->getRecordModelFromRequest($request);
		if ($request->get('module') == 'FleetPORequest' && $request->get('invoiceCopyIsDeleted') == 1) {
			$recordModel->deleteImage($recordModel->get('invoice_copy'));
			$recordModel->set('invoice_copy', '');
		}
		if($request->get('imgDeleted')) {
			$imageIds = $request->get('imageid');
			foreach($imageIds as $imageId) {
				$status = $recordModel->deleteImage($imageId, $request->get('field'));
			}
		}
		if($request->get('module') == 'Users' && $request->get('action') == 'SaveAjax' && ($request->get('field') == 'rpas_no_exp_date' || $request->get('field') == 'drivers_license_no_exp_date')) {
			$formattedDateForDB = getValidDBInsertDateTimeValue($request->get('value'));
			$fieldName = $request->get('field');
			$recordModel->set($fieldName, $formattedDateForDB);
		}
		else if($request->get('module') == 'Users' && $request->get('action') == 'Save' && ($request->get('rpas_no_exp_date') || $request->get('drivers_license_no_exp_date'))) {
			$formattedDateForDB = getValidDBInsertDateTimeValue($request->get('rpas_no_exp_date'));
			$recordModel->set('rpas_no_exp_date', $formattedDateForDB);
			$formattedDateForDB = getValidDBInsertDateTimeValue($request->get('drivers_license_no_exp_date'));
			$recordModel->set('drivers_license_no_exp_date', $formattedDateForDB);
		}
		if ($request->get('module') == 'StockTransfer' && $request->get('action') == 'Save') {
			$stockTransferType = $request->get('stockTransferType');
			$recordModel->set('stock_transfer_type', $stockTransferType);
		}

		$recordModel->save();

		if ($request->get('module') == 'AssetAccountability' && $request->get('action') == 'Save' && $request->get('recentlyApproved') == "true") {
			$recordModel->updateAssetCurrentDetails();
		}
		else if ($request->get('module') == 'FleetPORequest' && $recordModel->get('vehicle_name') > 0 && $recordModel->get('actual_odometer') > 0) {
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
		else if ($request->get('module') == 'SprayingReports' && $request->get('action') == 'Save' && $recordModel->get('aircraft_rpu_no') != '') {
			$recordModel->updateDroneTotalFlightHours();
		}
		else if ($request->get('module') == 'FleetManagement' && $recordModel->get('fleetmanagementstatuses') == 'Served') {
			$recordModel->updateRepairReceivingReport();
		}
		else if ($request->get('module') == 'TechnicalReleasing' && ($recordModel->get('technicalstatus') == 'Released' || $recordModel->get('technicalstatus') == 'Closed')) {
			$recordModel->updateTechnicalReceiving();
		}
		else if ($request->get('module') == 'StockTransfer') {
			if ($request->get('action') == 'Save') {
				$recordModel->saveItemsToTransfer($request);
			}

			if ($recordModel->get('approve') == 'on' || $recordModel->get('approve') == '1') {
				$recordModel->transferStocks();
			}
		}
		else if ($request->get('module') == 'Liquidation') {
			if ($request->get('action') == 'Save') {
				$recordModel->saveLiquidationInvoices($request);
			}
		}

		if($request->get('relationOperation')) {
			$parentModuleName = $request->get('sourceModule');
			$parentModuleModel = Vtiger_Module_Model::getInstance($parentModuleName);
			$parentRecordId = $request->get('sourceRecord');
			$relatedModule = $recordModel->getModule();
			$relatedRecordId = $recordModel->getId();
			if($relatedModule->getName() == 'Events'){
				$relatedModule = Vtiger_Module_Model::getInstance('Calendar');
			}

			$relationModel = Vtiger_Relation_Model::getInstance($parentModuleModel, $relatedModule);
			$relationModel->addRelation($parentRecordId, $relatedRecordId);
		}
		$this->savedRecordId = $recordModel->getId();
		return $recordModel;
	}

	/**
	 * Function to get the record model based on the request parameters
	 * @param Vtiger_Request $request
	 * @return Vtiger_Record_Model or Module specific Record Model instance
	 */
	protected function getRecordModelFromRequest(Vtiger_Request $request) {

		$moduleName = $request->getModule();
		$recordId = $request->get('record');

		global $current_user;

		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);

		if(!empty($recordId)) {
			$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
			$recordModel->set('id', $recordId);
			$recordModel->set('mode', 'edit');
		} else {
			$recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
			$recordModel->set('mode', '');
		}

		$fieldModelList = $moduleModel->getFields();
		foreach ($fieldModelList as $fieldName => $fieldModel) {
			$fieldValue = $request->get($fieldName, null);
			$fieldDataType = $fieldModel->getFieldDataType();
			if($fieldDataType == 'time' && $fieldValue !== null){
				$fieldValue = Vtiger_Time_UIType::getTimeValueWithSeconds($fieldValue);
			}
            $ckeditorFields = array('commentcontent', 'notecontent');
            if((in_array($fieldName, $ckeditorFields)) && $fieldValue !== null){
                $purifiedContent = vtlib_purify(decode_html($fieldValue));
                // Purify malicious html event attributes
                $fieldValue = purifyHtmlEventAttributes(decode_html($purifiedContent),true);
			}
			if($fieldValue !== null) {
				if(!is_array($fieldValue) && $fieldDataType != 'currency') {
					$fieldValue = trim($fieldValue);
				}
				if ($moduleName == 'FleetPORequest' && $fieldName == 'edit_remarks') {
					$editRemarksValue = $recordModel->get('edit_remarks');
					// Set the timezone to Philippines
					date_default_timezone_set('Asia/Manila');
					// Create a DateTime object with the current date and time
					$date = new DateTime();
					// Format the date as per the requirement
					$formatted_date = $date->format('F j, Y l \a\t h:i a');
					if (empty($editRemarksValue)) {
						$fieldValue = '<strong style="color: red;">' . $current_user->userlabel . ' Edited on ' . $formatted_date . '</strong>' 
            			. "<br><br>" 
						. "<strong>Reason for Editing: </strong>" . $fieldValue;
					}
					else {
						$fieldValue = $editRemarksValue 
						. "<br><br><br>" 
            			. '<strong style="color: red;">' . $current_user->userlabel . ' Edited on ' . $formatted_date . '</strong>' 
            			. "<br><br>" 
						. "<strong>Reason for Editing: </strong>" . $fieldValue;
					}
				}
				$recordModel->set($fieldName, $fieldValue);
			}
		}
		return $recordModel;
	}
}
