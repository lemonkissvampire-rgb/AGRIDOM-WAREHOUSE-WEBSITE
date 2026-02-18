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


class FleetManagement_getVehicleDetails_Action extends Vtiger_Action_Controller {

    public function process(Vtiger_Request $request) {

        global $adb;

        $vehicleNameId = $request->get('vehicleNameId');

        $sql = "SELECT vtiger_assetscf.cf_957, vtiger_users.id, vtiger_users.userlabel, vtiger_assets.company, vtiger_assets.department
                FROM vtiger_assets  
                INNER JOIN vtiger_crmentity ON vtiger_assets.assetsid = vtiger_crmentity.crmid
                INNER JOIN vtiger_assetscf ON vtiger_assets.assetsid = vtiger_assetscf.assetsid
                INNER JOIN vtiger_users ON vtiger_crmentity.smownerid = vtiger_users.id
                WHERE vtiger_assets.assetsid = ?";
        $params = array($vehicleNameId);
        $result = $adb->pquery($sql, $params);

        $plateNo = $result->fields['cf_957'] ? $result->fields['cf_957'] : '';
        $driverNameId = $result->fields['id'] ? (int) $result->fields['id'] : 0;
        $driveName = $result->fields['userlabel'] ? $result->fields['userlabel'] : '';
        $department = $result->fields['department'] ? $result->fields['department'] : '';

        $assetCompanyId = $result->fields['company'] ? $result->fields['company'] : 0;
        $assetCompanyName = '';
        if ($assetCompanyId > 0) {
            $sql = "SELECT organizationname
                    FROM vtiger_organizationdetails
                    WHERE organization_id = ?";
            $params = array($assetCompanyId);
            $result = $adb->pquery($sql, $params);
            $assetCompanyName = $result->fields[0] ? $result->fields[0] : '';
        }
        else {
            $assetCompanyName = '';
        }

        $response = new Vtiger_Response();
        $response->setResult(array('plateNo' => $plateNo,
                                   'driverNameId' => $driverNameId,
                                   'driverName' => $driveName,
                                   'companyId' => $assetCompanyId,
                                   'companyText' => $assetCompanyName,
                                   'department' => $department));
        $response->emit();
    }

}
