<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class FleetManagement_GetProductDetails_Action extends Vtiger_Action_Controller {

	public function requiresPermission(\Vtiger_Request $request) {
		$permissions = parent::requiresPermission($request);
		$permissions[] = array('module_parameter' => 'sourceModule', 'action' => 'DetailView');
		return $permissions;
	}
	
	function process(Vtiger_Request $request) {

		$response = new Vtiger_Response();

		global $adb;

		$idList = $request->get('idlist');
		if (!$idList) {
			$recordId = $request->get('record');
			$idList = array($recordId);
		}

		foreach($idList as $id) {

			$sql = "SELECT product_no, productname, productcode, productcategory, unit_price
			FROM vtiger_products
			WHERE productid = ?";
			$params = array($id);

			$result = $adb->pquery($sql, $params);

			$product_no = $result->fields['product_no'] ? $result->fields['product_no'] : '';
			$productname = $result->fields['productname'] ? $result->fields['productname'] : '';
			$productcode = $result->fields['productcode'] ? $result->fields['productcode'] : '';
			$productcategory = $result->fields['productcategory'] ? $result->fields['productcategory'] : '';
			$product_unit_price = $result->fields['unit_price'] ? $result->fields['unit_price'] : '';

			$resultData = array(
						'productid'	=> $id,
						'productname'	=> $productname,
						'product_no' => $product_no,
						'productcode' => $productcode,
						'productcategory' => $productcategory,
						'product_unit_price' => $product_unit_price
				);

			$info[] = array($id => $resultData);
		}
		$response->setResult($info);
		$response->emit();
	}
}
