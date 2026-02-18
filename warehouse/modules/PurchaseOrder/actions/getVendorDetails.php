<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.1
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class PurchaseOrder_getVendorDetails_Action extends Vtiger_Action_Controller {
     
	function process(Vtiger_Request $request) {
		global $adb;

        $vendorId = $request->get('vendorId');

        $vendorRecordModel = Vtiger_Record_Model::getInstanceById($vendorId, 'Vendors');

		$street = $vendorRecordModel->get('street');
		$city = $vendorRecordModel->get('city');
		$state = $vendorRecordModel->get('postalcode') . ' ' . $vendorRecordModel->get('state');
		$country = $vendorRecordModel->get('country');

		$addressParts = array_filter([$street, $city, $state, $country]); // Remove empty values
		$vendorAddress = implode(', ', $addressParts); // Join with commas

        $response = new Vtiger_Response();
        $response->setResult(array('vendorAddress' => $vendorAddress));
        $response->emit();
	}
}

?>