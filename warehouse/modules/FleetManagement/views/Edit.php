<?php

/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

class FleetManagement_Edit_View extends Vtiger_Edit_View {

	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');
		$recordModel = $this->record;
		$moduleModel = Vtiger_Module_Model::getInstance($moduleName);
		if(!$recordModel){
			if (!empty($recordId)) {
				$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
			} else {
				$recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
			}
			$this->record = $recordModel;
		}

		$viewer = $this->getViewer($request);

		global $adb;

		$productnameFieldModel = Vtiger_Field_Model::getInstance('productname', $moduleModel);
		$productNoFieldModel = Vtiger_Field_Model::getInstance('product_no', $moduleModel);
		$productCodeFieldModel = Vtiger_Field_Model::getInstance('productcode', $moduleModel);
		$productCategoryFieldModel = Vtiger_Field_Model::getInstance('productcategory', $moduleModel);
		$productQuantityFieldModel = Vtiger_Field_Model::getInstance('product_quantity', $moduleModel);
		$productUnitPriceFieldModel = Vtiger_Field_Model::getInstance('product_unit_price', $moduleModel);
		$productAmountFieldModel = Vtiger_Field_Model::getInstance('product_amount', $moduleModel);
		$productsTotalFieldModel = Vtiger_Field_Model::getInstance('products_total', $moduleModel);
		
		$viewer->assign('PRODUCT_NAME_FIELD_MODEL', $productnameFieldModel);
		$viewer->assign('PRODUCT_NO_FIELD_MODEL', $productNoFieldModel);
		$viewer->assign('PRODUCT_CODE_FIELD_MODEL', $productCodeFieldModel);
		$viewer->assign('PRODUCT_CATEGORY_FIELD_MODEL', $productCategoryFieldModel);
		$viewer->assign('PRODUCT_QUANTITY_FIELD_MODEL', $productQuantityFieldModel);
		$viewer->assign('PRODUCT_UNIT_PRICE_FIELD_MODEL', $productUnitPriceFieldModel);
		$viewer->assign('PRODUCT_AMOUNT_FIELD_MODEL', $productAmountFieldModel);
		$viewer->assign('PRODUCTS_TOTAL_FIELD_MODEL', $productsTotalFieldModel);

		$sql = "SELECT * 
				FROM vtiger_fleetmanagement_products 
				WHERE fleetmanagementid = ?
				ORDER BY product_sequence ASC";
		$params = array($recordId);
		$pquery = $adb->pquery($sql, $params);

		$products = array();
		while ($row = $adb->fetchByAssoc($pquery)) {
			$products[] = $row;
		}

		$viewer->assign('FLEET_PRODUCTS', $products);

		$sql = "SELECT products_total
				FROM vtiger_fleetmanagement_products_totals
				WHERE fleetmanagementid = ?";
		$params = array($recordId);
		$result = $adb->pquery($sql, $params); 

		$productsTotal = $result->fields[0] ? (float) $result->fields[0] : 0;

		$viewer->assign('FLEET_PRODUCTS_TOTAL', $productsTotal);

		parent::process($request);
	}

	/**
	 * Function to get the list of Script models to be included
	 * @param Vtiger_Request $request
	 * @return <Array> - List of Vtiger_JsScript_Model instances
	 */
	function getHeaderScripts(Vtiger_Request $request) {
		$headerScriptInstances = parent::getHeaderScripts($request);

		$moduleName = $request->getModule();
		$modulePopUpFile = 'modules.'.$moduleName.'.resources.Popup';
		$moduleEditFile = 'modules.'.$moduleName.'.resources.Edit';
		unset($headerScriptInstances[$modulePopUpFile]);
		unset($headerScriptInstances[$moduleEditFile]);

		$jsFileNames = array(
				'modules.FleetManagement.resources.Edit',
				'modules.FleetManagement.resources.Popup',
		);
		$jsFileNames[] = $moduleEditFile;
		$jsFileNames[] = $modulePopUpFile;
		$jsScriptInstances = $this->checkAndConvertJsScripts($jsFileNames);
		$headerScriptInstances = array_merge($headerScriptInstances, $jsScriptInstances);
		return $headerScriptInstances;
	}

	public function getOverlayHeaderScripts(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$modulePopUpFile = 'modules.'.$moduleName.'.resources.Popup';
		$moduleEditFile = 'modules.'.$moduleName.'.resources.Edit';

		$jsFileNames = array(
			'modules.FleetManagement.resources.Popup',
		);
		$jsFileNames[] = $moduleEditFile;
		$jsFileNames[] = $modulePopUpFile;
		$jsScriptInstances = $this->checkAndConvertJsScripts($jsFileNames);
		return $jsScriptInstances;
	}
}
