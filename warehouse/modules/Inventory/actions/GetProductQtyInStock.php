<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Inventory_GetProductQtyInStock_Action extends Vtiger_Action_Controller {
	
	function process(Vtiger_Request $request) {
		$product_id = $request->get('product_id') ? $request->get('product_id') : 0;
		$storage_location = $request->get('storage_location') ? $request->get('storage_location') : '';

		global $adb;

        $query1 = "SELECT qtyinstock
					FROM vtiger_products_locations_quantities
					WHERE productid = ? AND cf_859 = ?";
        $result = $adb->pquery($query1, array($product_id, $storage_location));
        $qtyinstck = $adb->query_result($result,0,"qtyinstock") ? $adb->query_result($result,0,"qtyinstock") : 0;
		
		$quantities = ['qtyinstock' => $qtyinstck];

		$response = new Vtiger_Response();

		$response->setResult($quantities);
		$response->emit();
	}
}
