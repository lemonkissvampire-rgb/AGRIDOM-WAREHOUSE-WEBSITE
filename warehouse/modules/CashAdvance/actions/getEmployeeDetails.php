<?php


class CashAdvance_getEmployeeDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {
        global $adb;

        $employeeNameId = $request->get('employeeNameId') > 0 ? $request->get('employeeNameId') : 0;
        $employeeRole = '';

        if ($employeeNameId > 0) {
            $userRecordModel = Vtiger_Record_Model::getInstanceById($employeeNameId, 'Users');
            $employeeRole = $userRecordModel->getUserRoleName();
        }

        $response = new Vtiger_Response();
        $response->setResult(array(
                                'employeeRole' => $employeeRole
                                 ));
        $response->emit();
    }

}
