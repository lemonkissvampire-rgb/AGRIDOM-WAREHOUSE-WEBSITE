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

class Vtiger_WorkOrderPDFController extends Vtiger_InventoryPDFController{
	function buildHeaderModelTitle() {
		$singularModuleNameKey = 'SINGLE_'.$this->moduleName;
		$translatedSingularModuleLabel = getTranslatedString($singularModuleNameKey, $this->moduleName);
		if($translatedSingularModuleLabel == $singularModuleNameKey) {
			$translatedSingularModuleLabel = getTranslatedString($this->moduleName, $this->moduleName);
		}
		return sprintf("%s: %s", $translatedSingularModuleLabel, $this->focusColumnValue('workorder_no'));
	}

	function getWatermarkContent() {
		return $this->focusColumnValue('workorderstatus');
	}

	function buildHeaderModelColumnRight() {
		$issueDateLabel = getTranslatedString('Issued Date', $this->moduleName);
		$validDateLabel = getTranslatedString('Valid Date', $this->moduleName);
		$billingAddressLabel = getTranslatedString('Billing Address', $this->moduleName);
		$shippingAddressLabel = getTranslatedString('Shipping Address', $this->moduleName);

		global $adb;

		$sql = "SELECT GROUP_CONCAT(workordertypesofservices SEPARATOR ' |##| ') as 'workordertypesofservices'
				FROM vtiger_workordertypesofservices;";
		$params = array();
		$result = $adb->pquery($sql, $params);
		$allTypesOfServices = $result->fields[0];

		$sql = "SELECT userlabel
				FROM vtiger_users
				WHERE id = ?;";
		$params = array($this->focusColumnValue('sales_personnel'));
		$result = $adb->pquery($sql, $params);
		$salesPersonnel = $result->fields[0];

		$modelColumn2 = array(
				'dates' => array(
					$issueDateLabel  => $this->formatDate(date("Y-m-d")),
					$validDateLabel => $this->formatDate($this->focusColumnValue('validtill')),
				),
				$billingAddressLabel  => $this->buildHeaderBillingAddress(),
				$shippingAddressLabel => $this->buildHeaderShippingAddress(),
				"Work Order Stage" => $this->focusColumnValue('workorderstage'),
				"Payment Terms" => $this->focusColumnValue('workorderpaymentterms'),
				"Date Start" => $this->focusColumnValue('date_start'),
				"Sales Personnel" => $salesPersonnel,
				'Types of Services' => array(
					'All Types of Services'  => explode(' |##| ', $allTypesOfServices),
					'Selected Types of Services' => explode(' |##| ', $this->focusColumnValue('workordertypesofservices')),
				)
			);
		return $modelColumn2;
	}
}

?>
