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


class FleetPORequest_getVehicleDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        global $adb;

        $vehicleNameId = $request->get('vehicleNameId');

        $sql = "SELECT vtiger_assetscf.cf_963, vtiger_assetscf.cf_957, vtiger_assetscf.cf_955, vtiger_users.id, vtiger_users.userlabel, vtiger_assets.company, vtiger_assets.department
                FROM vtiger_assets  
                INNER JOIN vtiger_crmentity ON vtiger_assets.assetsid = vtiger_crmentity.crmid
                INNER JOIN vtiger_assetscf ON vtiger_assets.assetsid = vtiger_assetscf.assetsid
                INNER JOIN vtiger_users ON vtiger_crmentity.smownerid = vtiger_users.id
                WHERE vtiger_assets.assetsid = ?";
        $params = array($vehicleNameId);
        $result = $adb->pquery($sql, $params);

        $assetType = $result->fields['cf_963'] ? $result->fields['cf_963'] : '';
        $plateNo = '';
        $plateNo = $result->fields['cf_957'] ? $result->fields['cf_957'] : '';
        if ($plateNo == '') {
            $plateNo = $result->fields['cf_955'] ? $result->fields['cf_955'] : '';
        }
        $driverNameId = $result->fields['id'] ? (int) $result->fields['id'] : 0;
        $driveName = $result->fields['userlabel'] ? $result->fields['userlabel'] : 'No Assignee';

        $department = $result->fields['department'] ? $result->fields['department'] : '';
        $itemName = $result->fields['request_item_name'] ? $result->fields['request_item_name'] : '';
        $itemUnitType = $result->fields['request_item_unit_type'] ? $result->fields['request_item_unit_type'] : '';

        $companyValue = $result->fields['company'] ? $result->fields['company'] : '';

        $sql = "SELECT organizationname
                FROM vtiger_organizationdetails
                WHERE organization_id = ?";
        $params = array($companyValue);
        $result = $adb->pquery($sql, $params);

        $companyDisplay = $result->fields['organizationname'] ? $result->fields['organizationname'] : '';

        $sql = "SELECT MAX(actual_odometer) as greatestOdometer
                FROM vtiger_fleetporequest
				INNER JOIN vtiger_crmentity ON vtiger_fleetporequest.fleetporequestid = vtiger_crmentity.crmid
				WHERE vtiger_crmentity.deleted = 0
                AND vehicle_name = ?";
        $params = array($vehicleNameId);
        $result = $adb->pquery($sql, $params);
        $greatestOdometer = $result->fields['greatestOdometer'] ? $result->fields['greatestOdometer'] : 0;

        $response = new Vtiger_Response();
        $response->setResult(array('assetType' => $assetType,
                                   'plateNo' => $plateNo,
                                   'driverNameId' => $driverNameId,
                                   'driverName' => $driveName,
                                   'companyValue' => $companyValue,
                                   'companyDisplay' => $companyDisplay,
                                   'department' => $department,
                                   'itemName' => $itemName,
                                   'itemUnitType' => $itemUnitType,
                                   'greatestOdometer' => $greatestOdometer,
                                 ));
        $response->emit();
    }

}
