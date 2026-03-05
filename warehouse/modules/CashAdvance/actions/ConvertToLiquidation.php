<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class CashAdvance_ConvertToLiquidation_Action extends Vtiger_Action_Controller {
	
	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');

		global $adb;

		$currentDate = new DateTime();
		$currentDate = Vtiger_Module_Model::convertDateToCurrentUserDateFormat($currentDate);

		$result = array();
		if (!empty ($recordId)) {
			$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);

			$liquidationRecordModel = Vtiger_Record_Model::getCleanInstance('Liquidation');

			$liquidationRecordModel->set('liquidation_date', $currentDate);
			$liquidationRecordModel->set('cashadvanceid', $recordId);
			$liquidationRecordModel->set('cashadvance_money_amount', $recordModel->get('money_amount'));
			$liquidationRecordModel->set('employee_name', $recordModel->get('employee_name'));
			$liquidationRecordModel->set('employee_company', $recordModel->get('employee_company'));
			$liquidationRecordModel->set('cf_925', $recordModel->get('cf_925'));
			$liquidationRecordModel->set('cashadvancepurposecategory', $recordModel->get('cashadvancepurposecategory'));
			$liquidationRecordModel->set('purpose_description', $recordModel->get('purpose_description'));
			$liquidationRecordModel->set('date_needed', $recordModel->get('date_needed'));
			$liquidationRecordModel->set('date_end_of_activity', $recordModel->get('date_end_of_activity'));

			$liquidationRecordModel->save();
			
			$liquidationId = $liquidationRecordModel->get('id');

			header("Location: " . $liquidationRecordModel->getDetailViewUrl());

		}
	}
	
}
