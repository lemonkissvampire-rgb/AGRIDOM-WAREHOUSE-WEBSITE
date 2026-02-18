<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

 include_once dirname(__FILE__) . '/../viewers/HeaderViewer.php';

class Vtiger_PDF_DroneLicenseRenewalHeaderViewer extends Vtiger_PDF_HeaderViewer {

	function totalHeight($parent) {
		return 0;
	}
	
	function display($parent) {
		$pdf = $parent->getPDF();
		$headerFrame = $parent->getHeaderFrame();
		$recordModel = $parent->recordModel;
		$moduleModel = $parent->moduleModel;

		global $adb;	
	}
}
