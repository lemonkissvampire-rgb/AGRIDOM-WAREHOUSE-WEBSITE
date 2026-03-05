<?php


class Liquidation_getCashAdvanceDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {
        global $adb;

        $cashAdvanceId = $request->get('cashAdvanceId') > 0 ? $request->get('cashAdvanceId') : 0;

        if ($cashAdvanceId > 0) {
            $cashAdvanceRecordModel = Vtiger_Record_Model::getInstanceById($cashAdvanceId, 'CashAdvance');

            $moneyAmount = $cashAdvanceRecordModel->get('money_amount') ? $cashAdvanceRecordModel->get('money_amount') : '';
            $employeeNameValue = $cashAdvanceRecordModel->get('employee_name') ? $cashAdvanceRecordModel->get('employee_name') : '';
            $employeeNameDisplay = $cashAdvanceRecordModel->getDisplayValue('employee_name') ? strip_tags($cashAdvanceRecordModel->getDisplayValue('employee_name')) : '';
            $employeeCompanyValue = $cashAdvanceRecordModel->get('employee_company') ? $cashAdvanceRecordModel->get('employee_company') : '';
            $employeeCompanyDisplay = $cashAdvanceRecordModel->getDisplayValue('employee_company') ? strip_tags($cashAdvanceRecordModel->getDisplayValue('employee_company')) : '';
            $employeeDepartment = $cashAdvanceRecordModel->get('cf_925') ? $cashAdvanceRecordModel->get('cf_925') : '';
            $purposeCategory = $cashAdvanceRecordModel->get('cashadvancepurposecategory') ? $cashAdvanceRecordModel->get('cashadvancepurposecategory') : '';
            $purposeDescription = $cashAdvanceRecordModel->get('purpose_description') ? $cashAdvanceRecordModel->get('purpose_description') : '';
            $dateNeeded = $cashAdvanceRecordModel->get('date_needed') ? $cashAdvanceRecordModel->getDisplayValue('date_needed') : '';
            $dateEndOfActivity = $cashAdvanceRecordModel->get('date_end_of_activity') ? $cashAdvanceRecordModel->getDisplayValue('date_end_of_activity') : '';
        }

        $response = new Vtiger_Response();
        $response->setResult(array(
                                'moneyAmount' => $moneyAmount,
                                'employeeNameValue' => $employeeNameValue,
                                'employeeNameDisplay' => $employeeNameDisplay,
                                'employeeCompanyValue' => $employeeCompanyValue,
                                'employeeCompanyDisplay' => $employeeCompanyDisplay,
                                'employeeDepartment' => $employeeDepartment,
                                'purposeCategory' => $purposeCategory,
                                'purposeDescription' => $purposeDescription,
                                'dateNeeded' => $dateNeeded,
                                'dateEndOfActivity' => $dateEndOfActivity,
                                 ));
        $response->emit();
    }

}
