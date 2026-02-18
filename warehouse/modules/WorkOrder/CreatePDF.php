<?php
/*********************************************************************************
** The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *
 ********************************************************************************/
include_once 'modules/WorkOrder/WorkOrderPDFController.php';
$controller = new Vtiger_WorkOrderPDFController($currentModule);
$controller->loadRecord(vtlib_purify($_REQUEST['record']));
$workorder_no = getModuleSequenceNumber($currentModule,vtlib_purify($_REQUEST['record']));
if(isset($_REQUEST['savemode']) && $_REQUEST['savemode'] == 'file') {
	$workorder_id = vtlib_purify($_REQUEST['record']);
	$filepath='test/product/'.$workorder_id.'_WorkOrder_'.$workorder_no.'.pdf';
	//added file name to make it work in IE, also forces the download giving the user the option to save
	$controller->Output($filepath,'F');
} else {
	//added file name to make it work in IE, also forces the download giving the user the option to save
	$controller->Output('WorkOrder_'.$workorder_no.'.pdf', 'D');
	exit();
}

?>
