<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/**
 * Inventory Record Model Class
 */
class Invoice_Record_Model extends Inventory_Record_Model {

	public function getCreatePurchaseOrderUrl() {
		$purchaseOrderModuleModel = Vtiger_Module_Model::getInstance('PurchaseOrder');
		return "index.php?module=".$purchaseOrderModuleModel->getName()."&view=".$purchaseOrderModuleModel->getEditViewName()."&invoice_id=".$this->getId();
	}

	/**
	 * Function to get URL for Export the record as PDF
	 * @return <type>
	 */
	public function getExportDeliveryReceiptUrl() {
		return "index.php?module=".$this->getModuleName()."&action=ExportDeliveryReceipt&record=".$this->getId();
	}

	/**
	 * Function to get this record and details as PDF
	 */
	public function getExportDeliveryReceiptPDF() {
		$recordId = $this->getId();
		$moduleName = $this->getModuleName();

		$controllerClassName = "Vtiger_". $moduleName ."DeliveryReceiptPDFController";

		$controller = new $controllerClassName($moduleName);
		$controller->loadRecord($recordId);

		if ($_REQUEST['action'] == 'ExportDeliveryReceipt') {
			$fileName = 'DeliveryReceipt_'.getModuleSequenceNumber($moduleName, $recordId);
		}
		else {
			$fileName = $moduleName.'_'.getModuleSequenceNumber($moduleName, $recordId);
		}
		$controller->Output($fileName.'.pdf', 'D');
	}

	/**
	 * Function to get this record and details as PDF
	 */
	public function getPortalPDF() {
		$recordId = $this->getId();
		$moduleName = $this->getModuleName();

		$controller = new Vtiger_InvoicePDFController($moduleName);
		$controller->loadRecord($recordId);

		$fileName = $moduleName.'_'.getModuleSequenceNumber($moduleName, $recordId);
		
		return ['pdfData' => $controller->Output($fileName.'.pdf', 'S'), 'fileName' => $fileName.'.pdf'];	
	}
}
