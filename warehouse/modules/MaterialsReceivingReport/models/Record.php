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
 * MaterialsReceivingReport Record Model Class
 */
class MaterialsReceivingReport_Record_Model extends Inventory_Record_Model {
	
	/**
	 * This Function adds the specified product quantity to the Product Quantity in Stock
	 * @param type $recordId
	 */
	function addStockToProducts($recordId) {
		$db = PearDatabase::getInstance();

		$recordModel = Inventory_Record_Model::getInstanceById($recordId);
		$relatedProducts = $recordModel->getProducts();

		foreach ($relatedProducts as $key => $relatedProduct) {
			if($relatedProduct['qty'.$key]){
				$productId = $relatedProduct['hdnProductId'.$key];
				$result = $db->pquery("SELECT qtyinstock FROM vtiger_products WHERE productid=?", array($productId));
				$qty = $db->query_result($result,0,"qtyinstock");
				$stock = $qty + $relatedProduct['qty'.$key];
				$db->pquery("UPDATE vtiger_products SET qtyinstock=? WHERE productid=?", array($stock, $productId));
			}
		}
	}
	
	/**
	 * This Function returns the current status of the specified Materials Receiving Report.
	 * @param type $materialsReceivingReportId
	 * @return <String> MaterialsReceivingReportStatus
	 */
	function getMaterialsReceivingReportStatus($materialsReceivingReportId){
			$db = PearDatabase::getInstance();
			$sql = "SELECT mrrstatus FROM vtiger_materialsreceivingreport WHERE materialsreceivingreportid=?";
			$result = $db->pquery($sql, array($materialsReceivingReportId));
			$materialsReceivingReportStatus = $db->query_result($result,0,"postatus");
			return $materialsReceivingReportStatus;
	}
}