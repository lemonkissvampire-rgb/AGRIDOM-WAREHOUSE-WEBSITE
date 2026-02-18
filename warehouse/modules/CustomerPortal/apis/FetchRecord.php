<?php

/* +**********************************************************************************

 * The contents of this file are subject to the vtiger CRM Public License Version 1.1

 * ("License"); You may not use this file except in compliance with the License

 * The Original Code is: vtiger CRM Open Source

 * The Initial Developer of the Original Code is vtiger.

 * Portions created by vtiger are Copyright (C) vtiger.

 * All Rights Reserved.

 * ***********************************************************************************/



class CustomerPortal_FetchRecord extends CustomerPortal_API_Abstract {

	protected function processRetrieve(CustomerPortal_API_Request $request) {

		global $adb;

		$parentId = $request->get('parentId');

		$recordId = $request->get('recordId');

		$module = VtigerWebserviceObject::fromId($adb, $recordId)->getEntityName();

		if (!CustomerPortal_Utils::isModuleActive($module)) {

			throw new Exception("Records not Accessible for this module", 1412);

			exit;

		}



		if (!empty($parentId)) {

			if (!$this->isRecordAccessible($parentId)) {

				throw new Exception("Parent record not Accessible", 1412);

				exit;

			}

			$relatedRecordIds = $this->relatedRecordIds($module, CustomerPortal_Utils::getRelatedModuleLabel($module), $parentId);



			if (!in_array($recordId, $relatedRecordIds)) {

				throw new Exception("Record not Accessible", 1412);

				exit;

			}

		} else {

			if (!$this->isRecordAccessible($recordId, $module)) {

				throw new Exception("Record not Accessible", 1412);

				exit;

			}

		}



		$fields = implode(',', CustomerPortal_Utils::getActiveFields($module));

		$sql = sprintf('SELECT %s FROM %s WHERE id=\'%s\';', $fields, $module, $recordId);

		$result = vtws_query($sql, $this->getActiveUser());

		return $result[0];

	}

	function getProducts($request, $module){

		include_once 'include/utils/EditViewUtils.php';

		$recordId = substr($request->get('recordId'), 2);

		$focus = CRMEntity::getInstance($module);
		$focus->id = $recordId;
		$focus->retrieve_entity_info($recordId, $module);

		$associatedProducts = getAssociatedProducts($module, $focus);

		$result = [];
		$count = 0;
		$productNumber = 1;
		foreach ($associatedProducts as $index) {
			array_push($result, []);
			foreach($index as $key => $value) {
				if ($key == "qty".$productNumber)
					$newKey = "productQuantity";
				else if ($key == "unitPrice".$productNumber)
					$newKey = "productSellingPrice";
				else
					$newKey = preg_replace('/\d+$/', '', $key);; // Remove the Integer From the End of the Key

				$result[$count][$newKey] = $value; // Add the new key-value pair to the result array
			}
			$count = $count + 1;
			$productNumber = $productNumber + 1;
		}

		return $result;

	}


	function process(CustomerPortal_API_Request $request) {

		$response = new CustomerPortal_API_Response();

		$current_user = $this->getActiveUser();

		global $adb;

		$module = VtigerWebserviceObject::fromId($adb, $request->get('recordId'))->getEntityName();
		$recordId = $request->get('recordId');

		if ($current_user) {

			$record = $this->processRetrieve($request);



			$record = CustomerPortal_Utils::resolveRecordValues($record);

			$response->setResult(array('record' => $record));

		}

		$associatedProducts = null;
		if ($module == "Invoice" || $module == "Quotes") {
			$associatedProducts = $this->getProducts($request, $module);
			$response->result["products"] = $associatedProducts;
		}

		if ($module == "Invoice") {
			$invoiceId = substr($recordId, strpos($recordId, 'x') + 1);

			$sql = "SELECT hitpay_paid
					FROM vtiger_invoice
                	WHERE invoiceid = ?";
			$params = array($invoiceId);
			$result = $adb->pquery($sql, $params);
			$hitpayPaid = $adb->query_result($result, 0, 'hitpay_paid');

			$response->result["hitpayPaid"] = $hitpayPaid;
		}

		return $response;

	}



}

