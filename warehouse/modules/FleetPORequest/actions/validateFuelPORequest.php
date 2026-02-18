<?php

/**
 * VGS Related Field Generator Module
 *
 *
 * @package        VGSRelatedFields Module
 * @author         Conrado Maggi - www.vgsglobal.com
 * @license        vTiger Public License.
 * @version        Release: 1.0
 */


class FleetPORequest_validateFuelPORequest_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {
        global $adb;

        $response = new Vtiger_Response();
        $errorMessage = '';

        $formData = [];
        $dataString = $request->get('data') ? $request->get('data') : '';
        parse_str($dataString, $formData);

        $recordId = $formData['record'] ? $formData['record'] : 0;
        $vehicleName = $formData['vehicle_name'] ? $formData['vehicle_name'] : 0;

        $fprList = [];

        if ($vehicleName > 0) {
            $sql = "SELECT fpr.fleetporequest_no
                FROM vtiger_fleetporequest fpr
                WHERE fpr.po_request_date >= '2026-01-01'
                AND fpr.approve = '1'
                AND NOT (fpr.item_actual_quantity > 0) 
                AND fpr.vehicle_name = ?
                ORDER BY fpr.fleetporequestid DESC";
            $params = array($vehicleName);
            $result = $adb->pquery($sql, $params);
            
            $numRows = $adb->num_rows($result); 
            for ($i = 0; $i < $numRows; $i++) { 
                $fprList[] = $adb->query_result($result, $i, 'fleetporequest_no');
            }
        }
        
        if (count($fprList) > 0) {
            $errorMessage = 'You Already have Pending Fuel PO Requests. 
            Please Input the Actual Fuel Quantity for the following PO Requests
            or Tag them as Rejected (Use Override Edit if FPR is No Longer Editable): ' 
            . implode(', ', $fprList);
        }
        
        $response->setResult(['errorMessage' => $errorMessage]);
        $response->emit();
    }
}
