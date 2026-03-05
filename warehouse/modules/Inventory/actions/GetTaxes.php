<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Inventory_GetTaxes_Action extends Vtiger_Action_Controller {

	public function requiresPermission(\Vtiger_Request $request) {
		$permissions = parent::requiresPermission($request);
		$permissions[] = array('module_parameter' => 'sourceModule', 'action' => 'DetailView');
		return $permissions;
	}
	
	function process(Vtiger_Request $request) {
		$decimalPlace = getCurrencyDecimalPlaces();
		$currencyId = $request->get('currency_id');
		$currencies = Inventory_Module_Model::getAllCurrencies();
		$conversionRate = $conversionRateForPurchaseCost = 1;
		$organizationId = $request->get('organizationId') ? $request->get('organizationId') : "0";

		global $adb;

		//Check if Organization is a Sub Contractor and/or a PADAI Member
		$sql = "SELECT cf_987 FROM vtiger_accountscf WHERE accountid = ?";
		$isSubContractor = $adb->pquery($sql, array($organizationId))->fields[0] ? $adb->pquery($sql, array($organizationId))->fields[0] : "0";
		$isSubContractor = intval($isSubContractor);

		$sql = "SELECT cf_1003 FROM vtiger_accountscf WHERE accountid = ?";
		$isPADAIMember = $adb->pquery($sql, array($organizationId))->fields[0] ? $adb->pquery($sql, array($organizationId))->fields[0] : "0";
		$isPADAIMember = intval($isPADAIMember);

		$idList = $request->get('idlist');
		if (!$idList) {
			$recordId = $request->get('record');
			$idList = array($recordId);
		}

		$response = new Vtiger_Response();
		$namesList = $purchaseCostsList = $taxesList = $listPricesList = $listPriceValuesList = array();
		$descriptionsList = $quantitiesList = $imageSourcesList = $productIdsList = $baseCurrencyIdsList = array();
		$discountPriceValuesList = [];
		$priceIndex = 1;

		$classList = [];
		$unitOfMeasureList = [];

		$productSerialNumberList = [];

		foreach($idList as $id) {
			$recordModel = Vtiger_Record_Model::getInstanceById($id);
			$taxes = $recordModel->getTaxes();
			foreach ($taxes as $key => $taxInfo) {
				$taxInfo['compoundOn'] = json_encode($taxInfo['compoundOn']);
				$taxes[$key] = $taxInfo;
			}

			$taxesList[$id]				= $taxes;
			$namesList[$id]				= decode_html($recordModel->getName());
			$quantitiesList[$id]		= $recordModel->get('qtyinstock');
			$descriptionsList[$id]		= decode_html($recordModel->get('description'));
			$listPriceValuesList[$id]	= $recordModel->getListPriceValues($recordModel->getId());

			$priceDetails = $recordModel->getPriceDetails();
			foreach ($priceDetails as $currencyDetails) {
				if ($currencyId == $currencyDetails['curid']) {
					$conversionRate = $currencyDetails['conversionrate'];
				}
			}
			$listPricesList[$id] = (float)$recordModel->get('unit_price') * (float)$conversionRate;

			foreach ($currencies as $currencyInfo) {
				if ($currencyId == $currencyInfo['curid']) {
					$conversionRateForPurchaseCost = $currencyInfo['conversionrate'];
					break;
				}
			}
			$purchaseCostsList[$id] = round((float)$recordModel->get('purchase_cost') * (float)$conversionRateForPurchaseCost, $decimalPlace);
			$baseCurrencyIdsList[$id] = getProductBaseCurrency($id, $recordModel->getModuleName());

			if ($recordModel->getModuleName() == 'Products') {
				$productIdsList[] = $id;
			}

			if ($recordModel->getModuleName() == 'Products') {
				$classList[$id] = $recordModel->get('productcategory') ? $recordModel->get('productcategory') : '';
				$unitOfMeasureList[$id] = $recordModel->get('usageunit') ? $recordModel->get('usageunit') : '';

				$productSerialNumberList[$id] = $recordModel->get('productcode') ? $recordModel->get('productcode') : '';
			}
			else if ($recordModel->getModuleName() == 'Services') {
				$classList[$id] = $recordModel->get('servicecategory') ? $recordModel->get('servicecategory') : '';
				$unitOfMeasureList[$id] = $recordModel->get('service_usageunit') ? $recordModel->get('service_usageunit') : '';

				$productSerialNumberList[$id] = $recordModel->get('cf_861') ? $recordModel->get('cf_861') : '';
			}
		}

		if ($productIdsList) {
			$imageDetailsList = Products_Record_Model::getProductsImageDetails($productIdsList);
			foreach ($imageDetailsList as $productId => $imageDetails) {
				$imageSourcesList[$productId] = $imageDetails[0]['path'].'_'.$imageDetails[0]['orgname'];
			}
		}

		foreach($idList as $id) {
			$resultData = array(
								'id'					=> $id,
								'name'					=> $namesList[$id],
								'taxes'					=> $taxesList[$id],
								'listprice'				=> $listPricesList[$id],
								'listpricevalues'		=> $listPriceValuesList[$id],
								'isSubContractor'		=> $isSubContractor,
								'isPADAIMember'			=> $isPADAIMember,
								'purchaseCost'			=> $purchaseCostsList[$id],
								'description'			=> $descriptionsList[$id],
								'baseCurrencyId'		=> $baseCurrencyIdsList[$id],
								'quantityInStock'		=> $quantitiesList[$id],
								'class'					=> $classList[$id],
								'unit_of_measure'		=> $unitOfMeasureList[$id],
								'imageSource'			=> $imageSourcesList[$id],
								'productSerialNumber'	=> $productSerialNumberList[$id]
					);

			$info[] = array($id => $resultData);
		}
		$response->setResult($info);
		$response->emit();
	}
}
