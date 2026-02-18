<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

include_once 'include/InventoryPDFController.php';

class Vtiger_PurchaseOrderPDFController extends Vtiger_InventoryPDFController{
	function buildHeaderModelTitle() {
		$singularModuleNameKey = 'SINGLE_'.$this->moduleName;
		$translatedSingularModuleLabel = getTranslatedString($singularModuleNameKey, $this->moduleName);
		if($translatedSingularModuleLabel == $singularModuleNameKey) {
			$translatedSingularModuleLabel = getTranslatedString($this->moduleName, $this->moduleName);
		}
		return sprintf("%s: %s", $translatedSingularModuleLabel, $this->focusColumnValue('purchaseorder_no'));
	}

	function buildHeaderModelColumnCenter() {
		//$contactName = $this->resolveReferenceLabel($this->focusColumnValue('contact_id'), 'Contacts');
		$vendorName = $this->resolveReferenceLabel($this->focusColumnValue('vendor_id'), 'Vendors') ? $this->resolveReferenceLabel($this->focusColumnValue('vendor_id'), 'Vendors') : '';
		if (!($vendorName)) {
			$vendorName = $this->resolveReferenceLabel($this->focusColumnValue('account_id'), 'Accounts') ? $this->resolveReferenceLabel($this->focusColumnValue('account_id'), 'Accounts') : ' ';
		}
		if ($this->focusColumnValue('vendor_address')) {
			$vendorName = $vendorName . ' ' . $this->focusColumnValue('vendor_address');
		}
		$trackingNumber = $this->focusColumnValue('tracking_no');
		$requisitionNumber = $this->focusColumnValue('requisition_no');

		//$contactNameLabel = getTranslatedString('Contact Name', $this->moduleName);
		$vendorNameLabel = getTranslatedString('Vendor Name', $this->moduleName);
		$trackingNumberLabel = getTranslatedString('Tracking Number', $this->moduleName);
		$requisitionNumberLabel = getTranslatedString('Requisition Number', $this->moduleName);

		$modelColumn1 = array(
				$vendorNameLabel	=>	$vendorName,
				$trackingNumberLabel=>	$trackingNumber,
				$requisitionNumberLabel=>$requisitionNumber
			
			);
		return $modelColumn1;
	}

	function buildHeaderModelColumnRight() {
		$issueDateLabel = getTranslatedString('Issued Date', $this->moduleName);
		$validDateLabel = getTranslatedString('Due Date', $this->moduleName);
		$billingAddressLabel = 'Ship To';
		$shippingAddressLabel = getTranslatedString('Shipping Address', $this->moduleName);

		$modelColumn2 = array(
				'dates' => array(
					//$issueDateLabel  => $this->formatDate(date("Y-m-d")),
					$validDateLabel => $this->formatDate($this->focusColumnValue('duedate'))
				),
				$billingAddressLabel  => $this->buildHeaderBillingAddress(),
				$shippingAddressLabel => $this->buildHeaderShippingAddress()
			);
		return $modelColumn2;
	}

	function buildHeaderModelColumnLeft($companyid = 1) {
		global $adb;

		// Company information
		$result = $adb->pquery("SELECT * FROM vtiger_organizationdetails WHERE organization_id = ?", array($companyid));
		$num_rows = $adb->num_rows($result);
		if($num_rows) {
			$resultrow = $adb->fetch_array($result);

			$companyAddress = '';
			if(!empty($resultrow['address'])) $companyAddress = $resultrow['address'];
			if(!empty($resultrow['city'])) $companyAddress = $companyAddress . ", " . $resultrow['city'];
			if(!empty($resultrow['code'])) $companyAddress = $companyAddress . ", " . $resultrow['code'];
			if(!empty($resultrow['state'])) $companyAddress = $companyAddress . " " . $resultrow['state'];
			if(!empty($resultrow['country'])) $companyAddress = $companyAddress . ", ". $resultrow['country'];

			$companyContactInfo = '';
			if(!empty($resultrow['fax'])) $companyContactInfo = "Telefax: " . $resultrow['fax'];
			if(!empty($resultrow['phone'])) $companyContactInfo = $companyContactInfo . " Tele: " . $resultrow['phone'];
			if(!empty($resultrow['website'])) $companyContactInfo = $companyContactInfo . " Website: " . $resultrow['website'];

			$companyIDs = '';
			if(!empty($resultrow['vatid'])) $companyIDs = $companyIDs . "TIN: " . $resultrow['vatid'];

			$modelColumnLeft = array(
					'logo' => "test/logo/".$resultrow['logoname'],
					'address' => $companyAddress,
					'contact_info' => $companyContactInfo,
					'ids' => $companyIDs);
		}
		return $modelColumnLeft;
	}

	function getWatermarkContent() {
		return $this->focusColumnValue('postatus');
	}
}
?>