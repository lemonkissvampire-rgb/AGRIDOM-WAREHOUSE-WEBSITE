<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class FleetManagement_BasicAjax_Action extends Vtiger_BasicAjax_Action {

	public function process(Vtiger_Request $request) {
		$searchValue = $request->get('search_value');
		$searchModule = $request->get('search_module');

		$parentRecordId = $request->get('parent_id');
		$parentModuleName = $request->get('parent_module');
		$relatedModule = $request->get('module');

		$records = FleetManagement_Record_Model::getSearchResult($searchValue, $searchModule);

		//Supporting sequence based search in updation of Inventory record
		$isLineItem = false;

		$baseRecordId = $request->get('base_record');
		$result = array();
		foreach($records as $moduleName => $recordModels) {
			foreach($recordModels as $recordModel) {
				if($recordModel->getId() != $baseRecordId) {
					$recordLabel = decode_html($recordModel->getName());
					if ($isLineItem) {
						$recordLabel = $recordModel->get($fieldName)." - $recordLabel";
					}
					$result[] = array('label' => $recordLabel, 'value' => $recordLabel, 'id' => $recordModel->getId());
				}
			}
		}

		$response = new Vtiger_Response();
		$response->setResult($result);
		$response->emit();
	}
}
